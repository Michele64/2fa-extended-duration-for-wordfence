# 2FA-Dauer für Wordfence

**Version:** 1.1.5

## Lizenz und Marke
GPL-2.0-or-later (`LICENSE`). Unabhängiges Plugin, nicht mit Wordfence/Defiant verbunden; Name bewusst „… für Wordfence“. Kein Wordfence-Code kopiert, nur Aufrufe öffentlicher Klassen/Hooks.

## Zweck
Steuert die Laufzeit des „Gerät merken“-Cookies von Wordfence Login Security (Standard 30 Tage), global und pro Nutzer.

## Technik (Wordfence-Seite, Login Security)
- Einstellung: `\WordfenceLS\Controller_Settings` → Schlüssel `remember-device-duration` (Sekunden), Speicherung über `_settingsStorage` (Datenbank). `set($key, $value, true)` überspringt die Validierung, `clean_multiple`/`preprocess_multiple` laufen weiter.
- Cookie wird in `Controller_Users::create_remembered_device_cookie()` angelegt: `Ablauf = time() + get_int(remember-device-duration)`, Wert im JWT.
- Aufruf: `Controller_WordfenceLS::_set_logged_in_cookie()` (Hook `set_logged_in_cookie`), nur wenn `has_2fa_active($user)` und `$_POST['wfls-remember-device']`.
- Prüfung (`decode_remembered_device_cookie`): zählt das JWT-Ablaufdatum. Die globale Dauer wird dort als „jetzt + Dauer“ gegengeprüft und kürzt das Cookie praktisch nicht.
- Cookie ist an Nutzer-ID und 2FA-Enrollment gebunden.

## Technik (Plugin)
- Option `wf2fagm_default_days` (Standard 30) hält die globale Wordfence-Dauer; `init` (Prio 99) gleicht bei Abweichung ab und heilt so abgebrochene Überschreibungen.
- Nutzermeta `wf2fagm_days` (nur Administratoren, Profilseite).
- `set_logged_in_cookie` Prio 1: Dauer auf Nutzerwert setzen (nur bei Häkchen und abweichendem Wert); Prio `PHP_INT_MAX`: zurück auf Standard. Wordfences eigener Hook liegt dazwischen.
- Update von 1.0.0: Option `wf2fagm_days` wird gelöscht.

## Release
`release.sh` liest die Version (README.md, Projekt-.md, Plugin-Header, `WF2FAGM_VERSION`), bricht bei Abweichung ab und macht Commit, Tag `vX.Y.Z`, Push, ZIP (`2fa-extended-duration-for-wordfence-X.Y.Z.zip`, Ordner im ZIP ohne Version) und `gh release create`. `--dry-run` baut nur das ZIP in `dist/`. Das Skript ändert selbst keine Dateien.

## Dateien
- `2fa-extended-duration-for-wordfence.php` – Plugin, Einstellungsseite, Profilfeld
- `release.sh` – Commit/Tag/Push/GitHub-Release (nicht im ZIP)
- `uninstall.php` – entfernt Optionen und Nutzerwerte
- `languages/` – .pot, .po, .mo (en_US, da_DK, it_IT, fr_FR)

## Bekannte Grenzen
- Cookie braucht ein Ablaufdatum, Maximum im Plugin 3650 Tage.
- Der Label-Text in Wordfence („30 days“) ist fest und wird nicht angepasst.
- Während der Überschreibung (Bruchteil einer Sekunde, zwei DB-Schreibvorgänge) würde ein gleichzeitig angelegtes Cookie eines anderen Nutzers ebenfalls den längeren Wert bekommen. Praktisch vernachlässigbar.
- Abhängig von internen Wordfence-Klassen und dem Hook `set_logged_in_cookie`; ändert Wordfence das, bleibt das Plugin ohne Fehlermeldung wirkungslos. Passkey-Logins über REST setzen `$_POST['wfls-remember-device']` evtl. nicht.
