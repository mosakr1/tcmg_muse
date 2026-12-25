# اللي لسه ناقص — TCMG

آخر تحديث: 2026-12-25

## بوابة الدفع
- لسه مفيش بوابة دفع مربوطة؛ الحجوزات بتتسجل `pending_payment` والدفع الحالي InstaPay يدوي بالإيصال.
- الاختيار لسه معلّق؛ التوصية Paymob قبل Fawry وPayTabs.
- لما يتم الاختيار: ربط البوابة، تأكيد الدفع تلقائيًا، وتحديث حالة الحجز من غير تدخل يدوي.

## تسجيل الدخول بجوجل وفيسبوك
- الكود جاهز (Laravel Socialite) لكنه واقف على المفاتيح.
- مطلوب: Google OAuth Client ID وClient Secret، وFacebook App ID وApp Secret، وتتحط في `.env` بس (مش في Git).
- روابط الرجوع: `http://localhost:8000/auth/google/callback` و`http://localhost:8000/auth/facebook/callback` (وتتغير لدومين الموقع عند النشر).
- فيسبوك للاستخدام العام محتاج التطبيق يبقى Live ومراجعة Meta.

## إيميلات التأكيد (SMTP)
- كود إيميلات تأكيد الحجز والدفع جاهز، لكن الإرسال الفعلي واقف على تهيئة الإيميل.
- مطلوب بيانات SMTP للإيميل الرسمي في `.env` (`MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`).
- من غير التهيئة دي الإيميلات بتتسجل في اللوج بس ومش بتوصل للعميل.