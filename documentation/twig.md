# Twig Components

> Business Website Template · Wiederverwendbare Webseiten-Bausteine

**Status:** Platzhalter / Komponentenbibliothek in Planung. Die unten genannten Komponenten sind noch nicht implementiert.

## 1. Ziel

Eine Seite soll aus frei kombinierbaren Bausteinen bestehen. Das Layout und Styling eines Bausteins werden einmal definiert; Inhalte wie Bilder, Texte und Links werden beim Rendern übergeben.

## 2. Geplante Ordnerstruktur

```text
templates/
├── base.html.twig
├── pages/
│   └── index.html.twig
└── components/
    ├── layout/
    ├── sections/
    └── ui/
assets/
├── styles/
└── images/
```

## 3. Komponentenbibliothek (geplant)

| Komponente | Zweck | Geplante Parameter | Status |
| --- | --- | --- | --- |
| Navbar | Navigation | `logo`, `links` | Offen |
| Hero | Grosser Einstiegsbereich | `title`, `text`, `image`, `button` | Offen |
| CardGrid | Drei oder mehr Boxen mit Bild und Text | `title`, `cards`, `columns` | Offen |
| ImageText | Bild neben Text | `image`, `title`, `text`, `reverse` | Offen |
| CallToAction | Handlungsaufforderung | `title`, `text`, `button` | Offen |
| Testimonials | Kundenstimmen | `items` | Offen |
| FAQ | Häufige Fragen | `items` | Offen |
| BlogGrid | Übersicht von Blogartikeln | `posts` | Offen |
| Contact | Kontaktinformationen und Formular | `title`, `form`, `address` | Offen |
| Footer | Kontakt, Links, rechtliche Seiten | `links`, `company` | Offen |

## 4. Geplante Verwendung

### Variante A – Native Twig Includes (ohne zusätzliches Package)

Die folgende Syntax zeigt nur die geplante Nutzung. Die referenzierten Templates müssen zuerst erstellt werden.

```twig
{% extends '../templates/base.html.twig' %}

{% block body %}
    {{ include('components/sections/hero.html.twig', {
        title: 'Willkommen',
        text: 'Ihr Partner für professionelle Dienstleistungen.',
        image: 'images/hero.jpg'
    }, with_context: false) }}

    {{ include('components/sections/card_grid.html.twig', {
        title: 'Unsere Dienstleistungen',
        columns: 3,
        cards: [
            {image: 'images/service-1.jpg', title: 'Beratung', text: 'Individuelle Lösungen.'},
            {image: 'images/service-2.jpg', title: 'Planung', text: 'Alles aus einer Hand.'},
            {image: 'images/service-3.jpg', title: 'Umsetzung', text: 'Zuverlässig und effizient.'}
        ]
    }, with_context: false) }}
{% endblock %}
```

`with_context: false` verhindert, dass die Komponente automatisch sämtliche Variablen der Seite übernimmt. Die benötigten Werte werden explizit übergeben.

### Variante B – Symfony UX Twig Components

Optional installieren:

```bash
composer require symfony/ux-twig-component
```

Geplante alternative Verwendung (erst nach Implementierung der Komponenten):

```twig
<twig:Hero title="Willkommen" text="Ihr Partner für professionelle Dienstleistungen." />
<twig:CardGrid :cards="services" :columns="3" />
```

UX Twig Components eignen sich insbesondere für Bausteine mit definierten Properties, Standardwerten oder eigener Logik. Für einfache statische Abschnitte reichen native Includes oft aus.

## 5. Dokumentationsvorlage für neue Komponenten

Diesen Abschnitt pro implementierter Komponente ergänzen:

```markdown
### ComponentName

**Status:** Planned / Implemented
**Datei:** `templates/components/...`
**Beschreibung:** ...

| Parameter | Typ | Standardwert | Pflicht | Beschreibung |
| --- | --- | --- | --- | --- |
| title | string | – | Ja | Überschrift |

**Verwendungsbeispiel:** ...
```

## 6. Konventionen

- Inhalte über Parameter übergeben, nicht im Komponenten-Template fest einbauen.
- Komponenten unabhängig von einer konkreten Kundenseite halten.
- Bilder über `asset()` referenzieren und sinnvolle Alt-Texte bereitstellen.
- Interne Links nach Möglichkeit über `path()` erzeugen.
- Twig-Autoescaping beibehalten; `raw` nur für vertrauenswürdiges bzw. bereinigtes HTML verwenden.
- Komponenten responsiv und barrierearm gestalten.
- Beispiele und Parameter ergänzen, sobald ein Baustein tatsächlich implementiert wurde.

## Referenzen

- [Twig Templates in Symfony](https://symfony.com/doc/current/templates.html)
- [Symfony UX Twig Components](https://symfony.com/doc/current/ux-twig-component/index.html)
