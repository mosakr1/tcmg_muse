@extends('layouts.public-home-reference')
@section('title', __('booking.confirmation_title'))
@section('content')
<link rel="stylesheet" href="@vasset('css/tcmg-booking.css')">
@php $isEn = app()->getLocale() === 'en'; @endphp
<style>
.booking-confirmation-details{margin-top:clamp(28px,2.6vw,50px);display:flex;flex-direction:column;gap:14px;font-size:clamp(18px,1.46vw,28px);line-height:1.4;text-align:right}
.booking-confirmation-details p{margin:0}
.booking-confirmation-details .booking-confirmation-ref{color:#c9a24b;font-weight:700}
.booking-confirmation-next{margin-top:clamp(28px,2.6vw,50px);font-size:clamp(18px,1.46vw,28px);line-height:1.4;text-align:right}
[dir="ltr"] .booking-confirmation-details,[dir="ltr"] .booking-confirmation-next,[dir="ltr"] .booking-payment-note{text-align:left}
@media(max-width:768px){.booking-confirmation-details,.booking-confirmation-next{font-size:18px}}
</style>
<main class="booking-wrap" dir="{{ $isEn ? 'ltr' : 'rtl' }}" lang="{{ app()->getLocale() }}">
  <div class="booking-inner">
    <h1 class="booking-title" @if($isEn) style="text-align:left" @endif>{{ __('booking.confirmation_title') }}</h1>
    <div class="page_followPayment__IZ5u1 booking-payment-layout" style="margin-top:40px">
      <div class="page_formPage__MrfMm booking-payment-panel">
        <p class="booking-payment-note"><span class="booking-payment-note-strong">{{ __('booking.booking_reference') }}:</span> <bdi dir="ltr" class="booking-confirmation-ref">{{ $reference }}</bdi></p>
        <div class="booking-confirmation-details"><p>{{ __('booking.client_category') }}: {{ $clientTypeLabel }}</p>
        <p>{{ __('booking.service_label') }}: {{ $serviceLabel }}@if($specialtyLabel) — {{ $specialtyLabel }}@endif</p>
        <p>{{ __('booking.lawyer_label') }}: {{ $lawyerLabel }}</p>
        @if($appointment)<p>{{ __('booking.appointment_date') }}: <bdi dir="ltr">{{ $appointment }}</bdi></p>@endif
        <p>{{ __('booking.payment_method') }}: {{ __('booking.payment_methods.'.($booking->payment_method ?? '')) }}</p></div>
        <p class="booking-confirmation-next">{{ __('booking.confirmation_next') }}</p>
        <div class="booking-actions"><a class="page_registerWay__EGjtz" href="{{ url($isEn ? '/en' : '/') }}">{{ __('booking.back_home') }}</a><a class="page_registerWay__EGjtz" href="#" id="booking-download-image">{{ __('booking.download_booking') }}</a></div>
      </div>
      @include('public.partials.booking-summary')
    </div>
  </div>
</main>
<script>
(function () {
  var data = {!! json_encode([
    'reference' => $reference,
    'isEn' => $isEn,
    'title' => __('booking.confirmation_title'),
    'referenceLabel' => __('booking.booking_reference'),
    'clientCategory' => __('booking.client_category').': '.$clientTypeLabel,
    'service' => __('booking.service_label').': '.$serviceLabel.($specialtyLabel ? ' — '.$specialtyLabel : ''),
    'lawyer' => __('booking.lawyer_label').': '.$lawyerLabel,
    'appointment' => $appointment ? __('booking.appointment_date').': '.$appointment : null,
    'paymentMethod' => __('booking.payment_method').': '.__('booking.payment_methods.'.($booking->payment_method ?? '')),
    'subtotal' => __('booking.subtotal').': EGP '.number_format($price, 0, '', ''),
    'vat' => __('booking.vat').': EGP '.number_format($vat, 0, '', ''),
    'total' => __('booking.total').': EGP '.number_format($total, 0, '', ''),
    'next' => __('booking.confirmation_next'),
  ], JSON_UNESCAPED_UNICODE) !!};
  var button = document.getElementById('booking-download-image');
  if (!button) return;
  button.addEventListener('click', async function (event) {
    event.preventDefault();
    try { await document.fonts.ready; } catch (e) {}
    var width = 1200, pad = 80, maxWidth = width - pad * 2;
    var rows = [
      { text: 'TCMG', size: 34, bold: true, color: '#c9a24b', gap: 0 },
      { text: data.title, size: 52, bold: true, color: '#ffffff', gap: 34 },
      { text: data.referenceLabel + ': ' + data.reference, size: 38, bold: true, color: '#c9a24b', gap: 30 },
      { text: data.clientCategory, size: 34, gap: 26 },
      { text: data.service, size: 34, gap: 18 },
      { text: data.lawyer, size: 34, gap: 18 }
    ];
    if (data.appointment) rows.push({ text: data.appointment, size: 34, gap: 18 });
    rows.push(
      { text: data.paymentMethod, size: 34, gap: 18 },
      { text: data.subtotal, size: 34, gap: 34 },
      { text: data.vat, size: 34, gap: 14 },
      { text: data.total, size: 40, bold: true, color: '#c9a24b', gap: 20 },
      { text: data.next, size: 30, gap: 38 }
    );
    var canvas = document.createElement('canvas');
    var ctx = canvas.getContext('2d');
    function font(row) { return (row.bold ? '700 ' : '400 ') + row.size + 'px "janna bol", "janna reg", Tahoma, Arial, sans-serif'; }
    function wrap(row) {
      ctx.font = font(row);
      var words = String(row.text || '').split(/\s+/).filter(Boolean), lines = [], line = '';
      words.forEach(function (word) {
        var test = line ? line + ' ' + word : word;
        if (ctx.measureText(test).width > maxWidth && line) { lines.push(line); line = word; }
        else line = test;
      });
      if (line) lines.push(line);
      return lines.length ? lines : [''];
    }
    rows.forEach(function (row) { row.lines = wrap(row); row.height = row.lines.length * row.size * 1.45; });
    var height = Math.ceil(pad * 2 + rows.reduce(function (sum, row) { return sum + row.gap + row.height; }, 0));
    canvas.width = width; canvas.height = height;
    ctx.fillStyle = '#0d152c'; ctx.fillRect(0, 0, width, height);
    ctx.strokeStyle = 'rgba(201,162,75,.75)'; ctx.lineWidth = 3;
    if (ctx.roundRect) { ctx.beginPath(); ctx.roundRect(28, 28, width - 56, height - 56, 28); ctx.stroke(); }
    else ctx.strokeRect(28, 28, width - 56, height - 56);
    ctx.direction = data.isEn ? 'ltr' : 'rtl';
    ctx.textAlign = data.isEn ? 'left' : 'right';
    ctx.textBaseline = 'top';
    var x = data.isEn ? pad : width - pad, y = pad;
    rows.forEach(function (row) {
      y += row.gap; ctx.font = font(row); ctx.fillStyle = row.color || '#ffffff';
      row.lines.forEach(function (line) { ctx.fillText(line, x, y); y += row.size * 1.45; });
    });
    canvas.toBlob(function (blob) {
      if (!blob) return;
      var url = URL.createObjectURL(blob), link = document.createElement('a');
      link.href = url;
      link.download = String(data.reference).replace(/[^A-Za-z0-9_-]/g, '-') + '.png';
      document.body.appendChild(link); link.click(); link.remove();
      setTimeout(function () { URL.revokeObjectURL(url); }, 1000);
    }, 'image/png');
  });
})();
</script>
@endsection
