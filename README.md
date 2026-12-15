# 2FA Extended Duration for Wordfence

**Version:** 1.2.1

Sets how long **Wordfence Login Security** remembers a device after a successful 2FA check (the “Remember for 30 days” checkbox). Wordfence offers no interface for the duration, but it is stored as the setting `remember-device-duration`. This plugin sets it – globally and per user.

## Disclaimer

An independent add-on, not affiliated with Defiant Inc. or Wordfence. “Wordfence” is a trademark of its respective owners. It uses internal classes of Wordfence Login Security that may change with updates. Use at your own risk, without warranty or support.

## License

GPL-2.0-or-later, see `LICENSE`. The bundled Plugin Update Checker has its own license, see [lib/plugin-update-checker/license.txt](lib/plugin-update-checker/license.txt).

## Installation

1. Copy the folder `2fa-extended-duration-for-wordfence` to `wp-content/plugins/` (or upload the ZIP under Plugins → Add New).
2. Activate the plugin.
3. In Wordfence under **Login Security → Settings**, turn on “Allow remembering device”.
4. Under **Settings → 2FA Extended Duration for Wordfence** set the default in days (default 30, maximum 3650).
5. Optional: administrators can fill in “2FA duration (days)” in a **user profile**. Empty = default.

## Behavior

- Users without their own value get the default (30 days out of the box, as in Wordfence).
- Users with their own value get exactly that duration, but only if they tick the checkbox at login.
- The cookie is separate per user and browser and bound to the 2FA enrollment. If 2FA is set up again, the cookie becomes invalid.
- “Permanent” is technically impossible; a cookie needs an expiry date.
- Cookies already set keep their old lifetime. The new value applies from the next login with the checkbox ticked.
- The Wordfence text “30 days” on the login page stays unchanged.
- On deactivation the Wordfence default (30 days) is restored; on deletion options and user values are removed.

## Updates

The plugin checks this repository for new releases via the bundled [Plugin Update Checker](https://github.com/YahnisElsts/plugin-update-checker) (only in the backend and on cron). Optional: `define( 'WF2FAGM_GITHUB_TOKEN', 'github_pat_...' );` in `wp-config.php` against rate limits.

## Update from 1.0.0

The global value from 1.0.0 (365 days) is discarded. The new default is 30 days. Anyone who should be remembered longer gets their own value in the user profile.

## Languages

English (source), German, Danish, Italian, French, Spanish, Portuguese (Brazil), Dutch, Polish, Japanese, Chinese (Simplified).

## Versioning

[Semantic Versioning](https://semver.org/) (`major.minor.patch`). The version in the plugin header must match the Git release tag. Set it by hand everywhere; `./release.sh` only reads it, checks consistency and publishes. More in [2fa-extended-duration-for-wordfence.md](2fa-extended-duration-for-wordfence.md).

## Repository

https://github.com/Michele64/2fa-extended-duration-for-wordfence
