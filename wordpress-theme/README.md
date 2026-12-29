# J92 Labs WordPress theme

The same site as the PHP version in this repository, as a WordPress theme. Tested on WordPress 7.2 with PHP 8.3.

## Install

1. Zip the `j92labs` folder and upload it under **Appearance > Themes > Add New > Upload Theme**.
2. Activate it. The look of the live site changes at this point.
3. Open **Appearance > J92 Labs Setup** and click **Create draft pages**. Preview each page.
4. Click **Go live**. **Undo go live** on the same screen restores the earlier settings.

Reactivate the previous theme under **Appearance > Themes** to restore the earlier look.

## Where things are

| Path | What it holds |
| --- | --- |
| `content/*.html` | Page content used once, when the draft pages are created. After that, edit pages in WordPress. |
| `posts/` (beside the theme folder) | A record of published blog posts |
| `inc/pages.php` | Page addresses, titles and descriptions used at creation |
| `inc/seo.php` | Titles, canonicals, social tags, schema, robots and sitemap rules. Switches off when Yoast, Rank Math, AIOSEO, SEOPress or The SEO Framework is active. |
| `inc/setup-screen.php` | Create drafts, go live and undo |
| `assets/css/wordpress.css` | Styles for posts and pages made in WordPress, and phone layout fixes |

## Differences from the PHP site

- Fonts, GSAP and Three.js are served from the theme instead of Google and cdnjs. The privacy policy says so.
- Three.js loads after the homepage has finished loading.
- The four-column cards on About Us stack on phones instead of running off the screen.
- The sitemap is at `/wp-sitemap.xml`. `/sitemap.xml` redirects to it.

Bundled: Inter and Poppins (SIL Open Font License), Three.js r128 (MIT), GSAP 3.12.5 (GSAP standard license).
