# J92 Labs — website (code rebuild)

Rebuild of [j92labs.co.za](https://j92labs.co.za) off WordPress, in plain PHP/HTML/CSS/JS.
Layout, copy, and section order match the live WordPress site as of Aug 2026 — this
is the same site, just hand-coded instead of Elementor.

> **The live site now runs on WordPress**, using the theme in [wordpress-theme/](wordpress-theme/README.md). Don't upload the PHP files below to the server: a folder such as `blogs/` there takes priority over the WordPress page at the same address.

## Stack

- Plain HTML/CSS/JS, pages are `.php` only so the header/nav/footer can be shared
  via `require` — there's no framework, build step, database, or admin panel.
- PHP is only used for the shared header/footer includes (and the copyright year).
  There's no server-side form processing — see "Contact" below.
- Any standard shared host that serves PHP (Truehost, same as your other sites) works
  with zero extra setup — no Node, no Composer, no build step.

## Structure

```
index.php               Home (hero includes a Three.js point-cloud "blob" visual)
about-us/index.php      About Us
services/index.php      Services
blogs/index.php         Blogs (placeholder — no posts yet, see below)
contact_us/index.php    Contact Us — form (mailto hand-off) + phone/email/WhatsApp
privacy-policy/index.php  Privacy Policy (POPIA-oriented — see below)
partials/header.php     Shared <head>, header, nav
partials/footer.php     Shared footer, closing tags, script include, cookie banner markup
assets/css/style.css    All styling (single stylesheet, CSS variables at top)
assets/js/main.js       Mobile nav toggle only
assets/js/hero-blob.js  Homepage-only: the hero's animated blob (needs Three.js)
assets/js/contact-form.js  Contact-page-only: builds the mailto: link on submit
assets/js/cookie-consent.js  Site-wide: cookie banner + consent-gated Clarity loading
assets/images/          Logo, portfolio shots, client logos — pulled from the live site
robots.txt, sitemap.xml Same as the WordPress site, now with /privacy-policy/ added
```

## Contact

The Contact page has a form (name, email, phone optional, message) plus the direct
phone/email/WhatsApp info card. There's still no server-side mail handling — the form
is client-side only (`assets/js/contact-form.js`): on submit it builds a `mailto:` link
from the fields and hands off to the visitor's own email app, pre-filled and addressed
to `info@j92labs.co.za`, so they hit send themselves. `Get A Quote` / `Book A Free
Consultation` buttons across the site link to `/contact_us/`.

If a "real" backend form is wanted later (so submissions land without the visitor's
email client popping up, e.g. a PHP `mail()` handler with honeypot spam protection) —
say the word rather than rebuilding from scratch.

URLs match the old WordPress permalinks exactly (`/about-us/`, `/contact_us/`, etc.)
so nothing breaks for anyone who already has the old links bookmarked or indexed.

## Privacy & Cookies

- `/privacy-policy/` covers what's collected on this site and visitors' rights under
  South Africa's POPIA (contact info for lodging a complaint with the Information
  Regulator is included). Linked from the footer and the cookie banner.
- A cookie banner (bottom of every page, `assets/js/cookie-consent.js`) asks for
  Accept/Decline and remembers the choice in `localStorage`. Microsoft Clarity (the
  only analytics/cookie this site sets) is only loaded **after** "Accept" — it used to
  load unconditionally in `partials/header.php`; that's been removed in favour of the
  consent-gated version in `cookie-consent.js`. "Decline" (or never answering) means
  Clarity never loads at all.
- If you ever swap or add another analytics/ads tool, wire its loading into
  `loadClarity()`'s caller in `cookie-consent.js` (or add a sibling function) rather
  than dropping a script tag straight into `header.php`, so it stays consent-gated —
  and update the Privacy Policy's "Information Collected Automatically" section to
  mention it.

## Local preview

PHP's built-in server is enough — no install beyond PHP itself:

```bash
php -S localhost:8000
```

Then open `http://localhost:8000`.

## Deploying to Truehost

See [DEPLOY.md](DEPLOY.md) for the full step-by-step guide — it walks through backing up
and replacing the current live WordPress install with this site, since (unlike the Hair
By Mimmie project, which was added as a second/addon domain) this one takes over
`j92labs.co.za`'s existing primary hosting slot.

## What's intentionally left for later

Per "keep the same layout, add what's needed as we go" — these are stubbed but not
fully built out, since the live WordPress pages for them were themselves mostly empty:

- **Blogs** — no CMS. When you're ready to add posts, either hand-write more `.php`
  files under `/blogs/`, or say the word and I'll wire up a simple flat-file/markdown
  post list.
- **Portfolio items** — currently link to the contact page as placeholders (matching
  what the live site does). Happy to build real case-study pages once you have some.
- **Analytics** — only Microsoft Clarity (consent-gated — see "Privacy & Cookies"
  above). No GA4/Search Console tag wired in yet.
- **favicon.ico** — currently using `logo.png` as the favicon (works in all modern
  browsers). A dedicated multi-size `.ico` can be generated if you want the exact
  fallback the old site had for older crawlers.
