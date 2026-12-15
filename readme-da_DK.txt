=== 2FA Extended Duration for Wordfence ===
Contributors: michelechesi
Tags: wordfence, 2fa, to-faktor, login, sikkerhed
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.2.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Indstiller, hvor længe Wordfence Login Security husker en enhed efter 2FA-kontrollen – globalt og pr. bruger.

== Description ==

Wordfence Login Security kan huske en enhed efter en vellykket 2FA-kontrol (afkrydsningsfeltet „Remember for 30 days“). Wordfence har ingen brugerflade til varigheden, men den gemmes som indstillingen `remember-device-duration`. Dette plugin sætter den – globalt og pr. bruger.

* Global standard i dage (standard 30, maksimum 3650) under Indstillinger → 2FA-varighed for Wordfence.
* Valgfri egen værdi pr. bruger i brugerprofilen (kun administratorer). Tom = standard.
* En bruger med egen værdi får præcis denne varighed, men kun hvis feltet er afkrydset ved login.
* Allerede satte cookies beholder deres gamle levetid; den nye værdi gælder fra næste login.
* Ved deaktivering gendannes Wordfence-standarden (30 dage); ved sletning fjernes indstillinger og brugerværdier.

Dette er et uafhængigt tilføjelsesplugin og ikke tilknyttet Defiant Inc. eller Wordfence. „Wordfence“ er et varemærke tilhørende de respektive ejere. Det bruger interne klasser i Wordfence Login Security, som kan ændre sig med opdateringer. Brug på eget ansvar.

== Installation ==

1. Upload plugin-mappen til `wp-content/plugins/` (eller ZIP-filen under Plugins → Tilføj nyt), og aktivér det.
2. Slå indstillingen „Tillad at huske enhed“ til i Wordfence under Login Security → Indstillinger.
3. Angiv standarden i dage under Indstillinger → 2FA-varighed for Wordfence.
4. Valgfrit: udfyld feltet „2FA-varighed (dage)“ i en brugerprofil.

== Changelog ==

= 1.2.1 =
* Tilføjet oversættelser: spansk, portugisisk (Brasilien), hollandsk, polsk, japansk og kinesisk (forenklet).

= 1.2.0 =
* Automatiske opdateringer via GitHub-udgivelser (Plugin Update Checker 6.x) med lokaliseret „Se detaljer“-popup; engelsk er nu kildesproget (tysk, dansk, italiensk og fransk som oversættelser); visningsnavn ændret til „2FA Extended Duration for Wordfence“; readme-filer og engelsk README tilføjet.

= 1.1.5 =
* Mappe, hovedfil, tekstdomæne og repository omdøbt til 2fa-extended-duration-for-wordfence.

= 1.1.0 =
* Egen værdi pr. bruger (brugerprofil), standard 30 dage, oversigt over brugere med egen værdi.

= 1.0.0 =
* Første version (global varighed).

