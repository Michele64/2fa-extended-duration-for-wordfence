=== 2FA Extended Duration for Wordfence ===
Contributors: michelechesi
Tags: wordfence, 2fa, two-factor, login, security
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.2.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Sets how long Wordfence Login Security remembers a device after the 2FA check – globally and per user.

== Description ==

Wordfence Login Security can remember a device after a successful 2FA check (the “Remember for 30 days” checkbox). Wordfence offers no interface for the duration, but it is stored as the setting `remember-device-duration`. This plugin sets it – globally and per user.

* Global default in days (default 30, maximum 3650) under Settings → 2FA Extended Duration for Wordfence.
* Optional own value per user in the user profile (administrators only). Empty = default.
* A user with their own value gets exactly that duration, but only if the checkbox is ticked at login.
* Cookies already set keep their old lifetime; the new value applies from the next login.
* On deactivation the Wordfence default (30 days) is restored; on deletion options and user values are removed.

This is an independent add-on and not affiliated with Defiant Inc. or Wordfence. “Wordfence” is a trademark of its respective owners. It uses internal classes of Wordfence Login Security that may change with updates. Use at your own risk.

== Installation ==

1. Upload the plugin folder to `wp-content/plugins/` (or upload the ZIP under Plugins → Add New) and activate it.
2. In Wordfence under Login Security → Settings, turn on “Allow remembering device”.
3. Under Settings → 2FA Extended Duration for Wordfence set the default in days.
4. Optional: fill in the field “2FA duration (days)” in a user profile.

== Changelog ==

= 1.2.1 =
* Added translations for Spanish, Portuguese (Brazil), Dutch, Polish, Japanese and Chinese (Simplified).

= 1.2.0 =
* Automatic updates via GitHub releases (Plugin Update Checker 6.x) with a localized “View details” popup; English is now the source language (German, Danish, Italian and French as translations); display name changed to “2FA Extended Duration for Wordfence”; readme files and English README added.

= 1.1.5 =
* Folder, main file, text domain and repository renamed to 2fa-extended-duration-for-wordfence.

= 1.1.0 =
* Own value per user (user profile), default 30 days, overview of users with their own value.

= 1.0.0 =
* First version (global duration).

