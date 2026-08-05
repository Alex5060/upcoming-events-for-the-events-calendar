=== Alex TEC Components ===
Contributors: alex5060
Tags: events, the-events-calendar, shortcode, hero
Requires at least: 6.5
Requires PHP: 7.4
Stable tag: 2.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Composants réutilisables pour The Events Calendar.

== Description ==

L'extension regroupe deux fonctionnalités indépendantes :

* Upcoming Events : grille ou liste filtrable des prochains événements.
* Single Event Hero : en-tête uniforme pour les fiches événement créées avec l'éditeur de blocs.

The Events Calendar doit être installé et activé. Les modules restent inactifs
si cette dépendance manque.

== Shortcodes ==

Le shortcode principal est :

`[alex-tec-upcoming-events count="3" layout="grid"]`

Attributs disponibles :

* `count` : de 1 à 20.
* `taxonomies` : filtres `taxonomie:terme-1,terme-2|autre-taxonomie:terme`.
* `taxonomy_relation` : relation `AND` (par défaut) ou `OR` entre les taxonomies.
* `cats` : attribut déprécié, conservé pour les catégories TEC historiques.
* `tags` : slugs d'étiquettes séparés par des virgules.
* `heading` : titre affiché au-dessus du composant.
* `layout` : `grid` ou `list`.
* `date_format` : format de date WordPress.
* `show_excerpt` : `1` pour afficher l'extrait dans la grille.
* `featured_first` : `1` pour placer les événements mis en avant en tête.
* `button_url` et `button_label` : bouton optionnel.
* `class` : classes CSS supplémentaires.

Exemple avec une relation `OR` :

`[alex-tec-upcoming-events layout="list" count="3" taxonomies="pathologie:pr|tribe_events_cat:arbre-a-paroles" taxonomy_relation="OR" date_format="j F" class="clair-events--patho"]`

Ce shortcode affiche les événements correspondant à la pathologie `pr` ou à
la catégorie `arbre-a-paroles`.

`[alex_tec_events]` reste temporairement disponible comme alias de compatibilité.
Le thème enfant CLAIR peut enregistrer `[clair_events]` avec le même callback.

== Changelog ==

= 2.0.0 =

* Renommage en Alex TEC Components.
* Séparation en modules Upcoming Events et Single Event Hero.
* Ajout du shortcode neutre `[alex_tec_events]`.
* Conservation de `[clair_events]` et des classes CSS historiques.
* Intégration du hero dans le plugin avec priorité aux overrides de thème.
