=== 2FA Extended Duration for Wordfence ===
Contributors: michelechesi
Tags: wordfence, 2fa, double authentification, connexion, sécurité
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.2.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Définit combien de temps Wordfence Login Security mémorise un appareil après la vérification 2FA – globalement et par utilisateur.

== Description ==

Wordfence Login Security peut mémoriser un appareil après une vérification 2FA réussie (la case « Remember for 30 days »). Wordfence n'offre pas d'interface pour la durée, mais elle est enregistrée dans le réglage `remember-device-duration`. Cette extension la définit – globalement et par utilisateur.

* Valeur par défaut globale en jours (par défaut 30, maximum 3650) sous Réglages → Durée 2FA pour Wordfence.
* Valeur propre facultative par utilisateur dans le profil (administrateurs uniquement). Vide = valeur par défaut.
* Un utilisateur avec une valeur propre obtient exactement cette durée, mais seulement s'il coche la case à la connexion.
* Les cookies déjà posés gardent leur ancienne durée ; la nouvelle valeur s'applique dès la prochaine connexion.
* À la désactivation, la valeur par défaut de Wordfence (30 jours) est rétablie ; à la suppression, les options et valeurs des utilisateurs sont supprimées.

Ceci est une extension complémentaire indépendante, non affiliée à Defiant Inc. ou Wordfence. « Wordfence » est une marque de ses propriétaires respectifs. Elle utilise des classes internes de Wordfence Login Security susceptibles de changer avec les mises à jour. Utilisation à vos risques.

== Installation ==

1. Téléversez le dossier de l'extension dans `wp-content/plugins/` (ou le ZIP via Extensions → Ajouter) et activez-la.
2. Dans Wordfence, sous Login Security → Réglages, activez « Autoriser la mémorisation de l'appareil ».
3. Sous Réglages → Durée 2FA pour Wordfence, définissez la valeur par défaut en jours.
4. Facultatif : renseignez le champ « Durée 2FA (jours) » dans un profil utilisateur.

== Changelog ==

= 1.2.1 =
* Ajout de traductions : espagnol, portugais (Brésil), néerlandais, polonais, japonais et chinois (simplifié).

= 1.2.0 =
* Mises à jour automatiques via les releases GitHub (Plugin Update Checker 6.x) avec fenêtre « Voir les détails » localisée ; l'anglais est désormais la langue source (allemand, danois, italien et français en traductions) ; nom affiché changé en « 2FA Extended Duration for Wordfence » ; fichiers readme et README anglais ajoutés.

= 1.1.5 =
* Dossier, fichier principal, domaine de texte et dépôt renommés en 2fa-extended-duration-for-wordfence.

= 1.1.0 =
* Valeur propre par utilisateur (profil), 30 jours par défaut, aperçu des utilisateurs avec valeur propre.

= 1.0.0 =
* Première version (durée globale).

