# Prüf-Doku App

Softwareprojekt der CENEOS GmbH – entwickelt für die Firmengruppe Koenigsbl.au.

Dieses Projekt stellt eine Verwaltungsoberfläche für die Dokumentation von Prüfungen bereit. Der aktuelle Schwerpunkt liegt auf Elektroprüfungen nach DGUV Vorschrift 3. Die Anwendung basiert auf PHP, nutzt RedBeanPHP als ORM und bindet weiterhin ein Keycloak/OpenID-Connect-Login ein (u. a. `login.koenigsbl.au`). Eine frühere Moodle-Integration wurde entfernt.

## Features

- Die Strukturübersicht zeigt Kunden und Standorte mit Prüfungen. Die Kundensuche findet auch Einträge ohne Prüfungen. Bearbeitungsformulare und Fotos werden beim Öffnen geladen.

- Profil- und importierte Berichtsunterschriften werden mit transparentem hellem Papierhintergrund dargestellt; Originaldateien bleiben erhalten.

- Rechnungsbezogene Sammel-PDFs werden aus Abrechnung mit gültiger Sitzung gestartet und enthalten ausschließlich die aktiven, abgeschlossenen Prüfungen der betreffenden Rechnung.
- Offene Prüfungen, Abrechnungsfreigaben und die Betragsvorschau werden in der Prüfapp vorbereitet. Erst beim Erstellen eines Rechnungsentwurfs öffnet sich dessen Nachweis in der zentralen Abrechnung.
- Prüfungsabrechnung mit chronologischer Betragsvorschau je Rechnungsempfänger und Leistungsjahr (standardmäßig über 500 und unter 1.000 Euro brutto); fehlende Abrechnungsfreigaben werden mit direktem Prüflink erklärt.
- Anmeldung per OpenID Connect (Keycloak)
- Verwaltung von Prüfaufträgen inklusive Einstellungen und Verknüpfungen
- Import, Export und Druck von Listen (z. B. Prüfobjekte/Teilnehmende)
- Optionale Erfassung der zugehörigen Firma für Datensätze
- Wiederverwendbare Datenflüsse für strukturierte Dokumentationsprozesse
- HTMX-basierte Oberfläche mit Bootstrap-Layout und Tabulator-Tabellen
- Verständliche Fehlerseite mit Rückwegen für nicht verfügbare Prüfungslinks
- Gemeinsame CENEOS-Base-Linkfelder für Impressum/Datenschutz und sticky Tabellenköpfe
- Zentrale Hilfe- und Ablaufseite für den Prüfprozess
- Prüfberichte als A4-Writer-Dokumente mit Mandantenbranding, festen
  Tabellenbreiten, Prüfschritten, Ergebnismarkierung und Unterschriftsbereich
- Persönliche Prüfbericht-Unterschrift im lokalen Benutzerprofil; historische
  Phoenix-Unterschriften bleiben bei Altberichten vorrangig erhalten
- Erst- und Folgeunterweisungen werden im Benutzerprofil mit Datum, Thema und
  internen Notizen dokumentiert
- Hintergrundaufgaben können aus der Audit-Ansicht abgebrochen werden; laufende
  Migrationen bleiben bewusst geschützt
- Fertige Exporte stehen in einer persönlichen Downloadübersicht und im
  Benachrichtigungsmenü der Navigation bereit
- Alle längeren Exporte, Berichtsaufbereitungen, Migrationen und Importe
  verwenden dieselbe datenbankgestützte Hintergrundqueue. Der Fortschritt wird
  nach jeder abgeschlossenen Einheit gespeichert und im nächsten Cron-Lauf
  fortgesetzt, statt erneut am Anfang zu beginnen.
- Importläufe erscheinen zusammengefasst im Audit; die einzelnen importierten,
  aktualisierten oder übersprungenen Datensätze bleiben dort filterbar erhalten.
- Zeitbudget, Arbeitsschrittgröße, Worker-Lease sowie FIFO-Grenzen für Cron- und
  Audit-Protokolle werden in der Superadmin-Konfiguration gepflegt.

- Mandantenfähiges Branding mit zentraler Mandantenpräsentation aus CENEOS Base; URL-Präfixe und genaue Hosts wählen den Mandanten, Hosts wie `pruef.ceneos.net` verwenden standardmäßig CENEOS
- Individuelle Navigationsfarben pro Mandant
- Gemeinsame Ansicht „Audit & Revisionen“ für fachliche Ereignisse und ReBean-Datenänderungen
- Administratorische Benutzerübersicht inklusive Rollenzuweisung und Keycloak-Verlinkung
- Schnellzugriff auf die persönliche Keycloak-Account-Seite über das Benutzermenü

Die Abrechnungsübersicht zählt mehrfach zugeordnete Geräte je Rechnung mit einer
voraggregierten, für SQLite und MariaDB geeigneten Abfrage. Nur aktive Zuordnungen
fließen in die Geräte- und Prüfungsanzahl ein.

## Fachliche Ausrichtung

- **Jetzt:** Dokumentation von Elektroprüfungen nach DGUV Vorschrift 3.
- **Prüfarten:** Geräte bleiben einheitlich; Elektroprüfungen und Leiter-/Trittprüfungen sind getrennte, versionierte Prüftypen. Typbezogene Gerätedaten werden bei der Prüfung abgefragt, am Gerät fortgeschrieben und als Snapshot mit dem Ergebnis gespeichert.
- **Befähigungen:** Die Berechtigung für eine Prüftyp kann über konfigurierbare Nachweise, Unterweisungen und Superadmin-Bestätigungen abgesichert werden. Aktivierte Anforderungen werden serverseitig vor dem Anlegen und Abschließen geprüft.
- **Unterweisungsnachweise:** Ein PDF-Nachweis kann gezielt einer oder mehreren Prüfarten zugeordnet werden. Er erfüllt nur die zugeordneten Unterweisungsanforderungen; Profil, Login-Hinweise und die Auswahl „Neue Prüfung“ verwenden dieselbe serverseitige Berechtigungsprüfung.
- **Fotodokumentation:** Geräte, Prüfungen und Mängel können optional mit Fotos dokumentiert werden. Typenschildfotos lassen sich über den konfigurierten KI-Anbieter auswerten; Felder werden ausschließlich nach ausdrücklicher Übernahme in Stammdaten geschrieben.
- **Mehrere Prüf-Speicherplätze:** Geräte mit mehreren Netzteilen können mehrere Speicherplatznummern mit je einem optionalen Kommentar hinterlegen. Zusätzliche Zeilen werden im Geräteformular per HTMX ergänzt, ohne andere Eingaben neu zu laden.
- **Prüf-Companion:** Ein Desktop-Prüfplatz kann für einen Arbeitstag (acht Stunden) mit einem mobilen Browser gekoppelt werden. Das Smartphone überträgt Barcode-Scans und Fotos direkt an die jeweilige Prüfung; die Kopplung lässt sich jederzeit trennen. Abgelaufene oder getrennte Verbindungen zeigen eine Wiederverbindungsseite mit QR-Code-Anleitung, auch nach fehlgeschlagenen mobilen Übertragungen.
- **Mängel und Hinweise:** Grüne Hinweise sowie orange/rote Mängel werden dem Gerät zugeordnet. Orange Mängel erhalten eine Nachverfolgungsfrist, rote Mängel markieren das Gerät als gesperrt; ein fehlgeschlagener Bericht bleibt erzeugbar und abrechenbar.
- **Bestehend:** Die Authentifizierung über Keycloak und `login.koenigsbl.au` bleibt unverändert nutzbar.

## Rollen und Berechtigungen

- **Administrator/in** – Vollzugriff auf alle Einstellungen, inklusive Nutzerverwaltung sowie Mandanten & Branding.
- **Editor/in** – Kann Kurse und Teilnehmerdaten anlegen und bearbeiten, hat jedoch keinen Zugriff auf Nutzer-, Firmen- oder Systemeinstellungen.
- **Kundenzugang** – Sieht ausschließlich zugeordnete Kunden und optional deren Unterkunden; in Prüfungsansichten werden nur abgeschlossene Ergebnisse freigegeben.
- **Betrachter/in** – Darf Kurse und Teilnehmer*innen einsehen, aber keine Änderungen vornehmen.


## Voraussetzungen

- PHP 8.1 oder höher mit SQLite-Unterstützung
- Composer für PHP-Abhängigkeiten
- Node.js (empfohlen LTS) und npm für Frontend-Abhängigkeiten

## Installation

1. Dieses Repository und `ceneos-php-base` als benachbarte Verzeichnisse
   klonen (`pruefapp/` und `ceneos-php-base/`).
2. Abhängigkeiten installieren:
   ```bash
   composer install
   npm install
   ```
3. Datenbankverzeichnis anlegen (falls nicht automatisch erzeugt) und sicherstellen, dass der PHP-Prozess Schreibrechte besitzt.
4. Webserver konfigurieren oder die eingebaute PHP-Entwicklungsumgebung nutzen:
   ```bash
   php -S localhost:8000 index.php
   ```

## Historischer Rechnungsabgleich

Importierte Rechnungen übernehmen den Leistungszeitraum aus den SevDesk-Lieferdaten.
Historische Sammelregie wird getrennt von den ursprünglichen Prüfminuten zugeordnet.
Ausdrücklich genehmigte, nicht mehr einzeln belegbare Rechnungsstückzahlen werden als
historischer Mengenausgleich mit Begründung und Freigabedatum sichtbar ausgewiesen;
sie erzeugen keine zusätzlichen Geräte oder Prüfungen. Solche Rechnungen heißen
„historisch ausgeglichen“ und bleiben von vollständig belegten Zuordnungen unterscheidbar.

## Leiterprüfung und importierte Messverfahren

Leiterprüfungen verwenden einen versionierten Katalog für Sicht- und Funktionsprüfung.
Grundlegende Bauteile müssen bewertet werden; bauartabhängige Teile können mit
Begründung als nicht zutreffend dokumentiert werden. Bestehende Antworten und
abgeschlossene Katalogversionen werden beim Einführen neuer Prüfpunkte nicht ersetzt.
Die Bearbeitung zeigt den Bewertungsstand und konkrete offene Angaben.

BENNING-Messdaten behalten ihr Messverfahren: vorhandener Ersatzableitstrom (IEA)
wird mit dem zur Schutzklasse gehörenden Grenzwert bewertet, statt einen zusätzlich
nicht aufgenommenen IPE-/Berührungsstromwert zu verlangen. Eine ausdrücklich im
Messdatensatz enthaltene Schutzklasse wird bei Einzelspeicher-Importen übernommen.

## Entwicklung

- Der Einstiegspunkt befindet sich in `index.php`, der Router ist unter `lib/router.php` implementiert.
- Business-Logik findet sich in den Controllern im Verzeichnis `controllers/` sowie in den zugehörigen Templates unter `templates/`.
- Weitere Hilfsfunktionen liegen im Verzeichnis `lib/`.
- Die Filter von Geräteübersicht und Abrechnung werden gemeinsam serverseitig über
  `lib/filter_renderer.php` erzeugt. Beide Ansichten unterstützen dieselben
  Struktur-, Zeitraum- und Abrechnungsfilter; HTMX aktualisiert nur den jeweiligen
  Inhaltsbereich und die URL bleibt dabei synchron.
- Frontend-Assets (Bootstrap, HTMX, Font Awesome, Tabulator) werden via npm verwaltet und liegen unter `public/`.

## Konfiguration

Die Anwendung lädt beim Start standardmäßig die externe Datei
`/var/www/config/pruefapp.php`, wenn das Projekt unter
`/var/www/html/pruefapp` liegt. Der Pfad liegt damit außerhalb des
Document-Roots und des Git-Repositories. Die Datei muss ein PHP-Array zurückgeben und insbesondere
die OIDC-Zugangsdaten enthalten:

```php
<?php

return [
    'APP_STORAGE_NAMESPACE' => 'pruefapp',
    'APP_OIDC_ISSUER_URL' => 'https://login.example.org/realms/example',
    'APP_OIDC_CLIENT_ID' => 'pruefapp',
    'APP_OIDC_CLIENT_SECRET' => 'lokales-secret',
];
```

Die Datei sollte nur für den betreibenden Benutzer und den Webserver lesbar
sein. Installationsspezifische Werte und Secrets gehören nicht ins Repository.

Das Secret für die ausschließlich technische, JSON-basierte Prüfungsdiagnose
wird in der Superadmin-Konfiguration unter „Technischer Debug-Zugang“ erzeugt
und verwaltet. `PRUEFAPP_API_DEBUG_SECRET` bleibt ausschließlich ein
Installations-Fallback. Der Endpunkt
`/pruefapp/api/debug/inspection?q=<Nummer>` akzeptiert das Geheimnis nur im
Header `X-Api-Debug-Secret`; er ist nicht für Browser-Links oder die allgemeine
Anwendungsoberfläche bestimmt. Mit `summary=candidate-match` zeigt er für die
gefundenen manuellen Prüfungen die zugehörigen Zeilen des neuesten
Kandidatenlaufs einschließlich CSV-/ODS-Quelldaten an.

### Keycloak

- `APP_KEYCLOAK_ADMIN_CONSOLE_BASE_URL` – optionaler Direktlink zur Keycloak-Admin-Oberfläche eines Realms. Falls nicht gesetzt, wird die URL aus `APP_KEYCLOAK_SERVER_URL` und `APP_KEYCLOAK_REALM` abgeleitet; für die Standard-Konfiguration der Königsblau-Instanz wird automatisch `https://keycloak.koenigsbl.au` verwendet. Die URL kann alternativ im Backend unter „Konfiguration“ hinterlegt werden.
- `APP_KEYCLOAK_ACCOUNT_CONSOLE_BASE_URL` – optionaler Direktlink zur Keycloak-Account-Oberfläche für Nutzer*innen. Falls nicht gesetzt, wird die URL aus `APP_KEYCLOAK_SERVER_URL` und `APP_KEYCLOAK_REALM` abgeleitet; für die Standard-Konfiguration der Königsblau-Instanz wird automatisch `https://keycloak.koenigsbl.au` verwendet. Die URL kann alternativ im Backend unter „Konfiguration“ hinterlegt werden.
- `APP_KEYCLOAK_SERVER_URL` – Basis-URL der Keycloak-Instanz (Standard: `https://login.koenigsbl.au`).
- `APP_KEYCLOAK_REALM` – Name des Keycloak-Realms (Standard: `koenigsbl.au`).

### App-Instanz / Multi-App-Betrieb

Wenn mehrere PHP-Apps unter derselben Domain bzw. auf demselben Server laufen, kann die Prüf-Doku-App mit eigenen Session-Cookies und einem eigenen SQLite-Speicherbereich konfiguriert werden:

- Für **pruefapp** ist in der externen Konfigurationsdatei der Namespace `pruefapp` hinterlegt.
- `APP_STORAGE_NAMESPACE` – Namespace für den SQLite-Ablagepfad (Standard: `pruefapp`). Die DB wird bevorzugt in `data/<namespace>/db.sqlite` gesucht/angelegt.
- `APP_INSTANCE_ID` – Fallback für den Namespace, falls `APP_STORAGE_NAMESPACE` nicht gesetzt ist.
- `APP_SESSION_NAME` – expliziter PHP-Session-Cookie-Name. Ohne Wert wird automatisch ein stabiler Name auf Basis des Namespace erzeugt.

Diese Werte werden als weitere Einträge im zurückgegebenen PHP-Array gepflegt.

`APP_TENANT_DATABASE_PATH` verweist in beiden Apps auf dieselbe
Mandanten-Datenbank, empfohlen ist `/var/www/data/ceneos/tenants.sqlite`.

### Mandanten & Branding

Unter **Mandanten & Branding** werden Logo, Seitentitel, Navigationsfarben und
Rechtstexte je Mandant gepflegt. Genau ein Mandant kann über
**„Für die Login-Maske verwenden“** als Login-Branding ausgewählt werden.

Beim Erstellen eines öffentlichen Übermittlungslinks ist ein Branding-Mandant
Pflicht. Die öffentliche Teilnehmerseite übernimmt anschließend Logo, Farben,
Texte, Impressum und Datenschutz dieses Mandanten. Links ohne Mandantenzuordnung
gelten als nicht mehr gültig.

Für BSW Consult, CENEOS und Koenigsbl.au sind passende SVG-Logos und
Ausgangsfarben bereits unter `public/img/` enthalten. Eigene Logos können in
unter **Mandanten & Branding** hochgeladen werden.

Die Login-Maske kann gezielt über `login.php?tenant=<slug>` aufgerufen werden,
zum Beispiel `login.php?tenant=bsw`. Die Auswahl bleibt während des
OIDC-Redirects erhalten. Je Mandant lassen sich Logos für helle und dunkle
Hintergründe sowie Primary-, Light-, Dark- und davon unabhängige
Navbar-Farben pflegen.

### Objekt- und Kundenstruktur

Die Anwendung besitzt jetzt ein eigenes Strukturmodul (`/struktur`) mit folgenden Entitäten:

- **Kunden** (optional mit Unterkunden über `parent_customer_id`)
- **Standorte** (gehören zu einem Kunden)
- **Gebäude** (gehören zu einem Standort)
- **Etagen** (gehören zu einem Gebäude und besitzen Kürzel sowie Sortierung)
- **Bereiche** (optional innerhalb einer Etage, z. B. E oder F)
- **Räume** (gehören zu einer Etage und optional zu einem Bereich)
- **Geräte** (eigene Verwaltung unter `/geraete`, jeweils einem Raum zugeordnet)

Die Tabellen werden beim Start automatisch angelegt (`ensure_structure_schema()` in `lib/lib.inc.php`).
Alle Strukturebenen sind bearbeitbar und besitzen Beschreibung, Kommentar sowie frei
ergänzbare JSON-Metadaten. Gebäude erhalten ein Kürzel. Raumkennungen werden
pro Kunde über `auto` oder ein Muster mit `{building}`, `{floor}`, `{area}`
und `{room}` gebildet; eine Etage kann das Kundenmuster überschreiben.
Beispiele sind `1.24`, `E10`, `NU07` und `K181`. Untergeschosse mit Kürzel
`U`, `UG` oder `K` werden in der automatischen Sortierung vor dem Erdgeschoss
einsortiert.
Etagen werden automatisch aus Gebäude- und Etagenkürzel benannt, beispielsweise
`AB` + `0` als `AB0`. Die Strukturansicht lässt sich nach Freitext, Kunde,
Standort, Gebäude und Etage filtern.
Kunden und Standorte können ebenfalls optionale Kürzel erhalten. Auswahlfelder
zeigen die Hierarchie kompakt mit diesen Kürzeln, etwa
`KD SN Altbau (AB)` oder `KD SN AB0`.
Kurzbeschreibungen sind auf 240 Zeichen begrenzt und werden in Struktur- und
Geräteübersichten direkt unter Name beziehungsweise Kennung angezeigt.

### Elektro-Prüfungen importieren

Historische JSON-/JSONL-Exporte sowie aktuelle Benning-Dateien werden als
Administrator unter `/admin/pruefungen/import` eingelesen. Bei CSV/ODS-Paaren
werden Messwerte aus der CSV und Geräteinformationen aus der ODS über
`Speicher Nr`/`Speicherplatz` verbunden. Die neue Gerätenummer (`Nr. neu`),
alte Nummer und Speicherplatz bleiben am Gerät erhalten; jede Prüfung wird
separat mit Datum, Messwerten, Rohdaten und optionalem PDF-Bericht gespeichert.

Der Superadmin-Bereich „Importbestand als Kandidaten neu aufbauen" erstellt
zuerst ein prüfbares SQLite-Backup und behält ausschließlich direkt in Prüfweb
angelegte Prüfungen. Historische Import- und Rechnungsdaten werden geleert;
JSON/JSONL, CSV/ODS und die geschützten Prüfweb-Prüfungen werden anschließend
als nachvollziehbare Kandidaten erfasst. Nur Gruppen mit Prüfungs- und
Gerätenummer, gleichem Datum, kompatibler Prüfart und konfliktfreien Werten
werden automatisch importiert. Fehlende Nummern und widersprüchliche Werte
erscheinen in einer feldweisen Superadmin-Sichtung. Einzelne Mess-CSV-Dateien
werden weiterhin nur an eine passende, manuell angelegte Prüfung mit identischem
Prüfdatum und Speicherplatz angebunden. Nicht fachliche Phoenix-Typen
(Unterweisungsnachweis und Messgeräteübergabe) werden übersprungen.

### Kanonisches Prüfungsmodell

Prüfungen verwenden vier eindeutige Ergebniszustände: `data_missing`,
`in_progress`, `passed` und `failed`. Fachliche Entscheidungen über
Pflichtangaben, Anwendbarkeit, Grenzwerte, Abschluss und Berichtsfreigabe
werden ausschließlich im Backend durch den zentralen Auswertungsdienst
getroffen. JavaScript darf die daraus abgeleiteten Kriterien und Grenzwerte als
Hinweis anzeigen, wird beim Speichern jedoch niemals als verbindliche Quelle
verwendet.

Prüfungen bis einschließlich 2024 gelten als Legacy. Ihr Original-PDF bleibt
das maßgebliche Dokument und wird nicht mit dem aktuellen Layout neu erzeugt.
Importierte Prüfungen ab 2025 werden schrittweise in strukturierte Antworten
und Messwerte überführt. Vor der Normalisierung werden die bisherige
Datenbankzeile, die vollständige CSV-/JSON-Quelle sowie die Referenz und
Prüfsumme des Originalberichts unveränderlich gesichert. Der
Hintergrundprozess ist idempotent und setzt anhand der Datenbank-ID am zuletzt
bestätigten Datensatz fort.

Die zentrale Prüfungsübersicht und die Gerätehistorie verwenden dieselbe
serverseitige Status- und Berichtsfreigabe. Filter, Paginierung, Auswahl und
Sammelaktionen werden mit HTMX ohne vollständigen Seitenreload ausgeführt.

### Geräte-Stammdaten und KI-Prüfung

Hersteller, Typ/Modell und Gerätebezeichnung verwenden dieselbe serverseitige
Stammdatenlogik. Varianten wie `n.e.`, `NE` und `n. e.` werden als
**Nicht erkennbar** gespeichert; sonstiger Freitext wird nur nach ausdrücklicher
Eingabe übernommen, nie beim bloßen Verlassen eines Auswahlfelds.

Superadministratoren können unter **Verwaltung → Stammdaten bereinigen**
Vorschläge prüfen und bewusst zusammenführen. Optional kann unter
**Konfiguration → KI-Stammdatenprüfung** ein OpenAI-kompatibler Anbieter (etwa
InnoGPT, IONOS oder OVH) mit Basis-URL, Token-Header und Modell hinterlegt
werden. Die KI erhält ausschließlich kurze Stammdatenwerte und erzeugt nur
Freigabevorschläge; sie verändert keine Geräte oder Prüfungen selbst.
Der OpenAI-kompatible HTTP-Client und der generische OAuth-2.0-Flow mit PKCE
kommen aus **CENEOS Base**; die Prüf-App hält nur ihre fachlichen
Stammdatenvorschläge und die mandantenspezifische Konfiguration. Neben
Token-/API-Key-Anmeldung steht OAuth mit PKCE
und Refresh-Token bereit. Autorisierungs- und Token-URL, Client-ID, optionale
Client-Secret und Scopes werden in der Superadmin-GUI gepflegt; die dort
angezeigte Callback-URL muss beim jeweiligen Anbieter hinterlegt werden.

## Tests

### Prüf-App v1.1 / Abrechnung

Dieser Stand ist die Programmversion 1.1. Die Abrechnung ist ein Bestandteil
dieser Version; Prüfungen aus 2024 und älter werden grundsätzlich nicht zur
Abrechnung angeboten.

Die Abrechnung trennt die fachliche Abrechenbarkeit (`billable`/`not_billable`) vom
Rechnungsstatus. SevDesk-Exporte werden über eine idempotente Exporthistorie und
aktive Rechnungspositionen nachvollziehbar gespeichert. Prüfungen, Geräte und
Rechnungen sind miteinander verknüpft; ein Zurücksetzen eines erfolgreichen
Exports ist ausschließlich für Superadministratoren möglich, verlangt eine
Bestätigung mit Warnhinweis und deaktiviert die alte Zuordnung nicht aus der
Historie. Die Abrechnungsübersicht nutzt Bootstrap und HTMX für Filter und
Statusaktualisierungen ohne vollständigen Seitenreload.

Rechnungen und Exporthistorien starten bei einer neuen Installation leer. Bei
bestehenden Prüfungen werden die bisherigen `billable`- und Exportfelder in die
neuen Statusspalten gespiegelt; alte Zuordnungen werden nicht erfunden.

Der berechtigte Geräte-CSV exportiert eine vollständige, unveränderliche
Prüfungshistorie (eine Zeile je Prüfvorgang) einschließlich Rechnungs- und
Regiedaten. Jede Prüfung besitzt dafür eine stabile `pruefung_id`; historische
Zeitdaten bleiben leer, wenn sie nicht tatsächlich vorliegen. Bestehende
SevDesk-Rechnungen können ausschließlich lesend importiert werden. Ihre
Positionen müssen vor dem Abgleich als Geräte-, Regie- oder sonstige Position
klassifiziert und historische Prüfungen ausdrücklich zugeordnet werden.
Erst eine finale, nicht stornierte Rechnung mit exakt passender Geräte- und
Regiezeit-Summe setzt die zugeordneten Prüfungen auf `abgerechnet`; unklare
Altzuordnungen bleiben offen beziehungsweise unvollständig.

Der Bootstrap einschließlich externer Konfiguration und SQLite-Anbindung wird
mit einer temporären, isolierten Instanz geprüft:

```bash
php tests/bootstrap_config_test.php
```

Fachliche Änderungen sollten zusätzlich manuell über die Weboberfläche geprüft
werden.

Die automatisierten Tests werden gemeinsam gestartet mit:

```bash
php tests/run.php
```

Das Layout eines Prüfberichts lässt sich unabhängig von der Datenbank als PDF
erzeugen und technisch sowie visuell prüfen:

```bash
php tests/inspection_report_render_test.php /tmp/pruefapp-inspection-report.pdf
```

## Lizenz

Keine explizite Lizenzdatei vorhanden. Bitte interne Richtlinien beachten.

## Sitzungsrolle und Abmeldung

Im Benutzermenü können administrative Konten ihre Rolle für diese Sitzung reduzieren und wiederherstellen. Der Rollenwechsel läuft CSRF-geschützt über CENEOS Base und ändert keine gespeicherten Berechtigungen. Abmelden löscht Sitzung und Cookie und beendet anschließend die Keycloak-SSO-Sitzung.

## MySQL-Umstellung (in Vorbereitung)

Der gemeinsame CENEOS-MySQL-Migrationsweg übernimmt zentrale Mandanten, App-Daten und Revisionshistorie mit erhaltenen IDs. Die Verbindung erfolgt über CENEOS Base/RedBeanPHP mit `APP_DATABASE_DSN`, `APP_DATABASE_USER` und `APP_DATABASE_PASSWORD`. Bestehende SQLite-Konfigurationen bleiben bis zum geprüften Umschalten lesbar. Sicherung und Prüfung gehen der produktiven DSN-Änderung voraus.


## Ausbau Controlcenter, Teilnehmer-Domains und gemeinsame Stammdaten

Die zentrale Base wird um ein eigenständig erreichbares Controlcenter, additive Rollen je App und gemeinsame Benutzerprofile ergänzt. Administrative Rechte bleiben je Anwendung getrennt; eine reduzierte Sitzungsrolle unterdrückt zusätzliche Rechte. Kunden und Standorte werden aus demselben mandantengebundenen Verzeichnis verwendet, auch im Teilnehmermodul. Teilnehmer-Hosts wählen den Mandanten automatisch; bisherige Einstiege und Übermittlungslinks bleiben erreichbar. Bootstrap, gemeinsame Theme-/Navigationskomponenten und bestehender Keycloak-Login werden wiederverwendet. Profilfelder für Nextcloud, persönlichen Königsblau-Talk, Kimai und Kontaktdaten gehören in die zentrale Verwaltung; sie enthalten keine Zugangspasswörter.

App-interne Kundenfreigaben, Prüfprofile und Keycloak-Verzeichnisimport bleiben unter „Verwaltung → Prüfapp-Zugriffe & Befähigungen“ erreichbar; gemeinsame Profile und App-Rollen liegen im Controlcenter.

### Neue gemeinsame Kunden übernehmen
Die Strukturansicht übernimmt auch Kunden und Standorte, die zuerst im Controlcenter oder in der Teilnehmerverwaltung angelegt/importiert wurden. Gemeinsame IDs und Mandanten werden erhalten; vorhandene Prüfdaten und Kundenfreigaben werden nicht umgehängt oder automatisch erweitert.

### Automatische SSO-Anmeldung und Sitzungserneuerung
Die Loginseite startet den OIDC-Ablauf automatisch und verwendet vorhandene Keycloak-Sitzungen. Auf angemeldeten Seiten erneuert ein gemeinsamer Base-Baustein bei aktiver Nutzung PHP-Sitzung und fällige Tokens. Die App-Cookienamen bleiben erhalten; Rollenreduzierungen werden beim Refresh nicht aufgehoben.

### Gemeinsame eRecht24-Rechtstexte

Impressum und Datenschutz werden im Controlcenter unter `/rechtstexte` je Mandant und Anwendung zugeordnet, importiert oder über die eRecht24-API aktualisiert. Der gemeinsame Base-Footer verwendet veröffentlichte Texte; bis dahin bleiben die bisherigen Mandantenlinks aktiv. Öffentliche Rechtstexte benötigen keine Anmeldung. API-Schlüssel bleiben im verschlüsselten zentralen Secret-Store.

Barcodekamera im Prüf-Companion verwendet den gemeinsamen CENEOS-Base-Renderer `BarcodeScanner`; bestehende Fotoauswertung und Handy-Kopplung bleiben erhalten.

Geheimnisfelder in Einstellungen verwenden den gemeinsamen CENEOS-Base-Renderer: gespeicherte bzw. übernommene Werte sind grün erkennbar, Eingaben ersetzen erst beim Speichern. Leere Felder behalten bestehende Werte; Geheimnisse werden nicht vorausgefüllt.

Die Zeichenfläche für Profil-Unterschriften kommt aus `CENEOS Base SignaturePad`; Bild-Upload, Profilrechte und bestehende Berichtssignaturen bleiben erhalten. PDF-Bestätigungen und Stapelzeitstempel der anderen Apps verwenden dieselbe gemeinsame Basis.

## Direkter Einstieg aus Edulution

`edulution.php` ist der serverseitige Portal-Einstieg. Bestehende App-Sitzungen gehen direkt zur Startansicht. Sonst startet der normale OIDC-Flow mit frischem State/Nonce/PKCE über CENEOS Base, auch nach einem zuvor abgebrochenen automatischen Login. Der Rücksprung bleibt app-intern; Zugriffsrollen, CSRF und die normale Anmeldeseite bleiben erhalten. Die Anfrage benötigt keine Browser-Skripte oder gespeicherten Zugangsdaten.

## Zentraler Bereich für Ausgangsrechnungen

Ausgangsrechnungen aus Prüfungen und Einsätzen werden im Modul Abrechnung unter `/ausgangsrechnungen` verwaltet und erstellt. Vorhandene Rechnungs-IDs, Positionszuordnungen, Zahlungsnachweise und Aktionssperren bleiben mit ihren Quelldaten verknüpft. Die bisherigen Einstiege führen mandantengenau zur Abrechnung; alte POST-Formulare müssen dort neu geöffnet werden. Die bestehende Rechnungslogik wird über einen lokalen, nur per CLI erreichbaren Adapter mit getrenntem Datenbankkontext ausgeführt. Anmeldung, Rollen, CSRF und die gemeinsame Oberfläche liegen bei Abrechnung. Automatische Einsatz-Rechnungsentwürfe werden vom Abrechnungs-Cron angestoßen.

Sammel-PDFs verwenden ein eigenes Inhaltsverzeichnis im A4-Querformat mit breiten Raum-/Gerätespalten, schmalen Seiten-/Prüfnummernspalten und umbrochenen Texten. Seitenverweise und Teilgrößen berücksichtigen sämtliche Inhaltsseiten.

Prüfberichte unterscheiden Messwerte strikt von Stammdaten und ergänzen strukturierte Messwerte auch bei vorhandener Prüfliste. Fehlende Messwerte sind ausdrücklich als fehlend ausgewiesen. Generierte Einzelberichte tragen eine Render-Version; Sammel-PDFs erneuern veraltete generierte Berichte, während registrierte Originale erhalten bleiben. Online-Links verwenden den öffentlichen Host des aufgelösten Berichtsmandanten, auch ohne Raumzuordnung. Logos werden ohne Verzerrung eingepasst.

Historische Messwerte lassen sich mit `bin/recover-imported-measurements.php --plan=/var/backups/ceneos/plan.jsonl` aus den unveränderten CSV-/Phoenix-Quelldaten prüfen und anschließend mit `--apply=/var/backups/ceneos/plan.jsonl` übernehmen. Der Plan bindet Quelle, Prüfdatum und Speicherplatz; vorhandene Messwerte werden nicht ersetzt. Die Anwendung sichert vorherige Felder und generierte Berichte privat, übernimmt Werte samt Einheit, Vergleichszeichen und Prüfspannung in das kanonische Modell und entwertet ausschließlich generierte Berichtcaches. Identität, Prüfdatum und Gesamtergebnis bleiben bestehen.

Sammelberichte erhalten ein einseitiges CI-Deckblatt mit Auftraggebern, Prüfzeitraum und Umfang. Deckblatt und Inhaltsverzeichnis verwenden die bestehenden Mandantenfarben, das unverzerrte Dokumentlogo und einheitliche Kopf-/Fußzeilen. Seitenverweise und Seitenzahl bleiben an das gemessene Tabellenlayout gebunden.

Beim Mandantenwechsel bleibt der aktuelle Menübereich erhalten. Detailseiten wechseln zur zugehörigen Übersicht; Datensatz-IDs und mandantenbezogene Filter werden nicht mitgenommen.
