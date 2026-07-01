@extends('layouts.frontend')
@push('title', get_phrase('My Coupons'))
@push('meta')@endpush
@section('frontend_layout')

<!-- Start Main Area -->
<section class="ca-wraper-main mb-90px mt-4">
    <div class="container">
        <div class="row gx-20px">
            <div class="col-lg-4 col-xl-3">
                @include('user.navigation')
            </div>
            <div class="col-lg-8 col-xl-9">

                <!-- Header -->
                <div class="d-flex align-items-start justify-content-between gap-2 mb-20px">
                    <div class="d-flex justify-content-between align-items-start gap-12px flex-column flex-lg-row w-100">
                        <h1 class="ca-title-18px">{{ get_phrase('Flash Deals & Coupons') }}</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb cap-breadcrumb">
                                <li class="breadcrumb-item cap-breadcrumb-item"><a href="{{ route('home') }}">{{ get_phrase('Home') }}</a></li>
                                <li class="breadcrumb-item cap-breadcrumb-item active" aria-current="page">{{ get_phrase('Coupons') }}</li>
                            </ol>
                        </nav>
                    </div>
                    <button class="btn ca-menu-btn-primary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#user-sidebar-offcanvas" aria-controls="user-sidebar-offcanvas">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M21 5.25H3C2.59 5.25 2.25 4.91 2.25 4.5C2.25 4.09 2.59 3.75 3 3.75H21C21.41 3.75 21.75 4.09 21.75 4.5C21.75 4.91 21.41 5.25 21 5.25Z" fill="#242D47"/>
                            <path d="M21 10.25H3C2.59 10.25 2.25 9.91 2.25 9.5C2.25 9.09 2.59 8.75 3 8.75H21C21.41 8.75 21.75 9.09 21.75 9.5C21.75 9.91 21.41 10.25 21 10.25Z" fill="#242D47"/>
                            <path d="M21 15.25H3C2.59 15.25 2.25 14.91 2.25 14.5C2.25 14.09 2.59 13.75 3 13.75H21C21.41 13.75 21.75 14.09 21.75 14.5C21.75 14.91 21.41 15.25 21 15.25Z" fill="#242D47"/>
                            <path d="M21 20.25H3C2.59 20.25 2.25 19.91 2.25 19.5C2.25 19.09 2.59 18.75 3 18.75H21C21.41 18.75 21.75 19.09 21.75 19.5C21.75 19.91 21.41 20.25 21 20.25Z" fill="#242D47"/>
                        </svg>
                    </button>
                </div>

                <div class="ca-content-card">
                    <div class="mb-20px d-flex align-items-center justify-content-end">
                        <a href="{{ route('agent.coupon.create') }}" class="btn cap2-btn-primary d-flex gap-6px align-items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="14" height="14"><path d="M23,11H13V1a1,1,0,0,0-2,0V11H1a1,1,0,0,0,0,2H11V23a1,1,0,0,0,2,0V13H23a1,1,0,0,0,0-2Z" fill="currentColor"/></svg>
                            <span>{{ get_phrase('Add Coupon') }}</span>
                        </a>
                    </div>

                    <div class="table-responsive pb-1">
                        <table class="table ca-table ca-table-width">
                            <thead class="ca-thead">
                                <tr class="ca-tr">
                                    <th scope="col" class="ca-title-14px ca-text-dark">#</th>
                                    <th scope="col" class="ca-title-14px ca-text-dark">{{ get_phrase('Title / Code') }}</th>
                                    <th scope="col" class="ca-title-14px ca-text-dark">{{ get_phrase('Listing') }}</th>
                                    <th scope="col" class="ca-title-14px ca-text-dark">{{ get_phrase('Discount') }}</th>
                                    <th scope="col" class="ca-title-14px ca-text-dark">{{ get_phrase('Validity') }}</th>
                                    <th scope="col" class="ca-title-14px ca-text-dark">{{ get_phrase('Status') }}</th>
                                    <th scope="col" class="ca-title-14px ca-text-dark text-center">{{ get_phrase('Action') }}</th>
                                </tr>
                            </thead>
                            <tbody class="ca-tbody">
                                @forelse ($coupons as $i => $coupon)
                                    @php
                                        $listing       = $coupon->listing;
                                        $typeLabel     = str_replace('Listing', '', class_basename($coupon->listing_type));
                                        $now           = now();
                                        $isLive        = $coupon->status
                                                      && $now->gte($coupon->start_date)
                                                      && $now->lte($coupon->expiry_date);
                                    @endphp
                                    <tr class="ca-tr">
                                        <td><p class="ca-subtitle-14px ca-text-dark">{{ $coupons->firstItem() + $i }}</p></td>
                                        <td class="min-w-140px">
                                            <p class="ca-subtitle-14px ca-text-dark fw-semibold">{{ $coupon->title }}</p>
                                            @if($coupon->code)
                                                <span class="badge bg-secondary mt-1" style="letter-spacing:1px;font-size:11px;">{{ $coupon->code }}</span>
                                            @else
                                                <span class="ca-subtitle-14px" style="color:#aaa;">{{ get_phrase('No code') }}</span>
                                            @endif
                                        </td>
                                        <td class="min-w-140px">
                                            <p class="ca-subtitle-14px ca-text-dark">{{ $listing->title ?? get_phrase('N/A') }}</p>
                                            <span class="badge-dark mt-1">{{ $typeLabel }}</span>
                                        </td>
                                        <td>
                                            <p class="ca-subtitle-14px ca-text-dark">
                                                @if($coupon->discount_type === 'percentage')
                                                    {{ $coupon->discount_value }}%
                                                @else
                                                    {{ currency($coupon->discount_value) }}
                                                @endif
                                            </p>
                                            <span class="ca-subtitle-14px" style="color:#aaa;font-size:12px;">{{ ucfirst($coupon->discount_type) }}</span>
                                        </td>
                                        <td class="min-w-140px">
                                            <p class="ca-subtitle-14px ca-text-dark">{{ $coupon->start_date->format('d M Y') }}</p>
                                            <p class="ca-subtitle-14px" style="color:#aaa;font-size:12px;">{{ get_phrase('to') }} {{ $coupon->expiry_date->format('d M Y') }}</p>
                                        </td>
                                        <td>
                                            @if($isLive)
                                                <p class="badge-success-light">{{ get_phrase('Live') }}</p>
                                            @elseif(!$coupon->status)
                                                <p class="badge-danger-light">{{ get_phrase('Inactive') }}</p>
                                            @elseif($now->lt($coupon->start_date))
                                                <p class="badge-warning-light">{{ get_phrase('Scheduled') }}</p>
                                            @else
                                                <p class="badge-danger-light">{{ get_phrase('Expired') }}</p>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="dropdown">
                                                <button class="btn at-dropdown-icon-btn dropdown-toggle w-100" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <img src="{{ asset('assets/frontend/images/icons/menu-dots-vertical-14.svg') }}" alt="icon">
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end ca-dropdown-menu">
                                                    <li><a class="dropdown-item" href="{{ route('agent.coupon.edit', $coupon->id) }}">{{ get_phrase('Edit') }}</a></li>
                                                    <li><a class="dropdown-item" onclick="delete_modal('{{ route('agent.coupon.delete', $coupon->id) }}')" href="javascript:void(0)">{{ get_phrase('Delete') }}</a></li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <p class="ca-subtitle-14px">{{ get_phrase('No coupons found. Create your first flash deal!') }}</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <div class="mt-20px d-flex align-items-center gap-3 justify-content-between flex-wrap ePagination">
                            <p class="in-subtitle-12px">{{ get_phrase('Showing') . ' ' . $coupons->firstItem() . ' ' . get_phrase('to') . ' ' . $coupons->lastItem() . ' ' . get_phrase('of') . ' ' . $coupons->total() . ' ' . get_phrase('results') }}</p>
                            <div class="d-flex align-items-center gap-1 flex-wrap">
                                {{ $coupons->links() }}
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

@include('layouts.modal')
@endsection
