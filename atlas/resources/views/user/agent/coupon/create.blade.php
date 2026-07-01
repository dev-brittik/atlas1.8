@extends('layouts.frontend')
@push('title', get_phrase('Add Coupon'))
@push('meta')@endpush
@section('frontend_layout')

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
                        <h1 class="ca-title-18px">{{ get_phrase('Create Flash Deal / Coupon') }}</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb cap-breadcrumb">
                                <li class="breadcrumb-item cap-breadcrumb-item"><a href="{{ route('home') }}">{{ get_phrase('Home') }}</a></li>
                                <li class="breadcrumb-item cap-breadcrumb-item"><a href="{{ route('agent.coupon.index') }}">{{ get_phrase('Coupons') }}</a></li>
                                <li class="breadcrumb-item cap-breadcrumb-item active" aria-current="page">{{ get_phrase('Create') }}</li>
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

                @if ($errors->any())
                    <div class="alert alert-danger mb-20px">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li class="ca-subtitle-14px">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="ca-content-card p-4">
                    <form action="{{ route('agent.coupon.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <!-- Listing -->
                            <div class="col-12 mb-3">
                                <label class="form-label cap-form-label">{{ get_phrase('Select Listing') }} <span class="text-danger">*</span></label>
                                <select name="listing_key" class="form-control cap-form-control" required>
                                    <option value="">{{ get_phrase('-- Select a listing --') }}</option>
                                    @forelse ($listings as $key => $label)
                                        <option value="{{ $key }}" {{ old('listing_key') == $key ? 'selected' : '' }}>{{ $label }}</option>
                                    @empty
                                        <option disabled>{{ get_phrase('No listings found. Please create a listing first.') }}</option>
                                    @endforelse
                                </select>
                            </div>

                            <!-- Title -->
                            <div class="col-sm-6 mb-3">
                                <label class="form-label cap-form-label">{{ get_phrase('Deal Title') }} <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control cap-form-control" value="{{ old('title') }}" placeholder="{{ get_phrase('e.g. Friday Mega Sale') }}" required>
                            </div>

                            <!-- Code -->
                            <div class="col-sm-6 mb-3">
                                <label class="form-label cap-form-label">{{ get_phrase('Coupon Code') }} <span style="color:#aaa;">({{ get_phrase('optional') }})</span></label>
                                <input type="text" name="code" class="form-control cap-form-control" value="{{ old('code') }}" placeholder="{{ get_phrase('e.g. SAVE20') }}" style="text-transform:uppercase;">
                                <small class="text-muted">{{ get_phrase('Leave blank for a deal without a code. Code will be saved in UPPERCASE.') }}</small>
                            </div>

                            <!-- Discount Type -->
                            <div class="col-sm-6 mb-3">
                                <label class="form-label cap-form-label">{{ get_phrase('Discount Type') }} <span class="text-danger">*</span></label>
                                <select name="discount_type" class="form-control cap-form-control" required>
                                    <option value="percentage" {{ old('discount_type') == 'percentage' ? 'selected' : '' }}>{{ get_phrase('Percentage (%)') }}</option>
                                    <option value="fixed" {{ old('discount_type') == 'fixed' ? 'selected' : '' }}>{{ get_phrase('Fixed Amount') }}</option>
                                </select>
                            </div>

                            <!-- Discount Value -->
                            <div class="col-sm-6 mb-3">
                                <label class="form-label cap-form-label">{{ get_phrase('Discount Value') }} <span class="text-danger">*</span></label>
                                <input type="number" name="discount_value" class="form-control cap-form-control" value="{{ old('discount_value', 0) }}" min="0" step="0.01" required>
                            </div>

                            <!-- Start Date -->
                            <div class="col-sm-6 mb-3">
                                <label class="form-label cap-form-label">{{ get_phrase('Start Date') }} <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="start_date" class="form-control cap-form-control" value="{{ old('start_date') }}" required>
                            </div>

                            <!-- Expiry Date -->
                            <div class="col-sm-6 mb-3">
                                <label class="form-label cap-form-label">{{ get_phrase('Expiry Date') }} <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="expiry_date" class="form-control cap-form-control" value="{{ old('expiry_date') }}" required>
                                <small class="text-muted">{{ get_phrase('Must be a future date.') }}</small>
                            </div>

                            <!-- Description -->
                            <div class="col-12 mb-3">
                                <label class="form-label cap-form-label">{{ get_phrase('Description') }}</label>
                                <textarea name="description" class="form-control cap-form-control" rows="3" placeholder="{{ get_phrase('Optional details about this deal...') }}">{{ old('description') }}</textarea>
                            </div>

                            <!-- Criteria -->
                            <div class="col-sm-6 mb-3">
                                <label class="form-label cap-form-label">{{ get_phrase('Visible To') }} <span class="text-danger">*</span></label>
                                <select name="criteria" id="criteria" class="form-control cap-form-control" required>
                                    <option value="all" {{ old('criteria', 'all') == 'all' ? 'selected' : '' }}>{{ get_phrase('All Users') }}</option>
                                    <option value="new_user" {{ old('criteria') == 'new_user' ? 'selected' : '' }}>{{ get_phrase('New Users Only (no prior bookings)') }}</option>
                                    <option value="specific_users" {{ old('criteria') == 'specific_users' ? 'selected' : '' }}>{{ get_phrase('Specific Users') }}</option>
                                </select>
                            </div>

                            <!-- Allowed Users -->
                            <div class="col-sm-6 mb-3" id="allowed-users-wrap" style="{{ old('criteria') == 'specific_users' ? '' : 'display:none;' }}">
                                <label class="form-label cap-form-label">{{ get_phrase('Select Users') }}</label>
                                <select name="allowed_users[]" id="allowed_users" class="form-control cap-form-control" multiple style="height:120px;">
                                    @foreach(\App\Models\User::orderBy('name')->get() as $u)
                                        <option value="{{ $u->id }}" {{ in_array($u->id, old('allowed_users', [])) ? 'selected' : '' }}>
                                            {{ $u->name }} ({{ $u->email }})
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">{{ get_phrase('Hold Ctrl/Cmd to select multiple users.') }}</small>
                            </div>

                            <!-- Status -->
                            <div class="col-12 mb-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="status" id="status" value="1" {{ old('status', '1') ? 'checked' : '' }}>
                                    <label class="form-check-label cap-form-label" for="status">{{ get_phrase('Active') }}</label>
                                </div>
                            </div>

                            <div class="col-12 d-flex gap-3">
                                <button type="submit" class="btn cap2-btn-primary cap-btn-sm">{{ get_phrase('Create Coupon') }}</button>
                                <a href="{{ route('agent.coupon.index') }}" class="btn cap-btn-sm" style="background:#f5f5f5;color:#242D47;">{{ get_phrase('Cancel') }}</a>
                            </div>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
</section>

<script>
"use strict";
document.getElementById('criteria').addEventListener('change', function() {
    document.getElementById('allowed-users-wrap').style.display = this.value === 'specific_users' ? '' : 'none';
});
</script>

@endsection
