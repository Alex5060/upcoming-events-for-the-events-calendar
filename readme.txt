=== Alex TEC Components ===
Contributors: aeeckhout
Tags: events, the events calendar, upcoming events, shortcode, event header
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 3.2.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Upcoming events grid or list with taxonomy filters, and a clean hero header for single events, for The Events Calendar.

== Description ==

This plugin adds two independent components to [The Events Calendar](https://wordpress.org/plugins/the-events-calendar/):

* **Upcoming events**: a shortcode that displays the next events as a card grid or a compact list, filtered by any event taxonomy, with featured events first.
* **Single event hero**: a header for events built with the block editor, showing the title, date and time, venue, address, cost, the event categories as badges and a status badge when the event is happening now, ended, canceled or postponed.

The Events Calendar 6.0 or later must be installed and active. Without it, the components stay inactive and an admin notice explains why.

= Upcoming events shortcode =

`[alex-tec-upcoming-events count="3" layout="grid"]`

Attributes:

* `count`: number of events, from 1 to 20. Default `3`.
* `layout`: `grid` or `list`. Default `grid`.
* `taxonomies`: filters written as `taxonomy:term-1,term-2|other-taxonomy:term`, using term slugs.
* `taxonomy_relation`: `AND` (default) or `OR` between taxonomies.
* `heading`: title displayed above the events.
* `date_format`: PHP date format. Default `j F`.
* `time_format`: PHP time format for the list layout. Default: the site time format.
* `show_excerpt`: `1` to show the excerpt in the grid.
* `featured_first`: `1` (default) to put featured events first, `0` to keep the date order.
* `button_url` and `button_label`: optional button below the events.
* `class`: additional CSS classes.

Example: the next three events in the `workshops` category or tagged `family`:

`[alex-tec-upcoming-events layout="list" taxonomies="tribe_events_cat:workshops|post_tag:family" taxonomy_relation="OR"]`

Events are fetched through The Events Calendar itself, so they follow its rules: an event stays listed until it ends, occurrences of recurring events (Events Calendar Pro) are listed individually, time zones are respected and events marked "Hide from event listings" are never shown.

= Single event hero =

The hero replaces the default header of single events built with the block editor. The "Event Date Time" block is hidden on those pages because the hero already shows the same information.

A status badge is shown only when it matters: "Happening now", "Ended", "Canceled" or "Postponed" (the last two come from The Events Calendar event status, with its reason). A canceled event keeps its date and venue but hides its cost; a postponed event shows its date as "Originally scheduled for…".

If your theme ships its own `tribe/events/single-event-blocks.php` template, the theme template is used and you can call `alex_tec_components_render_event_hero()` from it.

= Customization =

Both components can be styled with CSS custom properties (see the top of each stylesheet) and their views can be overridden by copying them into your theme:

* `your-theme/alex-tec-components/upcoming-events/grid.php`
* `your-theme/alex-tec-components/upcoming-events/list.php`
* `your-theme/alex-tec-components/single-event-hero/hero.php`

Filters for developers:

* `alex_tec_event_hero_taxonomies`: taxonomies shown as badges. Default `array( 'tribe_events_cat' )`.
* `alex_tec_event_hero_link_terms`: link badges to their archive. Default `true`.
* `alex_tec_event_hero_max_terms`: maximum badges per taxonomy, `0` for no limit.
* `alex_tec_event_hero_status`: hero status, empty or `ongoing`, `ended`, `canceled`, `postponed`.
* `alex_tec_event_hero_show_calendar_links`: show "Add to calendar" links (Google Calendar, iCalendar) in the hero. Default `false`.
* `alex_tec_event_hero_hide_datetime_block`: hide the "Event Date Time" block below the hero. Default `true`.
* `alex_tec_event_hero_data` and `alex_tec_event_hero_html`: hero data and HTML.
* `alex_tec_upcoming_events_classes`, `alex_tec_upcoming_events_button_classes` and `alex_tec_upcoming_events_html`: shortcode classes and HTML.
* `alex_tec_upcoming_events_repository`: The Events Calendar repository used to fetch the events, before the query runs.
* `alex_tec_components_view_path`: path of any view.

== Frequently Asked Questions ==

= Why is an event that already started still listed? =

Events stay listed until they end, as in The Events Calendar views. A one-day training from 9 am to 5 pm is listed until 5 pm.

= Does it work without The Events Calendar? =

No. The plugin only adds components to The Events Calendar and does nothing on its own.

= How do I show tags in the hero as well as categories? =

`add_filter( 'alex_tec_event_hero_taxonomies', fn() => array( 'tribe_events_cat', 'post_tag' ) );`

= The hero does not appear on my events =

The hero is used for events built with the block editor. Check that your theme does not provide its own `tribe/events/single-event-blocks.php` template; if it does, call `alex_tec_components_render_event_hero()` from it.

== Changelog ==

= 3.2.0 =

* New: status badge in the hero for ongoing, ended, canceled and postponed events, with the reason entered in The Events Calendar.
* Canceled events hide their cost; postponed events show their date as "Originally scheduled for…".
* New: optional "Add to calendar" links in the hero, disabled by default (`alex_tec_event_hero_show_calendar_links`).

= 3.1.0 =

* Upcoming events are fetched through The Events Calendar repository instead of a custom query.
* Ongoing events now stay listed until they end, like in The Events Calendar views.
* Occurrences of recurring events (Events Calendar Pro) are listed individually.
* Event time zones are respected.
* Requires The Events Calendar 6.0 or later.
* New `alex_tec_upcoming_events_repository` filter.

= 3.0.0 =

* Theme-independent release: removed the legacy `[alex_tec_events]` shortcode, the `clair-*` CSS classes, the `clair_event_hero_data` filter and the `clair_render_event_hero()` function.
* Removed the deprecated `cats` and `tags` attributes; use `taxonomies`.
* New: event taxonomies shown as badges in the hero.
* New: `time_format` attribute; times now follow the site time format by default.
* New: theme-overridable views, CSS custom properties and filters.
* The upcoming events stylesheet is only loaded on pages that use the shortcode.
* Events hidden from event listings are no longer shown by the shortcode.
* All-day events no longer show a time range.
* English source strings, French translation included.

= 2.0.0 =

* Renamed to Alex TEC Components and split into the Upcoming Events and Single Event Hero modules.
