<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BeautyListing;
use App\Models\CarListing;
use App\Models\Coupon;
use App\Models\CustomListings;
use App\Models\HotelListing;
use App\Models\RealEstateListing;
use App\Models\RestaurantListing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CouponController extends Controller
{
    private const MODEL_MAP = [
        'beauty'      => BeautyListing::class,
        'car'         => CarListing::class,
        'hotel'       => HotelListing::class,
        'real-estate' => RealEstateListing::class,
        'restaurant'  => RestaurantListing::class,
    ];

    private function allListings(): array
    {
        $options = [];

        foreach (self::MODEL_MAP as $type => $modelClass) {
            foreach ($modelClass::all() as $listing) {
                $key           = $modelClass . '|' . $listing->id;
                $label         = ucwords(str_replace('-', ' ', $type)) . ' — ' . $listing->title;
                $options[$type][$key] = $label;
            }
        }

        foreach (CustomListings::all() as $listing) {
            $key = CustomListings::class . '|' . $listing->id;
            $typeLabel = ucwords(str_replace('-', ' ', $listing->type ?? 'custom'));
            $options['custom'][$key] = $typeLabel . ' — ' . $listing->title;
        }

        return $options;
    }

    private function resolveListingKey(string $key): array
    {
        [$modelClass, $listingId] = explode('|', $key, 2);

        $allowed = array_values(self::MODEL_MAP);
        $allowed[] = CustomListings::class;

        if (!in_array($modelClass, $allowed)) {
            abort(403);
        }

        return [$modelClass, (int) $listingId];
    }

    private function validationRules(?int $excludeId = null): array
    {
        return [
            'listing_key'    => 'required|string',
            'code'           => [
                'nullable', 'string', 'max:50',
                function ($attribute, $value, $fail) use ($excludeId) {
                    if (!$value) {
                        return;
                    }
                    $q = Coupon::where('code', strtoupper($value))->where('status', true);
                    if ($excludeId) {
                        $q->where('id', '!=', $excludeId);
                    }
                    if ($q->exists()) {
                        $fail(get_phrase('This coupon code is already in use by an active coupon.'));
                    }
                },
            ],
            'title'          => 'required|string|max:255',
            'description'    => 'nullable|string',
            'discount_type'  => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0',
            'start_date'     => 'required|date',
            'expiry_date'    => 'required|date|after:now',
            'criteria'       => 'required|in:all,new_user,specific_users',
            'allowed_users'  => 'nullable|array',
        ];
    }

    private function buildCouponPayload(Request $request, array $base): array
    {
        $criteria     = $request->criteria ?? 'all';
        $allowedUsers = ($criteria === 'specific_users' && $request->allowed_users)
            ? json_encode(array_map('intval', $request->allowed_users))
            : null;

        return array_merge($base, [
            'criteria'      => $criteria,
            'allowed_users' => $allowedUsers,
        ]);
    }

    public function index()
    {
        $coupons = Coupon::with('user')->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.coupon.index', compact('coupons'));
    }

    public function create()
    {
        $listings = $this->allListings();
        return view('admin.coupon.create', compact('listings'));
    }

    public function store(Request $request)
    {
        $request->validate($this->validationRules());

        [$modelClass, $listingId] = $this->resolveListingKey($request->listing_key);

        $listing = $modelClass::findOrFail($listingId);

        Coupon::create($this->buildCouponPayload($request, [
            'listing_id'     => $listingId,
            'listing_type'   => $modelClass,
            'user_id'        => $listing->user_id ?? 0,
            'code'           => $request->code ? strtoupper($request->code) : null,
            'title'          => $request->title,
            'description'    => $request->description,
            'discount_type'  => $request->discount_type,
            'discount_value' => $request->discount_value,
            'start_date'     => $request->start_date,
            'expiry_date'    => $request->expiry_date,
            'status'         => $request->boolean('status', true),
        ]));

        Session::flash('success', get_phrase('Coupon created successfully!'));
        return redirect()->route('admin.coupon.index');
    }

    public function edit($id)
    {
        $coupon   = Coupon::findOrFail($id);
        $listings = $this->allListings();
        return view('admin.coupon.edit', compact('coupon', 'listings'));
    }

    public function update(Request $request, $id)
    {
        $coupon = Coupon::findOrFail($id);

        $request->validate($this->validationRules($coupon->id));

        [$modelClass, $listingId] = $this->resolveListingKey($request->listing_key);

        $listing = $modelClass::findOrFail($listingId);

        $coupon->update($this->buildCouponPayload($request, [
            'listing_id'     => $listingId,
            'listing_type'   => $modelClass,
            'user_id'        => $listing->user_id ?? $coupon->user_id,
            'code'           => $request->code ? strtoupper($request->code) : null,
            'title'          => $request->title,
            'description'    => $request->description,
            'discount_type'  => $request->discount_type,
            'discount_value' => $request->discount_value,
            'start_date'     => $request->start_date,
            'expiry_date'    => $request->expiry_date,
            'status'         => $request->boolean('status', true),
        ]));

        Session::flash('success', get_phrase('Coupon updated successfully!'));
        return redirect()->route('admin.coupon.index');
    }

    public function destroy($id)
    {
        Coupon::findOrFail($id)->delete();

        Session::flash('success', get_phrase('Coupon deleted successfully!'));
        return redirect()->back();
    }

    public function status($id)
    {
        $coupon         = Coupon::findOrFail($id);
        $coupon->status = !$coupon->status;
        $coupon->save();

        Session::flash('success', get_phrase('Coupon status updated successfully!'));
        return redirect()->back();
    }
}
