<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'en' ? 'ltr' : 'rtl' }}">
<head>
<meta charset="utf-8">
<title>{{ __('booking.confirmation_title') }} — {{ $reference }}</title>
<style>
body{margin:0;background:#0d152c;color:#fff;font-family:Tahoma,Arial,sans-serif;padding:40px}
.card{max-width:760px;margin:auto;border:1px solid rgba(201,162,75,.55);border-radius:20px;padding:36px;background:rgba(255,255,255,.04)}
h1{font-size:30px;margin:0 0 24px}.ref{color:#c9a24b;font-weight:700}
p{font-size:19px;line-height:1.7;margin:10px 0}.total{border-top:1px solid rgba(255,255,255,.25);padding-top:16px;margin-top:20px;font-weight:700}
@media print{body{background:#fff;color:#0d152c}.card{border-color:#c9a24b}}
</style>
</head>
<body>
<div class="card">
<h1>{{ __('booking.confirmation_title') }}</h1>
<p>{{ __('booking.booking_reference') }}: <bdi dir="ltr" class="ref">{{ $reference }}</bdi></p>
<p>{{ __('booking.client_category') }}: {{ $clientTypeLabel }}</p>
<p>{{ __('booking.service_label') }}: {{ $serviceLabel }}@if($specialtyLabel) — {{ $specialtyLabel }}@endif</p>
<p>{{ __('booking.lawyer_label') }}: {{ $lawyerLabel }}</p>
@if($appointment)<p>{{ __('booking.appointment_date') }}: <bdi dir="ltr">{{ $appointment }}</bdi></p>@endif
<p>{{ __('booking.payment_method') }}: {{ __('booking.payment_methods.'.($booking->payment_method ?? '')) }}</p>
<p>{{ __('booking.subtotal') }}: EGP {{ number_format($price, 0, '', '') }}</p>
<p>{{ __('booking.vat') }}: EGP {{ number_format($vat, 0, '', '') }}</p>
<p class="total">{{ __('booking.total') }}: EGP {{ number_format($total, 0, '', '') }}</p>
<p>{{ __('booking.confirmation_next') }}</p>
</div>
</body>
</html>
