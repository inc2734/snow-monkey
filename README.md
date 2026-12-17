# Snow Monkey

![CI](https://github.com/inc2734/snow-monkey/workflows/CI/badge.svg)

Premium WordPress theme by Monkey Wrench

* GitHub: https://github.com/inc2734/snow-monkey/
* Contributors: https://github.com/inc2734/snow-monkey/graphs/contributors

## Requirements
* WordPress 5.5
* PHP 5.6+

## Browser support
* IE11 + Modern browser

## Directory structure
```
themes/snow-monkey
├─ app                  # Setup theme
├─ page-template        # Custom page templates
├─ templates
│  ├─ layout            # Layout templates
│  ├─ view              # View templates
│  ├─ static            # Static view templates
│  └─ widget            # Templates for WP Awesome Widgets
├─ style.css            # Theme meta information
├─ index.php
├─ functions.php
├─ ...
├─ .gitignore
```

## Third-party resources

### Font Awesome
* Icon License: CC BY 4.0
* Font License: SIL OFL 1.1
* Code License: MIT License
* Source: https://fontawesome.com/license/free

`npm run css:fontawesome` builds shared SVG masks and two stylesheets. `fontawesome.css` uses the same icons as the lightweight JavaScript bundle, and `fontawesome-all.css` includes all Font Awesome Free icons. Keep the SVG files beside the stylesheets. If a CDN serves the icons from another origin, configure its SVG responses to allow the site's origin via `Access-Control-Allow-Origin`.

### Basis (Sass/CSS framework)
* License: MIT License
* Source: https://sass-basis.github.io/

### slick
* License: MIT License
* Source: http://kenwheeler.github.io/slick/

### FLOCSS
* Source: https://github.com/hiloki/flocss

### Noto Sans Japanese
* Font License: SIL Open Font License (OFL)
* Font License URI: https://scripts.sil.org/cms/scripts/page.php?site_id=nrsi&id=OFL
* Source: https://fonts.google.com/noto/specimen/Noto+Sans+JP

### Noto Serif Japanese
* Font License: SIL Open Font License (OFL)
* Font License URI: https://scripts.sil.org/cms/scripts/page.php?site_id=nrsi&id=OFL
* Source: https://fonts.google.com/noto/specimen/Noto+Serif+JP

### M PLUS 1p
* Font License: SIL Open Font License (OFL)
* Font License URI: https://scripts.sil.org/cms/scripts/page.php?site_id=nrsi&id=OFL
* Source: https://fonts.google.com/specimen/M+PLUS+1p

### M PLUS Rounded 1c
* Font License: SIL Open Font License (OFL)
* Font License URI: https://scripts.sil.org/cms/scripts/page.php?site_id=nrsi&id=OFL
* Source: https://fonts.google.com/specimen/M+PLUS+Rounded+1c

### BIZ UDPGothic
* Font License: SIL Open Font License (OFL)
* Font License URI: https://scripts.sil.org/cms/scripts/page.php?site_id=nrsi&id=OFL
* Source: https://fonts.google.com/specimen/BIZ+UDPGothic

### BIZ UDPMincho
* Font License: SIL Open Font License (OFL)
* Font License URI: https://scripts.sil.org/cms/scripts/page.php?site_id=nrsi&id=OFL
* Source: https://fonts.google.com/specimen/BIZ+UDPMincho
