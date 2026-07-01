<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use App\Services\PurchaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        if (! session()->has('payment_details')) {
            return to_route('home')->with('error', get_phrase('Please redo the purchase.'));
        }

        $page_data['payment_details']  = session('payment_details');
        $page_data['payment_gateways'] = PaymentGateway::where('status', 1)->get();
        $page_data['products']         = Product::where('status', 1)->get();

        if ($page_data['payment_gateways']->isEmpty()) {
            return to_route('home')->with('error', get_phrase('Payment gateways not found.'));
        }

        return view('website::checkout.index', $page_data);
    }

    public function checkout(Request $request)
    {
        $rules['gateway']         = 'required|string|in:stripe';
        $rules['terms_condition'] = 'required|accepted';
        $rules['email']           = Auth::check() ? 'nullable' : 'required|email:dns';

        $payment_details = session('payment_details');
        if (check_customer_requirement()) {
            $rules['message']    = 'nullable|string';
            $rules['product_id'] = 'required|exists:products,id';
        }

        $validated = $request->validate($rules);

        if (! Auth::check()) {
            if (! User::where('email', $validated['email'])->exists()) {
                $this->registerAsCustomer($validated['email']);
            } else {
                session()->forget('payment_details');
                return to_route('login')->with('error', get_phrase('This email is already registered. Please log in or reset your password if you’ve forgotten it.'));
            }
        }

        if (! is_customer()) {
            session()->forget('payment_details');
            return back()->with('error', get_phrase('Purchases are allowed for customers only.'));
        }

        $PaymentGateway = "App\\Services\\Gateways\\" . Str::studly($validated['gateway']);
        if (! class_exists($PaymentGateway)) {
            return back()->with('error', get_phrase('Gateway service not found.'));
        }

        if (check_customer_requirement()) {
            $payment_details['custom_fields']['message']    = $validated['message'];
            $payment_details['custom_fields']['product_id'] = $validated['product_id'];
        }

        Session::put('payment_details', $payment_details);

        try {
            $response = $PaymentGateway::checkout();
            return $response ? $response : to_route('checkout')->with('error', get_phrase('Something went wrong.'));
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong.');
        }
    }

    public function checkout_complete(Request $request, $identifier = null)
    {
        $payment_details = session('payment_details');
        $class_file      = "App\\Services\\Gateways\\" . Str::studly($identifier);

        $payment_status = $class_file::payment_status($request->all());

        $transaction_details = null;
        if ($identifier == 'stripe') {
            $transaction_details = $request['session_id'];
        }

        if ($payment_status === true) {
            $purchase = PurchaseService::storePurchaseData($payment_details, $identifier, $transaction_details);

            if ($purchase === true) {
                
                $payment_details = session('payment_details');
                Session::forget('payment_details');

                return redirect()->to($payment_details['success_url'])->with('success', get_phrase('Your payment was successful.'));
            }
        }

        return redirect()->to($payment_details['cancel_url'])->with('success', get_phrase('Purchase failed.'));
    }

    private function registerAsCustomer($email): void
    {
        $atPos    = strrpos($email, '@');
        $username = $atPos !== false ? substr($email, 0, $atPos) : $email;

        $password        = Str::random(16);
        $hashed_password = Hash::make($password);

        $user = User::create([
            'name'     => $username,
            'email'    => $email,
            'password' => $hashed_password,
            'role_id'  => Role::where('slug', 'customer')->value('id'),
        ]);

        config_mail();
        Password::sendResetLink(['email' => $email]);

        Auth::login($user);
    }
}