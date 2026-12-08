# Base Theme

A reusable WordPress starter theme: classic PHP templates, Bootstrap 5.3, and Sass so you can set your own variables.

## Setup

```bash
npm install
npm run build    # compile once
npm run watch    # recompile on every save while you work
```

Then activate **Base Theme** under Appearance → Themes.

Compiled files in `assets/dist/` are committed, so the theme works without a build step after you install it.

## Where things live

| Path | What it's for |
| --- | --- |
| `functions.php` | Only loads the files in `inc/` |
| `inc/setup.php` | Theme supports, menus, sidebar |
| `inc/enqueue.php` | Loads `assets/dist/*` |
| `inc/template-tags.php` | Template helpers (post meta, pagination) |
| `inc/class-basetheme-nav-walker.php` | Turns WP menus into Bootstrap navbar markup |
| `header.php` / `footer.php` | Wrap every page |
| `index.php`, `page.php`, `single.php`, `archive.php`, `search.php`, `404.php` | [Template hierarchy](https://developer.wordpress.org/themes/basics/template-hierarchy/) |
| `template-parts/` | Reusable chunks (`content-card.php`, `content-none.php`) |
| `assets/scss/abstracts/_variables.scss` | **Your design tokens.** Overrides Bootstrap defaults |
| `assets/scss/abstracts/_maps.scss` | Add theme colors (e.g. `accent` → `.btn-accent`) |
| `assets/scss/main.scss` | Import order; comment out Bootstrap parts you don't use |
| `assets/js/main.js` | Your JS (Bootstrap JS is already loaded) |

## Starting a new project from this theme

1. Copy the folder and rename it (e.g. `client-name`).
2. Find and replace, case-sensitive, across the whole folder (skip `node_modules`):
   - `basetheme` → `clientname` (text domain, function prefix, package name)
   - `Basetheme_` → `Clientname_` (class names)
   - `BASETHEME_` → `CLIENTNAME_` (constants)
   - `Base Theme` → `Client Name` (display name in `style.css`)
3. Rename `inc/class-basetheme-nav-walker.php` to match.
4. Edit `_variables.scss`, run `npm run build`, activate.
