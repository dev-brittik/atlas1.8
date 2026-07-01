@extends('layouts.admin')
@section('title', get_phrase('Add New Coupon'))
@section('admin_layout')

<div class="ol-card radius-8px">
    <div class="ol-card-body my-2 py-18px px-20px">
        <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap flex-md-nowrap">
            <h4 class="title fs-16px">
                <i class="fi-rr-ticket me-2"></i>
                {{ get_phrase('Add New Coupon') }}
            </h4>
            <a href="{{ route('admin.coupon.index') }}" class="btn ol-btn-outline-secondary d-flex align-items-center cg-10px">
                <span class="fi-rr-arrow-left me-1"></span>
                <span>{{ get_phrase('Back to List') }}</span>
            </a>
        </div>
    </div>
</div>

<div class="ol-card mt-3">
    <div class="ol-card-body p-4">

        @if ($errors->any())
            <div class="alert alert-danger mb-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li class="fs-14px">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.coupon.store') }}" method="POST">
            @csrf
            <div class="row">

                <!-- Listing -->
                <div class="col-12 mb-3">
                    <label class="form-label ol-form-label">{{ get_phrase('Select Listing') }} <span class="text-danger">*</span></label>
                    <select name="listing_key" class="form-control ol-form-control" required>
                        <option value="">{{ get_phrase('-- Select a listing --') }}</option>
                        @foreach ($listings as $group => $groupOptions)
                            <optgroup label="{{ ucwords(str_replace('-', ' ', $group)) }}">
                                @foreach ($groupOptions as $key => $label)
                                    <option value="{{ $key }}" {{ old('listing_key') == $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>

                <!-- Title -->
                <div class="col-sm-6 mb-3">
                    <label class="form-label ol-form-label">{{ get_phrase('Deal Title') }} <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control ol-form-control" value="{{ old('title') }}" placeholder="{{ get_phrase('e.g. Friday Mega Sale') }}" required>
                </div>

                <!-- Code -->
                <div class="col-sm-6 mb-3">
                    <label class="form-label ol-form-label">{{ get_phrase('Coupon Code') }} <span class="text-muted">({{ get_phrase('optional') }})</span></label>
                    <input type="text" name="code" class="form-control ol-form-control" value="{{ old('code') }}" placeholder="{{ get_phrase('e.g. SAVE20') }}" style="text-transform:uppercase;">
                    <small class="text-muted fs-12px">{{ get_phrase('Leave blank for a deal without a code. Saved in UPPERCASE.') }}</small>
                </div>

                <!-- Discount Type -->
                <div class="col-sm-6 mb-3">
                    <label class="form-label ol-form-label">{{ get_phrase('Discount Type') }} <span class="text-danger">*</span></label>
                    <select name="discount_type" class="form-control ol-form-control" required>
                        <option value="percentage" {{ old('discount_type') == 'percentage' ? 'selected' : '' }}>{{ get_phrase('Percentage (%)') }}</option>
                        <option value="fixed" {{ old('discount_type') == 'fixed' ? 'selected' : '' }}>{{ get_phrase('Fixed Amount') }}</option>
                    </select>
                </div>

                <!-- Discount Value -->
                <div class="col-sm-6 mb-3">
                    <label class="form-label ol-form-label">{{ get_phrase('Discount Value') }} <span class="text-danger">*</span></label>
                    <input type="number" name="discount_value" class="form-control ol-form-control" value="{{ old('discount_value', 0) }}" min="0" step="0.01" required>
                </div>

                <!-- Start Date -->
                <div class="col-sm-6 mb-3">
                    <label class="form-label ol-form-label">{{ get_phrase('Start Date') }} <span class="text-danger">*</span></label>
                    <input type="datetime-local" name="start_date" class="form-control ol-form-control" value="{{ old('start_date') }}" required>
                </div>

                <!-- Expiry Date -->
                <div class="col-sm-6 mb-3">
                    <label class="form-label ol-form-label">{{ get_phrase('Expiry Date') }} <span class="text-danger">*</span></label>
                    <input type="datetime-local" name="expiry_date" class="form-control ol-form-control" value="{{ old('expiry_date') }}" required>
                    <small class="text-muted fs-12px">{{ get_phrase('Must be a future date.') }}</small>
                </div>

                <!-- Description -->
                <div class="col-12 mb-3">
                    <label class="form-label ol-form-label">{{ get_phrase('Description') }}</label>
                    <textarea name="description" class="form-control ol-form-control" rows="3" placeholder="{{ get_phrase('Optional details about this deal...') }}">{{ old('description') }}</textarea>
                </div>

                <!-- Criteria -->
                <div class="col-sm-6 mb-3">
                    <label class="form-label ol-form-label">{{ get_phrase('Visible To') }} <span class="text-danger">*</span></label>
                    <select name="criteria" id="criteria" class="form-control ol-form-control" required>
                        <option value="all" {{ old('criteria', 'all') == 'all' ? 'selected' : '' }}>{{ get_phrase('All Users') }}</option>
                        <option value="new_user" {{ old('criteria') == 'new_user' ? 'selected' : '' }}>{{ get_phrase('New Users Only (no prior bookings)') }}</option>
                        <option value="specific_users" {{ old('criteria') == 'specific_users' ? 'selected' : '' }}>{{ get_phrase('Specific Users') }}</option>
                    </select>
                </div>

                <!-- Allowed Users (only for specific_users) -->
                <div class="col-sm-6 mb-3" id="allowed-users-wrap" style="{{ old('criteria') == 'specific_users' ? '' : 'display:none;' }}">
                    <label class="form-label ol-form-label">{{ get_phrase('Select Users') }}</label>
                    <select name="allowed_users[]" id="allowed_users" class="form-control ol-form-control" multiple style="height:120px;">
                        @foreach(\App\Models\User::orderBy('name')->get() as $u)
                            <option value="{{ $u->id }}" {{ in_array($u->id, old('allowed_users', [])) ? 'selected' : '' }}>
                                {{ $u->name }} ({{ $u->email }})
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted fs-12px">{{ get_phrase('Hold Ctrl/Cmd to select multiple users.') }}</small>
                </div>

                <!-- Status -->
                <div class="col-12 mb-4">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="status" id="status" value="1" {{ old('status', '1') ? 'checked' : '' }}>
                        <label class="form-check-label ol-form-label" for="status">{{ get_phrase('Active') }}</label>
                    </div>
                </div>

                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn ol-btn-primary">{{ get_phrase('Create Coupon') }}</button>
                    <a href="{{ route('admin.coupon.index') }}" class="btn ol-btn-outline-secondary">{{ get_phrase('Cancel') }}</a>
                </div>

            </div>
        </form>
    </div>
</div>

<script>
"use strict";
document.getElementById('criteria').addEventListener('change', function() {
    document.getElementById('allowed-users-wrap').style.display = this.value === 'specific_users' ? '' : 'none';
});
</script>

@endsection
