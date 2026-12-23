# HTML, CSS – kaks õppetööd

## 1. Veebilehe HTML/CSS kujunduse järgi
Ava `landing/index.html` brauseris. Kujunduse redigeeritav vektorversioon on `landing/figma-layout.svg`; selle saab Figma lõuendile importida. Tegemist ei ole .fig-failiga ega Figma jagamislingiga. Kujundus on uus KINO teema, mitte varasema Figma faili koopia.
HTML sisaldab head/body/meta, pealkirju, lõike, span/div/a, kommentaare, järjestatud ja järjestamata loendeid. CSS kasutab välist stiilifaili, sisemist style elementi, inline-stiili, värve, taustu, margin/padding/border ning box-sizing.
Test: Chromium, 1440 ja 390 pikslit: põhielemendid, ankrulink, horisontaalse kerimise puudumine, JavaScripti vigade puudumine.

## 2. Isiklik veebileht WordPressis
`wordpress/kino-notes/` on kohandatud WordPressi teema lähtekood. Installitava ZIP-i saab luua käsuga `cd wordpress && zip -r kino-notes.zip kino-notes`. Kolm lehte (Avaleht, Projektid, Minust) on sisuhalduses loodud, menüü ja avaleht seadistatud. Demo kasutab päris WordPress 6.8 ja PHP 8.3, mitte staatilist HTML-i.

### Kohalik demo WordPress Playgroundiga
Ava terminal selles kaustas, paigalda Node.js 20.18+ ning käivita:
```sh
npx @wp-playground/cli@3.1.72 server --wp=6.8 --php=8.3 --port=9421 --mount="$(pwd)/wordpress/kino-notes:/wordpress/wp-content/themes/kino-notes" --blueprint="$(pwd)/wordpress/blueprint.json"
```
Ava http://127.0.0.1:9421/. Blueprint aktiveerib teema, loob lehed ja menüü. Alternatiiv: uues WordPressis paigalda ZIP teema ja käivita WP-CLI abil `wp eval-file /path/to/wordpress/setup.php` pärast teema aktiveerimist. Ära käivita setup.php olemasoleval tootmissaidil, kuna see muudab avalehe ja menüü seadeid.

Test: päris WordPressi server tagastas HTTP 200; avaleht, Projektid ja Minust avanesid menüü kaudu, mobiilis puudus horisontaalne kerimine. Avalikku hostingu URL-i ei ole loodud.
