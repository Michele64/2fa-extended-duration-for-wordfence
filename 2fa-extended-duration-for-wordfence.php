<?php
/**
 * Plugin Name:       2FA-Dauer für Wordfence
 * Description:       Stellt die Dauer ein, für die Wordfence Login Security ein Gerät nach der 2FA-Prüfung merkt – global und pro Nutzer (Standard von Wordfence: 30 Tage).
 * Plugin URI:        https://github.com/Michele64/2fa-extended-duration-for-wordfence
 * Version:           1.1.5
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Michele Chesi
 * License:           GPL-2.0-or-later
 * Text Domain:       2fa-extended-duration-for-wordfence
 * Domain Path:       /languages
 */

if (!defined('ABSPATH')) {
	exit;
}

define('WF2FAGM_VERSION', '1.1.5');
define('WF2FAGM_OPTION_DEFAULT', 'wf2fagm_default_days'); // Standard für alle Nutzer ohne eigenen Wert
define('WF2FAGM_OPTION_VERSION', 'wf2fagm_version');
define('WF2FAGM_USER_META', 'wf2fagm_days');              // Eigener Wert pro Nutzer
define('WF2FAGM_WF_KEY', 'remember-device-duration');     // Controller_Settings::OPTION_REMEMBER_DEVICE_DURATION
define('WF2FAGM_WF_DEFAULT_DAYS', 30);
define('WF2FAGM_MAX_DAYS', 3650);

/* ---------- Übersetzungen ---------- */

add_action('init', function () {
	load_plugin_textdomain('2fa-extended-duration-for-wordfence', false, dirname(plugin_basename(__FILE__)) . '/languages');
});

/* ---------- Update von 1.0.0 ---------- */

add_action('plugins_loaded', function () {
	if (get_option(WF2FAGM_OPTION_VERSION) !== WF2FAGM_VERSION) {
		delete_option('wf2fagm_days'); // 1.0.0: globaler Wert, in 1.1.3 ersetzt
		update_option(WF2FAGM_OPTION_VERSION, WF2FAGM_VERSION);
	}
});

/* ---------- Hilfsfunktionen ---------- */

function wf2fagm_clamp($days) {
	return max(1, min(WF2FAGM_MAX_DAYS, (int) $days));
}

function wf2fagm_default_days() {
	return wf2fagm_clamp(get_option(WF2FAGM_OPTION_DEFAULT, WF2FAGM_WF_DEFAULT_DAYS));
}

function wf2fagm_user_days($user_id) {
	$days = (int) get_user_meta($user_id, WF2FAGM_USER_META, true);
	return $days > 0 ? wf2fagm_clamp($days) : 0;
}

function wf2fagm_wf_settings() {
	if (!class_exists('\WordfenceLS\Controller_Settings')) {
		return null;
	}
	return \WordfenceLS\Controller_Settings::shared();
}

/**
 * Schreibt die Dauer (Tage) in die Wordfence-Login-Security-Einstellung, nur bei Abweichung.
 */
function wf2fagm_apply($days) {
	$settings = wf2fagm_wf_settings();
	if (!$settings) {
		return false;
	}
	$target = (int) $days * DAY_IN_SECONDS;
	try {
		if ((int) $settings->get_int(WF2FAGM_WF_KEY, 0) !== $target) {
			$settings->set(WF2FAGM_WF_KEY, $target, true);
		}
	} catch (\Throwable $e) {
		return false;
	}
	return true;
}

// Bei jedem Request sicherstellen, dass Wordfence auf dem Standardwert steht (heilt auch Abbrüche).
add_action('init', function () {
	wf2fagm_apply(wf2fagm_default_days());
}, 99);

register_deactivation_hook(__FILE__, function () {
	wf2fagm_apply(WF2FAGM_WF_DEFAULT_DAYS);
});

/* ---------- Pro-Nutzer-Dauer ----------
 * Wordfence liest die Dauer nur beim Anlegen des Cookies (create_remembered_device_cookie).
 * Das passiert in Controller_WordfenceLS::_set_logged_in_cookie(), angehängt an 'set_logged_in_cookie'.
 * Wir setzen den Wert davor (Priorität 1) auf den Wert des Nutzers und danach (PHP_INT_MAX) zurück.
 */

function wf2fagm_override_state($set = null) {
	static $active = false;
	if ($set !== null) {
		$active = (bool) $set;
	}
	return $active;
}

add_action('set_logged_in_cookie', function ($cookie, $expire, $expiration, $user_id) {
	if (empty($_POST['wfls-remember-device'])) { // gleiche Bedingung wie in Wordfence
		return;
	}
	$days = wf2fagm_user_days((int) $user_id);
	if ($days < 1 || $days === wf2fagm_default_days()) {
		return;
	}
	if (wf2fagm_apply($days)) {
		wf2fagm_override_state(true);
	}
}, 1, 4);

add_action('set_logged_in_cookie', function () {
	if (wf2fagm_override_state()) {
		wf2fagm_apply(wf2fagm_default_days());
		wf2fagm_override_state(false);
	}
}, PHP_INT_MAX, 4);

/* ---------- Profilfeld (nur für Administratoren) ---------- */

function wf2fagm_profile_field($user) {
	if (!current_user_can('manage_options')) {
		return;
	}
	$days = wf2fagm_user_days($user->ID);
	?>
	<h2><?php echo esc_html__('2FA-Dauer für Wordfence', '2fa-extended-duration-for-wordfence'); ?></h2>
	<table class="form-table" role="presentation">
		<tr>
			<th><label for="wf2fagm_user_days"><?php echo esc_html__('2FA-Dauer (Tage)', '2fa-extended-duration-for-wordfence'); ?></label></th>
			<td>
				<input type="number" name="wf2fagm_user_days" id="wf2fagm_user_days" value="<?php echo $days ? esc_attr($days) : ''; ?>" min="1" max="<?php echo (int) WF2FAGM_MAX_DAYS; ?>" class="small-text">
				<p class="description">
					<?php
					printf(
						/* translators: %d: default number of days */
						esc_html__('Leer lassen = Standard (%d Tage).', '2fa-extended-duration-for-wordfence'),
						wf2fagm_default_days()
					);
					?>
				</p>
			</td>
		</tr>
	</table>
	<?php
}
add_action('show_user_profile', 'wf2fagm_profile_field');
add_action('edit_user_profile', 'wf2fagm_profile_field');

function wf2fagm_save_profile_field($user_id) {
	if (!current_user_can('manage_options') || !current_user_can('edit_user', $user_id)) {
		return;
	}
	if (!isset($_POST['wf2fagm_user_days'])) {
		return;
	}
	$days = (int) wp_unslash($_POST['wf2fagm_user_days']);
	if ($days < 1) {
		delete_user_meta($user_id, WF2FAGM_USER_META);
	} else {
		update_user_meta($user_id, WF2FAGM_USER_META, wf2fagm_clamp($days));
	}
}
add_action('personal_options_update', 'wf2fagm_save_profile_field');
add_action('edit_user_profile_update', 'wf2fagm_save_profile_field');

/* ---------- Einstellungsseite ---------- */

add_action('admin_menu', function () {
	add_options_page(
		__('2FA-Dauer für Wordfence', '2fa-extended-duration-for-wordfence'),
		__('2FA-Dauer für Wordfence', '2fa-extended-duration-for-wordfence'),
		'manage_options',
		'2fa-extended-duration-for-wordfence',
		'wf2fagm_render_page'
	);
});

add_action('admin_init', function () {
	register_setting('wf2fagm', WF2FAGM_OPTION_DEFAULT, array(
		'type'              => 'integer',
		'default'           => WF2FAGM_WF_DEFAULT_DAYS,
		'sanitize_callback' => function ($value) {
			$days = wf2fagm_clamp($value);
			wf2fagm_apply($days);
			return $days;
		},
	));
});

add_filter('plugin_action_links_' . plugin_basename(__FILE__), function ($links) {
	$url = admin_url('options-general.php?page=2fa-extended-duration-for-wordfence');
	array_unshift($links, '<a href="' . esc_url($url) . '">' . esc_html__('Einstellungen', '2fa-extended-duration-for-wordfence') . '</a>');
	return $links;
});

function wf2fagm_render_page() {
	if (!current_user_can('manage_options')) {
		return;
	}
	$settings = wf2fagm_wf_settings();
	$active   = null;
	$enabled  = false;
	if ($settings) {
		$active  = (int) round($settings->get_int(WF2FAGM_WF_KEY, 0) / DAY_IN_SECONDS);
		$enabled = (bool) $settings->get_bool('remember-device');
	}
	$users = get_users(array(
		'meta_key'     => WF2FAGM_USER_META,
		'meta_value'   => 0,
		'meta_compare' => '>',
		'meta_type'    => 'NUMERIC',
		'orderby'      => 'login',
	));
	?>
	<div class="wrap">
		<h1><?php echo esc_html__('2FA-Dauer für Wordfence', '2fa-extended-duration-for-wordfence'); ?></h1>

		<?php if (!$settings) : ?>
			<div class="notice notice-error"><p><?php echo esc_html__('Wordfence Login Security wurde nicht gefunden. Das Plugin „Wordfence Security“ muss aktiv sein.', '2fa-extended-duration-for-wordfence'); ?></p></div>
		<?php else : ?>
			<div class="notice notice-info inline"><p>
				<?php
				printf(
					/* translators: %d: number of days */
					esc_html__('Aktuell in Wordfence gespeicherte Dauer: %d Tage.', '2fa-extended-duration-for-wordfence'),
					$active
				);
				?>
			</p></div>
			<?php if (!$enabled) : ?>
				<div class="notice notice-warning inline"><p><?php echo esc_html__('Die Wordfence-Option „Gerät merken“ ist ausgeschaltet. Aktiviere sie unter Wordfence → Login Security → Einstellungen, sonst erscheint das Häkchen nicht.', '2fa-extended-duration-for-wordfence'); ?></p></div>
			<?php endif; ?>
		<?php endif; ?>

		<form method="post" action="options.php">
			<?php settings_fields('wf2fagm'); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="wf2fagm_default_days"><?php echo esc_html__('Standard für alle Nutzer (Tage)', '2fa-extended-duration-for-wordfence'); ?></label></th>
					<td>
						<input type="number" id="wf2fagm_default_days" name="<?php echo esc_attr(WF2FAGM_OPTION_DEFAULT); ?>" value="<?php echo esc_attr(wf2fagm_default_days()); ?>" min="1" max="<?php echo (int) WF2FAGM_MAX_DAYS; ?>" class="small-text">
						<p class="description"><?php echo esc_html__('Gilt für Nutzer ohne eigenen Wert. 30 Tage entsprechen dem Wordfence-Standard. Ein Cookie braucht immer ein Ablaufdatum, „dauerhaft“ ist daher nicht möglich. Je länger der Wert, desto länger gilt ein gestohlenes Cookie.', '2fa-extended-duration-for-wordfence'); ?></p>
						<p class="description"><?php echo esc_html__('Einen eigenen Wert pro Nutzer stellst du im Benutzerprofil ein. Bereits gesetzte Cookies behalten ihre alte Laufzeit, ein neuer Wert gilt erst bei der nächsten Anmeldung mit gesetztem Häkchen. Der Wordfence-Text „30 Tage“ auf der Login-Seite bleibt unverändert.', '2fa-extended-duration-for-wordfence'); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>

		<h2><?php echo esc_html__('Nutzer mit eigenem Wert', '2fa-extended-duration-for-wordfence'); ?></h2>
		<?php if (!$users) : ?>
			<p><?php echo esc_html__('Keine Nutzer mit eigenem Wert.', '2fa-extended-duration-for-wordfence'); ?></p>
		<?php else : ?>
			<table class="widefat striped" style="max-width:600px">
				<thead><tr>
					<th><?php echo esc_html__('Nutzer', '2fa-extended-duration-for-wordfence'); ?></th>
					<th><?php echo esc_html__('Tage', '2fa-extended-duration-for-wordfence'); ?></th>
					<th></th>
				</tr></thead>
				<tbody>
				<?php foreach ($users as $u) : ?>
					<tr>
						<td><?php echo esc_html($u->user_login); ?></td>
						<td><?php echo (int) wf2fagm_user_days($u->ID); ?></td>
						<td><a href="<?php echo esc_url(get_edit_user_link($u->ID)); ?>"><?php echo esc_html__('Profil bearbeiten', '2fa-extended-duration-for-wordfence'); ?></a></td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
		<?php endif; ?>
		<p><small><?php echo esc_html(sprintf('v%s', WF2FAGM_VERSION)); ?></small></p>
	</div>
	<?php
}
