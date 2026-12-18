# Dashboard login page, rebuilt in their look

## Source
Their live https://tcmglaw.com/login, read from the page itself: the markup, the class names and the
stylesheet (97bd8f037969ff3a.css) that styles the login card, plus their nav and footer, which are the
same ones the home page uses.

## What the page is now
`resources/views/auth/login.blade.php` extends `layouts.public-home-reference`, so it gets the same
stylesheets, the same top bar, the same mobile menu and the same footer as the public site, and then
their login card in the middle:

- card: `.page_registerCard__ag1Aa` - 70% wide, 1px #ffffff1d border, 30px padding, margin 140px auto 0,
  exactly their values; 80% at 1191px and 85% + 20px padding + 110px top at 768px, also theirs.
- header: `مرحبًا بك في المجموعة التجارية والبحرية للمحاماة`, 20px centred.
- two fields, their `.page_inp__2OWrr` boxes: gradient background, 1px white border, radius 12, 10px
  padding, 18px input text, placeholder #9d9d9d, the envelope icon on the left of the email field and
  the eye toggle on the left of the password field.
- `نسيت كلمة المرور؟` on the start side, the white `المتابعة` button with the black arrow, and the
  bordered `أول مرة لك هنا ؟ تسجيل حساب جديد` row under it.
- then their `إنضم إلينا` / `الإستشارات القانونية` links and the full footer, the same markup the home
  page uses.

## Authentication untouched
- Same route and method: POST to `route('login.submit')` with `@csrf`.
- Same field names: `username` and `password`. The تذكّرني checkbox was removed on his instruction, to
  match their card exactly, so the form no longer sends `remember` and sessions are not "remembered"
  beyond the browser session - that is their behaviour too.
- Same controller and validation: nothing in `LoginController` was edited. Verified by submitting wrong
  credentials in the build: it stays on /login, keeps the username, and shows the same Arabic error
  `اسم المستخدم أو كلمة المرور غير صحيحة، أو الحساب موقوف.`
- Same redirect after a real login (ModuleLandingPage), same permissions.
- The eye toggle works: password becomes text, the icon swaps, and it swaps back.

## Files
- `resources/views/auth/login.blade.php` (rebuilt)
- `public/site-reference/97bd8f037969ff3a.css` (added - their login page stylesheet)
- `public/assets/icons/form/ic_round-email.svg`, `eye-slash.svg`, `arrow-left-black.png` (theirs)
- `public/assets/icons/form/eye.svg` (mine, see below)

## What I could not reproduce faithfully, flagged rather than faked
1. `نسيت كلمة المرور؟` and `تسجيل حساب جديد` point at /password-reset and /signup on their site. His app
   has neither route, so both are rendered in place but inert (href="#"). Building a real reset flow or
   a public signup is separate work.
2. The open-eye icon: their page ships only the closed-eye file (eye-slash.svg). Every open-eye name on
   their server returns 404, so the open state uses a simple eye glyph I drew in the same weight and
   colour. It is the only thing on the page that is not their own asset.
3. The first field is labelled البريد الالكتروني like theirs, as he asked, but his login authenticates a
   `username`. He chose their label over his own; noted so nobody is surprised later.
4. The footer's small arrow icons are broken images: those site-reference images were never in the
   project. Same as before this change, not something this rebuild introduced.
