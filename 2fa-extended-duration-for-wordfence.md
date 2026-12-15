# 2FA-Dauer für Wordfence (2fa-extended-duration-for-wordfence)

**Version:** 1.2.1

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
Version von Hand überall eintragen: Plugin-Header, `WF2FAGM_VERSION`, `**Version:**` in `README.md` und dieser Datei, `Stable tag` und `= x.y.z =` in `readme.txt` und allen `readme-{locale}.txt`. `release.sh` liest die Version, prüft sie, committet, taggt `vX.Y.Z`, pusht und erstellt das GitHub-Release mit ZIP-Asset (`git archive`, Ordner im ZIP ohne Version; `export-ignore` in `.gitattributes`). Das Skript ändert selbst keine Dateien (setzt `gh auth login` voraus).

## Updates und Sprachen
- Quelltexte sind Englisch; Übersetzungen `de_DE`, `da_DK`, `it_IT`, `fr_FR`, `es_ES`, `pt_BR`, `nl_NL`, `pl_PL`, `ja`, `zh_CN`. Anzeigename englisch „2FA Extended Duration for Wordfence“, auf Deutsch „2FA-Dauer für Wordfence“.
- Plugin Update Checker 6.x in `lib/plugin-update-checker/`, Start bei `init` (Priorität 20) nur im Backend, bei Cron und in WP-CLI; optionale Konstante `WF2FAGM_GITHUB_TOKEN`.
- Das Popup „Details ansehen“ zeigt die lokalisierte `readme-{locale}.txt` (Filter `wf2fagm_localize_plugin_info`, Sprach-Fallback z. B. `de_AT` → `de_DE`).

## Dateien
- `2fa-extended-duration-for-wordfence.php` – Plugin, Einstellungsseite, Profilfeld
- `release.sh` – Commit/Tag/Push/GitHub-Release (nicht im ZIP)
- `readme.txt`, `readme-{locale}.txt` – Quelle für das „Details ansehen“-Popup
- `lib/plugin-update-checker/` – Updates über GitHub-Releases
- `uninstall.php` – entfernt Optionen und Nutzerwerte
- `languages/` – .pot, .po, .mo (de_DE, da_DK, it_IT, fr_FR, es_ES, pt_BR, nl_NL, pl_PL, ja, zh_CN)

## Bekannte Grenzen
- Cookie braucht ein Ablaufdatum, Maximum im Plugin 3650 Tage.
- Der Label-Text in Wordfence („30 days“) ist fest und wird nicht angepasst.
- Während der Überschreibung (Bruchteil einer Sekunde, zwei DB-Schreibvorgänge) würde ein gleichzeitig angelegtes Cookie eines anderen Nutzers ebenfalls den längeren Wert bekommen. Praktisch vernachlässigbar.
- Abhängig von internen Wordfence-Klassen und dem Hook `set_logged_in_cookie`; ändert Wordfence das, bleibt das Plugin ohne Fehlermeldung wirkungslos. Passkey-Logins über REST setzen `$_POST['wfls-remember-device']` evtl. nicht.


## Versionsverlauf (Kurzfassung)
- 1.2.1: Neu: Übersetzungen für Spanisch, Portugiesisch (Brasilien), Niederländisch, Polnisch, Japanisch und Chinesisch samt lokalisierten readme-Dateien.
- 1.2.0: Automatische Updates über GitHub (Update-Checker 6.x) mit lokalisiertem Popup, Quellsprache Englisch (de/da/it/fr als Übersetzungen), englischer Anzeigename, readme-Dateien und englische README.
- 1.1.5: Englischer Slug `2fa-extended-duration-for-wordfence`.
- 1.1.4: GitHub-Vorbereitung.
- 1.1.3: Umbenannt in „2FA-Dauer für Wordfence“.
- 1.1.0: Eigener Wert pro Nutzer.
- 1.0.0: Erste Version.
