# تسجيل الدخول opens without reloading the site

## What he gets
Pressing تسجيل الدخول (in the drawer, desktop or mobile) no longer reloads the site. The bar, the
drawer and the footer stay exactly where they are, the login card is brought into the page, the
address becomes /login, and the cursor is already in the email field. Back returns him to the page
he came from, at the same scroll position, with the home page's slider still running.

## How it works
New file `public/js/tcmg-nav.js`, loaded by both public layouts.

- A click on any link that points at /login is caught. The page fetches /login, takes its `<main>`
  and puts it in place of the current `<main>`. Nothing else on the page is touched: the nav, the
  drawer, the footer and every script already running stay the same elements.
- The login page's own stylesheet and inline `<style>` are added while it is shown, and removed when
  he goes back, so nothing leaks onto the home page.
- The show-password eye keeps working: the login page's small inline script is run once for the
  swapped-in card.
- The URL is updated with pushState, so back/forward work and a refresh on /login loads the full
  page as before. A direct link to /login is untouched and renders the whole page.
- If the fetch fails or the page has no `<main>`, it falls back to a normal navigation instead of
  leaving him on a dead page.
- Nothing about the form changed: same POST, same action, same controller, same validation, same
  redirect. Submitting still does a normal full submit.

## Files
- `public/js/tcmg-nav.js` (new)
- `resources/views/layouts/public-home-reference.blade.php` (one script tag)
- `resources/views/layouts/public.blade.php` (one script tag)

The login view, the controller, the routes and the admin layout are not touched.

## Verified (real Chrome, real mouse clicks)
- Click from the drawer: URL /login, card 1008px wide, body #0b1429, cursor in the email field,
  the nav element still the same one (marked before the click and still marked after), footer
  still there, drawer closed and the page no longer scroll-locked.
- No reload: the same document (a value set on window before the click survived), zero document
  requests and zero main-frame navigations after the click.
- Back: home comes back with its 6 slides and Flickity still alive, scroll restored to the exact
  pixel (600 -> 600), the login stylesheet removed again.
- Clicking تسجيل الدخول again while already on it does nothing (no reload, drawer just closes).
- Mobile 390px: the drawer's login link swaps in the card at 332px (85%), same as a full load.
- Form: submitted with wrong credentials -> the normal validation message comes back, so the POST
  path is intact. A successful login was not tested (no valid account in the local build).
