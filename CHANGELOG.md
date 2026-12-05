# Änderungsprotokoll

- **05.12.2026:** Die Rechnungsvorbereitung stoppt unvollständige Entwürfe und nennt die Zahl ausgewählter Prüfungen ohne Freigabe oder mit früherem Export. Abrechnungsmodul: `ef3e4e2`. Prüfapp: `b6a2c19` als Basis. CENEOS PHP Base: `5ce402a`.

- **05.12.2026:** In der Abrechnungsvorbereitung stehen nur Orte und Prüfer mit abgeschlossenen Prüfungen ab 2025 zur Auswahl. Umsetzung: Abrechnungsmodul `6446f4e`. Prüfapp: `2f85211` als Basis. CENEOS PHP Base: `5ce402a`.

- **05.12.2026:** „Übernehmen“ bei neuen Gerätewerten pulsiert zweimal sanft. Prüfapp: `d15f936`, CENEOS PHP Base: `5ce402a`.

## 03.12.2026 – Neue Gerätewerte direkt übernehmen

- Neu eingegebene Hersteller, Modelle und Bezeichnungen lassen sich in der Vorschlagsliste per Klick oder Enter übernehmen.
- Revisionen: Prüfapp `4a4567f`. CENEOS PHP Base `5ce402a`.

## 03.12.2026 – Kalenderfristen und deutsche Profildaten

- Die Standardfrist von zwei Jahren endet am Tag vor dem zweiten Jahrestag. Das Profil zeigt Nachweis-, Unterweisungs- und Companion-Daten im deutschen Format.
- Revisionen: Prüfapp `2707a71`. CENEOS PHP Base `5ce402a`.

## 03.12.2026 – BGHW-Kurs im Profil

- Bei der Prüfberechtigung für Leitern und Tritte ist das offizielle BGHW-Onlinetraining verlinkt.
- Revisionen: Prüfapp `f5a6090`. CENEOS PHP Base `5ce402a`.

## 03.12.2026 – Befähigte Techniker können Prüfungen erfassen

- Techniker mit gültiger Befähigung und Unterschrift können Geräte bei zugeordneten Kunden anlegen und ihre freigegebenen Prüfarten erfassen.
- Revisionen: Prüfapp `2545e85`. CENEOS PHP Base `5ce402a`.

## 03.12.2026 – PrüfApp-Aktionen auf allen Smartphone-Seiten

- „Neue Prüfung“ und „Neues Gerät“ sind für berechtigte Nutzer auf allen Seiten mit der PrüfApp-Navigation erreichbar. Beide Einstiege stehen auch im Geräte-Menü.
- Revisionen: Prüfapp `ab0df6f`. CENEOS PHP Base `5ce402a`.

## 03.12.2026 – Kundenfilter in der Geräteübersicht

- Der Kundenfilter bietet nur Kunden an, für die Geräte in der Geräteübersicht verfügbar sind.
- Revisionen: Prüfapp `3e9e914`. CENEOS PHP Base `5ce402a`.

## 03.12.2026 – Geräteaktionen auf kleinen Bildschirmen

- „Neue Prüfung“ und „Neues Gerät“ sind auf kleinen Bildschirmen über sichtbare Schnellzugriffe erreichbar. Filterwechsel laden nur die Geräteliste, wenn sie gezielt diese Liste aktualisieren.
- Revisionen: Prüfapp `64b8e98`. CENEOS PHP Base `5ce402a`.

## 03.12.2026 – Negative Prüfschritte ohne Messwerte abschließen

- Beim Speichern führt ein nicht bestandener Prüfschritt mit dokumentierter Maßnahme zum Abschluss als „Nicht bestanden“. Weitere Messwerte sind dafür nicht erforderlich.
- Revisionen: Prüfapp `dcc5884`. CENEOS PHP Base `5ce402a`.

## 03.12.2026 – Raumnummer im Tages- und Wochenreport

- Die Raumspalte zeigt die Raumnummer oder, falls sie fehlt, den Raumnamen.
- Revisionen: Prüfapp `db02322`. CENEOS PHP Base `5ce402a`.

## 03.12.2026 – Typenschildvorschlag direkt anzeigen

- Das Ergebnis steht bei den Gerätefeldern. Der jüngste erfolgreiche Upload kann nach erneutem Öffnen der Geräteübersicht noch 30 Minuten übernommen werden.
- Revisionen: Prüfapp `89da23c`. CENEOS PHP Base `5ce402a`.

## 03.12.2026 – Große Typenschildfotos auswerten

- Große Typenschildfotos werden für den Versand an den KI-Anbieter verkleinert. Das gespeicherte Foto behält seine Originalqualität.
- Revisionen: Prüfapp `1c78c86`. CENEOS PHP Base `5ce402a`.

## 03.12.2026 – Companion-Kopplung erreichbar

- Die Companion-Schaltflächen und der direkte Einstieg führen zur Kopplung im Profil. Nach einer Aktualisierung des Eingangs verwenden die Schaltflächen den aktuellen Verbindungsstatus.
- Revisionen: Prüfapp `ac63522`, `1313a39`. CENEOS PHP Base `5ce402a`.

## 03.12.2026 – Selbst angelegte Kunden bleiben sichtbar

- In der PrüfApp angelegte Kunden bleiben in der Strukturübersicht sichtbar, auch wenn noch keine Prüfung erfasst ist.
- Revisionen: Prüfapp `d9b459e`. CENEOS PHP Base `5ce402a`.

## 03.12.2026 – Kabellänge am Gerät

- Die Kabellänge steht im Geräteformular und im Prüfungsformular direkt unter „Wärmegerät“. Neue Elektroprüfungen übernehmen den Gerätewert oder die letzte bekannte Länge aus einer früheren Prüfung.
- Revisionen: Prüfapp `1ffd700`. CENEOS PHP Base `5ce402a`.

## 03.12.2026 – Struktur schneller öffnen und durchsuchen

- Die Strukturübersicht zeigt Kunden und Standorte mit Prüfungen. Die Suche lädt per HTMX auch Einträge ohne Prüfungen und kennzeichnet sie. Beim Anlegen stehen bestehende Einträge weiter zur Auswahl.
- Formulare, Fotos, Löschzähler und SevDesk-Kontakte werden beim Aufklappen nachgeladen. Der Abgleich mit dem gemeinsamen Kundenverzeichnis lässt sich separat starten.
- Revisionen: Prüfapp `629e977`; CENEOS PHP Base `5ce402a`.

## 18.11.2026 – Menübereich beim Mandantenwechsel beibehalten

- Beim Wechsel zum anderen Mandanten bleibt der aktuelle Menübereich geöffnet. Detailseiten führen zur zugehörigen Übersicht; Datensatz-IDs und Filter bleiben beim bisherigen Mandanten.
- Umsetzung: Prüfapp `a4dcec6`; CENEOS PHP Base `e805bef`.

## 16.11.2026 – Unterschriften ohne Papierhintergrund

- Helle neutrale Hintergründe von Profil- und importierten Berichtsunterschriften werden transparent dargestellt. Dunkle und farbige Striche sowie vorhandene Transparenz bleiben erhalten; Originaldateien werden nicht verändert. Abgeleitete Bilder werden quellabhängig zwischengespeichert, generierte Berichte erneuert.
- Umsetzung: Prüfapp `4c8ce6a`, `35bdc6c`; CENEOS PHP Base `a5badda` (unverändert).

## 16.11.2026 – Geräteexport unter MariaDB

- Geräteübersicht und Export verwenden dieselbe treiberabhängige Gerätenummernsortierung. MariaDB erhält gültiges REGEXP/UNSIGNED-SQL, SQLite behält die bestehende Sortierung. Der 500er beim Export durch SQLite-GLOB auf MariaDB entfällt.
- Umsetzung: Prüfapp `784b7d7`; CENEOS PHP Base `a5badda` (unverändert).

## 16.11.2026 – Keine Fehlwarnungen bei eigenen Prüfungsrechnungen

- Eigene Rechnungen erhalten echte SevDesk-Positionsdaten für den Mengen-/Regieabgleich. Gerätemenge und Regie sind sofort aus den erstellten Zuordnungen sichtbar; Fehlende Snapshots werden als ausstehender Abgleich angezeigt. Die Rechnungsübersicht zeigt echte Bruttosummen im deutschen Euroformat.
- Mehrere unterschiedliche Prüfungen desselben Geräts sind ein neutraler Hinweis. Doppelte Prüfungs-IDs sowie gleicher Prüftag/Speicherplatz werden gezielt und getrennt gekennzeichnet.
- Umsetzung: Prüfapp `4c3f9b0`, `f7e8966`; kb-abrechnung `d1779ac`, `278c662`; CENEOS PHP Base `a5badda` (unverändert).

## 16.11.2026 – CI-Deckblatt für Sammelberichte

- Einseitiges Deckblatt mit Dokumentlogo, Auftraggebern, Prüfzeitraum, Geräte-/Berichtszahl und tatsächlicher Gesamtseitenzahl.
- Deckblatt und Inhaltsverzeichnis verwenden dieselben Mandantenfarben, gut lesbare Kontraste sowie einheitliche Kopf-/Fußzeilen mit Erstellzeitpunkt, Teil und Seitenzahl. Die Tabellenbreiten und Seitenverweise bleiben erhalten.
- Umsetzung: Prüfapp `d91984c`; CENEOS PHP Base `a5badda` (unverändert).

## 16.11.2026 – Messwerte aus älteren Importquellen übernehmen

- Benning-Datensätze verlieren ihre vorhandenen Messwertspalten nicht mehr im Ersatzformat. Phoenix-Fragen und Prüflisten liefern ebenfalls strukturierte Messwerte.
- Gesicherter Reparaturweg mit Quellhash, Datum-/Speicherplatzprüfung, Plan und Sicherung. Werte, Vergleichszeichen, Einheiten und Prüfspannungen werden in die kanonischen Felder übernommen; bestehende Messwerte bleiben erhalten. Gesamtergebnis und Prüfungsidentität werden nicht verändert.
- Echte bestehende JSON-Messwerte werden bevorzugt ins kanonische Modell übernommen; versehentlich dort gespeicherte Stammdaten blockieren die Wiederherstellung nicht. Nur generierte Berichtcaches werden erneuert; Originalberichte bleiben erhalten.
- Umsetzung: Prüfapp `699bb13`, `d91984c`, `39dd50e`, `d8198da`; CENEOS PHP Base `a5badda` (unverändert).

## 16.11.2026 – Prüfberichte und Sammel-PDFs korrigiert

- Eigene Tabelle im Querformat über die volle Nutzbreite: breite Raum-/Standort- und Gerätespalten, schmale Seiten-/Prüfnummernspalten, korrekte Überschriften und deutsche Prüfdatumsangaben. Lange Texte umbrechen mit Abstand und Zellbegrenzung.
- Seitenverweise und Teilgrößen berücksichtigen alle Inhaltsseiten statt pauschal nur einer Seite.
- Berichtsmessungen werden aus tatsächlichen Messdaten ergänzt, auch bei vorhandener Prüfliste. Stammdaten sind keine Messungen; fehlende Messwerte erhalten keinen Erfolgsstatus.
- Logos behalten ihr Seitenverhältnis. Veraltete generierte Berichte werden für Sammel-PDFs erneuert; Online-Links nutzen den öffentlichen Berichtsmandanten auch ohne Raumzuordnung.
- Umsetzung: Prüfapp `573083f`, `76ab735`, `a8c16c4`; CENEOS PHP Base `a5badda` (unverändert).

## 16.11.2026 – Regiezeit nur mit Begründung erfassen

- Beim Speichern einer Prüfung benötigt Regiezeit größer null eine Begründung. Das Formular kennzeichnet das Feld und prüft sofort; auch ohne Browserprüfung lehnt der Server leere Begründungen ab. Historische Datensätze werden nicht nachträglich verändert.
- Umsetzung: Prüfapp `a78147c`; CENEOS PHP Base `a5badda` (unverändert).

## 16.11.2026 – Kompakte Rechnungspositionen

- Prüfungsdaten stehen durch Mittelpunkte getrennt kompakt zusammen. Prüfpositionen verwenden Hersteller und Modell anstelle zusätzlicher Gerätebeschreibungen. Regiepositionen enthalten nur die Gerätezuordnung und ihre Begründung, ohne wiederholte Prüfungsdaten.
- Umsetzung: Prüfapp `031d9b4`; kb-abrechnung `117cb7b`, `c02db09`; CENEOS PHP Base `a5badda` (unverändert).

## 16.11.2026 – SevDesk-Nummernkreis und deutsche Leistungsdaten

- Neue Prüfungsrechnungen fragen die nächste freie RE-Rechnungsnummer bei SevDesk ab; Nummer und Kopf-/Betrefftexte passen zusammen. Keine selbst erzeugte PR-Ersatznummer bei der Anlage.
- Referenz/Bestellnummer wird je Rechnungsempfänger als „Elektroprüfung I, II, …“ fortgeführt. Leistungszeiträume in der Detailansicht verwenden TT.MM.JJJJ.
- Umsetzung: Prüfapp `2584d07`; kb-abrechnung `40219f6`, `1971584`; CENEOS PHP Base `979abbc`.

## 16.11.2026 – Companion nach Sitzungsende neu verbinden

- Abgelaufene oder getrennte Companion-Links zeigen eine gestaltete Seite mit Anleitung zum erneuten Koppeln und Rückweg zur Prüfapp. Barcode- und Fotoübertragungen öffnen bei Sitzungsende dieselbe Seite; HTTP 410 und Cache-Schutz bleiben erhalten.
- Umsetzung: Prüfapp `74f12fc`; CENEOS PHP Base `fbd25ec` (unverändert).

## 16.11.2026 – Rechnungsdetails und rechnungsbezogene Sammel-PDFs

- Kopf-/Fußtext und Betreff verwenden historische Rechnungen als editierbare Vorlage; neue Rechnungsnummer und Leistungszeitraum werden ersetzt. „Sofort fällig“ bleibt als Fußtext erhalten; die historisch hinterlegten Zahlungstage bleiben unverändert.
- Rechnungspositionen enthalten die vorhandenen Gerätenamen, Hersteller-/Modelldaten und Regiebegründungen einschließlich eindeutig zugeordneter ODS-Angaben. Fehlende Stammdaten werden nicht erfunden.
- Fehlende Einzelberichte werden vor dem Export verständlich angezeigt; registrierte Original-PDFs werden berücksichtigt.
- Der Sammel-PDF-Knopf startet innerhalb der authentifizierten Abrechnung und öffnet anschließend die Prüfapp-Aufgabe. Das PDF enthält nur aktive abgeschlossene Prüfungen dieser Rechnung, keine anderen Prüfungen derselben Geräte.
- Umsetzung: Prüfapp `c94845b`, `4a04085`; kb-abrechnung `eb55fb2`, `0aa8452`; CENEOS PHP Base `ccd9653`.

## 16.11.2026 – Abrechnung in der Prüfapp vorbereiten

- Offene Prüfungen, Freigaben und die chronologische Betragsvorschau bleiben in der Prüfapp. Standardmäßig sind offene Prüfungen auch ohne Freigabe sichtbar; archivierte Dubletten und aktive Rechnungszuordnungen bleiben aus der offenen Liste ausgeschlossen.
- Erst nach dem Erstellen eines Entwurfs über dieselbe zentrale Rechnungslogik öffnet sich die Rechnung in Abrechnung. Dort liegt die Rechnungsübersicht; die Vorbereitung ist zurückverlinkt.
- Mehrfachauswahl funktioniert über alle Tabellenzeilen ohne verschachtelte Formulare. Lokale Freigaben sind gegen fremde Mandanten und CSRF geschützt; eine leere Auswahl erstellt keine Rechnung.
- Umsetzung: Prüfapp `c61653f`; kb-abrechnung `f050439`; CENEOS PHP Base `2c16d88` (unverändert).

## 16.11.2026 – Prüfungsrechnungen nach Bruttobetrag vorbereiten

- Neue Vorschau für die nächste chronologische Rechnung je Rechnungsempfänger und Leistungsjahr, standardmäßig strikt über 500 und unter 1.000 Euro brutto inklusive Regie und Umsatzsteuer. Auswahl und Preise werden vor dem Erstellen des Entwurfs erneut geprüft.
- Leere Abrechnungslisten erklären fehlende Freigaben und verlinken die offenen Prüfungen zur Prüfung der Abrechenbarkeit. Der Filter „Noch nicht abgerechnet“ behält auch bei direkten Links seinen Wert.
- Umsetzung: Prüfapp `88864e8`; kb-abrechnung `3b9d9db`; CENEOS PHP Base `1191df0` (unverändert).

## 15.11.2026 – Ausgangsrechnungen im Modul Abrechnung

- Prüfungsrechnungen werden einschließlich Erstellung, Historie und Positionsabgleich zentral in Abrechnung verwaltet. Bestehende Verknüpfungen bleiben erhalten; Geräteauswahlen werden mitgegeben.
- Alte Rechnungslinks öffnen mandantengenau die neue Oberfläche. Alte Schreibformulare verlangen die erneute Prüfung in Abrechnung und führen keine Rechnungserstellung mehr aus.
- Umsetzung: Prüfapp `5dee020`; Abrechnung `1673365`; Aufträge `84a2484`; CENEOS PHP Base `5315db7` (unverändert).

## 15.11.2026 – BSW-Logo lesbar darstellen

- Das transparente BSW-Logo erhält in der Kopfzeile eine weiße Fläche mit Abstand und mehr Höhe. So bleibt die dunkelblaue Originalschrift auch auf dunkelblauem Hintergrund sowie im Hell-/Dunkelmodus lesbar, vor und nach der Anmeldung.
- Umsetzung: Prüfapp `4e7943f` (Ausgangsrevision `8b6bc0a`); CENEOS PHP Base `c14806d` (unverändert).

## 15.11.2026 – Verständliche Meldung bei fehlenden Prüfungen

- Nicht verfügbare Prüfungs- und Bearbeitungslinks zeigen eine Fehlerseite im App-Layout mit Erklärung und Links zur Prüfungs- und Geräteübersicht. HTTP 404 und die einheitliche Behandlung fehlender Zugriffsrechte bleiben erhalten.
- Umsetzung: Prüfapp `fdcc910` (Ausgangsrevision `b649472`); CENEOS PHP Base `4290b16` (unverändert).

## 15.11.2026 – Leiterprüfung und importierte Messverfahren korrigiert

- Neuer versionierter Leiterkatalog mit 14 konkreten Sicht-/Funktionsprüfpunkten, Bauartbezug und begründetem „Nicht zutreffend“. Vorhandene Antworten und abgeschlossene Kataloge werden nicht ersetzt; neue und noch unbeantwortete Entwürfe verwenden Version 2.
- Die Leiter-Maske zeigt Bewertungsstand, konkrete fehlende Angaben und erhält Eingaben bei Fehlern. Hinweise/Mängel benötigen eine Beschreibung; sicherheitsrelevante Mängel sperren die Nutzung ohne pauschale 28-Tage-Frist. Fehlerhafte Abschlussversuche speichern keine Teiländerungen.
- Vorhandener Ersatzableitstrom IEA wird als eigenständiges Messverfahren mit Schutzklassen-Grenzwert und Einheitenauswertung berücksichtigt. Ausdrückliche BENNING-Schutzklassen werden beim Einzelspeicher-Import übernommen.
- Eng begrenztes Korrekturwerkzeug für die vier gemeldeten Elektroprüfungen: quellenbelegte Schutzklasse, vollständige Neubewertung, Sicherung und Audit; keine erfundenen Messwerte oder Antworten.
- Umsetzung: Prüfapp `92d498a`, `62d5264` (Ausgangsrevision `f137cf7`); CENEOS PHP Base `d46877d` (unverändert).

## 15.11.2026 – Unfertige Prüfungen löschen

- Leiter- und Elektroprüfungen verwenden denselben Löschknopf. Auch unfertige Prüfungen mit „Daten fehlen“ lassen sich löschen; fehlende Pflichtfelder blockieren die Löschaktion nicht mehr.
- Der Server prüft den Kundenzugriff und verhindert das Löschen abgeschlossener oder aktiv mit Rechnungen verknüpfter Prüfungen.
- Umsetzung: Prüfapp `001af7f`, `3c1fd30`; CENEOS PHP Base `d46877d` (unverändert).

## 15.11.2026 – Summen unter den Rechnungstabellen

- Rechnungspositionen zeigen unten die Gerätemenge und Regieminuten laut Rechnung. Unter den verknüpften Prüfungen stehen die Summen der aktiven Zuordnungen; historische, deaktivierte Zeilen zählen nicht mit.
- Gerätemenge und zugeordnete Regiezeit sind in der Prüfungstabelle als eigene Spalten sichtbar.
- Umsetzung: Prüfapp `7a5beb3`; CENEOS PHP Base `d46877d` (unverändert).

## 12.11.2026 – Historische Rechnungen nachvollziehbar abstimmen

- SevDesk-Importe übernehmen den tatsächlichen Leistungszeitraum statt nur des Rechnungsdatums; Zuordnungsvorschläge berücksichtigen den Zeitraum.
- Genehmigte historische Restmengen erscheinen separat als „historisch ausgeglichen“, ohne zusätzliche Geräte oder Prüfungen zu erzeugen. Zugeordnete Sammelregie und abweichende historische Rechnungszuordnungen bleiben an den Prüfungen sichtbar.
- Betreiberfreigegebene Altimporte übernehmen das überlieferte Quellergebnis einschließlich „nicht bestanden“. Originale Prüftage und Prüfminuten bleiben erhalten.
- Umsetzung: Prüfapp `48fb044` (Ausgangsrevision `bad62e0`); CENEOS PHP Base `3b39312` (unverändert).

## 10.11.2026 – Abrechnungsübersicht unter MariaDB repariert

- Die Abrechnungsübersicht lädt wieder unter MariaDB. Mehrfach zugeordnete Geräte und Prüfungen werden je Rechnung ausschließlich aus aktiven Zuordnungen gezählt; Rechnungsbeträge und Mandantentrennung bleiben korrekt.
- Umsetzung: Prüfapp `968fe85` (Ausgangsrevision `851fcc6`); CENEOS PHP Base `3b39312` (unverändert).

## 10.11.2026 – Direkter Edulution-Einstieg

- Der serverseitige Einstieg `edulution.php` startet SSO ohne zusätzlichen App-Login-Knopf, auch nach einem unterbrochenen Versuch. Bereits angemeldete Sitzungen öffnen direkt die Geräteansicht.
- Authentifizierung, Rollen und der normale Login-Fallback bleiben erhalten; Browser-Hilfsskripte sind nicht nötig.
- Umsetzung: Prüfapp `194a5e3`, `8b49a4c`; CENEOS PHP Base `f5bdf59`, `3b39312`.

## 29.10.2026 – Gemeinsame Unterschrift-Zeichenfläche

- Profil-Unterschriften verwenden jetzt die gemeinsame Base-Komponente für Maus, Stift und Touch. Bild-Upload, bestehende Signaturen und die Freigabe von Prüfberichten bleiben erhalten.
- Umsetzung: Prüfapp `75fb291`; CENEOS PHP Base `e389d9d`.

## 29.10.2026 – Gespeicherte Zugangsdaten erkennen

- Gemeinsame Geheimnisfelder zeigen gespeicherte und geerbte Werte grün, fehlende Werte ausdrücklich und neue Eingaben als noch nicht gespeichert. Leere Felder behalten bestehende Zugangsdaten.
- Umsetzung: Prüfapp `b3c59d8`; CENEOS PHP Base `d04ff2e`.

## 25.10.2026 – Gemeinsame eRecht24-Rechtstexte

- Impressum und Datenschutz kommen aus der gemeinsamen mandanten- und appbezogenen Veröffentlichung im Controlcenter. Die öffentlichen Seiten benötigen keine Anmeldung.
- API-Schlüssel bleiben verschlüsselt; tägliche Aktualisierungen erhalten bei Fehlern die bisherige Veröffentlichung. Noch nicht konfigurierte Mandanten behalten ihre vorhandenen Links.
- Umsetzung: Prüfapp `536a456`; CENEOS PHP Base `31c92fd`.

## 25.10.2026 – SSO und Sitzungserneuerung

- Die Anmeldung verwendet bestehende Keycloak-Sitzungen automatisch, ohne einen zusätzlichen Anmeldeknopf je App.
- Aktive Seiten halten die PHP-Sitzung aufrecht und erneuern fällige Tokens serverseitig. Reduzierte Sitzungsrollen bleiben erhalten; abgelaufene Sitzungen überschreiben keine Formulareingaben.
- Umsetzung: Prüfapp `b8946e4`, `77780c2`; CENEOS PHP Base `9ed8e38`, `d67e363`, `73835e2`.

## 25.10.2026 – Neu angelegte gemeinsame Kunden

- Kunden und Standorte aus Controlcenter und Teilnehmerverwaltung stehen auch in der Prüfapp bereit. Neue Datensätze behalten Mandant und gemeinsame IDs; Kundenfreigaben werden nicht erweitert.
- SevDesk-/Kimai-Kundensynchronisation und Konfliktklärung liegen zentral in CENEOS Base.
- Umsetzung: Prüfapp `e676b67`; CENEOS PHP Base `f05b767`.

## 25.10.2026 – Gemeinsames Controlcenter und App-Rollen

- Kunden, Standorte und Benutzerprofile werden gemeinsam gepflegt. Das Apps-Menü verbindet die Anwendungen; persönliche Systemzuordnungen liegen im zentralen Profil.
- Mehrere App-Rollen wie Prüfer/in und Einkäufer/in können gleichzeitig gelten. Die Prüfberechtigung ist separat vergeben; Sitzungsrollen begrenzen zusätzliche Rechte weiterhin.
- Was ist neu: Prüfapp `ed6684a`, `eb96b38`; CENEOS PHP Base `b666656`, `97ecde0`.

## 25.10.2026 – Gemeinsame MySQL-Datenbankanbindung vorbereitet

- Die Prüfapp verwendet für MySQL dieselbe RedBean-Verbindung wie CENEOS Base. Wartungsarbeiten warten auf laufende Anfragen; neue Zugriffe werden während einer Datenübernahme angehalten.
- Bestehende Installationen bleiben bis zur gesicherten, geprüften Root-Migration auf ihrer bisherigen Datenbank. Wartungsabfragen unterstützen beide Datenbanktypen.
- Umsetzung: Prüfapp `344cb89`; CENEOS PHP Base `c93863b`.

## 20.10.2026 – Sitzungsrollen und Keycloak-Abmeldung

- Administrative Konten können im Benutzermenü ihre Rolle für die Sitzung reduzieren und wieder zur eigenen Rolle zurückkehren. Serverseitige Zugriffsprüfungen verwenden diese Sitzungsrolle; gespeicherte Rollen bleiben unverändert.
- Die Abmeldung löscht Sitzung und Cookie und führt zum aktuellen Keycloak-Logout mit registriertem Rücksprungziel.
- Umsetzung: Prüfapp `80ef329` (Ausgangsrevision `5485c9c`); CENEOS PHP Base `52b0c9a`.

## 15.10.2026 – Zentrale Mandantenmarke für alle Apps

- Name, Logos, Farben und Rechtslinks werden aus CENEOS Base geladen. Abrechnung behandelt den Mandanten als abrechnende Firma; Rechnungsempfänger und SevDesk-Kontakte bleiben eigene Fachdaten.
- Auftragsmanagement verwendet den CENEOS-Mandanten für die bisherigen Aufträge und das gemeinsame Kundenverzeichnis.
- Hosts wie `pruef.ceneos.net` verwenden standardmäßig CENEOS; Kundenmandanten lassen sich über URL-Präfix oder einen explizit zugeordneten Host wählen.
- Ausgangsrevisionen (Änderungen im Arbeitsbaum): Prüfapp `04e6c2b`; CENEOS PHP Base `cba176c`.

## 15.10.2026 – Gemeinsame Linkfelder und Tabellen-Navigation

- Mandanten-Impressum und Datenschutz verwenden das Linkfeld aus CENEOS Base. Es bietet einen sicheren Öffnen-Link für HTTP-/HTTPS-Adressen.
- Responsive Tabellen unterstützen sticky Tabellenköpfe; die Beleglisten-Pfeile kommen nun ebenfalls aus CENEOS Base.
- Revisionen der Änderung: Prüfapp `d2b34c8`; CENEOS PHP Base `cba176c`.

## 14.10.2026 – Gemeinsames CENEOS-Kundenverzeichnis

- Kunden und Standorte werden tenant-scoped in der CENEOS Base gespiegelt und über lokale System-IDs verknüpft.
- PrüfApp behält lokale IDs für Gebäude, Etagen, Bereiche, Räume und Geräte.
- Bestehende lokale Kunden werden wiederholbar übernommen; zentrale Änderungen werden bei der Strukturansicht in die lokalen Spiegel übernommen.
- Ausgangsrevisionen dieser Änderung: PrüfApp 94a6e43, CENEOS PHP Base c8c61cc.

## 11.10.2026 – Gemeinsame Verwaltung unter /admin/base

- Die zentrale Mandanten-, Gruppen- und Rollenverwaltung ist in Prüfapp, Moodle User Gen und Königsblau Abrechnung über `/admin/base` erreichbar; `/admin/ceneos` bleibt als Altpfad verfügbar.
- innoGPT-Schlüssel lassen sich global, je App und je Mandant speichern. Fehlt ein wirksamer Schlüssel, fordert die Verwaltung die Einrichtung verpflichtend an.
- Revisionen (Ausgangsstände; Änderungen noch im Arbeitsbaum): Prüfapp `70ef90f`; Ceneos PHP Base `a631489`.

## 27.09.2026 – Ladezeit einer Prüfung messbar machen

- Die Antworten der Prüfapp enthalten `Server-Timing` für Gesamtzeit, Konfiguration, Sitzung, Datenbankstart und Routing.
- Beim Speichern einer Prüfung werden Laden, Formularvorbereitung, Datenbankspeicherung, Bewertung und Berichtserzeugung getrennt gemessen. Die Werte stehen im Browser-Netzwerkdialog, ohne Prüfungsdaten im Header preiszugeben.
- So lässt sich eine lange Wartezeit beim POST von allgemeinem App-Start, Datenbankarbeit und PDF-Erzeugung unterscheiden.
- Revisionen: Prüfapp `fb6c0ac`; Ceneos PHP Base `a631489` (unverändert).

## 27.09.2026 – CEE-Sonderfall neben den Schutzklassen

- Die CEE-Drehstrom-Kachel steht auf breiten Bildschirmen direkt neben SK I, II und III statt in einer eigenen Zeile. Auf schmalen Bildschirmen bricht die Bootstrap-Anordnung responsiv um.
- Revisionen: Prüfapp `3e59f2e`; Ceneos PHP Base `a631489` (unverändert).

## 27.09.2026 – Kabelprüfung innerhalb der Schutzklasse I

- „Kabel“ ist in der Prüfmaske keine eigene Schutzklasse mehr. Leitungen mit Schutzleiter werden als SK I erfasst; zweipolige Leitungen bleiben Teil der Prüfung des zugehörigen SK-II-Geräts.
- Beim ausdrücklich belegten passiven BENNING-Kabelprogramm genügen RPE und RISO; ein fehlender IPE-Wert wird dort nicht mehr als fehlende Pflichtmessung gemeldet. Für normale SK-I-Geräte und für SK II bleiben die bisherigen Pflichtmessungen erhalten.
- Bestehende Kabel-Einträge werden in Detailansicht, Bericht und Filter als SK I behandelt. Der Messdatenimport ordnet neue einzelne Kabelprüfungen SK I zu, ohne Mehrfach-Speicherplätze umzudeuten.
- Revisionen: Prüfapp `20c6329`; Ceneos PHP Base `a631489` (unverändert).

## 27.09.2026 – Gerätefilter ohne wiederholtes Nachladen

- Gerätefilter werden erst nach „Filtern“ oder Enter angewendet. Das verhindert zusätzliche HTMX-Aufrufe beim Auswählen mehrerer Filter.
- Hersteller-, Modell- und Bezeichnungsvorschläge werden erst geladen, wenn das jeweilige Geräteformular geöffnet wird. Ein Filterwechsel startet damit nicht mehr bis zu drei Vorschlagsabfragen pro zugeklapptem Gerät.
- Die Abrechnungsfilter behalten ihr bisheriges Verhalten; Seitennavigation tauscht weiterhin nur die Geräteliste.
- Revisionen: Prüfapp `78ffdbb`; Ceneos PHP Base `a631489` (unverändert).

## 27.09.2026 – Prüf-Speicherplätze gehören zur Prüfung

- Optionale BENNING-Speicherplätze und ihre Kommentare werden nur noch in der einzelnen Prüfung erfasst und angezeigt, nicht im Geräteformular oder in der Geräteübersicht.
- Die Prüfung übernimmt keine Geräte-Speicherplätze mehr als Vorschläge. Beim CSV-/ODS-Import werden Speicherplätze nicht mehr am Gerät gespeichert oder als Gerätekennung für die Zuordnung verwendet.
- Bereits vorhandene Gerätedaten bleiben aus Sicherheitsgründen in der Datenbank erhalten, werden aber nicht mehr bearbeitet oder angezeigt. Bestehende Prüfungs-Speicherplätze bleiben unverändert.
- Revisionen: Prüfapp `8f8ccba`; Ceneos PHP Base `a631489` (unverändert).

## 27.09.2026 – Fehlende Kabellänge bei der Bewertung benennen

- Liegt der Schutzleiterwiderstand über 0,3 Ω und höchstens bei 1,0 Ω, wird ohne Kabellänge kein pauschales Fehlerurteil mehr gefällt. Die Prüfung nennt ausdrücklich „Kabellänge fehlt“ und erklärt, warum der Messwert noch nicht eindeutig bewertet werden kann.
- Bei eindeutigem Messwert bis 0,3 Ω bzw. über 1,0 Ω bleibt die Bewertung auch ohne Längenangabe möglich. Ein ausdrücklich nicht bestandener Messwert bleibt nicht bestanden.
- In der Prüfungsdetailseite erscheint der Hinweis auch bei älteren, noch nicht neu bewerteten Messdaten. Ist eine Kabellänge bereits in der Prüfung hinterlegt, nutzt der erneute CSV-Messdatenimport sie auch dann, wenn die CSV-Spalte leer ist.
- Revisionen: Prüfapp `946a763`; Ceneos PHP Base `a631489` (unverändert).

## 27.09.2026 – Importierte Messwerte korrekt auswerten

- Beim Messdatenimport für einen einzelnen Speicherplatz werden die Werte nun auch in die strukturierte Messtabelle übernommen. Bisher konnte die Prüfmaske drei JSON-Messwerte zählen und dieselben Messungen trotzdem als fehlend melden.
- Bei bereits betroffenen Prüfungen berücksichtigt die Fehlauflistung die vorhandenen JSON-Messwerte ohne stillschweigende Datenbankänderung. Ist nur die gespeicherte Bewertung veraltet, weist die Maske auf „Prüfung serverseitig prüfen und abschließen“ hin; dieser Schritt übernimmt die Messwerte und bewertet die Prüfung neu.
- Fehlende und vorhandene, aber nicht auswertbare Messungen sind in der Hinweisliste unterscheidbar. Textuell gespeicherte Zahlenwerte werden wieder ausgewertet.
- Vier veraltete Testannahmen/-datensätze wurden korrigiert. Der reguläre Testlauf umfasst jetzt auch die Messdaten- und Prüfmaskenregressionen.
- Revisionen: Prüfapp `a2ed096`; Ceneos PHP Base `a631489` (unverändert).

## 27.09.2026 – Mehr Gerätedaten bei neuer Prüfung

- Oben in der Prüfmaske sind Inventar- und Seriennummer stets sichtbar, auch wenn sie am Gerät noch nicht hinterlegt sind. Vorhandene Altnummer, importierte Raumangabe und Kurzbeschreibung helfen bei der Identifizierung des Geräts.
- Die Gerätenummer-/Barcode-Suche bleibt unverändert.
- Revisionen: Prüfapp `a036ba8`; Ceneos PHP Base `a631489` (unverändert).

## 27.09.2026 – Gerätedaten und fehlende Prüfungsangaben sichtbar

- Nach der Gerätenummer-/Barcode-Suche und oben in der Prüfungsmaske werden Hersteller, Modell und vorhandene Inventar- bzw. Seriennummern angezeigt. Fehlende Hersteller- oder Modellangaben sind gelb markiert.
- Bei „Daten fehlen“ nennt die Ergebnisbox die konkreten offenen Pflichtangaben, Prüffragen und Messungen in einer gelb markierten Liste. Bei importierten Prüfungen werden nicht gespeicherte Pflichtfragen anhand des Prüfkatalogs ergänzt.
- Revisionen: Prüfapp `2b7c46e`; Ceneos PHP Base `a631489` (unverändert).

## 27.09.2026 – Barcode-Suche ohne schwere Startprüfungen

- Der lesende Endpunkt `/geraete/suche` startet ohne die bei jedem normalen App-Aufruf ausgeführten Schema-, Seed- und Wartungsprüfungen. Anmeldung und Kundenzugriff bleiben unverändert geprüft.
- Die Antwort zeigt `Server-Timing` für Bootstrap, Anmeldung, Datenbankabfrage und Zugriffskontrolle. Damit lässt sich die verbleibende Wartezeit im Browser gezielt zuordnen.
- Revisionen: Prüfapp `9209601`; Ceneos PHP Base `a631489` (unverändert).

## 27.09.2026 – Barcode-Suche beschleunigt

- Gescannte Nummern werden bei Enter sofort gesucht; längere Eingaben starten die Suche nach 100 statt 250 Millisekunden. Doppelte und überholte Anfragen werden abgebrochen, damit nur das aktuelle Ergebnis erscheint.
- Datenbank-Indizes für Geräte- und Altnummer verkürzen die Suche auch bei großem Gerätebestand.
- Revisionen: Prüfapp `9e2911e`; Ceneos PHP Base `a631489` (unverändert).

## 26.09.2026 – Fokus auf Inventarnummer nach Barcode-Suche

- Nach „Gerät neu anlegen“ aus der Gerätenummer-/Barcode-Suche wird das neue Geräteformular ohne Seitenwechsel geöffnet und der Fokus direkt auf „Inventarnummer“ gesetzt.
- Revisionen: Prüfapp `7e1d7cf`; Ceneos PHP Base `a631489` (unverändert).

## 26.09.2026 – Neues Gerät aus Barcode-Suche ohne Seitenwechsel

- Findet die Suche nach Gerätenummer oder Barcode kein Gerät, öffnet „Gerät neu anlegen“ das bereits vorhandene Geräteformular ohne Seiten-Reload. Die gesuchte Nummer wird übernommen, der Bereich sichtbar gemacht und das nächste Eingabefeld fokussiert.
- Ein begonnenes Formular mit anderer Gerätenummer wird nicht stillschweigend überschrieben; der Wechsel erfordert eine Bestätigung. Der Link bleibt als Rückfall für nicht verfügbare Skripte erhalten.
- Revisionen: Prüfapp `55007b5`; Ceneos PHP Base `a631489` (unverändert).

## 26.09.2026 – Speicherplatz-Kommentar nur bei mehreren Plätzen

- Bei einem einzelnen Prüf-Speicherplatz wird das Kommentarfeld ausgeblendet; vorhandene Kommentare bleiben beim Speichern erhalten. Ab zwei Plätzen sind die Kommentare zur Unterscheidung sichtbar.
- Als Beispiel nennt die Hilfe nun ausdrücklich einen Server mit zwei Netzteilen (PSU 1 und PSU 2).
- Revisionen: Prüfapp `a5e33bb`; Ceneos PHP Base `a631489` (unverändert).

## 26.09.2026 – Mehrere Speicherplätze direkt in der Prüfung

- In den Prüfungsdaten ergänzt „Weiterer Speicherplatz“ per HTMX zusätzliche BENNING-Speicherplätze mit Kommentar. Die Erklärung nennt ausdrücklich Geräte mit zwei Netzteilen (PSU 1 und PSU 2). Nummern und Kommentare bleiben beim Bearbeiten bestehender Prüfungen erhalten und erscheinen in der Prüfungsansicht.
- Beim Messdatenimport können mehrere Speicherplätze derselben manuellen Prüfung zugeordnet werden. Nach nur einem von zwei Netzteilen bleibt die Prüfung unvollständig; beide Messwertsätze werden getrennt erhalten.
- Revisionen: Prüfapp `bcdfea7`; Ceneos PHP Base `a631489` (unverändert).

## 26.09.2026 – Offene Prüfungen mit Messdaten klar kennzeichnen

- In der Importübersicht werden offene Prüfweb-Prüfungen mit bereits vorhandenen Messdaten und weiterhin fehlenden Angaben gelb als „Messdaten vorhanden · Daten fehlen“ markiert. Die Liste unterscheidet sie von Prüfungen ohne Messdaten.
- Bei leerem Speicherplatz führt „Speicherplatz hinzufügen“ direkt zum bearbeitbaren Speicherplatzfeld der Prüfung.
- Revisionen: Prüfapp `a4bc69e`; Ceneos PHP Base `a631489` (unverändert).

## 26.09.2026 – Messdaten aus CSV mit mehreren Prüftagen zuordnen

- Beim Import in bestehende Prüfweb-Prüfungen wird jede CSV-Zeile über ihr eigenes Prüfdatum und ihren Speicherplatz zugeordnet. Ein gemischter Export wird nicht mehr vollständig auf das Datum der ersten Zeile festgelegt.
- Das optionale Ersatz-Prüfdatum gilt nur für Zeilen ohne eigenes Datum. Nicht zuordenbare Zeilen bleiben unangetastet und erhalten einen konkreten Überspringgrund.
- Ein Regressionstest deckt einen Export mit 4, 20 und 52 Messungen an drei unterschiedlichen Prüftagen ab.
- Revisionen: Prüfapp `4cdffff`; Ceneos PHP Base `a631489` (unverändert).

## 25.09.2026 – Messdatenimport startet schneller

- „Messdaten importieren“ im Menü öffnet jetzt direkt eine schlanke Formularseite, ohne Kandidatensichtung und Importverlauf der großen Import-&-Sync-Seite aufzubauen. Beide Seiten verwenden dasselbe Upload-Formular; die neue Seite zeigt den Status der Hintergrundaufgabe.
- Der CSV-Upload für bestehende Prüfweb-Prüfungen wird vor dem Aufbau der umfangreichen Importübersicht als Hintergrundaufgabe vorgemerkt. Der Button zeigt während des Uploads einen Ladezustand.
- Die Übersicht lädt offene Prüfungen nur noch einmal, beschränkt die Messdatenliste auf manuelle Prüfungen und liest keine ungenutzten Messdaten-JSONs mehr mit.
- Revisionen: Prüfapp `87db3c7`, `29a6346`; Ceneos PHP Base `a631489` (unverändert).

## 25.09.2026 – Kommentierte Prüf-Speicherplätze je Gerät

- Im Geräteformular ergänzt „Weiterer Speicherplatz“ eine zusätzliche Zeile mit Speicherplatznummer und optionalem Kommentar, etwa „PSU links“ und „PSU rechts“. Hinzufügen und Entfernen aktualisieren per HTMX nur diesen Bereich; andere Formulareingaben bleiben erhalten.
- Bis zu acht Plätze werden am Gerät gespeichert und in der Geräteansicht sowie als Auswahlhilfe bei der Prüfung angezeigt. Bestehende Speicherplatznummern und die Import-Zuordnung bleiben erhalten.
- Revisionen: Prüfapp `60466fa`, Ceneos PHP Base `a631489`.

## 25.09.2026 – Schutzklassen-Auswahl mit Beispielbildern wiederhergestellt

- Die Karten für SK I, II, III und Kabel zeigen wieder passende Stecker-, Anschluss- und Leitungsbeispiele mit Bildunterschriften. Der CEE-Drehstrom-Sonderfall ist ebenfalls direkt sichtbar.
- Die Beispiele werden im HTML gerendert und bleiben auch ohne nachträgliche JavaScript-Umformung sichtbar. Die Auswahl bleibt auf kleinen Bildschirmen responsiv.
- Revisionen: Prüfapp `e42371c`, Ceneos PHP Base `a631489`.

## 25.09.2026 – Hersteller- und Modellauswahl wieder aktiv

- Hersteller und Modell werden im Geräteformular wieder als durchsuchbare Auswahl initialisiert, auch in bearbeiteten Gerätekarten.
- Modellvorschläge folgen dem gewählten Hersteller; bestehende Eingaben bleiben bei der Aktualisierung erhalten.
- Revisionen: Prüfapp `98a4346`, Ceneos PHP Base `a631489`.

## 25.09.2026 – Beide Prüfdaten sind Pflicht

- Das Prüfdatum ist bei neuen Prüfungen mit „heute“ vorausgefüllt; das nächste Prüfdatum wird zunächst ein Jahr später vorgeschlagen. Beide Angaben können angepasst werden.
- Elektro-, Leiter- und Legacy-Prüfungen verlangen beide Daten im Formular und beim serverseitigen Speichern. Die Prüfungsauswertung nennt ein fehlendes nächstes Prüfdatum ausdrücklich.
- Die kurzzeitig eingeführte Optionalität des nächsten Prüftermins wurde damit zurückgenommen.
- Revisionen: Prüfapp `d8d2960`, Ceneos PHP Base `a631489`.

## 25.09.2026 – Prüfdatum bleibt Pflichtfeld

- Das aktuelle Prüfdatum ist in Elektro-, Leiter- und Legacy-Prüfungen sichtbar als Pflichtfeld gekennzeichnet und wird auch beim Zwischenspeichern serverseitig verlangt.
- Der „Nächste Prüftermin“ ist davon getrennt und bleibt optional.
- Dieser Zwischenstand wurde mit `d8d2960` zurückgenommen; auch das nächste Prüfdatum ist Pflicht.
- Revisionen: Prüfapp `33e413e`, Ceneos PHP Base `a631489`.

## 25.09.2026 – Schutzklassen-Karten und optionaler Prüftermin

- Die grafische Auswahl für SK I–III und Kabel nutzt wieder ein kompaktes Kartenraster ohne übergroße feste Höhen.
- Das nächste Prüfdatum ist bei Elektro- und Leiterprüfungen optional. Neue Prüfungen beginnen ohne Termin; nur ein bewusst gewähltes Intervall setzt einen Vorschlag.
- Dieser Zwischenstand wurde mit `d8d2960` zurückgenommen.
- Revisionen: Prüfapp `7f61c56`, Ceneos PHP Base `a631489`.

## 25.09.2026 – Neues Gerät bleibt beim Listenwechsel erhalten

- „Neues Gerät“ steht jetzt wie „Neue Prüfung“ außerhalb des HTMX-Listenbereichs. Filter und Seitennavigation setzen ein begonnenes Geräteformular nicht mehr zurück.
- Eine übernommene Gerätenummer wird bei späteren Listenaktualisierungen nicht erneut ins Formular geschrieben.
- Revisionen: Prüfapp `3263915`, Ceneos PHP Base `a631489`.

## 25.09.2026 – Geräte-Vorschläge und gezielte Listenaktualisierung

- Hersteller und Modelle schlagen vorhandene Werte direkt im Eingabefeld vor, auch nach dem Filtern oder Seitenwechsel.
- HTMX liefert beim Filtern und Blättern nur noch die Geräteliste; die Schnellsuche „Neue Prüfung“ bleibt unverändert.
- Revisionen: Prüfapp `f0209c9`, Ceneos PHP Base `a631489`.

## 25.09.2026 – Mehrere Prüf-Speicherplätze je Gerät

- Geräte können optional mehrere Prüf-Speicherplätze hinterlegen, etwa Server oder Gateways mit zwei Netzteilen.
- Importzeilen für dieselbe Gerätenummer mit unterschiedlichen Speicherplätzen werden getrennt verarbeitet und nicht mehr als Widerspruch zusammengeworfen.
- Revisionen: Prüfapp `b0c098a`, Ceneos PHP Base `a631489`.

## 25.09.2026 – Geräteliste ohne Formular-Reset aktualisieren

- Filter und Seitennavigation aktualisieren nur noch die Geräteliste unterhalb der Schnellsuche.
- Eine bereits eingescannte oder eingetippte Gerätenummer für „Neue Prüfung“ bleibt dabei erhalten.
- Revisionen: Prüfapp `f368ea6`, Ceneos PHP Base `a631489`.

## 30.08.2026 – Leere ODS-Spalten ausgeblendet

- Wiederholte leere Tabellenzellen aus ODS-Dateien werden nicht mehr als künstliche „Spalte …“-Felder angezeigt oder gespeichert.
- Revisionen: Prüfapp `c3e877e`, Ceneos PHP Base `a631489`.

## 30.08.2026 – Kandidatenseite speichersparend geladen

- Rohdaten werden erst beim Öffnen eines einzelnen Kandidaten geladen; große Kandidatenläufe führen nicht mehr zu einem Speicherfehler der Importseite.
- Revisionen: Prüfapp `398e2ac`, Ceneos PHP Base `a631489`.

## 30.08.2026 – ODS-Herkunft bei CSV-Kandidaten sichtbar

- Zu jeder CSV-Zeile wird die zugeordnete ODS-Zeile lesbar als Tabelle angezeigt, einschließlich Geräte- und Regieangaben.
- Revisionen: Prüfapp `ebfeff9`, Ceneos PHP Base `a631489`.

## 28.08.2026 – CSV-Quellen zu Prüfweb-Prüfungen prüfen

- Der technische Debug-Zugang kann aktuelle Prüfweb-Prüfungen direkt mit den CSV-, ODS- und JSON-Kandidaten des neuesten Laufs abgleichen, auch wenn sie noch nicht zusammengeführt sind.
- Revisionen: Prüfapp `52ab6bb`, `b123e15`, Ceneos PHP Base `a631489`.

## 28.08.2026 – Rohdaten bei Kandidaten eingeklappt

- Die vollständigen Quelldaten bleiben beim Laden und Aktualisieren der Kandidatensicht eingeklappt.
- Revisionen: Prüfapp `d79e39b`, Ceneos PHP Base `a631489`.

## 28.08.2026 – Leere Zeilen aus Importverlauf entfernt

- Nachbearbeitungslisten zeigen nur noch Prüfungen mit gültiger Gerätenummer; alte Leerzeilen werden vollständig ausgeblendet.
- Revisionen: Prüfapp `9ef70bd`, Ceneos PHP Base `a631489`.

## 28.08.2026 – Importverlauf bereinigt

- Gelöschte oder nur kurz nummerierte Altgeräte und ihre Prüfungen erscheinen nicht mehr in den Nachbearbeitungslisten.
- Revisionen: Prüfapp `92ea96b`, Ceneos PHP Base `a631489`.

## 28.08.2026 – Benning-Kabelzeilen zuverlässig einlesen

- Kopflose ST-725-Zeilen mit „Kabel“ werden als SK1-Sonderfall erkannt und nicht mehr als leere Importkandidaten angezeigt.
- Revisionen: Prüfapp `c9d4bfd`, Ceneos PHP Base `a631489`.

## 28.08.2026 – Importseite stabilisiert

- Die Importseite bleibt funktionsfähig, wenn keine Statistik zur Prüfer-Migration vorliegt.
- Revisionen: Prüfapp `4cccd7f`, Ceneos PHP Base `a631489`.

## 28.08.2026 – Was ist neu? in sinnvoller Reihenfolge

- Aktuelle Prüfapp-Änderungen stehen vor älteren gemeinsamen Änderungen der Ceneos PHP Base.
- Revisionen: Prüfapp `85a51a6`, Ceneos PHP Base `4750c8f`.

## 28.08.2026 – Benning-CSV ohne Kopfzeile erkennen

- Unvollständige ST-725-Exporte mit einer einzelnen Vorsatzzeile werden wieder als Semikolon-CSV eingelesen.
- Speicherplatz, Schutzklasse, Prüfdatum und Ergebnis bleiben erhalten; es entstehen keine Scheinspalten oder JSON-artigen Rohdatensätze mehr.
- Revisionen: Prüfapp `2c26045`, Ceneos PHP Base `4750c8f`.

## 28.08.2026 – Kandidatenquellen vollständig vergleichen

- Hersteller und Modell stehen direkt in der Kandidatenvergleichstabelle.
- Die vollständigen Rohdaten jeder beteiligten Quelle können bei jedem Kandidatenfall angezeigt werden.
- Revisionen: Prüfapp `bad55c8`, Ceneos PHP Base `4750c8f`.

## 28.08.2026 – Eindeutige Prüfweb-Zuordnung

- Eindeutige manuelle Treffer werden auch dann automatisch ergänzt, wenn ihr Speicherplatz nur durch führende Nullen abweicht, etwa `045` und `45`.
- Eine fehlende manuelle Prüfart wird dabei aus der eindeutigen CSV ergänzt.
- Revisionen: Prüfapp `3db8191`, `0a96364`, Ceneos PHP Base `4750c8f`.

## 28.08.2026 – Revisions-Tags in „Was ist neu?“

- Die Prüfapp- und Ceneos-PHP-Base-Revisionen erscheinen direkt an den jeweiligen Änderungen als Tags.
- Revisionen: Prüfapp `e2cd2ed`, Ceneos PHP Base `4750c8f`.

## 28.08.2026 – Was ist neu? als persönliche Checkliste

- Es gibt nur noch eine aktuelle „Was ist neu?“-Benachrichtigung.
- Die einzelnen Änderungen stehen direkt unter Benachrichtigungen, sind bis zur Kenntnisnahme gelb markiert und lassen sich einzeln oder gesammelt abhaken.
- Revisionen: Prüfapp `786ddbb`, Ceneos PHP Base `4750c8f`.

## 28.08.2026 – Benachrichtigungsverlauf kompakt

- Unter Downloads sind zunächst nur die zehn neuesten Benachrichtigungen sichtbar; ältere Einträge lassen sich bei Bedarf aufklappen.
- Revisionen: Prüfapp `a37fbc9`, Ceneos PHP Base `4750c8f`.

## 28.08.2026 – Kandidatenfälle gesammelt öffnen

- Die offenen Fälle eines Kandidatenlaufs lassen sich gesammelt auf- und einklappen.

## 27.08.2026 – Quelldaten unvollständiger Kandidaten

- Die Kandidatensichtung zeigt auf Wunsch alle eingelesenen Werte der konkreten CSV-/ODS-Zeile an.

## 27.08.2026 – Manuelles Prüfergebnis hat Vorrang

- Ein in Prüfweb manuell als nicht bestanden markiertes Ergebnis bleibt bei der Kandidatenzusammenführung erhalten. CSV-Messwerte ergänzen die Prüfung, überschreiben aber eine mangelhafte Sichtprüfung nicht.

## 27.08.2026 – Speicherplätze beim Kandidatenabgleich

- Speicherplätze mit unterschiedlichen führenden Nullen, etwa `3` und `003`, werden als identisch behandelt und automatisch zusammengeführt.

## 27.08.2026 – Import-Neuaufbau und Kandidatensichtung

- Importierte Schutzklassen werden als `SK1`, `SK2` oder `SK3` vereinheitlicht.
- Fehlende CSV-/ODS-Regiezeit wird nicht mehr als `0` behandelt.
- Widersprüche in Importkandidaten sind gelb markiert und feldweise entscheidbar.
- Der Neuaufbau entfernt Altprüfungen ohne mindestens sechsstellige Gerätenummer.
- Revisionen: Prüfapp `a68d53a`, Ceneos PHP Base `4750c8f`.

Nutzerrelevante Änderungen erscheinen zusätzlich als persönliche „Was ist neu?“-Benachrichtigung und unter **Downloads → Was ist neu?**.

## 15.11.2026 · Navigation am rechten Rand

- Die Fachnavigation der Prüfapp liegt als Seitenleiste rechts; Mandant und App-Wechsel bleiben oben.
- Auf kleinen Bildschirmen öffnet sich das Menü von rechts.

## 28.10.2026 · Gemeinsamer Barcode-Scanner

Barcodekamera aus dem Prüf-Companion nach CENEOS Base ausgelagert; bestehende Fotoauswertung, manuelle Eingabe und Kopplung bleiben nutzbar. Base: `a595e65`. Prüfapp-Revision: `060a558`.
