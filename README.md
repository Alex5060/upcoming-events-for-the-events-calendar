# Alex TEC Components

Extension WordPress privée regroupant des composants réutilisables pour
[The Events Calendar](https://wordpress.org/plugins/the-events-calendar/).

## Modules

- `modules/upcoming-events` : shortcode `[alex-tec-upcoming-events]` et alias
  de compatibilité `[alex_tec_events]`.
- `modules/single-event-hero` : données, vue, styles et override ciblé de la
  fiche événement avec éditeur de blocs.

Chaque fonctionnalité possède son propre bootstrap, ses classes, ses vues et
ses assets afin de pouvoir être extraite ultérieurement.

## Filtrage des événements

Les taxonomies sont combinées avec `AND` par défaut. La relation `OR` peut être
demandée explicitement :

```text
[alex-tec-upcoming-events
    layout="list"
    count="3"
    taxonomies="pathologie:pr|tribe_events_cat:arbre-a-paroles"
    taxonomy_relation="OR"
    date_format="j F"
    class="clair-events--patho"
]
```

Cet exemple affiche les événements correspondant à la pathologie `pr` ou à la
catégorie `arbre-a-paroles`.

## Compatibilité

Le thème enfant CLAIR conserve le shortcode `[clair_events]` comme alias du
même moteur de rendu. Le plugin conserve aussi temporairement
`[alex_tec_events]`, ainsi que les principales classes CSS `clair-*`, le filtre
`clair_event_hero_data` et la fonction `clair_render_event_hero()`.

Un thème qui fournit déjà son propre fichier
`tribe/events/single-event-blocks.php` reste prioritaire.
