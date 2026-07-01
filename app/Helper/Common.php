<?php

use App\Models\Currency;
use App\Models\PaymentGateway;
use App\Models\Permission;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

if (! function_exists('get_phrase')) {
    function get_phrase($phrase)
    {
        return $phrase;
    }
}

if (! (function_exists('get_image'))) {
    function get_image($path = null)
    {
        $placeholder = asset('assets/img/no-img.png');

        if (! $path) {
            return $placeholder;
        }

        $full_path = public_path($path);
        return file_exists($full_path) ? asset($path) : $placeholder;
    }
}

if (! function_exists('currency')) {
    function currency($price = 0)
    {
        $currency       = Currency::where('id', get_settings('currency'))->first();
        $formated_price = number_format($price, 2);

        if (! $currency) {
            return $formated_price;
        }

        if ($currency) {
            $position = get_settings('currency_position');

            if ($position == 'left') {
                $price = "{$currency->symbol}{$formated_price}";
            } elseif ($position == 'left_with_space') {
                $price = "{$currency->symbol} {$formated_price}";
            } elseif ($position == 'right') {
                $price = "{$formated_price}{$currency->symbol}";
            } elseif ($position == 'right_with_space') {
                $price = "{$formated_price} {$currency->symbol}";
            }
        }

        return $price;
    }
}

if (! function_exists('get_user_image')) {
    function get_user_image($file_name_or_user_id = '')
    {
        if (is_numeric($file_name_or_user_id)) {
            $user_id   = $file_name_or_user_id;
            $file_name = "";
        } else {
            $user_id   = "";
            $file_name = $file_name_or_user_id;
        }

        if ($user_id > 0) {
            $user_id   = $file_name_or_user_id;
            $file_name = DB::table('users')->where('id', $user_id)->value('photo');

            if (isset($file_name) && File::exists('public/uploads/thumbnails/users/' . $file_name)) {
                return asset('uploads/thumbnails/users/' . $file_name);
            } else {
                return asset('uploads/thumbnails/users/placeholder.png');
            }
        }
    }
}

if (! function_exists('get_user_permissions')) {
    function get_user_permissions()
    {
        $has_permissions = [];

        if (Auth::check()) {
            $user        = Auth::user()->loadMissing('role.permissions');
            $permissions = $user->role->permissions->pluck('id')->toArray();

            $has_permissions = Permission::whereIn('id', $permissions)->pluck('route')->toArray();
        }

        return $has_permissions;
    }
}

if (! function_exists(('is_super_admin'))) {
    function is_super_admin()
    {
        return Auth::check() ? auth()->user()->role->title == 'Super Admin' : null;
    }
}

if (! function_exists(('is_admin'))) {
    function is_admin()
    {
        return Auth::check() ? auth()->user()->role->title == 'Admin' : null;
    }
}

if (! function_exists(('is_customer'))) {
    function is_customer()
    {
        return Auth::check() ? auth()->user()->role->title == 'Customer' : null;
    }
}

if (! function_exists(('is_authority'))) {
    function is_authority()
    {
        return ! is_super_admin() && ! is_customer() ? true : false;
    }
}

if (! function_exists('has_permission')) {
    function has_permission($routes = [])
    {
        if (is_super_admin()) {
            return true;
        }

        $permissions = get_user_permissions();

        return count(array_intersect($routes, $permissions)) > 0 ? true : false;
    }
}

if (! function_exists('get_settings')) {
    function get_settings($type = "", $return_type = false)
    {
        return Setting::where('type', $type)->value('value');
    }
}

if (! function_exists('remove_file')) {
    function remove_file($path)
    {
        $full_path = public_path($path);
        if ($path && file_exists($full_path)) {
            unlink($full_path);
        }
    }
}

if (! function_exists('is_active')) {
    function is_active($routes)
    {
        if (is_array($routes)) {
            foreach ($routes as $route) {
                if (request()->routeIs($route)) {
                    return 'active';
                }
            }
        }

        return request()->routeIs($routes) ? 'active' : '';
    }
}

if (! function_exists('theme_path')) {
    function theme_path($path)
    {
        $theme = get_settings('theme');
        return asset("assets/frontend/{$theme}/{$path}");
    }
}

if (! function_exists('get_payment_gateways')) {
    function get_payment_gateways()
    {
        $fetch_gateways = PaymentGateway::where('status', 1)->get();
        $gateways       = $fetch_gateways->pluck('identifier')->toArray();
        return $gateways ?? [];
    }
}

if (! function_exists('calculate_price')) {
    function get_calculated_price($items, $coupon = null)
    {
        $total_price    = array_sum(array_column($items, 'price'));
        $total_discount = array_sum(array_column($items, 'discount'));

        if ($coupon) {
            // $coupon = Coupon::where('code', $coupon_code)
            //     ->where('status', 'active')
            //     ->where('expires_at', '>=', now())
            //     ->value('discount');

            $coupon   = 0;
            $discount = $coupon ? ($total_price * $coupon) / 100 : 0;
        } else {
            $discount = $total_price - ($total_price - $total_discount);
        }

        $tax_percent = get_settings('tax');
        $tax         = $tax_percent ? (($total_price - $discount) * $tax_percent) / 100 : 0;

        $payable_amount = $total_price + $tax - $discount;

        return [
            'total'          => $total_price,
            'discount'       => $discount,
            'tax'            => $tax,
            'payable_amount' => $payable_amount,
        ];
    }
}

if (! function_exists('get_commission')) {
    function get_commission($payable_amount)
    {
        $commission = get_settings('commission');
        return $payable_amount ? ($payable_amount * $commission) / 100 : 0;
    }
}

if (! function_exists('slugify')) {
    function slugify($phrase)
    {
        return Str::slug($phrase);
    }
}

if (! function_exists('is_directly_accessed')) {
    function is_directly_accessed()
    {
        $referer    = $_SERVER['HTTP_REFERER'] ?? '';
        $requestUri = $_SERVER['REQUEST_URI'] ?? '';

        return empty($referer) || ! str_contains($referer, url('/')) ? true : false;
    }
}

if (! function_exists('get_system_logo')) {
    function get_system_logo($mode = null)
    {
        $mode     = $mode ?? (get_settings('color_mode') ?? 'dark');
        $logo_key = $mode === 'light' ? 'light_logo' : 'dark_logo';

        return get_settings($logo_key);
    }
}

if (! function_exists('config_mail')) {
    function config_mail(): void
    {
        config([
            'mail.default'                 => get_settings('smtp_protocol'),
            'mail.mailers.smtp.transport'  => get_settings('smtp_protocol'),
            'mail.mailers.smtp.host'       => get_settings('smtp_host'),
            'mail.mailers.smtp.port'       => get_settings('smtp_port'),
            'mail.mailers.smtp.encryption' => get_settings('smtp_encryption'),
            'mail.mailers.smtp.username'   => get_settings('smtp_user'),
            'mail.mailers.smtp.password'   => get_settings('smtp_pass'),
            'mail.from.address'            => get_settings('smtp_email'),
            'mail.from.name'               => config('app.name'),
        ]);
    }
}

if (! function_exists('check_customer_requirement')) {
    function check_customer_requirement()
    {
        $payment_details = session('payment_details');
        return $payment_details
        ? (isset($payment_details['custom_fields']['customer_requirement']) ? $payment_details['custom_fields']['customer_requirement'] : true)
        : true;
    }
}

if (! function_exists('get_blog_tags')) {
    function get_blog_tags($data): array
    {
        $decoded = is_string($data) ? json_decode($data, true) : $data;
        if (is_string($decoded)) {
            $decoded = json_decode($decoded, true);
        }

        return is_array($decoded) ? array_column($decoded, 'value') : [];
    }
}
