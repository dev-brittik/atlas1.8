@component('mail::message')
# Password Reset Request

You requested a password reset.

Click the button below to reset your password:

@component('mail::button', ['url' => url('/reset-password?token=' . $token . '&email=' . urlencode($email))])
    Reset Password
@endcomponent

This link will expire in 60 minutes.

If you did not request this, no action is needed.

Thanks,
{{ config('app.name') }}
@endcomponent
