# First load, no refresh needed

## Cause
The page was correct; the browser was serving its own copy. Every stylesheet and script was linked
by a fixed URL (`/site-reference/xxx.css`, `/js/xxx.js`), so after a file changed the browser kept
using the version it had already stored and the new design only appeared after a hard refresh.

## Fix, at the root
Asset URLs now carry the file's modification time, so a changed file is a changed URL:

- `app/Providers/AppServiceProvider.php`: one Blade directive, `@vasset('path')`, which prints
  `asset(path)?v=<filemtime>`. Nothing else in the provider changed.
- `resources/views/layouts/public-home-reference.blade.php`: all 14 stylesheet links (13 site-reference
  files + css/tcmg-type.css).
- `resources/views/layouts/public.blade.php`: both stylesheet links.
- `resources/views/auth/login.blade.php`: its own stylesheet link (the login page CSS).
- `resources/views/public/home.blade.php`: the two script tags (swiper, flickity).

Caching itself is untouched - the files are still cached, they just get a new URL when their contents
change, so a first load always gets the current version. The admin dashboard layout was not touched.

Nothing needs to be run by hand: Blade recompiles a view when the .blade.php file changes, so the new
directive takes effect on the first request after the files are copied in.

## Verified
- Fresh browser profile, empty cache, first load of /login: the new design renders correctly straight
  away, and every stylesheet URL ends in `?v=<mtime>` (checked in the DOM).
- Second load in the same profile: identical (card 1008px at 1440, body #0b1429).
- Home page after the change: 200, nav present, 6 slides, Flickity loaded, both script URLs versioned.
