# Seiten und Einladungen

## Bestehendes WSL-Projekt aktualisieren

Sichere Datenbank und Uploads. Kopiere die Projektdateien ins bestehende Verzeichnis und behalte die lokale Konfiguration. Führe im Projektverzeichnis folgende Befehle aus.

```bash
composer install
php bin/console doctrine:migrations:migrate
php bin/console cache:clear
php bin/console importmap:install
```

Die neue Migration ergänzt die vorhandene Tabelle `cms_page`. Die Startseite bleibt unter `/` erreichbar. Ihre bisherigen Felder behalten die Kennungen `about_company` und `our_team`.

## Bedienung

| Funktion | Admin | Entwickler |
| --- | --- | --- |
| Seiten öffnen | Startseite im Editor | Tabelle mit Seiten und URLs |
| Untermenü einer Seite | Inhalte bearbeiten | Inhalte bearbeiten |
| Seiten anlegen und umbenennen, URL ändern | Nein | Ja |
| Komponenten hinzufügen, verschieben und entfernen | Nein | Ja |
| Benutzerliste und Einladungen | Nein | Ja |

Unter **Seiten** einen Namen und einen Pfad wie `ueber-uns` eingeben. Neue Seiten sind sofort öffentlich und zunächst leer. Über **Anpassen** die Komponenten zusammenstellen. Ein Klick auf den Seitennamen öffnet den Editor. Der URL-Pfad darf Kleinbuchstaben, Ziffern und einzelne Bindestriche enthalten. Die Adresse der Startseite bleibt fest. Bei einer URL-Änderung aktualisiert sich die Navigation. Für alte URLs entstehen keine automatischen Weiterleitungen.

Die Reihenfolge der Komponenten wird unabhängig von ihren Kennungen gespeichert. Entfernen nimmt die Instanz aus der Seite. Ihre Felder und hochgeladenen Dateien bleiben gespeichert. Eine neu hinzugefügte Komponente erhält immer eine neue Kennung.

Der Editor speichert Änderungen beim Verlassen eines Felds. Alt+Rücktaste setzt das aktive Feld auf den Standardwert zurück. Für Bilder sind JPEG, PNG und WebP bis 10 MB und 40 Megapixel vorgesehen. Uploads ausschliesslich als statische Dateien ausliefern. Alle Sprachversionen der Verwaltungsoberfläche bearbeiten dieselben Website-Inhalte.

## Einladungen

Unter **Entwickler → Einladungslinks → Aktiv** eine E-Mail-Adresse eingeben und **Admin einladen** wählen. Den Link sofort kopieren und selbst zustellen. Automatischer Mailversand ist nicht eingerichtet. Kopieren über die Zwischenablage funktioniert unter HTTPS oder lokal. Alternativ das ausgewählte Feld manuell kopieren.

Der Link wird einmal angezeigt. Eine neue Einladung oder das Verlassen der Seite entfernt die Anzeige. In der Datenbank steht nur der Hash. Nach 24 Stunden oder nach der Aktivierung ist der Link ungültig. Nur offene Links lassen sich löschen. Das noch nicht aktivierte Konto bleibt erhalten und kann erneut eingeladen werden. Aktive Konten und Entwickler lassen sich über dieses Formular nicht einladen. Entwicklerkonten werden weiterhin über den vorhandenen Konsolenbefehl angelegt.

## Prüfung

```bash
make check
php bin/console lint:twig templates
php bin/console lint:yaml translations
php bin/console lint:container
php bin/console doctrine:schema:validate
```
