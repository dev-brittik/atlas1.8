@php
    $activeDeals = $listing->relationLoaded('coupons') ? $listing->coupons : collect();
@endphp
@if($activeDeals->count() > 0)

<style>
.at-flash-deals-section { margin-bottom: 36px; }
.at-deal-card {
    border: 1.5px dashed #d1d5db;
    border-radius: 12px;
    background: #fff;
    overflow: hidden;
    position: relative;
    transition: box-shadow .2s;
}
.at-deal-card:hover { box-shadow: 0 4px 20px rgba(0,0,0,.08); }
.at-deal-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; bottom: 0;
    width: 6px;
    background: var(--themeColor, #6C1CFF);
    border-radius: 12px 0 0 12px;
}
.at-deal-card.at-deal-flash::before { background: #f97316; }
.at-deal-inner { padding: 18px 18px 14px 24px; }
.at-deal-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 10px; margin-bottom: 8px; }
.at-deal-discount {
    font-size: 22px;
    font-weight: 700;
    color: var(--themeColor, #6C1CFF);
    line-height: 1.2;
}
.at-deal-card.at-deal-flash .at-deal-discount { color: #f97316; }
.at-deal-type-badge {
    font-size: 11px;
    font-weight: 600;
    letter-spacing: .4px;
    padding: 3px 10px;
    border-radius: 20px;
    white-space: nowrap;
    flex-shrink: 0;
    margin-top: 3px;
}
.at-type-coupon { background: rgba(108,28,255,.1); color: var(--themeColor, #6C1CFF); }
.at-type-flash  { background: rgba(249,115,22,.1); color: #f97316; }
.at-deal-title { font-size: 15px; font-weight: 600; color: #1a1a2e; margin-bottom: 4px; line-height: 1.4; }
.at-deal-desc  { font-size: 13px; color: #6b7280; margin-bottom: 0; line-height: 1.5; }
.at-deal-footer { padding: 12px 18px 14px 24px; border-top: 1px solid #f3f4f6; }
.at-coupon-copy {
    display: flex; align-items: center;
    border: 1.5px dashed var(--themeColor, #6C1CFF);
    border-radius: 8px; overflow: hidden; cursor: pointer;
}
.at-coupon-copy:hover { opacity: .9; }
.at-coupon-code-text {
    flex: 1; padding: 9px 14px;
    font-size: 14px; font-weight: 700; letter-spacing: 2px;
    color: var(--themeColor, #6C1CFF);
    background: rgba(108,28,255,.04);
    font-family: monospace;
    user-select: none;
}
.at-copy-btn {
    display: flex; align-items: center; gap: 5px;
    padding: 9px 14px;
    background: var(--themeColor, #6C1CFF); color: #fff;
    font-size: 12px; font-weight: 600;
    border: none; cursor: pointer; flex-shrink: 0;
}
.at-copy-btn:hover { opacity: .9; }
.at-countdown { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
.at-countdown-label { font-size: 12px; color: #6b7280; font-weight: 500; }
.at-countdown-timer { display: flex; align-items: center; gap: 4px; }
.at-cd-block { display: flex; flex-direction: column; align-items: center; }
.at-cd-val {
    font-size: 17px; font-weight: 700; color: #f97316;
    background: rgba(249,115,22,.08); border-radius: 6px;
    padding: 2px 8px; line-height: 1.5;
    min-width: 36px; text-align: center;
    font-variant-numeric: tabular-nums;
}
.at-cd-block small { font-size: 10px; color: #9ca3af; margin-top: 2px; font-weight: 500; text-transform: uppercase; }
.at-cd-sep { font-size: 17px; font-weight: 700; color: #f97316; padding-bottom: 14px; }
</style>

<div class="at-flash-deals-section">
    <h2 class="in-title3-24px mb-20">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-right:6px;vertical-align:-2px;">
            <path d="M13 2L3 14H12L11 22L21 10H12L13 2Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        {{ get_phrase('Flash Deals & Coupons') }}
    </h2>
    <div class="row g-3">
        @foreach($activeDeals as $deal)
        <div class="col-md-6">
            <div class="at-deal-card {{ $deal->code ? '' : 'at-deal-flash' }}">
                <div class="at-deal-inner">
                    <div class="at-deal-top">
                        <span class="at-deal-discount">
                            @if($deal->discount_type === 'percentage')
                                {{ number_format($deal->discount_value, 0) }}% {{ get_phrase('OFF') }}
                            @else
                                {{ currency($deal->discount_value) }} {{ get_phrase('OFF') }}
                            @endif
                        </span>
                        @if($deal->code)
                            <span class="at-deal-type-badge at-type-coupon">{{ get_phrase('Coupon') }}</span>
                        @else
                            <span class="at-deal-type-badge at-type-flash">&#9889; {{ get_phrase('Flash Deal') }}</span>
                        @endif
                    </div>
                    <p class="at-deal-title">{{ $deal->title }}</p>
                    @if($deal->description)
                        <p class="at-deal-desc">{{ $deal->description }}</p>
                    @endif
                </div>
                <div class="at-deal-footer">
                    @if($deal->code)
                        <div class="at-coupon-copy" onclick="atCopyCoupon(this, '{{ $deal->code }}')" title="{{ get_phrase('Click to copy code') }}">
                            <span class="at-coupon-code-text">{{ $deal->code }}</span>
                            <button type="button" class="at-copy-btn">
                                <svg width="13" height="13" fill="none" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M16 1H4C2.9 1 2 1.9 2 3V17H4V3H16V1ZM19 5H8C6.9 5 6 5.9 6 7V21C6 22.1 6.9 23 8 23H19C20.1 23 21 22.1 21 21V7C21 5.9 20.1 5 19 5ZM19 21H8V7H19V21Z" fill="white"/>
                                </svg>
                                <span class="at-copy-label">{{ get_phrase('Copy') }}</span>
                            </button>
                        </div>
                    @else
                        <div class="at-countdown" data-expiry="{{ $deal->expiry_date->toIso8601String() }}">
                            <span class="at-countdown-label">{{ get_phrase('Ends in') }}:</span>
                            <div class="at-countdown-timer">
                                <span class="at-cd-block"><span class="at-cd-val" data-unit="d">--</span><small>{{ get_phrase('d') }}</small></span>
                                <span class="at-cd-sep">:</span>
                                <span class="at-cd-block"><span class="at-cd-val" data-unit="h">--</span><small>{{ get_phrase('h') }}</small></span>
                                <span class="at-cd-sep">:</span>
                                <span class="at-cd-block"><span class="at-cd-val" data-unit="m">--</span><small>{{ get_phrase('m') }}</small></span>
                                <span class="at-cd-sep">:</span>
                                <span class="at-cd-block"><span class="at-cd-val" data-unit="s">--</span><small>{{ get_phrase('s') }}</small></span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

@push('js')
<script>
"use strict";
(function () {
    function pad(n) { return String(n).padStart(2, '0'); }

    function initCountdown(el) {
        var expiry = new Date(el.dataset.expiry).getTime();
        var timer  = el.querySelector('.at-countdown-timer');
        function tick() {
            var diff = expiry - Date.now();
            if (diff <= 0) {
                timer.innerHTML = '<span style="color:#dc3545;font-weight:600;font-size:13px;">{{ get_phrase("Expired") }}</span>';
                return;
            }
            var d = Math.floor(diff / 86400000);
            var h = Math.floor((diff % 86400000) / 3600000);
            var m = Math.floor((diff % 3600000)  / 60000);
            var s = Math.floor((diff % 60000)    / 1000);
            el.querySelector('[data-unit="d"]').textContent = pad(d);
            el.querySelector('[data-unit="h"]').textContent = pad(h);
            el.querySelector('[data-unit="m"]').textContent = pad(m);
            el.querySelector('[data-unit="s"]').textContent = pad(s);
        }
        tick();
        setInterval(tick, 1000);
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.at-countdown').forEach(initCountdown);
    });

    window.atCopyCoupon = function (el, code) {
        if (!navigator.clipboard) { return; }
        navigator.clipboard.writeText(code).then(function () {
            var label = el.querySelector('.at-copy-label');
            if (label) { label.textContent = '{{ get_phrase("Copied!") }}'; }
            if (typeof success === 'function') { success('{{ get_phrase("Code Copied!") }}'); }
            setTimeout(function () {
                if (label) { label.textContent = '{{ get_phrase("Copy") }}'; }
            }, 2000);
        }).catch(function () {
            if (typeof error === 'function') { error('{{ get_phrase("Failed to copy!") }}'); }
        });
    };
}());
</script>
@endpush

@endif
