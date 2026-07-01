@extends('layouts.admin')
@section('title', get_phrase('Flash Deals & Coupons'))
@section('admin_layout')

<div class="ol-card radius-8px">
    <div class="ol-card-body my-2 py-18px px-20px">
        <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap flex-md-nowrap">
            <h4 class="title fs-16px">
                <i class="fi-rr-ticket me-2"></i>
                {{ get_phrase('Flash Deals & Coupons') }}
            </h4>
            <a href="{{ route('admin.coupon.create') }}" class="btn ol-btn-outline-secondary d-flex align-items-center cg-10px">
                <span class="fi-rr-plus"></span>
                <span>{{ get_phrase('Add New Coupon') }}</span>
            </a>
        </div>
    </div>
</div>

<div class="ol-card mt-3">
    <div class="ol-card-body p-3">
        @if($coupons->count())
        <table id="datatable" class="table nowrap w-100">
            <thead>
                <tr>
                    <th>{{ get_phrase('ID') }}</th>
                    <th>{{ get_phrase('Title / Code') }}</th>
                    <th>{{ get_phrase('Listing') }}</th>
                    <th>{{ get_phrase('Owner') }}</th>
                    <th>{{ get_phrase('Discount') }}</th>
                    <th>{{ get_phrase('Expiry') }}</th>
                    <th>{{ get_phrase('Status') }}</th>
                    <th>{{ get_phrase('Action') }}</th>
                </tr>
            </thead>
            <tbody>
                @php $num = 1 @endphp
                @foreach ($coupons as $coupon)
                    @php
                        $listing   = $coupon->listing;
                        $typeLabel = str_replace('Listing', '', class_basename($coupon->listing_type));
                        $now       = now();
                        $isLive    = $coupon->status
                                  && $now->gte($coupon->start_date)
                                  && $now->lte($coupon->expiry_date);
                    @endphp
                    <tr>
                        <td>{{ $num++ }}</td>
                        <td>
                            <strong>{{ $coupon->title }}</strong><br>
                            @if($coupon->code)
                                <span class="badge bg-secondary" style="letter-spacing:1px;font-size:11px;">{{ $coupon->code }}</span>
                            @else
                                <span class="text-muted fs-12px">{{ get_phrase('No code') }}</span>
                            @endif
                        </td>
                        <td>
                            {{ $listing->title ?? 'N/A' }}<br>
                            <small class="text-muted">{{ $typeLabel }}</small>
                        </td>
                        <td>{{ $coupon->user->name ?? 'N/A' }}</td>
                        <td>
                            @if($coupon->discount_type === 'percentage')
                                {{ $coupon->discount_value }}%
                            @else
                                {{ currency($coupon->discount_value) }}
                            @endif
                        </td>
                        <td>
                            {{ $coupon->expiry_date->format('d M Y') }}<br>
                            @if($now->gt($coupon->expiry_date))
                                <small class="text-danger">{{ get_phrase('Expired') }}</small>
                            @else
                                <small class="text-success">{{ $coupon->expiry_date->diffForHumans() }}</small>
                            @endif
                        </td>
                        <td>
                            @if($isLive)
                                <span class="badge bg-success">{{ get_phrase('Live') }}</span>
                            @elseif(!$coupon->status)
                                <span class="badge bg-secondary">{{ get_phrase('Inactive') }}</span>
                            @elseif($now->lt($coupon->start_date))
                                <span class="badge bg-warning text-dark">{{ get_phrase('Scheduled') }}</span>
                            @else
                                <span class="badge bg-danger">{{ get_phrase('Expired') }}</span>
                            @endif
                        </td>
                        <td>
                            <div class="dropdown ol-icon-dropdown">
                                <button class="px-2" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="fi-rr-menu-dots-vertical"></span>
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item fs-14px" href="{{ route('admin.coupon.status', $coupon->id) }}">
                                        {{ $coupon->status ? get_phrase('Deactivate') : get_phrase('Activate') }}
                                    </a></li>
                                    <li><a class="dropdown-item fs-14px" href="{{ route('admin.coupon.edit', $coupon->id) }}">{{ get_phrase('Edit') }}</a></li>
                                    <li><a class="dropdown-item fs-14px" onclick="delete_modal('{{ route('admin.coupon.delete', $coupon->id) }}')" href="javascript:void(0);">{{ get_phrase('Delete') }}</a></li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-3">
            {{ $coupons->links() }}
        </div>
        @else
            @include('layouts.no_data_found')
        @endif
    </div>
</div>

@endsection
