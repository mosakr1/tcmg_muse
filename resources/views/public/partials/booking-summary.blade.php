<aside class="page_cardInfo__040gf booking-summary" aria-label="ملخص الإستشارة">
  <div class="page_col__fg86j">
    <div class="page_heading__31pQH">ملخص الإستشارة</div>
    <div class="page_row__s55L0"><span>{{ $serviceLabel }}</span><span class="page_price__pBSxo">EGP {{ number_format($price, 0, '', '') }}</span></div>
    <div class="page_row__s55L0"><span>الجلسات : 1</span><span></span></div>
  </div>
  <div class="page_col__fg86j">
    <div class="page_row__s55L0"><span>الإجمالي الجزئي</span><span>EGP {{ number_format($price, 0, '', '') }}</span></div>
    <div class="page_row__s55L0"><span>ضريبة قيمة مضافة (10%)</span><span>EGP {{ number_format($vat, 0, '', '') }}</span></div>
  </div>
  <div class="page_totalParent__m1AcC">
    <div class="page_row__s55L0"><span class="page_total__eaBNa">الإجمالي</span><span class="page_total__eaBNa">EGP {{ number_format($total, 0, '', '') }}</span></div>
  </div>
</aside>
