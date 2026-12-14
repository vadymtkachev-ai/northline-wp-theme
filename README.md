# NorthLine — custom WordPress theme
 
A custom block-based WordPress theme for **NorthLine Freight**, a fictional US trucking company.
 
The design was prototyped with an AI UI generator (**v0 by Vercel**), then the theme was hand-coded from scratch: custom Gutenberg blocks, a secure quote form, technical SEO, performance tuning and scroll animations.
 
![NorthLine theme screenshot](screenshot.png)

## Live demo

**[Open the live demo in WordPress Playground →](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/vadymtkachev-ai/northline-wp-theme/main/playground/blueprint.json)**

The demo runs a full WordPress install in your browser, no server involved. The first load takes 20–40 seconds while Playground installs WordPress, the theme and Secure Custom Fields, then builds the demo content from [`playground/blueprint.json`](playground/blueprint.json).

- Log in at `/wp-admin/` with `admin` / `password` to see the blocks and Theme Settings in the editor.
- Every visitor gets a fresh copy, changes are not saved.
- Email is disabled in Playground, so the quote form only simulates sending.

## From AI prototype to production theme
 
1. **Prototype.** The landing page layout was generated in v0 as static HTML + Tailwind CSS (kept in `design/index.html` for reference).
2. **Theme.** The prototype was split into reusable, editable parts: header and footer templates, navigation menus, six custom Gutenberg blocks and a Theme Settings page. All content is editable in the WordPress admin, nothing is hardcoded.
3. **Hardening.** Escaping on output, sanitizing and validating input, nonce and honeypot protection for the form.
4. **Optimization.** Self-hosted fonts, WebP images with responsive `srcset`, LCP-safe animations and a cleaned-up `<head>`.
 
## Features
 
- **6 custom Gutenberg blocks** (Secure Custom Fields / ACF, `block.json`, API v3): Hero, Services, Why Choose Us, Stats, Testimonials, Quote Request. The block inserter on the front page shows only these blocks.
- **Theme Settings page** for company details, contacts, social links and SEO defaults (fields stored as Local JSON in `acf-json/`).
- **Quote request form** handled via `admin-post.php`: nonce check, honeypot anti-spam, whitelist validation, sanitized fields, `wp_mail()` with Reply-To, Post/Redirect/Get with accessible status messages.
- **Technical SEO** without plugins (automatically disabled when Yoast, Rank Math, AIOSEO or SEOPress is active):
  - meta description with fallbacks (Theme Settings → excerpt → content → tagline);
  - Open Graph and Twitter Card tags;
  - `LocalBusiness` JSON-LD built from Theme Settings (structured postal address, social profiles).
- **Performance:**
  - self-hosted variable fonts (Inter, Manrope) with `preload`;
  - WebP image sub-sizes and correct `sizes` for the hero image;
  - hero text animated with CSS only, so the LCP element is never hidden by JavaScript;
  - unused core output removed (emoji, generator, RSD, shortlink, oEmbed links, unused core styles).
- **Animations** with GSAP + ScrollTrigger: reveals, staggered cards, counters, line drawing. All motion respects `prefers-reduced-motion`.
- **Accessibility:** skip link, semantic landmarks, labelled form fields, visible focus states, decorative SVGs hidden from screen readers.
- Page template with `@tailwindcss/typography` and a custom 404 page.
 
## Lighthouse (mobile, local environment)
 
| Performance | Accessibility | Best Practices | SEO |
|---|---|---|---|
| 98 | 100 | 78* | 100 |
 
\* The only failing Best Practices audits are about HTTPS, which the local environment does not use.
 
## Tech stack
 
- WordPress 6.5+, PHP 8.1+
- Secure Custom Fields (free fork of ACF with Blocks, Repeater and Options Page)
- Tailwind CSS v4 (`@tailwindcss/cli`, CSS-first config)
- esbuild
- GSAP 3 + ScrollTrigger
 
## Structure
 
```
northline/
├── acf-json/            # Field groups (Local JSON)
├── assets/              # Built CSS/JS, fonts, images
├── blocks/              # One folder per block: block.json + render.php
├── design/              # Original v0 prototype
├── playground/          # WordPress Playground demo: blueprint, setup script, content
├── inc/
│   ├── acf.php          # Theme Settings options page
│   ├── blocks.php       # Block registration, allowed blocks
│   ├── cleanup.php      # Removes unused core output
│   ├── enqueue.php      # Styles, scripts, font preload
│   ├── forms.php        # Quote form handler
│   ├── helpers.php
│   ├── menus.php        # Menu link classes
│   ├── seo.php          # Meta tags, Open Graph, JSON-LD
│   └── setup.php        # Theme supports, menus, WebP sub-sizes
├── src/                 # Source CSS/JS
├── template-parts/icons/
├── 404.php
├── footer.php
├── front-page.php
├── header.php
├── index.php
└── page.php
```
 
## Installation
 
1. Clone into `wp-content/themes/northline` and activate the theme.
2. Install and activate **Secure Custom Fields** (or ACF Pro). Field groups load from `acf-json/` automatically.
3. Fill in **Theme Settings** (company, contacts, social links, SEO).
4. Create a page from the NorthLine blocks and set it as the static front page (Settings → Reading).
5. Assign menus to the Primary, Footer Services and Footer Company locations.
6. Set permalinks to **Post name**.
 
## Development
 
```bash
npm install
npm run dev     # watch CSS and JS
npm run build   # minified production build, run before committing
```
 
## License
 
GPL-2.0-or-later. Inter and Manrope fonts are licensed under the SIL Open Font License.
 