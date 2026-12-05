<?php

declare(strict_types=1);

use Ceneos\PhpBase\Notification\ReleaseNotePublisher;
use Ceneos\PhpBase\Update\ReleaseNotes;

final class WhatsNewService
{
    /** @return list<array{id:string,date:string,title:string,items:list<string>}> */
    public static function entries(): array
    {
        return array_merge([[
            'id' => '2026-12-05-complete-invoice-selection',
            'date' => '05.12.2026',
            'title' => 'Rechnungsentwürfe übernehmen die vollständige Auswahl',
            'items' => ['Wenn ausgewählte Prüfungen noch keine Abrechnungsfreigabe haben oder bereits exportiert wurden, wird die Zahl der betroffenen Prüfungen angezeigt. Ein Entwurf entsteht erst für eine vollständig abrechenbare Auswahl.'],
            'kb_abrechnung_revision' => '048b915',
            'base_revision' => '5ce402a',
        ], [
            'id' => '2026-12-05-billing-locations-with-inspections',
            'date' => '05.12.2026',
            'title' => 'Abrechnungsfilter auf vorhandene Prüfungen begrenzt',
            'items' => ['Kunden, Standorte, Gebäude, Etagen, Räume und Prüfer werden in der Abrechnungsvorbereitung nur angeboten, wenn abgeschlossene Prüfungen ab 2025 vorliegen.'],
            'kb_abrechnung_revision' => '6446f4e',
            'base_revision' => '5ce402a',
        ], [
            'id' => '2026-12-05-device-confirm-pulse',
            'pruefapp_revision' => 'd15f936',
            'date' => '05.12.2026',
            'title' => 'Übernehmen leichter erkennen',
            'items' => ['Der Übernehmen-Eintrag für neue Gerätewerte pulsiert kurz. Bei reduzierter Bewegung bleibt nur eine feste Markierung.'],
            'base_revision' => '5ce402a',
        ], [
            'id' => '2026-12-03-device-model-create-option',
            'pruefapp_revision' => '4a4567f',
            'date' => '03.12.2026',
            'title' => 'Neue Gerätewerte direkt übernehmen',
            'items' => ['Ein neues Modell, ein neuer Hersteller oder eine neue Bezeichnung lässt sich per Klick auf „übernehmen“ oder mit Enter ins Gerät übernehmen.'],
            'base_revision' => '5ce402a',
        ], [
            'id' => '2026-12-03-profile-calendar-dates',
            'pruefapp_revision' => '2707a71',
            'date' => '03.12.2026',
            'title' => 'Kalenderfristen und deutsche Datumsangaben im Profil',
            'items' => ['Die standardmäßige Zweijahresfrist endet am Tag vor dem zweiten Jahrestag. Datumsangaben im Profil erscheinen im deutschen Format.'],
            'base_revision' => '5ce402a',
        ], [
            'id' => '2026-12-03-bghw-ladder-course',
            'pruefapp_revision' => 'f5a6090',
            'date' => '03.12.2026',
            'title' => 'BGHW-Kurs für Leitern und Tritte',
            'items' => ['Bei der Leiterprüfung im Profil führt ein Link zum offiziellen BGHW-Onlinetraining.'],
            'base_revision' => '5ce402a',
        ], [
            'id' => '2026-12-03-qualified-technicians',
            'pruefapp_revision' => '2545e85',
            'date' => '03.12.2026',
            'title' => 'Prüfungen für befähigte Techniker',
            'items' => ['Befähigte Techniker mit Unterschrift können Geräte im zugeordneten Kundenbereich anlegen und freigegebene Prüfungen erfassen.'],
            'base_revision' => '5ce402a',
        ], [
            'id' => '2026-12-03-global-mobile-device-actions',
            'pruefapp_revision' => 'ab0df6f',
            'date' => '03.12.2026',
            'title' => 'Neue Prüfung und neues Gerät am Smartphone',
            'items' => ['Auf dem Smartphone öffnet der Schnellzugriff die Prüfsuche oder das Geräteformular von jeder Seite mit PrüfApp-Navigation.'],
            'base_revision' => '5ce402a',
        ], [
            'id' => '2026-12-03-device-customer-filter',
            'pruefapp_revision' => '3e9e914',
            'date' => '03.12.2026',
            'title' => 'Kundenfilter in der Geräteübersicht',
            'items' => ['Zur Auswahl stehen Kunden, für die Geräte in der Geräteübersicht verfügbar sind.'],
            'base_revision' => '5ce402a',
        ], [
            'id' => '2026-12-03-mobile-device-actions',
            'pruefapp_revision' => '64b8e98',
            'date' => '03.12.2026',
            'title' => 'Geräteaktionen auf kleinen Bildschirmen',
            'items' => ['„Neue Prüfung“ und „Neues Gerät“ haben auf kleinen Bildschirmen einen direkten Schnellzugriff.'],
            'base_revision' => '5ce402a',
        ], [
            'id' => '2026-12-03-failed-check-completion',
            'pruefapp_revision' => 'dcc5884',
            'date' => '03.12.2026',
            'title' => 'Negative Prüfschritte direkt abschließen',
            'items' => ['Bei einem nicht bestandenen Prüfschritt und dokumentierter Maßnahme wird die Prüfung beim Speichern ohne weitere Messwerte als „Nicht bestanden“ abgeschlossen.'],
            'base_revision' => '5ce402a',
        ], [
            'id' => '2026-12-03-short-daily-room',
            'pruefapp_revision' => 'db02322',
            'date' => '03.12.2026',
            'title' => 'Lesbare Raumnummer im Tagesreport',
            'items' => ['Tages- und Wochenreports zeigen die Raumnummer oder den Raumnamen direkt in der Raumspalte.'],
            'base_revision' => '5ce402a',
        ], [
            'id' => '2026-12-03-typeplate-proposal-visible',
            'pruefapp_revision' => '89da23c',
            'date' => '03.12.2026',
            'title' => 'Typenschildvorschlag direkt anzeigen',
            'items' => ['Der Typenschildvorschlag steht bei den Gerätefeldern und bleibt nach erneutem Öffnen bis zu 30 Minuten abrufbar.'],
            'base_revision' => '5ce402a',
        ], [
            'id' => '2026-12-03-typeplate-image-size',
            'pruefapp_revision' => '1c78c86',
            'date' => '03.12.2026',
            'title' => 'Große Typenschildfotos auswerten',
            'items' => ['Die KI erhält bei großen Typenschildfotos eine verkleinerte Bildkopie. Das gespeicherte Foto bleibt in Originalqualität.'],
            'base_revision' => '5ce402a',
        ], [
            'id' => '2026-12-03-companion-entry',
            'pruefapp_revision' => 'ac63522 / 1313a39',
            'date' => '03.12.2026',
            'title' => 'Companion-Kopplung erreichbar',
            'items' => ['Der Companion-Einstieg und die Schaltflächen für Fotos und Barcodes führen zur Kopplung im Profil.'],
            'base_revision' => '5ce402a',
        ], [
            'id' => '2026-12-03-manual-customers-visible',
            'pruefapp_revision' => 'd9b459e',
            'date' => '03.12.2026',
            'title' => 'Selbst angelegte Kunden bleiben sichtbar',
            'items' => ['In der PrüfApp angelegte Kunden erscheinen auch ohne Prüfungen in der Strukturübersicht.'],
            'base_revision' => '5ce402a',
        ], [
            'id' => '2026-12-03-device-cable-length',
            'pruefapp_revision' => '1ffd700',
            'date' => '03.12.2026',
            'title' => 'Kabellänge am Gerät',
            'items' => ['Die Kabellänge steht direkt unter „Wärmegerät“ und wird bei neuen Elektroprüfungen automatisch übernommen.'],
            'base_revision' => '5ce402a',
        ], [
            'id' => '2026-12-03-structure-directory',
            'pruefapp_revision' => '629e977',
            'date' => '03.12.2026',
            'title' => 'Schnellere Strukturübersicht',
            'items' => [
                'Die Strukturübersicht zeigt Kunden und Standorte mit Prüfungen. Die Suche findet auch Einträge ohne Prüfungen.',
                'Bearbeitungsformulare, Fotos und SevDesk-Kontakte laden beim Öffnen nach. Der Verzeichnisabgleich hat einen eigenen Knopf.',
            ],
            'base_revision' => '5ce402a',
        ], [
            'id' => '2026-11-18-tenant-menu',
            'pruefapp_revision' => 'a4dcec6',
            'date' => '18.11.2026',
            'title' => 'Menübereich beim Mandantenwechsel beibehalten',
            'items' => ['Beim Mandantenwechsel bleibt der aktuelle Menübereich geöffnet. Detailseiten wechseln zur zugehörigen Übersicht.'],
            'base_revision' => 'e805bef',
        ], [
            'id' => '2026-11-16-transparent-signatures',
            'pruefapp_revision' => '4c8ce6a / 35bdc6c',
            'date' => '16.11.2026',
            'title' => 'Unterschriften ohne Papierhintergrund',
            'items' => ['Heller Papierhintergrund wird bei vorhandenen und neuen Profil- sowie importierten Berichtsunterschriften automatisch transparent dargestellt. Originaldateien bleiben erhalten.'],
            'base_revision' => 'a5badda',
        ], [
            'id' => '2026-11-16-mariadb-device-export',
            'pruefapp_revision' => '784b7d7',
            'date' => '16.11.2026',
            'title' => 'Geräteexport unter MariaDB korrigiert',
            'items' => ['Die Gerätenummernsortierung funktioniert in Export und Geräteübersicht mit MariaDB und SQLite. Der Export bricht nicht mehr durch eine SQLite-spezifische Abfrage ab.'],
            'base_revision' => 'a5badda',
        ], [
            'id' => '2026-11-16-created-invoice-reconciliation',
            'pruefapp_revision' => '4c3f9b0 / f7e8966',
            'kb_abrechnung_revision' => 'd1779ac / 278c662',
            'date' => '16.11.2026',
            'title' => 'Eigene Prüfungsrechnungen korrekt abgleichen',
            'items' => ['Die Rechnungsübersicht zeigt Bruttosummen in Euro sowie Gerätemenge und Regie direkt nach der Erstellung. Echte SevDesk-Positionen ergänzen den Abgleich; ein ausstehender Abruf wird verständlich angezeigt.', 'Mehrere eigenständige Prüfungen desselben Geräts sind ein neutraler Hinweis. Doppelte Prüfungs-IDs und gleicher Prüftag/Speicherplatz werden gezielt getrennt gekennzeichnet.'],
            'base_revision' => 'a5badda',
        ], [
            'id' => '2026-11-16-bundle-ci-cover',
            'pruefapp_revision' => 'd91984c',
            'date' => '16.11.2026',
            'title' => 'Sammelberichte mit CI-Deckblatt',
            'items' => ['Deckblatt und Inhaltsverzeichnis verwenden Dokumentlogo, CI-Farben und einheitliche Kopf-/Fußzeilen. Das Deckblatt zeigt Auftraggeber, Prüfzeitraum und den tatsächlichen Umfang des Sammelberichts.'],
            'base_revision' => 'a5badda',
        ], [
            'id' => '2026-11-16-import-measurement-recovery',
            'pruefapp_revision' => '699bb13 / d91984c / 39dd50e / d8198da',
            'date' => '16.11.2026',
            'title' => 'Messwerte älterer Importe wiederherstellen',
            'items' => ['In alten CSV- und Phoenix-Quelldaten vorhandene Messwerte lassen sich geprüft und gesichert in die Messwertfelder übernehmen. Vergleichszeichen, Einheiten und Prüfspannungen bleiben erhalten.', 'Bestehende Messwerte, Prüfungsidentität und Gesamtergebnis bleiben erhalten. Generierte Berichte werden nach der Übernahme erneuert.'],
            'base_revision' => 'a5badda',
        ], [
            'id' => '2026-11-16-bundle-contents-layout',
            'pruefapp_revision' => '573083f / 76ab735 / a8c16c4',
            'date' => '16.11.2026',
            'title' => 'Lesbare Sammel-PDFs und korrekte Berichtsdaten',
            'items' => ['Das Inhaltsverzeichnis nutzt die Seitenbreite mit mehr Platz für Raum und Gerät. Lange Angaben umbrechen sauber; Seiten- und Prüfnummern bleiben kompakt.', 'Seitenverweise berücksichtigen sämtliche Inhaltsseiten, auch bei aufgeteilten Sammelberichten.', 'Prüfberichte zeigen tatsächliche Messwerte auch bei vorhandener Prüfliste. Fehlende Messwerte werden klar benannt; Stammdaten sind keine Messungen. Logos bleiben unverzerrt und veraltete generierte Berichte werden erneuert.'],
            'base_revision' => 'a5badda',
        ], [
            'id' => '2026-11-16-regie-reason-required',
            'pruefapp_revision' => 'a78147c',
            'date' => '16.11.2026',
            'title' => 'Regiezeit mit Begründung erfassen',
            'items' => ['Sobald bei einer Prüfung Regiezeit eingetragen wird, ist eine Begründung erforderlich. Leere Begründungen werden im Formular und beim Speichern abgefangen.'],
            'base_revision' => 'a5badda',
        ], [
            'id' => '2026-11-16-compact-invoice-positions',
            'pruefapp_revision' => '031d9b4',
            'kb_abrechnung_revision' => '117cb7b / c02db09',
            'date' => '16.11.2026',
            'title' => 'Kompakte Rechnungspositionen',
            'items' => ['Prüfung, Prüfdatum und Gerätenummer stehen mit Mittelpunkten getrennt zusammen. Prüfpositionen verwenden Hersteller und Modell. Regiepositionen zeigen nur die Gerätezuordnung und ihre Begründung.'],
            'base_revision' => 'a5badda',
        ], [
            'id' => '2026-11-16-sevdesk-numbering',
            'pruefapp_revision' => '2584d07',
            'kb_abrechnung_revision' => '40219f6 / 1971584',
            'base_revision' => '979abbc',
            'date' => '16.11.2026',
            'title' => 'SevDesk-Rechnungsnummern und fortlaufende Referenzen',
            'items' => ['Prüfungsrechnungen übernehmen die nächste freie Rechnungsnummer aus SevDesk für Nummer und Kopf-/Betrefftexte. Die Referenz lautet je Empfänger fortlaufend „Elektroprüfung I, II, …“.', 'Leistungszeiträume werden in der Rechnungsansicht deutsch als TT.MM.JJJJ angezeigt.'],
        ], [
            'id' => '2026-11-16-companion-expired',
            'pruefapp_revision' => '74f12fc',
            'date' => '16.11.2026',
            'title' => 'Companion nach Sitzungsende neu verbinden',
            'items' => ['Bei abgelaufener oder getrennter Verbindung zeigt der Companion eine verständliche Seite mit Anleitung zum erneuten Koppeln. Auch Barcode- und Fotoübertragungen führen bei Sitzungsende dorthin.'],
            'base_revision' => 'fbd25ec',
        ], [
            'id' => '2026-11-16-invoice-texts-and-pdf',
            'date' => '16.11.2026',
            'title' => 'Vollständige Rechnungstexte und passende Sammel-PDFs',
            'items' => ['Historische Kopf-/Fußtexte und Betreff stehen bei der Vorbereitung als editierbare Vorlage bereit. Der Text „sofort fällig“ und die bisherigen Zahlungstage bleiben erhalten; Nummer und Leistungszeitraum gehören zur neuen Rechnung.', 'Vorhandene Gerätenamen, Hersteller, Modelle und Regiebegründungen erscheinen in den Positionen. Rechnungsbezogene Sammel-PDFs enthalten nur die aktiven Prüfungszuordnungen der Rechnung.'],
            'kb_abrechnung_revision' => 'eb55fb2 / 0aa8452',
            'pruefapp_revision' => 'c94845b / 4a04085',
            'base_revision' => 'ccd9653',
        ], [
            'id' => '2026-11-16-local-billing-preparation',
            'date' => '16.11.2026',
            'title' => 'Offene Prüfungen in der Prüfapp vorbereiten',
            'items' => ['Offene Prüfungen, Freigaben und die Betragsvorschau bleiben unter „Abrechnung vorbereiten“ in der Prüfapp. Offene Prüfungen sind dort auch ohne bisherige Freigabe sichtbar; archivierte Dubletten bleiben ausgeblendet.', 'Erst nach dem Erstellen eines Rechnungsentwurfs öffnet sich die Rechnung in Abrechnung. Die Mehrfachauswahl bleibt über alle Tabellenzeilen erhalten.'],
            'kb_abrechnung_revision' => 'f050439',
            'pruefapp_revision' => 'c61653f',
            'base_revision' => '2c16d88',
        ], [
            'id' => '2026-11-16-billing-gross-batches',
            'date' => '16.11.2026',
            'title' => 'Prüfungsrechnungen nach Bruttobetrag vorbereiten',
            'items' => ['Die nächste Rechnung lässt sich chronologisch je Rechnungsempfänger und Leistungsjahr mit Vorschau zwischen 500 und 1.000 Euro brutto vorbereiten. Regie und Umsatzsteuer sind berücksichtigt; der Entwurf wird erst auf Knopfdruck erstellt.', 'Bei fehlenden Abrechnungsfreigaben führt ein direkter Link zu den offenen Prüfungen. Der Rechnungsstatusfilter bleibt bei direkten Links erhalten.'],
            'kb_abrechnung_revision' => '3b9d9db',
            'pruefapp_revision' => '88864e8',
            'base_revision' => '1191df0',
        ], [
            'id' => '2026-11-15-central-outgoing-invoices',
            'date' => '15.11.2026',
            'title' => 'Ausgangsrechnungen in Abrechnung',
            'items' => ['Prüfungsrechnungen einschließlich Erstellung, Historie und Positionsabgleich öffnen jetzt im Modul Abrechnung.', 'Bestehende Rechnungszuordnungen bleiben erhalten. Eine Geräteauswahl kann weiterhin zur Abrechnung vorbereitet werden.'],
            'pruefapp_revision' => '5dee020',
            'base_revision' => '5315db7',
        ], [
            'id' => '2026-11-15-bsw-logo-contrast',
            'date' => '15.11.2026',
            'title' => 'BSW-Logo besser lesbar',
            'items' => ['Das BSW-Logo steht in der Kopfzeile auf einer weißen Fläche mit Abstand und mehr Höhe. Die Originalschrift bleibt dadurch auch auf dunkelblauem Hintergrund lesbar.'],
            'pruefapp_revision' => '4e7943f',
            'base_revision' => 'c14806d',
        ], [
            'id' => '2026-11-15-inspection-not-found',
            'date' => '15.11.2026',
            'title' => 'Verständliche Meldung bei fehlenden Prüfungen',
            'items' => ['Veraltete oder nicht zugängliche Prüfungslinks zeigen eine verständliche Seite mit direkten Links zur Prüfungs- und Geräteübersicht.'],
            'pruefapp_revision' => 'fdcc910',
            'base_revision' => '4290b16',
        ], [
            'id' => '2026-11-15-right-hand-navigation',
            'date' => '15.11.2026',
            'title' => 'Navigation am rechten Rand',
            'items' => ['Die Fachnavigation ist jetzt als rechte Seitenleiste organisiert. Mandant und App-Wechsel bleiben oben in der Kopfzeile.', 'Auf kleinen Bildschirmen öffnet sich das Menü von rechts, ohne den Inhalt zu verdecken.'],
        ], [
            'id' => '2026-11-15-ladder-checklist-and-iea',
            'date' => '15.11.2026',
            'title' => 'Leiterprüfung und importierte Messverfahren',
            'items' => ['Leiterprüfungen haben konkrete Sicht- und Funktionsprüfpunkte mit Bauartbezug und begründetem „Nicht zutreffend“. Vorhandene Antworten und abgeschlossene Kataloge bleiben erhalten.', 'Die Maske zeigt offene Angaben und behält Eingaben bei Fehlern. Sicherheitsrelevante Mängel müssen beschrieben und mit einer Maßnahme dokumentiert werden.', 'Importierter Ersatzableitstrom IEA wird mit passendem Grenzwert bewertet; die im BENNING-Einzelspeicher dokumentierte Schutzklasse wird übernommen.'],
            'pruefapp_revision' => '92d498a / 62d5264',
            'base_revision' => 'd46877d',
        ], [
            'id' => '2026-11-15-delete-unfinished-inspections',
            'date' => '15.11.2026',
            'title' => 'Unfertige Prüfungen löschen',
            'items' => ['Leiter- und Elektroprüfungen haben denselben Löschknopf für unfertige Prüfungen, auch bei „Daten fehlen“. Fehlende Pflichtfelder verhindern die Löschaktion nicht mehr.', 'Abgeschlossene oder einer Rechnung zugeordnete Prüfungen bleiben geschützt; der Kundenzugriff wird serverseitig geprüft.'],
            'pruefapp_revision' => '001af7f / 3c1fd30',
            'base_revision' => 'd46877d',
        ], [
            'id' => '2026-11-15-invoice-table-totals',
            'date' => '15.11.2026',
            'title' => 'Summen unter den Rechnungstabellen',
            'items' => ['Gerätemenge und Regiezeit haben in den verknüpften Prüfungen eigene Spalten und eine Summenzeile für aktive Zuordnungen.', 'Auch die Rechnungspositionen zeigen unten die Geräte- und Regiesummen laut Rechnung.'],
            'pruefapp_revision' => '7a5beb3',
            'base_revision' => 'd46877d',
        ], [
            'id' => '2026-11-12-historical-billing-reconciliation',
            'date' => '12.11.2026',
            'title' => 'Historische Rechnungen nachvollziehbar abstimmen',
            'items' => ['Rechnungen verwenden den tatsächlichen Leistungszeitraum aus SevDesk für ihre Zuordnungsvorschläge.', 'Genehmigte historische Restmengen stehen separat im Abgleich; dafür werden keine zusätzlichen Geräte oder Prüfungen erfunden.', 'Rechnerisch verteilte Sammelregie bleibt von den ursprünglichen Prüfminuten getrennt. Historische Quellergebnisse bleiben erhalten.'],
            'pruefapp_revision' => '48fb044',
            'base_revision' => '3b39312',
        ], [
            'id' => '2026-11-10-billing-mariadb-fix',
            'date' => '10.11.2026',
            'title' => 'Abrechnungsübersicht wieder verfügbar',
            'items' => ['Die Abrechnungsübersicht lädt wieder unter MariaDB.', 'Mehrfach zugeordnete Geräte und Prüfungen werden je Rechnung aus den aktiven Zuordnungen gezählt.'],
            'base_revision' => '3b39312',
            'pruefapp_revision' => '968fe85',
        ], [
            'id' => '2026-11-10-edulution-native-entry',
            'date' => '10.11.2026',
            'title' => 'Direkter Einstieg aus Edulution',
            'items' => ['Die Edulution-Kachel startet die normale SSO-Anmeldung ohne zusätzlichen App-Login-Knopf.', 'Bereits angemeldete Sitzungen öffnen direkt die Geräteansicht; unterbrochene Versuche können gezielt neu gestartet werden. Rollen und Anmeldeschutz bleiben erhalten.'],
            'base_revision' => '3b39312',
            'pruefapp_revision' => '8b49a4c',
        ], [
            'id' => '2026-10-29-shared-signature-pad',
            'date' => '29.10.2026',
            'title' => 'Gemeinsame Unterschrift-Zeichenfläche',
            'items' => ['Profil-Unterschriften verwenden die gemeinsame Base-Komponente für Maus, Stift und Finger.', 'Bild-Upload, bestehende Berichtssignaturen und die Freigabe zum Prüfen bleiben erhalten.'],
            'base_revision' => 'e389d9d',
            'pruefapp_revision' => '75fb291',
        ], [
            'id' => '2026-10-29-secret-field-status',
            'date' => '29.10.2026',
            'title' => 'Gespeicherte Zugangsdaten erkennen',
            'items' => ['Gespeicherte und geerbte Geheimnisse sind grün gekennzeichnet; fehlende Werte werden ausdrücklich angezeigt.', 'Neue Eingaben zeigen einen ungespeicherten Zustand. Ein leeres Feld behält den bisherigen Wert.'],
            'base_revision' => 'd04ff2e',
            'pruefapp_revision' => 'b3c59d8',
        ], [
            'id' => '2026-10-28-shared-barcode-scanner',
            'date' => '28.10.2026',
            'title' => 'Gemeinsamer Barcode-Scanner',
            'items' => ['Die Barcodekamera im Prüf-Companion wird jetzt gemeinsam mit Aufträge in CENEOS Base gepflegt.', 'Kameraformate werden vom Browser abgefragt; bei Treffer oder Stoppen wird die Kamera freigegeben. Fotoauswertung und manuelle Eingabe bleiben erhalten.'],
            'base_revision' => 'a595e65',
            'pruefapp_revision' => '060a558',
        ], [
            'id' => '2026-10-25-shared-legal-documents',
            'date' => '25.10.2026',
            'title' => 'Gemeinsame eRecht24-Rechtstexte',
            'items' => [
                'Impressum und Datenschutz werden im Controlcenter je Mandant und App verwaltet und aus eRecht24 aktualisiert.',
                'Veröffentlichte Texte sind ohne Anmeldung erreichbar. Bisherige Rechtslinks bleiben bis zur Veröffentlichung erhalten.',
            ],
            'pruefapp_revision' => '536a456',
            'base_revision' => '31c92fd',
        ], [
            'id' => '2026-10-25-automatic-sso-renewal',
            'date' => '25.10.2026',
            'title' => 'SSO und Sitzungserneuerung',
            'items' => [
                'Bestehende Keycloak-Sitzungen werden bei der Anmeldung automatisch wiederverwendet.',
                'Aktive Seiten halten die Sitzung aufrecht und erneuern fällige Tokens im Hintergrund. Sitzungsrollen bleiben dabei erhalten.',
                'Bei einer abgelaufenen Sitzung bleiben die Formulareingaben auf der Seite stehen.',
            ],
            'pruefapp_revision' => 'b8946e4 / 77780c2',
            'base_revision' => '9ed8e38 / d67e363 / 73835e2',
        ], [
            'id' => '2026-10-25-new-shared-customers',
            'date' => '25.10.2026',
            'title' => 'Neu angelegte gemeinsame Kunden',
            'items' => [
                'Neue Kunden und Standorte aus Controlcenter und Teilnehmerverwaltung werden auch in der Prüfapp bereitgestellt.',
                'Gemeinsame IDs und Mandanten bleiben erhalten. Zusätzliche Kundenfreigaben werden nicht automatisch vergeben.',
                'SevDesk und Kimai werden zentral mit einer Quellenwahl bei widersprüchlichen Änderungen abgeglichen.',
            ],
            'pruefapp_revision' => 'e676b67',
            'base_revision' => 'f05b767',
        ], [
            'id' => '2026-10-25-controlcenter-profiles-app-roles',
            'date' => '25.10.2026',
            'title' => 'Gemeinsame Profile und kombinierbare App-Rollen',
            'items' => [
                'Das Controlcenter bündelt Kunden, Standorte und Benutzerprofile. Ein gemeinsames Apps-Menü verbindet Prüfapp, Aufträge, Abrechnung und Teilnehmerverwaltung.',
                'Rollen wie Prüfer/in und Einkäufer/in lassen sich je Anwendung kombinieren. Administrative Rechte bleiben getrennt; reduzierte Sitzungsrollen gelten weiterhin.',
                'App-interne Kundenfreigaben und Prüfprofile bleiben unter Verwaltung → Prüfapp-Zugriffe & Befähigungen erreichbar.',
            ],
            'pruefapp_revision' => 'ed6684a / eb96b38',
            'base_revision' => 'b666656 / 97ecde0',
        ], [
            'id' => '2026-10-25-shared-mysql-connections',
            'date' => '25.10.2026',
            'title' => 'Gemeinsame MySQL-Anbindung vorbereitet',
            'items' => [
                'MySQL-Verbindungen werden zentral über CENEOS Base und RedBean verwaltet. Laufende Anfragen werden bei der Datenübernahme geschützt.',
                'Die Umstellung erfolgt erst nach Sicherung und vollständigem Datenvergleich auf dem Server; bis dahin bleibt die vorhandene Datenbank aktiv.',
            ],
            'pruefapp_revision' => '344cb89',
            'base_revision' => 'c93863b',
        ], [
            'id' => '2026-10-20-session-roles-and-sso-logout',
            'date' => '20.10.2026',
            'title' => 'Rolle für die Sitzung reduzieren und zentral abmelden',
            'items' => [
                'Administrative Konten können ihre Sitzungsrolle im Benutzermenü reduzieren und zur eigenen Rolle zurückkehren. Gespeicherte Rollen bleiben unverändert.',
                'Abmelden beendet die lokale Sitzung und die Keycloak-SSO-Sitzung.',
            ],
            'pruefapp_revision' => '80ef329',
            'base_revision' => '52b0c9a',
        ], [
            'id' => '2026-10-15-central-tenant-branding',
            'date' => '15.10.2026',
            'title' => 'Mandanten und Erscheinungsbild kommen aus CENEOS Base',
            'items' => [
                'Mandantennamen, Logos, Farben und Rechtslinks werden zentral in CENEOS Base gepflegt und von Prüfapp, Abrechnung und Auftragsmanagement verwendet.',
                'Abrechnungsmandanten sind abrechnende Firmen. Rechnungsempfänger und SevDesk-Kontakte bleiben eigenständige Fachdaten; die bisherigen Aufträge bleiben dem CENEOS-Mandanten zugeordnet.',
            ],
            'pruefapp_revision' => '04e6c2b (Ausgangsstand)',
            'base_revision' => 'cba176c (Ausgangsstand)',
        ], [
            'id' => '2026-10-15-ceneos-shared-link-and-table-controls',
            'date' => '15.10.2026',
            'title' => 'Einheitliche Links und Tabellenbedienung',
            'items' => [
                'Linkfelder für Impressum und Datenschutz öffnen gültige HTTP-/HTTPS-Adressen direkt in einem neuen Tab.',
                'Tabellenköpfe bleiben beim Scrollen sichtbar; die Seitenpfeile in Abrechnung und Auftragsmanagement kommen aus CENEOS Base.',
            ],
            'pruefapp_revision' => 'd2b34c8',
            'base_revision' => 'cba176c',
        ], [
            'id' => '2026-10-14-central-customer-directory',
            'date' => '14.10.2026',
            'title' => 'Kunden und Standorte liegen im gemeinsamen CENEOS-Verzeichnis',
            'items' => [
                'PrüFapp verknüpft Kunden und Standorte mit dem zentralen Mandantenverzeichnis und hält lokale Struktur-IDs für Gebäude, Etagen, Räume und Geräte stabil.',
                'Kunden- und Standortänderungen werden ins gemeinsame Verzeichnis gespiegelt; wenn es vorübergehend nicht erreichbar ist, erscheint ein Hinweis zum erneuten Speichern.',
            ],
            'pruefapp_revision' => '94a6e43',
            'base_revision' => 'c8c61cc',
        ], [
            'id' => '2026-10-11-central-base-admin-innogpt-scopes',
            'date' => '11.10.2026',
            'title' => 'Zentrale Verwaltung unter /admin/base',
            'items' => [
                'Mandanten, Gruppen und Rollen sind über denselben Admin-Pfad in den angeschlossenen Apps erreichbar.',
                'innoGPT-Schlüssel können global, je App und je Mandant hinterlegt werden. Die jeweils spezifischste Einstellung wird verwendet; ohne Schlüssel ist die Einrichtung vor der KI-Nutzung erforderlich.',
            ],
            'pruefapp_revision' => '70ef90f',
            'base_revision' => 'a631489',
        ], [
            'id' => '2026-09-27-request-server-timing',
            'date' => '27.09.2026',
            'title' => 'Wartezeiten beim Prüfungs-Speichern untersuchen',
            'items' => [
                'Im Browser-Netzwerkdialog zeigt „Server-Timing“ jetzt getrennt, wie lange App-Start, Speichern, Bewertung und PDF-Bericht dauern.',
            ],
            'pruefapp_revision' => 'fb6c0ac',
            'base_revision' => 'a631489',
        ], [
            'id' => '2026-09-27-cee-special-case-column',
            'date' => '27.09.2026',
            'title' => 'CEE-Sonderfall neben den Schutzklassen',
            'items' => [
                'Die CEE-Drehstrom-Auswahl steht jetzt als vierte Kachel direkt neben SK I, II und III.',
            ],
            'pruefapp_revision' => '3e59f2e',
            'base_revision' => 'a631489',
        ], [
            'id' => '2026-09-27-cable-protection-class-i',
            'date' => '27.09.2026',
            'title' => 'Kabelprüfung gehört zu Schutzklasse I',
            'items' => [
                '„Kabel“ ist keine zusätzliche Schutzklasse mehr: Schutzleiter-Leitungen gehören zu SK I, zweipolige Leitungen zur Prüfung des SK-II-Geräts.',
                'Bei belegtem passivem BENNING-Kabelprogramm wird kein Schutzleiterstrom IPE verlangt. Für normale SK-I-Geräte bleiben die Pflichtmessungen unverändert.',
            ],
            'pruefapp_revision' => '20c6329',
            'base_revision' => 'a631489',
        ], [
            'id' => '2026-09-27-device-filter-refresh',
            'date' => '27.09.2026',
            'title' => 'Gerätefilter lädt nur noch einmal',
            'items' => [
                'Filteränderungen werden gesammelt und mit „Filtern“ oder Enter angewendet.',
                'Vorschläge für Hersteller, Modell und Bezeichnung werden erst beim Öffnen eines Geräteformulars geladen. Dadurch entfallen die vielen Hintergrundabfragen nach jedem Filterwechsel.',
            ],
            'pruefapp_revision' => '78ffdbb',
            'base_revision' => 'a631489',
        ], [
            'id' => '2026-09-27-inspection-only-storage-slots',
            'date' => '27.09.2026',
            'title' => 'Prüf-Speicherplätze nur bei Prüfungen',
            'items' => [
                'Optionale Speicherplätze und Kommentare stehen nur noch bei der einzelnen Prüfung, nicht mehr am Gerät.',
                'Bereits erfasste Prüfungs-Speicherplätze bleiben erhalten.',
            ],
            'pruefapp_revision' => '8f8ccba',
            'base_revision' => 'a631489',
        ], [
            'id' => '2026-09-27-cable-length-evaluation-reason',
            'date' => '27.09.2026',
            'title' => 'Fehlende Kabellänge klar benannt',
            'items' => [
                'Wenn ein Schutzleiterwiderstand ohne Kabellänge nicht eindeutig bewertbar ist, steht jetzt ausdrücklich „Kabellänge fehlt“ bei der Prüfung.',
                'Nach Eintrag der Länge kann der vorhandene Messwert korrekt neu bewertet werden.',
            ],
            'pruefapp_revision' => '946a763',
            'base_revision' => 'a631489',
        ], [
            'id' => '2026-09-27-single-slot-measurements-evaluation',
            'date' => '27.09.2026',
            'title' => 'Importierte Messwerte korrekt auswerten',
            'items' => [
                'Messwerte aus einem einzelnen BENNING-Speicherplatz werden nun vollständig in die Prüfungsbewertung übernommen.',
                'Bei älteren betroffenen Prüfungen zeigt die Maske vorhandene Werte korrekt an und fordert bei veralteter Bewertung zum erneuten Prüfen und Abschließen auf.',
            ],
            'pruefapp_revision' => 'a2ed096',
            'base_revision' => 'a631489',
        ], [
            'id' => '2026-09-27-inspection-more-device-details',
            'date' => '27.09.2026',
            'title' => 'Mehr Gerätedaten bei neuer Prüfung',
            'items' => [
                'Oben in der Prüfmaske bleiben Inventar- und Seriennummer sichtbar, auch wenn sie noch nicht hinterlegt sind.',
                'Vorhandene Altnummer, Raumangabe und Kurzbeschreibung erleichtern die Identifizierung des Geräts.',
            ],
            'pruefapp_revision' => 'a036ba8',
            'base_revision' => 'a631489',
        ], [
            'id' => '2026-09-27-inspection-device-details-missing-list',
            'date' => '27.09.2026',
            'title' => 'Gerätedaten und fehlende Prüfpunkte auf einen Blick',
            'items' => [
                'Bei der neuen Prüfung zeigen Suche und Formular jetzt Hersteller, Modell und vorhandene Kennnummern des Geräts.',
                'Steht das Ergebnis auf „Daten fehlen“, nennt eine gelb markierte Liste die konkreten offenen Angaben, Prüffragen und Messungen.',
            ],
            'pruefapp_revision' => '2b7c46e',
            'base_revision' => 'a631489',
        ], [
            'id' => '2026-09-27-barcode-lookup-lightweight',
            'date' => '27.09.2026',
            'title' => 'Barcode-Suche startet ohne lange Wartezeit',
            'items' => [
                'Die Gerätenummer-/Barcode-Suche überspringt jetzt die aufwendigen Schema- und Wartungsprüfungen beim App-Start. Die Anmeldung und Kundenzuordnung bleiben geprüft.',
                'Im Netzwerkdialog zeigen Server-Timing-Werte, ob noch Zeit beim Start, bei der Datenbankabfrage oder bei der Zugriffskontrolle verloren geht.',
            ],
            'pruefapp_revision' => '9209601',
            'base_revision' => 'a631489',
        ], [
            'id' => '2026-09-27-barcode-lookup-speed',
            'date' => '27.09.2026',
            'title' => 'Barcode-Suche reagiert schneller',
            'items' => [
                'Gescannte Nummern werden sofort nach Enter gesucht. Bei Eingaben ohne Enter startet die Suche nach kurzer Pause; veraltete Ergebnisse werden nicht mehr angezeigt.',
                'Die Gerätenummernsuche nutzt jetzt Datenbank-Indizes.',
            ],
            'pruefapp_revision' => '9e2911e',
            'base_revision' => 'a631489',
        ], [
            'id' => '2026-09-26-barcode-focus-inventory',
            'date' => '26.09.2026',
            'title' => 'Inventarnummer nach Barcode-Suche direkt erfassen',
            'items' => [
                'Nach „Gerät neu anlegen“ aus der Gerätenummer-/Barcode-Suche steht der Cursor direkt im Feld „Inventarnummer“.',
            ],
            'pruefapp_revision' => '7e1d7cf',
            'base_revision' => 'a631489',
        ], [
            'id' => '2026-09-26-barcode-new-device-inline',
            'date' => '26.09.2026',
            'title' => 'Neues Gerät direkt aus dem Barcode anlegen',
            'items' => [
                'Wenn eine Gerätenummer oder ein Barcode noch nicht existiert, öffnet „Gerät neu anlegen“ das Formular jetzt direkt auf derselben Seite.',
                'Die gesuchte Nummer wird übernommen; ein begonnenes Formular mit anderer Nummer wird nur nach Bestätigung geändert.',
            ],
            'pruefapp_revision' => '55007b5',
            'base_revision' => 'a631489',
        ], [
            'id' => '2026-09-26-slot-comment-visibility',
            'date' => '26.09.2026',
            'title' => 'Speicherplätze übersichtlicher erfassen',
            'items' => [
                'Der Kommentar zu Platz 1 erscheint erst, wenn ein weiterer Speicherplatz ergänzt wird. Ein vorhandener Kommentar bleibt dabei erhalten.',
                'Die Erklärung zeigt einen Server mit zwei Netzteilen (PSU 1 und PSU 2) als Beispiel.',
            ],
            'pruefapp_revision' => 'a5e33bb',
            'base_revision' => 'a631489',
        ], [
            'id' => '2026-09-26-inspection-dual-psu-slots',
            'date' => '26.09.2026',
            'title' => 'Mehrere Speicherplätze in einer Prüfung',
            'items' => [
                'In den Prüfungsdaten fügt „Weiterer Speicherplatz“ zusätzliche Plätze mit Kommentar hinzu, etwa PSU 1 und PSU 2 bei Geräten mit zwei Netzteilen.',
                'Der Messdatenimport ordnet beide Plätze derselben Prüfung zu; nach nur einem Netzteil bleibt sie unvollständig.',
            ],
            'pruefapp_revision' => 'bcdfea7',
            'base_revision' => 'a631489',
        ], [
            'id' => '2026-09-26-pending-measurement-labels',
            'date' => '26.09.2026',
            'title' => 'Offene Prüfungen mit Messdaten erkennen',
            'items' => [
                'Die Importübersicht markiert offene Prüfungen, bei denen Messdaten schon vorhanden sind, aber noch Angaben fehlen. Prüfungen ohne Messdaten sind davon unterscheidbar.',
                'Fehlt der Speicherplatz, führt „Speicherplatz hinzufügen“ direkt zum Eingabefeld der Prüfung.',
            ],
            'pruefapp_revision' => 'a4bc69e',
            'base_revision' => 'a631489',
        ], [
            'id' => '2026-09-26-measurement-csv-row-dates',
            'date' => '26.09.2026',
            'title' => 'Messdaten aus mehreren Prüftagen importieren',
            'items' => [
                'Der Messdatenimport ordnet jede CSV-Zeile anhand ihres eigenen Prüfdatums und Speicherplatzes zu. Exporte mit mehreren Prüftagen können zusammen hochgeladen werden.',
                'Das optionale Ersatz-Prüfdatum wird nur verwendet, wenn einer CSV-Zeile das Datum fehlt. Nicht zuordenbare Zeilen bleiben unverändert und werden protokolliert.',
            ],
            'pruefapp_revision' => '4cdffff',
            'base_revision' => 'a631489',
        ], [
            'id' => '2026-09-25-pending-measurement-import-speed',
            'date' => '25.09.2026',
            'title' => 'Messdatenimport startet schneller',
            'items' => [
                'Der Menüpunkt „Messdaten importieren“ öffnet jetzt direkt das schlanke Upload-Formular statt der gesamten Importübersicht. Der Status der Hintergrundaufgabe bleibt dort sichtbar.',
                'Der CSV-Upload startet die Hintergrundaufgabe ohne Wartezeit durch den Aufbau der Importübersicht. Während des Uploads zeigt der Button einen Ladezustand.',
                'Die Importübersicht lädt offene Prüfweb-Prüfungen nur einmal und ohne ungenutzte Messdaten-JSONs.',
            ],
            'pruefapp_revision' => '87db3c7 · 29a6346',
            'base_revision' => 'a631489',
        ], [
            'id' => '2026-09-25-commented-device-storage-slots',
            'date' => '25.09.2026',
            'title' => 'Mehrere Prüf-Speicherplätze mit Kommentar',
            'items' => [
                'Im Geräteformular ergänzt „Weiterer Speicherplatz“ eine Zeile für Nummer und Kommentar, etwa für zwei Netzteile. Nur der Speicherplatzbereich wird dabei aktualisiert.',
                'Die hinterlegten Plätze und Kommentare erscheinen auch als Auswahlhilfe in der Prüfung.',
            ],
            'pruefapp_revision' => '60466fa',
            'base_revision' => 'a631489',
        ], [
            'id' => '2026-09-25-protection-class-examples-restored',
            'date' => '25.09.2026',
            'title' => 'Schutzklassen-Auswahl mit Beispielbildern',
            'items' => [
                'Die Karten für SK I, II, III und Kabel zeigen wieder passende Stecker-, Anschluss- und Leitungsbeispiele direkt im Formular.',
                'Der CEE-Drehstrom-Sonderfall ist ebenfalls sichtbar; die Bildbeispiele hängen nicht mehr von einer nachträglichen JavaScript-Umformung ab.',
            ],
            'pruefapp_revision' => 'e42371c',
            'base_revision' => 'a631489',
        ], [
            'id' => '2026-09-25-manufacturer-model-selects',
            'date' => '25.09.2026',
            'title' => 'Hersteller- und Modellauswahl wieder aktiv',
            'items' => [
                'Hersteller und Modell sind wieder durchsuchbare Auswahlfelder; Modellvorschläge folgen dem gewählten Hersteller.',
            ],
            'pruefapp_revision' => '98a4346',
            'base_revision' => 'a631489',
        ], [
            'id' => '2026-09-25-both-inspection-dates-required',
            'date' => '25.09.2026',
            'title' => 'Beide Prüfdaten sind Pflicht',
            'items' => [
                'Das Prüfdatum ist mit „heute“ vorausgefüllt; das nächste Prüfdatum wird zunächst ein Jahr später vorgeschlagen.',
                'Beide Daten können geändert werden, dürfen beim Speichern aber nicht leer bleiben. Die frühere Optionalität wurde zurückgenommen.',
            ],
            'pruefapp_revision' => 'd8d2960',
            'base_revision' => 'a631489',
        ], [
            'id' => '2026-09-25-current-test-date-required',
            'date' => '25.09.2026',
            'title' => 'Prüfdatum bleibt Pflichtfeld',
            'items' => [
                'Zwischenstand: Das aktuelle Prüfdatum war Pflicht, der nächste Prüftermin optional. Auch das nächste Prüfdatum ist inzwischen wieder Pflicht.',
            ],
            'pruefapp_revision' => '33e413e',
            'base_revision' => 'a631489',
        ], [
            'id' => '2026-09-25-protection-cards-optional-due-date',
            'date' => '25.09.2026',
            'title' => 'Schutzklassen-Karten und Prüftermin-Zwischenstand',
            'items' => [
                'Die grafische Auswahl für SK I–III und Kabel ist wieder kompakt und übersichtlich.',
                'Zwischenstand: Das nächste Prüfdatum konnte kurzzeitig leer bleiben; diese Änderung wurde zurückgenommen.',
            ],
            'pruefapp_revision' => '7f61c56',
            'base_revision' => 'a631489',
        ], [
            'id' => '2026-09-25-new-device-form-stable',
            'date' => '25.09.2026',
            'title' => 'Neues Gerät bleibt beim Listenwechsel erhalten',
            'items' => [
                'Filter und Seitennavigation setzen ein begonnenes Geräteformular nicht mehr zurück.',
                'Eine übernommene Gerätenummer wird bei späteren Listenaktualisierungen nicht erneut ins Formular geschrieben.',
            ],
            'pruefapp_revision' => '3263915',
            'base_revision' => 'a631489',
        ], [
            'id' => '2026-09-25-device-autocomplete-list-refresh',
            'date' => '25.09.2026',
            'title' => 'Geräte-Vorschläge und gezielte Listenaktualisierung',
            'items' => [
                'Hersteller und Modelle schlagen vorhandene Werte direkt im Eingabefeld vor, auch nach dem Filtern oder Seitenwechsel.',
                'Beim Filtern und Blättern bleibt die Schnellsuche „Neue Prüfung“ unverändert.',
            ],
            'pruefapp_revision' => 'f0209c9',
            'base_revision' => 'a631489',
        ], [
            'id' => '2026-09-25-multiple-device-storage-slots',
            'date' => '25.09.2026',
            'title' => 'Mehrere Prüf-Speicherplätze je Gerät',
            'items' => [
                'Geräte können optional mehrere Prüf-Speicherplätze hinterlegen, etwa Server oder Gateways mit zwei Netzteilen.',
                'Importzeilen für dieselbe Gerätenummer mit unterschiedlichen Speicherplätzen werden getrennt verarbeitet und nicht mehr als Widerspruch zusammengeworfen.',
            ],
            'pruefapp_revision' => 'b0c098a',
            'base_revision' => 'a631489',
        ], [
            'id' => '2026-09-25-device-list-partial-refresh',
            'date' => '25.09.2026',
            'title' => 'Geräteliste ohne Formular-Reset aktualisieren',
            'items' => [
                'Filter und Seitennavigation aktualisieren nur noch die Geräteliste unterhalb der Schnellsuche.',
                'Eine bereits eingescannte oder eingetippte Gerätenummer für „Neue Prüfung“ bleibt dabei erhalten.',
            ],
            'pruefapp_revision' => 'f368ea6',
            'base_revision' => 'a631489',
        ], [
            'id' => '2026-08-30-ods-empty-columns',
            'date' => '30.08.2026',
            'title' => 'Leere ODS-Spalten ausgeblendet',
            'items' => [
                'Wiederholte leere Tabellenzellen aus ODS-Dateien werden nicht mehr als künstliche „Spalte …“-Felder angezeigt oder gespeichert.',
            ],
            'pruefapp_revision' => 'c3e877e',
            'base_revision' => 'a631489',
        ], [
            'id' => '2026-08-30-import-page-memory-stability',
            'date' => '30.08.2026',
            'title' => 'Kandidatenseite speichersparend geladen',
            'items' => [
                'Rohdaten werden erst beim Öffnen eines einzelnen Kandidaten geladen; große Kandidatenläufe führen nicht mehr zu einem Speicherfehler der Importseite.',
            ],
            'pruefapp_revision' => '398e2ac',
            'base_revision' => 'a631489',
        ], [
            'id' => '2026-08-30-candidate-ods-evidence',
            'date' => '30.08.2026',
            'title' => 'ODS-Herkunft bei CSV-Kandidaten sichtbar',
            'items' => [
                'Zu jeder CSV-Zeile wird die zugeordnete ODS-Zeile lesbar als Tabelle angezeigt, einschließlich Geräte- und Regieangaben.',
            ],
            'pruefapp_revision' => 'ebfeff9',
            'base_revision' => 'a631489',
        ], [
            'id' => '2026-08-28-candidate-source-debug',
            'date' => '28.08.2026',
            'title' => 'CSV-Quellen zu Prüfweb-Prüfungen prüfen',
            'items' => [
                'Der technische Debug-Zugang kann aktuelle Prüfweb-Prüfungen direkt mit den CSV-, ODS- und JSON-Kandidaten des neuesten Laufs abgleichen, auch wenn sie noch nicht zusammengeführt sind.',
            ],
            'pruefapp_revision' => '52ab6bb · b123e15',
            'base_revision' => 'a631489',
        ], [
            'id' => '2026-08-28-candidate-source-data-collapsed',
            'date' => '28.08.2026',
            'title' => 'Rohdaten bei Kandidaten eingeklappt',
            'items' => [
                'Die vollständigen Quelldaten bleiben beim Laden und Aktualisieren der Kandidatensicht eingeklappt.',
            ],
            'pruefapp_revision' => 'd79e39b',
            'base_revision' => 'a631489',
        ], [
            'id' => '2026-08-28-import-history-empty-rows',
            'date' => '28.08.2026',
            'title' => 'Leere Zeilen aus Importverlauf entfernt',
            'items' => [
                'Nachbearbeitungslisten zeigen nur noch Prüfungen mit gültiger Gerätenummer; alte Leerzeilen werden vollständig ausgeblendet.',
            ],
            'pruefapp_revision' => '9ef70bd',
            'base_revision' => 'a631489',
        ], [
            'id' => '2026-08-28-import-history-cleanup',
            'date' => '28.08.2026',
            'title' => 'Importverlauf bereinigt',
            'items' => [
                'Gelöschte oder nur kurz nummerierte Altgeräte und ihre Prüfungen erscheinen nicht mehr in den Nachbearbeitungslisten.',
            ],
            'pruefapp_revision' => '92ea96b',
            'base_revision' => 'a631489',
        ], [
            'id' => '2026-08-28-benning-cable-records',
            'date' => '28.08.2026',
            'title' => 'Benning-Kabelzeilen zuverlässig einlesen',
            'items' => [
                'Kopflose ST-725-Zeilen mit „Kabel“ werden als SK1-Sonderfall erkannt und nicht mehr als leere Importkandidaten angezeigt.',
            ],
            'pruefapp_revision' => 'c9d4bfd',
            'base_revision' => 'a631489',
        ], [
            'id' => '2026-08-28-import-page-stability',
            'date' => '28.08.2026',
            'title' => 'Importseite stabilisiert',
            'items' => [
                'Die Importseite bleibt funktionsfähig, wenn keine Statistik zur Prüfer-Migration vorliegt.',
            ],
            'pruefapp_revision' => '4cccd7f',
            'base_revision' => 'a631489',
        ], [
            'id' => '2026-08-28-whats-new-order',
            'date' => '28.08.2026',
            'title' => 'Was ist neu? in sinnvoller Reihenfolge',
            'items' => [
                'Aktuelle Prüfapp-Änderungen stehen jetzt vor älteren gemeinsamen Änderungen der Ceneos PHP Base.',
            ],
            'pruefapp_revision' => '85a51a6',
            'base_revision' => '4750c8f',
        ], [
            'id' => '2026-08-28-benning-headerless-csv',
            'date' => '28.08.2026',
            'title' => 'Benning-CSV ohne Kopfzeile erkennen',
            'items' => [
                'Unvollständige ST-725-Exporte mit einer einzelnen Vorsatzzeile werden wieder als CSV gelesen.',
                'Speicherplatz, Schutzklasse, Prüfdatum und Ergebnis werden daraus korrekt übernommen; es entstehen keine Scheinspalten oder JSON-artigen Rohdatensätze mehr.',
            ],
            'pruefapp_revision' => '2c26045',
            'base_revision' => '4750c8f',
        ], [
            'id' => '2026-08-28-candidate-source-comparison',
            'date' => '28.08.2026',
            'title' => 'Kandidatenquellen vollständig vergleichen',
            'items' => [
                'Die Kandidatentabelle zeigt Hersteller und Modell direkt neben den übrigen Werten.',
                'Die vollständigen Rohdaten aller beteiligten Quellen lassen sich in jedem Fall anzeigen.',
            ],
            'pruefapp_revision' => 'bad55c8',
            'base_revision' => '4750c8f',
        ], [
            'id' => '2026-08-28-manual-candidate-safe-match',
            'date' => '28.08.2026',
            'title' => 'Eindeutige Prüfweb-Zuordnung',
            'items' => [
                'CSV-Messdaten werden bei gleicher Gerätenummer und gleichem Datum automatisch an die passende Prüfweb-Prüfung ergänzt.',
                'Speicherplätze werden dabei auch bei führenden Nullen gleich behandelt, etwa 045 und 45; eine fehlende manuelle Prüfart wird aus der eindeutigen CSV ergänzt.',
            ],
            'pruefapp_revision' => '3db8191 · 0a96364',
            'base_revision' => '4750c8f',
        ], [
            'id' => '2026-08-28-compact-notification-history',
            'date' => '28.08.2026',
            'title' => 'Kompakter Benachrichtigungsverlauf',
            'items' => [
                'Unter Benachrichtigungen werden zunächst die zehn neuesten Einträge angezeigt; ältere lassen sich aufklappen.',
            ],
            'pruefapp_revision' => 'a37fbc9',
            'base_revision' => '4750c8f',
        ], [
            'id' => '2026-08-28-candidate-toggle-all',
            'date' => '28.08.2026',
            'title' => 'Kandidatenfälle gesammelt öffnen',
            'items' => [
                'Im Kandidatenlauf lassen sich alle offenen Fälle mit einem Klick aufklappen und anschließend wieder einklappen.',
            ],
            'pruefapp_revision' => 'cc6ace9',
            'base_revision' => '4750c8f',
        ], [
            'id' => '2026-08-27-candidate-source-data',
            'date' => '27.08.2026',
            'title' => 'Unvollständige Importkandidaten prüfen',
            'items' => [
                'Bei unvollständigen Kandidaten lassen sich jetzt alle eingelesenen Quelldaten der konkreten CSV-/ODS-Zeile anzeigen.',
            ],
            'pruefapp_revision' => '734503c',
            'base_revision' => '4750c8f',
        ], [
            'id' => '2026-08-27-manual-failure-wins',
            'date' => '27.08.2026',
            'title' => 'Manuell nicht bestandene Prüfungen',
            'items' => [
                'Ein manuell als nicht bestanden markiertes Prüfergebnis bleibt verbindlich, auch wenn importierte Messwerte bestanden sind.',
                'CSV-Messdaten werden trotzdem ergänzt, etwa zur Dokumentation einer mangelhaften Sichtprüfung.',
            ],
            'pruefapp_revision' => '2fe43e2',
            'base_revision' => '4750c8f',
        ], [
            'id' => '2026-08-27-candidate-leading-zeroes',
            'date' => '27.08.2026',
            'title' => 'Kandidaten: Speicherplätze mit führenden Nullen',
            'items' => [
                'Speicherplätze wie 3 und 003 werden als gleicher Wert erkannt und nicht mehr als Widerspruch angezeigt.',
                'Gleiche CSV- und Prüfweb-Prüfungen werden damit automatisch zusammengeführt.',
            ],
            'pruefapp_revision' => '979f09a',
            'base_revision' => '4750c8f',
        ], [
            'id' => '2026-08-27-import-rebuild',
            'date' => '27.08.2026',
            'title' => 'Import-Neuaufbau und Kandidatensichtung',
            'items' => [
                'Prüfarten aus Importquellen werden einheitlich als SK1, SK2 oder SK3 gespeichert.',
                'Fehlende Regiezeit aus CSV/ODS wird nicht mehr als 0 interpretiert.',
                'Widersprüchliche Kandidatenfelder werden gelb hervorgehoben und müssen gezielt entschieden werden.',
                'Beim Neuaufbau werden Altprüfungen ohne mindestens sechsstellige Gerätenummer entfernt.',
            ],
            'pruefapp_revision' => 'a68d53a',
            'base_revision' => '4750c8f',
        ]], ReleaseNotes::entries());
    }

    public static function latestReleaseId(): string
    {
        return (string) (self::entries()[0]['id'] ?? '');
    }

    public static function publishForCurrentUser(): void
    {
        $user = current_user();
        if ($user === null) {
            return;
        }
        $userId = (int) $user->id;
        $releaseId = self::latestReleaseId();
        $obsoleteIds = [];
        foreach (\Ceneos\PhpBase\Notification\NotificationRepository::forUser($userId, 500) as $notification) {
            if (($notification['category'] ?? '') === 'whats_new' && ($notification['dedupe_key'] ?? '') !== 'whats-new:' . $releaseId . ':user:' . $userId) {
                $obsoleteIds[] = (int) ($notification['id'] ?? 0);
            }
        }
        \Ceneos\PhpBase\Notification\NotificationRepository::deleteMany($obsoleteIds);
        ReleaseNotePublisher::publishForUser($userId, $releaseId, 'Was ist neu?', 'Neue und geänderte Funktionen sind zur Kenntnisnahme markiert.', url_for('downloads#whats-new'));
    }
}
