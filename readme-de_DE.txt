=== 2FA Extended Duration for Wordfence ===
Contributors: michelechesi
Tags: wordfence, 2fa, zwei-faktor, anmeldung, sicherheit
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.2.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Stellt die Dauer ein, für die Wordfence Login Security ein Gerät nach der 2FA-Prüfung merkt – global und pro Nutzer.

== Description ==

Wordfence Login Security kann ein Gerät nach erfolgreicher 2FA-Prüfung merken (Häkchen „Remember for 30 days“). Wordfence bietet dafür keine Oberfläche, die Dauer ist aber als Einstellung `remember-device-duration` gespeichert. Dieses Plugin setzt sie – global und pro Nutzer.

* Globaler Standard in Tagen (Standard 30, Maximum 3650) unter Einstellungen → 2FA-Dauer für Wordfence.
* Optional eigener Wert pro Nutzer im Benutzerprofil (nur Administratoren). Leer = Standard.
* Ein Nutzer mit eigenem Wert bekommt genau diese Dauer, aber nur, wenn er bei der Anmeldung das Häkchen setzt.
* Bereits gesetzte Cookies behalten ihre alte Laufzeit; der neue Wert gilt ab der nächsten Anmeldung.
* Beim Deaktivieren wird der Wordfence-Standard (30 Tage) wiederhergestellt, beim Löschen werden Optionen und Nutzerwerte entfernt.

Dieses Plugin ist ein unabhängiges Zusatzplugin und steht in keiner Verbindung zu Defiant Inc. oder Wordfence. „Wordfence“ ist eine Marke der jeweiligen Inhaber. Es nutzt interne Klassen von Wordfence Login Security, die sich mit Updates ändern können. Nutzung auf eigene Verantwortung.

== Installation ==

1. Plugin-Ordner nach `wp-content/plugins/` kopieren (oder das ZIP unter Plugins → Installieren hochladen) und aktivieren.
2. In Wordfence unter Login Security → Einstellungen die Option „Gerät merken“ einschalten.
3. Unter Einstellungen → 2FA-Dauer für Wordfence den Standard in Tagen festlegen.
4. Optional: Im Benutzerprofil das Feld „2FA-Dauer (Tage)“ ausfüllen.

== Changelog ==

= 1.2.1 =
* Übersetzungen ergänzt: Spanisch, Portugiesisch (Brasilien), Niederländisch, Polnisch, Japanisch und Chinesisch (vereinfacht).

= 1.2.0 =
* Automatische Updates über GitHub-Releases (Plugin Update Checker 6.x) mit lokalisiertem „Details ansehen“-Popup; Englisch ist jetzt die Quellsprache (Deutsch, Dänisch, Italienisch und Französisch als Übersetzungen); Anzeigename in „2FA Extended Duration for Wordfence“ geändert (auf Deutsch weiterhin „2FA-Dauer für Wordfence“); readme-Dateien und englische README ergänzt.

= 1.1.5 =
* Ordner, Hauptdatei, Textdomain und Repository in 2fa-extended-duration-for-wordfence umbenannt.

= 1.1.0 =
* Eigener Wert pro Nutzer (Benutzerprofil), Standard 30 Tage, Übersicht der Nutzer mit eigenem Wert.

= 1.0.0 =
* Erste Version (globale Dauer).

