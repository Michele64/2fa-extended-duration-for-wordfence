=== 2FA Extended Duration for Wordfence ===
Contributors: michelechesi
Tags: wordfence, 2fa, due fattori, accesso, sicurezza
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.2.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Imposta per quanto tempo Wordfence Login Security ricorda un dispositivo dopo il controllo 2FA – globalmente e per utente.

== Description ==

Wordfence Login Security può ricordare un dispositivo dopo un controllo 2FA riuscito (la casella «Remember for 30 days»). Wordfence non offre un'interfaccia per la durata, ma è salvata come impostazione `remember-device-duration`. Questo plugin la imposta – globalmente e per utente.

* Valore predefinito globale in giorni (predefinito 30, massimo 3650) in Impostazioni → Durata 2FA per Wordfence.
* Valore proprio facoltativo per utente nel profilo utente (solo amministratori). Vuoto = predefinito.
* Un utente con un valore proprio ottiene esattamente quella durata, ma solo se spunta la casella all'accesso.
* I cookie già impostati mantengono la loro durata; il nuovo valore vale dal prossimo accesso.
* Alla disattivazione viene ripristinato il valore predefinito di Wordfence (30 giorni); all'eliminazione vengono rimosse opzioni e valori degli utenti.

Questo è un componente aggiuntivo indipendente, non affiliato a Defiant Inc. o Wordfence. «Wordfence» è un marchio dei rispettivi proprietari. Usa classi interne di Wordfence Login Security che possono cambiare con gli aggiornamenti. Uso a proprio rischio.

== Installation ==

1. Carica la cartella del plugin in `wp-content/plugins/` (oppure lo ZIP da Plugin → Aggiungi nuovo) e attivalo.
2. In Wordfence, in Login Security → Impostazioni, attiva «Consenti di ricordare il dispositivo».
3. In Impostazioni → Durata 2FA per Wordfence imposta il valore predefinito in giorni.
4. Facoltativo: compila il campo «Durata 2FA (giorni)» in un profilo utente.

== Changelog ==

= 1.2.1 =
* Aggiunte traduzioni: spagnolo, portoghese (Brasile), olandese, polacco, giapponese e cinese (semplificato).

= 1.2.0 =
* Aggiornamenti automatici tramite release GitHub (Plugin Update Checker 6.x) con popup «Visualizza dettagli» localizzato; l'inglese è ora la lingua di origine (tedesco, danese, italiano e francese come traduzioni); nome visualizzato cambiato in «2FA Extended Duration for Wordfence»; aggiunti file readme e README inglese.

= 1.1.5 =
* Cartella, file principale, text domain e repository rinominati in 2fa-extended-duration-for-wordfence.

= 1.1.0 =
* Valore proprio per utente (profilo utente), predefinito 30 giorni, panoramica degli utenti con valore proprio.

= 1.0.0 =
* Prima versione (durata globale).

