# MGD EU Label für WooCommerce

Hängt die offizielle farbige EU-Gewährleistungsinformation als PDF an die Kundenmails „Bestellung in Bearbeitung“ und „Bestellung in Wartestellung“. Standardvorlagen zeigen zusätzlich einen kurzen Hinweis. Eigene Vorlagen übernehmen den Zusatztext, wenn sie den WooCommerce-Hook für Bestell-Metadaten ausführen. Der Anhang wird unabhängig davon über den E-Mail-Anhangfilter eingebunden.

## Installation

1. Das Release-ZIP in WordPress unter **Plugins → Installieren → Plugin hochladen** auswählen.
2. Das Plugin aktivieren. WooCommerce muss ebenfalls aktiv sein.
3. Unter **WooCommerce → MGD EU Label** die PDF-Beilage einschalten und die Sprache auswählen.

Die Funktion ist nach Installation ausgeschaltet. Sie ergänzt vorhandene Anhänge. Mails an die Shopverwaltung, Bestellabschluss-, Versand- und Erstattungsmails bleiben außerhalb ihres Anwendungsbereichs. Shops mit einer speziellen ersten Kundenmail sollten den gewählten Vorlagentyp vor der Aktivierung prüfen.

Die Originalgrafik liegt im Plugin-Paket. Für den Anhang wird keine externe URL aufgerufen und das Plugin speichert keine Bestell- oder Empfängerdaten. Vorlagen werden zur Laufzeit ergänzt. Zum Rückbau reicht es, den Schalter auszuschalten.

## Tests

`php tests/run.php` prüft mit synthetischen WooCommerce-Objekten die beiden Bestätigungsarten, fremde Mails, Sprachen und vorhandene Anhänge. Der Test sendet keine E-Mail und legt keine Bestellung an.

[EU-Originaldateien und Hinweise](https://commission.europa.eu/publications/practical-guidelines-and-high-resolution-vector-files-eu-notice-and-label-product-guarantees_en)


## Lizenzvertrag und Dienste (Entwurf)

Lizenz: GPL-2.0-or-later, siehe `LICENSE`. Hinweise zu Marke, Namensnennung und dem offiziellen Update-Service: `MGD-HINWEISE.md`. Updates und Support gibt es optional über ein Konto auf https://theme.michael-gahn.de (Bedingungen: /nutzungsbedingungen, ab Veröffentlichung). Ohne Konto läuft das Produkt weiter.

_Entwurf, anwaltlich zu prüfen._
