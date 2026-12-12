# 2FA-Dauer für Wordfence

**Version:** 1.1.5

Stellt die Dauer ein, für die **Wordfence Login Security** ein Gerät nach erfolgreicher 2FA-Prüfung merkt (Häkchen „Remember for 30 days“). Wordfence bietet dafür keine Oberfläche, die Dauer ist aber als Einstellung `remember-device-duration` gespeichert. Dieses Plugin setzt sie, global und pro Nutzer.

## Hinweis

Dieses Plugin ist ein unabhängiges Zusatzplugin und steht in keiner Verbindung zu Defiant Inc. oder Wordfence. „Wordfence“ ist eine Marke der jeweiligen Inhaber. Es nutzt interne Klassen von Wordfence Login Security, die sich mit Updates ändern können. Nutzung auf eigene Verantwortung, ohne Gewähr und ohne Support-Anspruch.

## Lizenz

GPL-2.0-or-later, siehe `LICENSE`.

## Repository

https://github.com/Michele64/2fa-extended-duration-for-wordfence

Release erstellen: Version in `README.md`, `2fa-extended-duration-for-wordfence.md` und im Plugin-Header (`Version:` und `WF2FAGM_VERSION`) anheben, dann `./release.sh` (oder `./release.sh --dry-run` zum Testen). Das Skript liest die Version nur, prüft sie auf Übereinstimmung und macht Commit, Tag, Push und GitHub-Release mit ZIP. Es ändert selbst keine Dateien.

## Installation

1. Ordner `2fa-extended-duration-for-wordfence` nach `wp-content/plugins/` kopieren (oder ZIP über „Plugins → Installieren“ hochladen).
2. Plugin aktivieren.
3. In Wordfence unter **Login Security → Einstellungen** die Option „Gerät merken“ („Allow remembering device“) einschalten.
4. Unter **Einstellungen → 2FA-Dauer für Wordfence** den Standard in Tagen festlegen (Standard 30, Maximum 3650).
5. Optional: Im **Benutzerprofil** (Administratoren) das Feld „2FA-Dauer (Tage)“ ausfüllen. Leer = Standard.

## Verhalten

- Nutzer ohne eigenen Wert bekommen den Standard (ab Werk 30 Tage, wie bei Wordfence).
- Nutzer mit eigenem Wert bekommen genau diese Dauer, aber nur, wenn sie bei der Anmeldung das Häkchen setzen.
- Das Cookie ist pro Nutzer und Browser getrennt und an die 2FA-Registrierung gebunden. Wird die 2FA neu eingerichtet, ist das Cookie ungültig.
- „Dauerhaft“ ist technisch nicht möglich, ein Cookie braucht ein Ablaufdatum.
- Bereits gesetzte Cookies behalten ihre alte Laufzeit. Der neue Wert gilt ab der nächsten Anmeldung mit gesetztem Häkchen.
- Der Wordfence-Text „30 days“ auf der Login-Seite bleibt unverändert.
- Beim Deaktivieren wird der Wordfence-Standard (30 Tage) wiederhergestellt, beim Löschen werden Optionen und Nutzerwerte entfernt.

## Update von 1.0.0

Der globale Wert aus 1.0.0 (365 Tage) wird verworfen. Der neue Standard ist 30 Tage. Wer länger merken soll, bekommt einen eigenen Wert im Benutzerprofil.

## Sprachen

Deutsch (Original), Englisch, Dänisch, Italienisch, Französisch.

## Versionierung

major.minor.patch (x.0.0 / 0.x.0 / 0.0.x).

## Changelog

- 1.1.5: Ordner, Hauptdatei, Textdomain und Repository in `2fa-extended-duration-for-wordfence` umbenannt (englischer Slug; alte Version vorher deaktivieren und löschen).
- 1.1.4: GitHub-Vorbereitung (`release.sh`, `.gitignore`, `.gitattributes`, Plugin URI, Versionszeile).
- 1.1.3: Umbenannt in „2FA-Dauer für Wordfence“ (Ordner `2fa-dauer-fuer-wordfence`), Profilfeld „2FA-Dauer (Tage)“. Alte Version vorher deaktivieren und löschen.
- 1.1.2: Ordner, Hauptdatei und Textdomain umbenannt.
- 1.1.1: Umbenannt in „2FA Gerät merken für Wordfence“, LICENSE (GPL-2.0) und Marken-Hinweis ergänzt.
- 1.1.0: Eigener Wert pro Nutzer (Benutzerprofil), Standard 30 Tage, Übersicht der Nutzer mit eigenem Wert.
- 1.0.0: Erste Version (globale Dauer).
