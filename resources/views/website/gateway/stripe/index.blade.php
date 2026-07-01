<form action="{{ route('checkout') }}" method="post" id="stripe-payment-form">@csrf
    <input type="gateway" name="gateway" value="stripe" hidden>
    <button type="submit" class="btn btn-primary rounded-pill btn-send mb-3 text-capitalize" id="stripe-pay-btn" disabled>{{ get_phrase('Pay with stripe') }}</button>
</form>
