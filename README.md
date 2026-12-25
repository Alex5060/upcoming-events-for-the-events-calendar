# Upcoming Events for The Events Calendar

![Upcoming Events for The Events Calendar](.wordpress-org/banner-1544x500.png)

WordPress plugin that lists upcoming events of
[The Events Calendar](https://wordpress.org/plugins/the-events-calendar/) as a
grid or a list, with multi-taxonomy filters and featured events first.
User documentation lives in [`readme.txt`](readme.txt).

Companion plugin:
[Event Pages for The Events Calendar](https://github.com/Alex5060/event-pages-for-the-events-calendar).
This repository was *Alex TEC Components* (`TEC-events-block`) until 3.2.0;
its single event hero moved to the companion plugin in 4.0.0.

## Structure

| Path | Role |
| --- | --- |
| `upcoming-events-for-the-events-calendar.php` | Bootstrap, dependency check, shortcode, translations |
| `includes/class-upcoming-events.php` | Shortcode attributes, TEC repository queries, rendering |
| `includes/functions.php` | Public callback (`uetec_render_upcoming_events()`) and theme-overridable views |
| `views/grid.php`, `views/list.php` | Markup, overridable in `your-theme/upcoming-events-for-the-events-calendar/` |
| `assets/css/upcoming-events.css` | Styles and CSS custom properties |
| `languages/` | POT and bundled French translation |

Prefix: `uetec_` for PHP, `uetec-` for CSS.

## CI and releases

`.github/workflows/ci.yml` calls the shared workflows of
[`Alex5060/wp-plugin-ci`](https://github.com/Alex5060/wp-plugin-ci): PHP lint,
Plugin Check on the `git archive` package (see `.gitattributes`) and, on a
`vX.Y.Z` tag, a GitHub release with `upcoming-events-for-the-events-calendar.zip`.

To release: bump `Version:` and `UETEC_VERSION` in the main file and
`Stable tag:` in `readme.txt`, commit, then push a `vX.Y.Z` tag.
