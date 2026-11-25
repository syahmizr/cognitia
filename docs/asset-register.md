# Cognitia asset register

Every third-party visual asset used in Cognitia, where it comes from, and the terms it is used under.
Add a row whenever an asset is added, and remove it when the asset is removed.

Last checked: 25 Nov 2026.

## Illustrations: Storyset

- Source: Storyset by Freepik, https://storyset.com/. Downloaded by the project owner as PNG.
- Licence: Storyset Terms of Use, https://storyset.com/terms (updated February 2022, checked 25 Nov 2026).
  - Free to use and modify (including colours) **on condition that every use credits Storyset**. Cognitia shows "Illustrations by Storyset" (linked to storyset.com) in the public footer, the app footer and the error page that uses one.
  - Using them without credit needs a Flaticon Premium subscription at the time of download.
  - Not allowed: distributing, reselling or renting the illustrations (or modified versions), putting them in another stock collection, using them in a logo or trademark, suggesting Storyset endorses Cognitia, or showing anyone in them in a negative light.
- Files are trimmed and resized to 900 px; the 2000 px originals stay in `photos-inbox/` (not committed).

| File in `public/images/illustrations/` | Original download | Scene key | Used on |
| --- | --- | --- | --- |
| `family-walk.png` | Family-rafiki | `family-welcome` | Learning Hub: Family learning; empty Journey on parent Home |
| `toddler-toys.png` | Happy baby-rafiki | `playing-together` | Learning Hub: What have you noticed?; empty observations |
| `toddler-blocks.png` | Baby-pana | `toddler-blocks` | Learning Hub: Child development |
| `toddler-crawling.png` | Baby-rafiki | `toddler-crawling` | Create child profile |
| `parent-calm.png` | Motherhood-bro | `parent-calm` | Learning Hub: "Worried about your child right now?" |
| `teddy.png` | Teddy bear-cuate | `teddy` | parent Home welcome |
| `sleeping-baby.png` | Sleeping baby-pana | `sleeping-baby` | Page not found (404) |

Background decorations (480 px, faint and still, wide screens only; `resources/views/components/ambient.blade.php`):

| File in `public/images/illustrations/` | Original download | Used on |
| --- | --- | --- |
| `bg-baby-shoes.png` | Baby shoes-pana | signed-in pages, left edge |
| `bg-teddy-blue.png` | Teddy bear-rafiki | signed-in pages, bottom right |
| `bg-rainbow-baby.png` | Happy baby-bro | public pages, left edge |
| `bg-teddy-green.png` | Teddy bear-bro | public pages, bottom left |
| `bg-teddy-coral.png` | Teddy bear-pana | public pages, right edge |

## Icons and small illustrations

| Asset | Source | Licence | Where the notice is kept |
| --- | --- | --- | --- |
| Interface icons (about 105) | with icons, https://withicons.com (`@withicons/static`) | MIT | `resources/views/flux/icon/WITHICONS-LICENSE.txt` |
| Pastel illustrations and animal avatars (35) | with icons, pastel style | MIT | same file; each file names its source |
| Fallback interface icons | Heroicons, bundled with Flux UI | MIT | `vendor/livewire/flux` |

## Photographs

| File | Source | Licence |
| --- | --- | --- |
| `public/images/landing/*.jpg` (5 photos) | Unsplash: Dragon Pan, kabita Darlami, AMONWAT DUMKRUT, Nguyen Mazic, Jerry Wang | Unsplash License (free to use, credit given on the landing page and Learning Hub) |

## Maps

| Asset | Source | Licence |
| --- | --- | --- |
| Map tiles (loaded only when a parent opens the map) | OpenStreetMap | ODbL; "© OpenStreetMap contributors" shown on the map |
| Map library | Leaflet | BSD-2-Clause |

## Original graphics

The infographics in `resources/views/learn/infographics/`, the illustrated scenes without a Storyset file (`x-scene`, built from the pastel illustrations above) and the background shapes are drawn for Cognitia and need no licence. Their wording comes from the sources listed on each Learning Hub guide.
