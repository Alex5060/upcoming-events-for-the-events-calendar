=== Upcoming Events for The Events Calendar ===
Contributors: aeeckhout
Tags: events, the events calendar, upcoming events, shortcode, event grid
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 4.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Upcoming events grid or list for The Events Calendar, filtered by any taxonomy, with featured events first.

== Description ==

Show the next events of [The Events Calendar](https://wordpress.org/plugins/the-events-calendar/) anywhere with a shortcode, as a card grid or a compact list.

* Filter by any taxonomy attached to events (categories, tags, your own), with an `AND` or `OR` relation between taxonomies.
* Featured events first, then the others by date.
* Events are fetched through The Events Calendar itself, so they follow its rules: an event stays listed until it ends, occurrences of recurring events (Events Calendar Pro) are listed individually, time zones are respected and events marked "Hide from event listings" are never shown.
* The stylesheet only loads on pages that show the events.

The Events Calendar 6.0 or later must be installed and active. Without it, the plugin stays inactive and an admin notice explains why.

Looking for a better single event page? See the companion plugin Event Pages for The Events Calendar.

This plugin is not developed by or affiliated with The Events Calendar, StellarWP or Liquid Web.

= Shortcode =

`[uetec_upcoming_events count="3" layout="grid"]`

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

`[uetec_upcoming_events layout="list" taxonomies="tribe_events_cat:workshops|post_tag:family" taxonomy_relation="OR"]`

= Customization =

Style the component with CSS custom properties (see the top of `assets/css/upcoming-events.css`) or override its views by copying them into your theme:

* `your-theme/upcoming-events-for-the-events-calendar/grid.php`
* `your-theme/upcoming-events-for-the-events-calendar/list.php`

Filters for developers:

* `uetec_wrapper_classes` and `uetec_button_classes`: CSS classes of the wrapper and of the button.
* `uetec_html`: rendered HTML.
* `uetec_repository`: The Events Calendar repository used to fetch the events, before the query runs.
* `uetec_view_path`: path of a view.

A theme can also register its own shortcode name with the same callback: `add_shortcode( 'my_events', 'uetec_render_upcoming_events' );`.

== Frequently Asked Questions ==

= Why is an event that already started still listed? =

Events stay listed until they end, as in The Events Calendar views. A one-day training from 9 am to 5 pm is listed until 5 pm.

= Does it work without The Events Calendar? =

No. The plugin only lists events from The Events Calendar.

== Changelog ==

= 4.0.0 =

* Renamed from Alex TEC Components to Upcoming Events for The Events Calendar. The single event hero moved to its own plugin, Event Pages for The Events Calendar.
* New shortcode name `[uetec_upcoming_events]`; the former `[alex-tec-upcoming-events]` is gone.
* Renamed functions, hooks, CSS classes and custom properties to the `uetec` prefix; theme view overrides move to `upcoming-events-for-the-events-calendar/`.

= 3.1.0 =

* Upcoming events are fetched through The Events Calendar repository: ongoing events stay listed until they end, recurring occurrences and time zones are handled by The Events Calendar.
* Requires The Events Calendar 6.0 or later.

= 3.0.0 =

* Theme-independent release with English source strings and a bundled French translation.
* `taxonomies` replaces the `cats` and `tags` attributes; new `time_format` attribute.
