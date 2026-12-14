# Symfony & Composer Commands

> Business Website Template · Command Reference

Die Befehle gelten für Linux / WSL. Projektbezogene Befehle im Projektverzeichnis ausführen.

## 1. Wann welches Werkzeug?

| Werkzeug | Aufgabe | Beispiel |
| --- | --- | --- |
| Symfony CLI | Projekte erstellen, lokaler Server, PHP-Auswahl | `symfony server:start -d` |
| Composer | PHP-Packages installieren, aktualisieren und versionieren | `composer require symfony/mailer` |
| Symfony Console | Befehle innerhalb des konkreten Projekts | `php bin/console cache:clear` |

`Symfony CLI` und `Composer` sind Werkzeuge auf dem Rechner. Das Symfony-Framework ist eine Abhängigkeit des jeweiligen Projekts. `symfony console` und `php bin/console` führen grundsätzlich dieselben Projektbefehle aus; die CLI kann zusätzlich die ausgewählte PHP-Version und lokale Umgebungsvariablen verwenden.

## 2. Versionen prüfen

| Befehl | Bedeutung |
| --- | --- |
| `symfony -V` | Version der Symfony CLI, nicht des Frameworks |
| `php bin/console --version` | Symfony-Framework-Version des Projekts |
| `composer show symfony/framework-bundle` | Installierte Framework-Bundle-Version |
| `composer -V` | Composer-Version |
| `php -v` | PHP-Version der Shell |
| `symfony php -v` | PHP-Version, die Symfony CLI für das Projekt verwendet |
| `symfony local:php:list` | Verfügbare PHP-Versionen |
| `composer check-platform-reqs` | Prüft PHP-Version und Extensions |

Bei mehreren PHP-Versionen kann eine `.php-version` im Projekt die Auswahl der Symfony CLI festlegen, z. B. `8.4`. PHP muss bereits installiert sein. `symfony composer install` verwendet die von der CLI ausgewählte PHP-Version.

## 3. Projekte erstellen und starten

| Befehl | Bedeutung |
| --- | --- |
| `symfony new project --webapp` | Neues vollständiges Webprojekt, standardmässig aktuelle stabile Version |
| `symfony new project` | Minimales Projekt |
| `symfony new project --version=lts --webapp` | Aktuelle LTS-Version |
| `symfony new project --version="7.4.*" --webapp` | Bestimmte Versionsreihe |
| `composer install` | Dependencies eines geklonten Projekts installieren |
| `symfony server:start -d` | Lokalen Server im Hintergrund starten |
| `symfony server:stop` | Lokalen Server stoppen |
| `symfony server:status` | Serverstatus prüfen |
| `symfony server:log` | Serverlogs anzeigen |
| `symfony server:ca:install` | Lokale HTTPS-Zertifizierungsstelle installieren |

### Symfony in ein bereits geklontes leeres Repository kopieren

Symfony akzeptiert kein nichtleeres Zielverzeichnis, auch wenn es nur `.git` oder `.idea` enthält. Beispiel aus dem übergeordneten Ordner (der temporäre Ordner darf noch nicht existieren):

```bash
symfony new symfony-temp --webapp --no-git
rsync -av --exclude='.git' symfony-temp/ Business-Website-Template/
cd Business-Website-Template
php bin/console --version
```

Den temporären Ordner erst nach erfolgreicher Prüfung löschen. Bei bereits vorhandenen Projektdateien zuerst mögliche Überschreibungen prüfen.

## 4. Composer – Dependency Management

| Befehl | Bedeutung |
| --- | --- |
| `composer install` | Installiert exakt die Versionen aus `composer.lock`, sofern vorhanden |
| `composer update` | Aktualisiert alle Dependencies innerhalb der erlaubten Constraints |
| `composer update vendor/package` | Aktualisiert ein bestimmtes Package |
| `composer require vendor/package` | Installiert ein Package |
| `composer require --dev vendor/package` | Installiert ein reines Entwicklungspackage |
| `composer remove vendor/package` | Entfernt ein Package |
| `composer show --direct` | Zeigt direkte Dependencies |
| `composer outdated --direct` | Zeigt verfügbare Updates direkter Dependencies |
| `composer why vendor/package` | Zeigt, warum ein Package installiert ist |
| `composer why-not symfony/framework-bundle 7.4.0` | Zeigt Konflikte mit einer bestimmten Version (Beispiel) |
| `composer audit` | Prüft bekannte Sicherheitsprobleme |
| `composer validate` | Prüft Composer-Konfiguration |
| `composer dump-autoload` | Erzeugt Autoload-Dateien neu |
| `composer recipes` | Zeigt Symfony-Flex-Rezepte |

> `install` für geklonte Projekte und reproduzierbare Deployments; `update` nur, wenn du Dependencies bewusst aktualisieren möchtest. `composer.json`, `composer.lock` und `symfony.lock` versionieren.

## 5. Symfony-Version pro Projekt ändern

Die Version der CLI hat keinen direkten Einfluss auf die installierte Framework-Version. Neue Projekte erhalten standardmässig die aktuelle stabile Version, sofern die Voraussetzungen erfüllt sind. Bestehende Projekte bleiben bei ihren eigenen Constraints.

Beispiel: Wechsel auf die Symfony-7.4-Reihe.

1. Git-Commit erstellen und PHP-/Package-Kompatibilität prüfen.
2. In `composer.json` unter `extra.symfony.require` den Wert auf `7.4.*` setzen.
3. Auch die Constraints der betroffenen Framework-Komponenten in `require` und `require-dev` anpassen. UX-Bundles, MakerBundle und andere unabhängig versionierte Pakete nicht pauschal auf 7.4 setzen.
4. Dependencies neu auflösen und testen:

```bash
composer update "symfony/*" --with-all-dependencies
php bin/console cache:clear
php bin/console --version
php bin/phpunit
composer audit
```

Bei Konflikten die blockierenden Dependencies prüfen und gezielt anpassen. Major-Upgrades und Downgrades können Änderungen am Code und an Konfigurationsdateien erfordern. Datenbankmigrationen werden dadurch nicht automatisch rückgängig gemacht.

| Constraint | Bedeutung |
| --- | --- |
| `7.4.0` | Exakte Version |
| `7.4.*` | Beliebige Patch-Version der Reihe 7.4 |
| `^7.4` | Ab 7.4, aber unter 8.0 |
| `^8.0` | Ab 8.0, aber unter 9.0 |

CLI-Updates: Bei APT-Installation `sudo apt update` und `sudo apt install --only-upgrade symfony-cli`. Bei anderen Installationsarten den jeweiligen Updateweg nutzen. Composer als PHAR kann mit `composer self-update` aktualisiert werden (abhängig von Installationsart und Berechtigungen).

## 6. Symfony Console – Entwicklung

| Befehl | Bedeutung |
| --- | --- |
| `php bin/console list` | Alle verfügbaren Befehle |
| `php bin/console cache:clear` | Cache leeren |
| `php bin/console debug:router` | Alle Routen anzeigen |
| `php bin/console debug:container` | Services anzeigen |
| `php bin/console debug:twig` | Twig-Funktionen und Filter anzeigen |
| `php bin/console lint:twig templates/` | Twig-Syntax prüfen |
| `php bin/console lint:yaml config/` | YAML-Syntax prüfen |
| `php bin/console make:controller` | Controller generieren |
| `php bin/console make:entity` | Entity erstellen oder erweitern |
| `php bin/console make:form` | FormType generieren |
| `php bin/console make:command` | Eigenen Console-Befehl erstellen |
| `php bin/console make:user` | Benutzerklasse generieren |
| `php bin/console make:twig-component` | Twig-Komponente generieren (mit UX Twig Component) |

Maker-Befehle benötigen das MakerBundle. Weitere Befehle hängen von den installierten Bundles ab. Hilfe: `php bin/console <command> --help`.

## 7. Doctrine – Datenbank

Zuerst `DATABASE_URL` in `.env.local` konfigurieren. Echte Zugangsdaten nicht committen.

| Befehl | Bedeutung |
| --- | --- |
| `php bin/console doctrine:database:create` | Datenbank erstellen |
| `php bin/console make:migration` | Migration aus Entity-Änderungen generieren |
| `php bin/console doctrine:migrations:migrate` | Offene Migrationen ausführen |
| `php bin/console doctrine:migrations:status` | Migrationsstatus prüfen |
| `php bin/console doctrine:schema:validate` | Mapping und Schema validieren |
| `php bin/console doctrine:fixtures:load --append` | Fixtures hinzufügen (benötigt FixturesBundle) |

> Migrationen vor dem Ausführen prüfen. Fixtures ohne `--append` können bestehende Daten löschen. Vor produktiven Änderungen Backups erstellen.

## 8. Frontend – AssetMapper

| Befehl | Bedeutung |
| --- | --- |
| `php bin/console debug:asset-map` | Asset-Zuordnung anzeigen |
| `php bin/console importmap:require PACKAGE` | JavaScript-Package hinzufügen |
| `php bin/console importmap:install` | Importmap-Abhängigkeiten herunterladen |
| `php bin/console asset-map:compile` | Assets für Produktion kompilieren |

## 9. Tests und Deployment

```bash
# Tests (mit Symfony PHPUnit-Setup)
php bin/phpunit

# Produktionsabhängigkeiten installieren
APP_ENV=prod composer install --no-dev --optimize-autoloader

# Produktionsassets und Cache vorbereiten
APP_ENV=prod php bin/console asset-map:compile
APP_ENV=prod APP_DEBUG=0 php bin/console cache:clear
```

Produktionsvariablen und Secrets müssen vorher gesetzt sein. Je nach Projekt sind weitere Schritte nötig, insbesondere geprüfte Datenbankmigrationen, Webserver-Konfiguration und Dateirechte. Der lokale Symfony-Server ist nicht für Produktion gedacht.

## Referenzen

- [Symfony CLI](https://symfony.com/doc/current/setup/symfony_cli.html)
- [Symfony Setup](https://symfony.com/doc/current/setup.html)
- [Symfony Console](https://symfony.com/doc/current/console.html)
- [Composer CLI](https://getcomposer.org/doc/03-cli.md)
- [Doctrine](https://symfony.com/doc/current/doctrine.html)
- [AssetMapper](https://symfony.com/doc/current/frontend/asset_mapper.html)
