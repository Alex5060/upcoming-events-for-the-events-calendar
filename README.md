# Alex TEC Components

Extension WordPress privée regroupant des composants réutilisables pour
[The Events Calendar](https://wordpress.org/plugins/the-events-calendar/).

## Modules

- `modules/upcoming-events` : shortcodes `[alex_tec_events]` et `[clair_events]`.
- `modules/single-event-hero` : données, vue, styles et override ciblé de la
  fiche événement avec éditeur de blocs.

Chaque fonctionnalité possède son propre bootstrap, ses classes, ses vues et
ses assets afin de pouvoir être extraite ultérieurement.

## Compatibilité

La version 2.0.0 conserve le shortcode `[clair_events]`, les principales
classes CSS `clair-*`, le filtre `clair_event_hero_data` et la fonction
`clair_render_event_hero()`.

Un thème qui fournit déjà son propre fichier
`tribe/events/single-event-blocks.php` reste prioritaire.
