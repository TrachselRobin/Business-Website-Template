# Website-Komponenten

Der Entwickler stellt die Seite unter **Seiten → Anpassen** zusammen. Jede Instanz besitzt eine eigene Kennung und damit eigene Inhalte. Die öffentliche Seite und die Vorschau verwenden dieselben Twig-Dateien. Das Dashboard lädt die Vorschau in einem iframe.

| Layout | Inhalt |
| --- | --- |
| intro | Überschrift und Einleitung |
| gallery | Drei Bilder nebeneinander |
| image_pair | Zwei Bilder nebeneinander |
| image_text | Bild links und Text rechts mit Link |
| text_image | Text links mit Link und Bild rechts |
| contrast | Durchgehendes Farbband mit Bild, Text und Link |
| cards | Drei Karten mit Bild, Titel, Text und Link |
| columns | Drei Textspalten |
| faq | Drei aufklappbare Fragen und Antworten |
| quote | Zitat mit Quellenangabe |
| call_to_action | Text mit Handlungsaufforderung |
| statistics | Drei Kennzahlen mit Beschreibung |
| social_links | Drei verlinkbare Bilder oder Icons mit Beschriftung |
| test | Bestehende Unternehmensvorstellung mit Kennzahl |

## Seiten für die Navigation

Das optionale Teiltemplate zeigt zuerst die Startseite und dann alphabetisch alle Unterseiten. Zum Einbinden oberhalb von `<main>` in `templates/website/home.html.twig` einfügen.

```twig
{% include 'website/_navigation.html.twig' %}
```

## Links in Komponenten

Das Feld `link` speichert pro Instanz ein eigenes Ziel. Möglich sind HTTP, HTTPS, lokale Pfade ab `/`, Sprungmarken, E-Mail- und Telefonlinks. Ein leeres Ziel zeigt nur die Beschriftung. Im Editor sind Beschriftung und Ziel separat bearbeitbar. Frei eingegebene Pfade werden bei URL-Änderungen nicht automatisch angepasst.

```twig
{% set label %}
    {% include 'components/fields/text.html.twig' with {field_key: 'label'} %}
{% endset %}
{% include 'components/fields/link.html.twig' with {field_key: 'url', label: label} %}
```

## Layout ergänzen

1. Layout und Felder in `src/Service/ContentDefinitionRegistry.php` registrieren. Für wiederholte Feldgruppen bietet sich `self::repeat()` an.
2. Unter `templates/components/layouts/` eine gleichnamige Twig-Datei anlegen. Die Felder erhalten `page_key`, `component_key` und `edit_mode` aus dem umgebenden Template.
3. Die CSS-Datei unter `assets/styles/website/layouts/` in `assets/styles/website/app.css` importieren. Für das Layout ausschliesslich die Website-Variablen verwenden.
4. Den Namen unter `layouts` in allen drei Übersetzungsdateien ergänzen.
5. In Vorschau und öffentlicher Ansicht prüfen. Bestehende Layout- und Feldkennungen nur mit Datenmigration ändern.
