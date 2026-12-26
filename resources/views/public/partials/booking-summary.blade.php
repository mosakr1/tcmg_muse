<aside class="page_cardInfo__040gf booking-summary" aria-label="{{ __('booking.summary_title') }}">
  <div class="page_col__fg86j">
    <div class="page_heading__31pQH">{{ __('booking.summary_title') }}</div>
    <div class="page_row__s55L0"><span>{{ $serviceLabel }}</span><span class="page_price__pBSxo">EGP {{ number_format($price, 0, '', '') }}</span></div>
    <div class="page_row__s55L0"><span>{{ __('booking.sessions') }}</span><span></span></div>
  </div>
  <div class="page_col__fg86j">
    <div class="page_row__s55L0">{{ __('booking.subtotal') }}<span>EGP {{ number_format($price, 0, '', '') }}</span></div>
    <div class="page_row__s55L0"><span>{{ str_replace('10', rtrim(rtrim(number_format(\App\Support\Prices::taxPercent(), 2, '.', ''), '0'), '.'), __('booking.vat')) }}</span><span>EGP {{ number_format($vat, 0, '', '') }}</span></div>
  </div>
  <div class="page_totalParent__m1AcC">
    <div class="page_row__s55L0"><span class="page_total__eaBNa">{{ __('booking.total') }}</span><span class="page_total__eaBNa">EGP {{ number_format($total, 0, '', '') }}</span></div>
  </div>
</aside>
