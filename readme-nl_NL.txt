=== 2FA Extended Duration for Wordfence ===
Contributors: michelechesi
Tags: wordfence, 2fa, two-factor, login, security
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.2.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Bepaalt hoe lang Wordfence Login Security een apparaat onthoudt na de 2FA-controle – globaal en per gebruiker.

== Description ==

Wordfence Login Security kan een apparaat onthouden na een geslaagde 2FA-controle (het selectievakje “30 dagen onthouden”). Wordfence biedt geen interface voor de duur, maar die wordt opgeslagen als de instelling `remember-device-duration`. Deze plugin stelt haar in – globaal en per gebruiker.

* Globale standaard in dagen (standaard 30, maximaal 3650) onder Instellingen → 2FA Extended Duration for Wordfence.
* Optioneel een eigen waarde per gebruiker in het gebruikersprofiel (alleen beheerders). Leeg = standaard.
* Een gebruiker met een eigen waarde krijgt precies die duur, maar alleen als het selectievakje bij het inloggen is aangevinkt.
* Reeds geplaatste cookies behouden hun oude levensduur; de nieuwe waarde geldt vanaf de volgende login.
* Bij deactiveren wordt de standaard van Wordfence (30 dagen) hersteld; bij verwijderen worden opties en gebruikerswaarden verwijderd.

Dit is een onafhankelijke add-on en niet gelieerd aan Defiant Inc. of Wordfence. “Wordfence” is een handelsmerk van de respectieve eigenaren. Hij gebruikt interne klassen van Wordfence Login Security die met updates kunnen veranderen. Gebruik op eigen risico.

== Installation ==

1. Upload de pluginmap naar `wp-content/plugins/` (of upload de ZIP via Plugins → Nieuwe plugin) en activeer hem.
2. Schakel in Wordfence onder Login Security → Instellingen “Apparaat onthouden toestaan” in.
3. Stel onder Instellingen → 2FA Extended Duration for Wordfence de standaard in dagen in.
4. Optioneel: vul het veld “2FA-duur (dagen)” in een gebruikersprofiel in.

== Changelog ==

= 1.2.1 =
* Vertalingen toegevoegd voor Spaans, Portugees (Brazilië), Nederlands, Pools, Japans en Chinees (vereenvoudigd).

= 1.2.0 =
* Automatische updates via GitHub-releases (Plugin Update Checker 6.x) met gelokaliseerde popup “Details bekijken”; Engels is nu de brontaal (Duits, Deens, Italiaans en Frans als vertalingen); weergavenaam gewijzigd in “2FA Extended Duration for Wordfence”; readme-bestanden en een Engelse README toegevoegd.

= 1.1.5 =
* Map, hoofdbestand, tekstdomein en repository hernoemd naar 2fa-extended-duration-for-wordfence.

= 1.1.0 =
* Eigen waarde per gebruiker (gebruikersprofiel), standaard 30 dagen, overzicht van gebruikers met een eigen waarde.

= 1.0.0 =
* Eerste versie (globale duur).
