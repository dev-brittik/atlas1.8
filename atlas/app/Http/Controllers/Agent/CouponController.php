<?php

namespace App\Http\Controllers\Agent;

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

    private function ownerListings(): array
    {
        $userId  = user('id');
        $options = [];

        foreach (self::MODEL_MAP as $type => $modelClass) {
            foreach ($modelClass::where('user_id', $userId)->get() as $listing) {
                $key           = $modelClass . '|' . $listing->id;
                $options[$key] = ucwords(str_replace('-', ' ', $type)) . ' — ' . $listing->title;
            }
        }

        foreach (CustomListings::where('user_id', $userId)->get() as $listing) {
            $key           = CustomListings::class . '|' . $listing->id;
            $options[$key] = ucwords(str_replace('-', ' ', $listing->type ?? 'Custom')) . ' — ' . $listing->title;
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
        $page_data['active']  = 'coupon';
        $page_data['coupons'] = Coupon::where('user_id', user('id'))
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('user.agent.coupon.index', $page_data);
    }

    public function create()
    {
        $page_data['active']   = 'coupon';
        $page_data['listings'] = $this->ownerListings();

        return view('user.agent.coupon.create', $page_data);
    }

    public function store(Request $request)
    {
        $request->validate($this->validationRules());

        [$modelClass, $listingId] = $this->resolveListingKey($request->listing_key);

        // Security: verify the listing belongs to the authenticated owner
        $listing = $modelClass::where('id', $listingId)
            ->where('user_id', user('id'))
            ->first();

        if (!$listing) {
            Session::flash('error', get_phrase('Unauthorized action.'));
            return redirect()->back();
        }

        Coupon::create($this->buildCouponPayload($request, [
            'listing_id'     => $listingId,
            'listing_type'   => $modelClass,
            'user_id'        => user('id'),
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
        return redirect()->route('agent.coupon.index');
    }

    public function edit($id)
    {
        // Ownership enforced: owner can only edit their own coupons
        $coupon = Coupon::where('id', $id)->where('user_id', user('id'))->firstOrFail();

        $page_data['active']   = 'coupon';
        $page_data['coupon']   = $coupon;
        $page_data['listings'] = $this->ownerListings();

        return view('user.agent.coupon.edit', $page_data);
    }

    public function update(Request $request, $id)
    {
        // Ownership enforced
        $coupon = Coupon::where('id', $id)->where('user_id', user('id'))->firstOrFail();

        $request->validate($this->validationRules($coupon->id));

        [$modelClass, $listingId] = $this->resolveListingKey($request->listing_key);

        // Security: verify the new listing also belongs to the authenticated owner
        $listing = $modelClass::where('id', $listingId)
            ->where('user_id', user('id'))
            ->first();

        if (!$listing) {
            Session::flash('error', get_phrase('Unauthorized action.'));
            return redirect()->back();
        }

        $coupon->update($this->buildCouponPayload($request, [
            'listing_id'     => $listingId,
            'listing_type'   => $modelClass,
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
        return redirect()->route('agent.coupon.index');
    }

    public function destroy($id)
    {
        // Ownership enforced
        $coupon = Coupon::where('id', $id)->where('user_id', user('id'))->firstOrFail();
        $coupon->delete();

        Session::flash('success', get_phrase('Coupon deleted successfully!'));
        return redirect()->back();
    }
}
