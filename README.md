# Alex TEC Components

WordPress plugin adding reusable components to
[The Events Calendar](https://wordpress.org/plugins/the-events-calendar/).
User documentation lives in [`readme.txt`](readme.txt).

## Modules

| Module | What it does |
| --- | --- |
| `modules/upcoming-events` | `[alex-tec-upcoming-events]` shortcode: grid or list of upcoming events, multi-taxonomy filters, featured events first |
| `modules/single-event-hero` | Hero header for single events built with the block editor, with taxonomy badges; overrides TEC's `single-event-blocks` template unless the theme provides one |

Each module has its own bootstrap, classes, views and assets, so it can be
extracted into a separate plugin. The only shared code is
`includes/functions.php` (theme-overridable views).

## Extension points

- Views: copy them to `your-theme/alex-tec-components/<module>/<view>.php`.
- Styles: CSS custom properties at the top of each stylesheet.
- Filters: listed in `readme.txt` under *Customization*.

The plugin contains nothing specific to a site or theme. Site-specific
compatibility (legacy shortcodes, CSS classes, colors) belongs in the theme and
can be built on the filters above.

## Translations

Source strings are in English. `languages/` ships the POT and a French
translation, loaded for installs outside WordPress.org; translations from
translate.wordpress.org take precedence.

## CI and releases

`.github/workflows/ci.yml` calls the shared workflows of
[`Alex5060/wp-plugin-ci`](https://github.com/Alex5060/wp-plugin-ci): PHP lint,
Plugin Check on the `git archive` package (see `.gitattributes`) and, on a
`vX.Y.Z` tag, a GitHub release with `alex-tec-components.zip`.

To release: bump `Version:` in `alex-tec-components.php`,
`ALEX_TEC_COMPONENTS_VERSION` and `Stable tag:` in `readme.txt`, commit, then
push a `vX.Y.Z` tag.
