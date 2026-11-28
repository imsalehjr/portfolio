# Saleh Ahmed – Portfolio website

The personal website I send to local business owners (barbers, handymen, car dealers, cleaners, nail salons…) to win freelance web projects. It shows three working demo projects, explains what I offer in plain language, and has one goal: getting the visitor to contact me.

The site content is in Dutch. Code and documentation are in English.

| Desktop | Mobile |
| --- | --- |
| ![Homepage on desktop](docs/screenshots/home-desktop.png) | ![Homepage on mobile](docs/screenshots/home-mobile.png) |

## Features

- **Hero with a live project switcher.** The headline line "Voor jouw kapsalon / klusbedrijf / autobedrijf" changes together with a browser and phone mockup of the matching demo. It switches by itself, pauses on hover/focus, has a pause button (WCAG 2.2.2), and never auto-plays with `prefers-reduced-motion`.
- **Work section** with real screenshots (desktop + phone) of the three demo projects, benefits in client language, a "geschikt voor" line and a "Bekijk live demo" button. Until a demo URL is set, an honest "Live demo staat binnenkort online" label is shown instead of a dead link.
- **Services, process (4 steps), why me, about me** and a **contact form** with WhatsApp and e-mail links.
- **Sticky contact button on mobile** that hides itself when the hero buttons, the contact form or the page buttons are on screen.
- **Dutch and English.** The NL/EN switch in the header links to `/` and `/en/`. The thumb slides to the other language before the page changes, and the new page appears with a view transition.
- **Light and dark mode** with an animated sun/moon toggle; follows the system setting by default.
- **Motion layer** (GSAP + ScrollTrigger + SplitText, Lenis smooth scroll): section titles rise word by word, the project mockups move at different speeds while you scroll (depth), the four process steps fill in one after another, big buttons follow the cursor slightly and the "why" cards get a soft spotlight under the cursor. Everything is off with `prefers-reduced-motion`, and in-page links still move keyboard focus to their target.
- **Privacy page (AVG/GDPR), thank-you page and 404 page**, in both languages.
- **Visitor statistics** with Umami Cloud (EU region, cookieless, no personal data): pageviews per country/page plus `whatsapp-click`, `email-click` and `demo-click` events. Only loaded when `APP_ENV=production`; the CSP allows exactly `cloud.umami.is` (script) and `gateway.umami.is` (data). Explained on the privacy page.
- **SEO:** meta description, canonical URL, Open Graph image (1200×630, so the link looks good in WhatsApp), schema.org `Person` + `ProfessionalService`, dynamic `sitemap.xml` and `robots.txt` (robots blocks everything unless `APP_ENV=production`).

## Tech

- PHP 8.2+ (no framework, no database), HTML, CSS, TypeScript.
- PHP is only used where it is really needed: rendering the CSRF token, the contact form handler and small page includes.
- esbuild for TypeScript and minification, sharp for images, Playwright for the OG image.
- GSAP 3 (free, including SplitText) and Lenis (MIT), bundled into `motion.js`. That file is loaded only after the page has finished loading and never for visitors who prefer reduced motion, so it does not slow down the first paint.
- Fonts: Bricolage Grotesque (variable, weight + width) and Geist, both self-hosted (SIL Open Font License, licenses in `public/assets/fonts`).
- PHPMailer is bundled in `lib/` (same as in my other projects).

## Security

The contact form follows the same level as my other projects:

| Measure | How |
| --- | --- |
| CSRF | Per-session token (`random_bytes`), checked with `hash_equals`. |
| Validation | Server-side length and format checks; the contact field accepts a valid e-mail address or a Dutch/international phone number. Control characters are stripped. Client-side validation only improves the experience. |
| Output escaping | Every value goes through `e()` (`htmlspecialchars` with `ENT_QUOTES`). |
| Spam: honeypot | A hidden `website` field. Bots that fill it get a fake success page. |
| Spam: time trap | HMAC-signed timestamp. Submissions faster than 3 seconds or older than 2 hours, or with a forged signature, get a fake success page. |
| Rate limit | 5 messages per hour per IP (`CONTACT_LIMIT_PER_HOUR`). IP addresses are stored only as an HMAC with `APP_KEY` and deleted after 24 hours. |
| Mail | Plain-text mail to me only, with the visitor's address as `Reply-To`. No automatic confirmation mail, so the form can't be abused to send mail to strangers. Header injection is blocked (tested with `\r\nBcc:` in the name). |
| Headers | Strict CSP (no inline scripts or styles), `X-Frame-Options: DENY`, `nosniff`, `Referrer-Policy`, `Permissions-Policy`, HSTS over HTTPS. |
| Session | `HttpOnly`, `SameSite=Lax`, `Secure` on HTTPS, strict mode, new session ID after sending. |
| Files | Only `public/` is reachable; `.env`, `src/`, `storage/` and dotfiles return the 404 page. |
| Secrets | `.env` is not in Git; `.env.example` has no real values. |

Tested: time trap, honeypot, forged time token, missing CSRF token, XSS in every field, header injection, phone numbers, rate limit, GET on the form handler.

## Quality

- Lighthouse (measured locally, after the motion layer): desktop 100 on all four; mobile 97 performance and 100 for accessibility, best practices and SEO.
- axe-core: 0 violations on all pages at 390 px and 1440 px, including the form error states.
- No comments in HTML, CSS or JS; minified CSS/JS is served automatically when `APP_ENV` is not `local`.

## Project structure

```
portfolio/
├── .htaccess              rewrites everything to public/
├── config/site.php        ← all content settings: e-mail, WhatsApp, city, photo, demo URLs
├── src/                   bootstrap, helpers, Csrf, TimeTrap, RateLimiter, ContactForm, Mailer
├── templates/             layout, sections/ (homepage) and pages/
├── public/                web root: index, contact handler, privacy, bedankt, 404, robots, sitemap, assets
├── assets-src/            TypeScript, CSS and the raw demo screenshots
├── scripts/               build, image and OG-image scripts
├── lib/PHPMailer/
└── storage/               mail (log driver) and rate-limit files, not in Git
```

## Run locally (XAMPP)

1. Put the project in `C:\xampp\htdocs\portfolio`.
2. Copy `.env.example` to `.env` and set `APP_KEY` to a random 64-character hex string (`setup.bat` does this for you).
3. Start Apache in XAMPP and open http://localhost/portfolio.
4. Sent messages are saved as `.eml` files in `storage/mail/` (because `MAIL_DRIVER=log`).

No database is needed.

## Change content

All texts live in **`lang/nl.php`** and **`lang/en.php`** (same keys in both files; the privacy statement is in `templates/pages/privacy.nl.php` and `privacy.en.php`). Personal settings live in **`config/site.php`**:

- `email`, `whatsapp` (international format without `+`, for example `31612345678`) and `phone_display`. The WhatsApp buttons only appear once `whatsapp` is filled in.
- `city` (shown in the about section when filled in).
- Photos: put an original in `assets-src/photos/`, run `npm run build:photo` (AVIF/WebP to `public/assets/img/`) and set `photo` in `config/site.php`. With `photo` set to `null` the site shows the SA initials and logo instead.
- `projects[].demo_url`: the live demo links. The button appears automatically.
- `response_time` (in the language files): only promise what you can keep.

## Build

```bash
npm install
npm run build          # type-check, then build app.js, motion.js, app.css and the .min versions
npm run build:images   # convert assets-src/screens/*.png to AVIF + WebP in several widths
CHROME_PATH=... node scripts/render-og.mjs   # regenerate og.jpg and the favicons
```

The built files are committed, so the server does not need Node.

## Deployment

1. Upload everything except `node_modules/`, `assets-src/`, `scripts/`, `docs/` and `.git/`.
2. Create `.env` on the server with `APP_ENV=production`, `APP_URL=https://salehahmed.nl`, a new `APP_KEY`, and the SMTP settings (`MAIL_DRIVER=smtp`).
3. Make `storage/mail` and `storage/ratelimit` writable.
4. Send a test message and check that it arrives.
5. Share the link in WhatsApp once to check the preview image.

### Hosting and domain advice

- **Domain:** `salehahmed.nl` (your own name builds trust; `.nl` feels local to Dutch clients). Register it at any registrar, for example TransIP. Domain and hosting don't have to be at the same company: you can point the domain to any host through DNS.
- **Hosting for this site:** a regular shared PHP host with SSL and e-mail on your own domain is enough (PHP 8.2+, `.htaccess`/mod_rewrite). Free hosts often block `mail()` and add restrictions, which is a risk for the one form that brings in clients.
- **E-mail:** use an address on your domain (`contact@salehahmed.nl`) and send the form mail through that mailbox's SMTP server, or through a service like Brevo. Set SPF/DKIM records so the mails don't end up in spam.
- **Demos:** the three demo projects need PHP + MySQL. Subdomains like `vonk.salehahmed.nl` look more professional than a free-host address. Before putting them online: make the demo admin accounts read-only (or block uploads) and reset the demo database every night, so visitors can't leave junk behind. Translate Vonk Barbershop to Dutch before sending it to Dutch clients.

## License

Private project. Fonts: SIL Open Font License 1.1. PHPMailer: LGPL 2.1.
