{{-- Coupon code input for booking forms. Requires $listing and $listing_type in scope. --}}
<div class="coupon-section mb-14" id="coupon-section-{{ $listing->id }}">
    <label class="form-label smform-label2 mb-8">{{ get_phrase('Coupon Code') }}</label>
    <div class="d-flex gap-2">
        <input type="text"
               id="coupon-input-{{ $listing->id }}"
               class="form-control mform-control"
               placeholder="{{ get_phrase('Enter coupon code') }}"
               style="text-transform:uppercase;"
               autocomplete="off">
        <button type="button"
                class="btn theme-btn1 px-3"
                onclick="applyCoupon('{{ $listing->id }}', '{{ $listing_type ?? $type }}')">
            {{ get_phrase('Apply') }}
        </button>
    </div>
    <div id="coupon-msg-{{ $listing->id }}" class="mt-1" style="font-size:13px;"></div>
    <input type="hidden" name="coupon_code" id="coupon-code-hidden-{{ $listing->id }}" value="">
    <input type="hidden" name="coupon_id" id="coupon-id-hidden-{{ $listing->id }}" value="">
</div>

<script>
"use strict";
function applyCoupon(listingId, listingType) {
    var code = document.getElementById('coupon-input-' + listingId).value.trim();
    var msgEl = document.getElementById('coupon-msg-' + listingId);

    if (!code) {
        msgEl.innerHTML = '<span style="color:#e74c3c;">{{ get_phrase("Please enter a coupon code.") }}</span>';
        return;
    }

    fetch('{{ route("verifyCoupon") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            code: code,
            listing_id: listingId,
            listing_type: listingType
        })
    })
    .then(function(res) { return res.json(); })
    .then(function(data) {
        if (data.status === 'success') {
            document.getElementById('coupon-code-hidden-' + listingId).value = code.toUpperCase();
            document.getElementById('coupon-id-hidden-' + listingId).value = data.coupon_id;
            var discountText = data.discount_type === 'percentage'
                ? data.discount_value + '%'
                : '{{ currency("__v__") }}'.replace('__v__', data.discount_value);
            msgEl.innerHTML = '<span style="color:#27ae60;">&#10003; ' + data.message + ' (-' + discountText + ')</span>';
        } else {
            document.getElementById('coupon-code-hidden-' + listingId).value = '';
            document.getElementById('coupon-id-hidden-' + listingId).value = '';
            msgEl.innerHTML = '<span style="color:#e74c3c;">&#10007; ' + data.message + '</span>';
        }
    })
    .catch(function() {
        msgEl.innerHTML = '<span style="color:#e74c3c;">{{ get_phrase("An error occurred. Please try again.") }}</span>';
    });
}
</script>
