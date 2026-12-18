
# Change Log
All notable changes to this project will be documented in this file.
 
The format is based on [Keep a Changelog](http://keepachangelog.com/)
and this project adheres to [Semantic Versioning](http://semver.org/).



---

## [1.3.12] - 22026-12-18

### Added

 - **Mu Plugin: Local Development Safety** Prevents outgoing WordPress emails in local environments.


## [1.3.11] - 22026-12-18

### Added

 - **Synchronisation of remote/local databases** A reusable, interactive Python CLI utility for copying a production WordPress database to a local Docker Compose development environment over SSH.

## [1.3.10] - 2026-12-17

- Custom plugin: Add secure YouTube iframe support to HTML template

## [1.3.9] - 2026-12-14

### Fixed

- Custom Plugin: Trustpilot compliance (Trustpilot brand-guidelines notice, 14 Dec). On the free plan the TrustScore, star rating and review count may not be shown on the site. Home hero line and the testimonials pill now read "Read our reviews on Trustpilot" (plain link, house orange, no score and no ★).
- Custom Plugin: Home press quote (Duncan Craig). The single large quote mark above the text is replaced by matching large opening “ and closing ” marks around the quote, same Georgia style and colour (90px on desktop, scaling down to 60px on phones). Marks are `aria-hidden`.

### Removed

- Custom Plugin: "Trustpilot score" field (`btl_trustpilot_score`) from Site-wide Settings → Reviews, so a score can't be re-added. The Trustpilot link field stays, with guidance text. Seeder no longer sets the score.

### Update

- Custom Plugin: version bumped to 1.4.5.

## [1.3.8] - 2026-11-24

### Fixed

- Custom Plugin: Cookie Policy accordions. BTL templates had no `.screen-reader-text` rule (normally supplied by the theme), so Complianz's hidden "Consent to service …" labels rendered one letter per line and stretched each accordion header to ~600px. Rule added to `base.css` for all templates.
- Custom Plugin: Complianz document styles adapted to the dark theme in `html-template.css` (accordions, consent categories and cookie tables were white/grey with white text).

### Update

- Custom Plugin: version bumped to 1.4.4.

## [1.3.7] - 2026-11-24

### Fixed

- Custom Plugin: Complianz cookie banner allowed on BTL templates. The asset cleanup allowlist now accepts handles starting with `cmplz` (filterable via `btl_hp_allowed_prefixes`); previously the banner CSS/JS would have been stripped on Home, Training Packages and HTML-template pages.

### Added

- Custom Plugin: Footer legal links on BTL templates, replacing the plain-text "Privacy · Terms" placeholder: Privacy Policy (WordPress privacy page setting), Cookie Policy (`/cookie-policy-uk/`) and "Manage cookies" (reopens the Complianz banner). Each link only shows when its page is published / Complianz is active.

### Update

- Custom Plugin: version bumped to 1.4.3.

## [1.3.6] - 2026-11-24

### Fixed

- Custom Plugin: Home hero H1 no longer sits under the fixed header on phones (iPhone widths 390–430px). `.hero-inner` now always reserves the header height (76px + 28px) in `padding-top`; the old `max-width:380px` / `15vh` rule is removed. Desktop unchanged.
- Custom Plugin: Mobile header (all templates) — logo and "Book a session" button no longer wrap onto two lines at ≤480px (smaller logo/button, `white-space:nowrap`). Button hidden below 360px; still available in the burger menu.
- Custom Plugin: BTL templates no longer output the old theme's `<link rel="preload">` tags (printed directly in `wp_head`, so the asset cleanup missed them): 14 unused Lato/Oswald/Poppins TTF font preloads (`boxingtrainer_head_code`) and the "main home image" preload, which on Home 2026 preloaded a below-the-fold photo instead of the hero (`lpd_abcpersonal_codigo_get_main_home_img`). Old-theme pages unaffected.

### Update

- Custom Plugin: version bumped to 1.4.2 so the updated CSS bypasses cached `?ver=1.4.1` assets.

## [1.3.5] - 2026-11-23

### Fixed

- Custom Plugin: Home press logos (HELLO!, Women's Health, Daily Express) now output `width` and `height` attributes, so their space is reserved while loading (PageSpeed "unsized images" / CLS). Rendered size unchanged — still set by `home.css`.

### Added

- Custom Plugin: `btl_image_dims()` helper — returns the intrinsic width/height of an ACF image. Uses the attachment metadata for raster images and reads the root `<svg>` `width`/`height` or `viewBox` for SVGs (cached).

## [1.3.4] - 2026-07-31

### Added

- Custom Plugin: Adding Google Reviewsw Count to Schema

## [1.3.3] - 2026-07-29

### Added

- Custom Plugin: HTML Template

## [1.3.2] - 2026-07-29

### Fixed

- Custom Plugin: Typo

### Update

 - Custom plugin: Folder renamed to `btl-plugin`

## [1.3.1] - 2026-07-29

### Added

- Custom Plugin: Training Packages seeder


## [1.3.0] - 2026-07-29

### Added

- Custom Plugin: BTL Training Packages 2026

## [1.2.6] - 2026-07-28

### Update

- *Home -> Hero*  Load function udpated to fix Nitropack issues

## [1.2.5] - 2026-07-28

### Update

- *Home -> Hero* `hero-enhanced` class hardcoded into the HTML

## [1.2.4] - 2026-07-24

### Update

- *About -> Photo* alignment

## [1.2.3] - 2026-07-22

### Fix

- Resolved a PHP fatal error affecting certain blog posts. 
  - The custom comments callback (`lpd_abcpersonal_comments_callback`) was being called statically by `wp_list_comments()`, but the method was declared as non-static. Updated the callback method to `public static`, restoring normal rendering of affected posts and preventing intermittent layout issues caused by the fatal error.

### Added

- New `.stubs` files


## [1.2.2] - 2026-07-21

### Added

- Plugin compressor made in Python

## [1.2.1] - 2026-07-20

### Added

- `.stubs` folder
- `.editorconfig`file
  
### Updated

- Custom Plugin: BTL Homepage 2026


## [1.2.0] - 2026-07-16

### Added

- Custom Plugin: BTL Homepage 2026
  

## [1.1.2] - 2025-12-13

### Fixed

- Plugin error message:
  - WPBakery License Error: cURL error 28: Connection timed out after 10001 milliseconds. Please try again.


### Added

- Add the main category to the blog URLs (e.g. https://boxingtrainer.london/blog/personal-training/best-sports-to-boost-energy/)
  

## [1.1.1] - 2025-09-18


# Performance improvements (mobile) 

Mobile PageSpeed Insights now scores **93/100** (up from \~76).
Primary focus: faster LCP on mobile and a leaner critical path.


## [1.1,0] - 2025-01-01

* **Hero (LCP) image**

  * No lazy-load; `loading="eager"`, `fetchpriority="high"`, `decoding="async"`.
  * Accurate `sizes` so phones don’t over-download:

    ```
    (max-width: 480px) 412px, (max-width: 768px) 520px, 1180px
    ```
  * Preloaded in `<head>` with matching `imagesrcset`/`imagesizes`.
  * Excluded from NitroPack’s lazy-loading.

* **Responsive image variants**

  * Added intermediate widths to improve browser choice on DPR 2–3 devices:

    * 480, **640**, **960**, 1180.
  * Regenerated thumbnails so these appear in `srcset`.

* **CSS & fonts**

  * Inline **Critical CSS**; defer the rest.
  * Reduced render-blocking font work:

    * Preconnect to `fonts.gstatic.com` (and CDN).
    * `font-display: swap`.
    * Only preload one above-the-fold face/weight.
  * Where possible, defer/replace icon fonts with SVGs.

* **JS & below-the-fold**

  * Defer/delay non-critical scripts.
  * Use `content-visibility: auto` for large below-the-fold sections.

* **Caching/optimization**

  * Using **NitroPack** (image optimisation, minification, caching).
    SiteGround cache intentionally **disabled** to avoid duplication/conflict.

