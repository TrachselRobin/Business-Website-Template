# Packages

> Business Website Template · Symfony / Composer

Eine Übersicht nützlicher Packages für Firmenwebseiten, Blogs und Kontaktformulare. Alle Befehle werden im Projektverzeichnis ausgeführt. Viele Basispakete sind durch `--webapp` bereits installiert; prüfe zuerst `composer show --direct`.

## 1. Grundlagen

| Package | Beschreibung | Installation |
| --- | --- | --- |
| Twig | HTML-Templates, Layouts und Includes | `composer require symfony/twig-bundle` |
| Doctrine ORM | Datenbankzugriff über PHP-Entities | `composer require symfony/orm-pack` |
| Forms | Kontakt-, Login- und Adminformulare | `composer require symfony/form` |
| Validator | Validierung von Eingaben und Entities | `composer require symfony/validator` |
| Security | Anmeldung, Rollen und Zugriffskontrolle | `composer require symfony/security-bundle` |
| Mailer | E-Mails aus Kontaktformularen versenden | `composer require symfony/mailer` |
| CSRF | Schutz von Formularen gegen CSRF | `composer require symfony/security-csrf` |
| Translation | Mehrsprachige Webseiten | `composer require symfony/translation` |
| Monolog | Anwendungslogs | `composer require symfony/monolog-bundle` |
| AssetMapper | CSS und JavaScript ohne separaten Node-Build | `composer require symfony/asset-mapper` |
| Asset | URLs für statische Dateien | `composer require symfony/asset` |

## 2. Optionale Erweiterungen

| Package | Beschreibung | Installation |
| --- | --- | --- |
| UX Twig Component | Wiederverwendbare UI-Komponenten mit Properties | `composer require symfony/ux-twig-component` |
| UX Live Component | Interaktive Komponenten mit serverseitiger Logik | `composer require symfony/ux-live-component` |
| Stimulus | Kleine JavaScript-Controller | `composer require symfony/stimulus-bundle` |
| UX Turbo | Schnellere Navigation und partielle Aktualisierungen | `composer require symfony/ux-turbo` |
| EasyAdmin | Adminbereich für Blogartikel, Kunden und andere Entities | `composer require easycorp/easyadmin-bundle` |
| Tailwind Bundle | Tailwind CSS mit AssetMapper | `composer require symfonycasts/tailwind-bundle` |
| UX Icons | Icons in Twig-Templates | `composer require symfony/ux-icons` |
| Rate Limiter | Anfragen begrenzen, z. B. für Kontaktformulare | `composer require symfony/rate-limiter` |
| HTML Sanitizer | Nicht vertrauenswürdiges HTML bereinigen | `composer require symfony/html-sanitizer` |
| Markdown | Markdown-Inhalte als HTML rendern (Twig Markdown Extension) | `composer require twig/markdown-extra twig/extra-bundle league/commonmark` |
| HTTP Client | Externe APIs abrufen | `composer require symfony/http-client` |
| Sitemap Bundle | XML-Sitemap für Suchmaschinen | `composer require presta/sitemap-bundle` |

## 3. Entwicklung und Tests

| Package | Beschreibung | Installation |
| --- | --- | --- |
| MakerBundle | Controller, Entities und weitere Klassen generieren | `composer require --dev symfony/maker-bundle` |
| Debug Pack | Profiler und Debug-Werkzeuge | `composer require --dev symfony/debug-pack` |
| Test Pack | PHPUnit und Symfony-Testwerkzeuge | `composer require --dev symfony/test-pack` |
| Doctrine Fixtures | Beispieldaten für Entwicklung und Tests | `composer require --dev doctrine/doctrine-fixtures-bundle` |
| PHPStan | Statische PHP-Codeanalyse | `composer require --dev phpstan/phpstan` |

## 4. Empfehlung für dieses Template

- [ ] Vorinstallierte Pakete prüfen.
- [ ] Twig Components installieren, sobald wiederverwendbare UI-Bausteine benötigt werden.
- [ ] EasyAdmin nur hinzufügen, wenn ein CMS-/Adminbereich vorgesehen ist.
- [ ] Tailwind nur installieren, wenn das Projekt Tailwind statt reinem CSS verwendet.
- [ ] Kontaktformular serverseitig validieren, CSRF-Schutz und bei Bedarf Rate Limiting konfigurieren.

> Packages nur bei Bedarf installieren. Manche benötigen weitere Konfiguration oder bestimmte PHP-/Symfony-Versionen. Composer prüft die Kompatibilität; Installation allein aktiviert nicht jede gewünschte Funktion.

## Referenzen

- [Symfony Packages](https://symfony.com/packages)
- [Symfony Setup und Flex](https://symfony.com/doc/current/setup.html)
- [Symfony UX](https://ux.symfony.com/)
- [Symfony Bundles](https://symfony.com/bundles)
- [Packagist](https://packagist.org/)
