<?php
/**
 * Plugin Name:       2FA Extended Duration for Wordfence
 * Description:       Sets how long Wordfence Login Security remembers a device after the 2FA check – globally and per user (Wordfence default: 30 days).
 * Plugin URI:        https://github.com/Michele64/2fa-extended-duration-for-wordfence
 * Update URI:        https://github.com/Michele64/2fa-extended-duration-for-wordfence
 * Version:           1.2.1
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

define('WF2FAGM_VERSION', '1.2.1');
define('WF2FAGM_OPTION_DEFAULT', 'wf2fagm_default_days'); // Default for all users without their own value
define('WF2FAGM_OPTION_VERSION', 'wf2fagm_version');
define('WF2FAGM_USER_META', 'wf2fagm_days');              // Own value per user
define('WF2FAGM_WF_KEY', 'remember-device-duration');     // Controller_Settings::OPTION_REMEMBER_DEVICE_DURATION
define('WF2FAGM_WF_DEFAULT_DAYS', 30);
define('WF2FAGM_MAX_DAYS', 3650);

/* ---------- Translations ---------- */

add_action('init', function () {
	load_plugin_textdomain('2fa-extended-duration-for-wordfence', false, dirname(plugin_basename(__FILE__)) . '/languages');
});

/* ---------- Updates via GitHub ---------- */

/**
 * Automatic updates via GitHub releases (Plugin Update Checker 6.x, bundled in lib/).
 *
 * Only initialised in the backend and on cron, so the frontend is not slowed down.
 * Optional: define( 'WF2FAGM_GITHUB_TOKEN', 'github_pat_...' ) in wp-config.php (rate limit / private repo).
 */
function wf2fagm_init_updater() {
	if ( ! is_admin() && ! wp_doing_cron() && ! ( defined( 'WP_CLI' ) && WP_CLI ) ) {
		return;
	}
	$loader = __DIR__ . '/lib/plugin-update-checker/plugin-update-checker.php';
	if ( ! is_readable( $loader ) ) {
		return;
	}
	require_once $loader;

	$checker = \YahnisElsts\PluginUpdateChecker\v6\PucFactory::buildUpdateChecker(
		'https://github.com/Michele64/2fa-extended-duration-for-wordfence/',
		__FILE__,
		'2fa-extended-duration-for-wordfence'
	);
	$checker->setBranch( 'main' );
	$checker->getVcsApi()->enableReleaseAssets();
	if ( defined( 'WF2FAGM_GITHUB_TOKEN' ) && WF2FAGM_GITHUB_TOKEN ) {
		$checker->setAuthentication( WF2FAGM_GITHUB_TOKEN );
	}
	// "View details" popup: replace the sections with the localized readme-<locale>.txt.
	$checker->addResultFilter( 'wf2fagm_localize_plugin_info' );
}
add_action( 'init', 'wf2fagm_init_updater', 20 );

/**
 * Replaces the plugin-info sections with those of readme-<locale>.txt (same-language fallback).
 *
 * @param object      $info     Plugin info from the update checker.
 * @param object|null $response Raw API response (unused).
 * @return object
 */
function wf2fagm_localize_plugin_info( $info, $response = null ) {
	if ( ! is_object( $info ) || ! isset( $info->sections ) ) {
		return $info;
	}
	$locale = determine_locale();
	$file   = __DIR__ . '/readme-' . $locale . '.txt';
	if ( ! is_readable( $file ) ) {
		$same = glob( __DIR__ . '/readme-' . substr( $locale, 0, 2 ) . '_*.txt' );
		if ( empty( $same ) ) {
			return $info;
		}
		$file = $same[0];
	}
	$names = array(
		'description'    => 'description',
		'installation'   => 'installation',
		'changelog'      => 'changelog',
		'upgrade notice' => 'upgrade_notice',
	);
	$key   = '';
	$buf   = array();
	$out   = array();
	foreach ( preg_split( '/\R/', (string) file_get_contents( $file ) ) as $line ) {
		if ( preg_match( '/^==\s*(.+?)\s*==$/', $line, $m ) ) {
			$name = strtolower( $m[1] );
			$key  = isset( $names[ $name ] ) ? $names[ $name ] : '';
			if ( $key ) {
				$buf[ $key ] = array();
			}
			continue;
		}
		if ( $key ) {
			$buf[ $key ][] = $line;
		}
	}
	foreach ( $buf as $k => $lines ) {
		$html = '';
		$list = false;
		foreach ( $lines as $l ) {
			$l = trim( $l );
			if ( preg_match( '/^(?:\*|\d+\.)\s+(.*)$/', $l, $m ) ) {
				if ( ! $list ) {
					$html .= '<ul>';
					$list  = true;
				}
				$html .= '<li>' . wf2fagm_readme_inline( $m[1] ) . '</li>';
				continue;
			}
			if ( $list ) {
				$html .= '</ul>';
				$list  = false;
			}
			if ( preg_match( '/^=\s*(.+?)\s*=$/', $l, $m ) ) {
				$html .= '<h4>' . esc_html( $m[1] ) . '</h4>';
			} elseif ( '' !== $l ) {
				$html .= '<p>' . wf2fagm_readme_inline( $l ) . '</p>';
			}
		}
		if ( $list ) {
			$html .= '</ul>';
		}
		$out[ $k ] = $html;
	}
	$info->sections = array_merge( (array) $info->sections, $out );
	return $info;
}

/**
 * Escapes a readme line and turns [text](https://url) into links.
 *
 * @param string $text Readme line.
 * @return string
 */
function wf2fagm_readme_inline( $text ) {
	return preg_replace_callback(
		'/\[([^\]]+)\]\((https:\/\/[^)\s]+)\)/',
		function ( $m ) {
			return '<a href="' . esc_url( $m[2] ) . '">' . esc_html( $m[1] ) . '</a>';
		},
		esc_html( $text )
	);
}

/* ---------- Update from 1.0.0 ---------- */

add_action('plugins_loaded', function () {
	if (get_option(WF2FAGM_OPTION_VERSION) !== WF2FAGM_VERSION) {
		delete_option('wf2fagm_days'); // 1.0.0: global value, replaced in 1.1.3
		update_option(WF2FAGM_OPTION_VERSION, WF2FAGM_VERSION);
	}
});

/* ---------- Helper functions ---------- */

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
 * Writes the duration (days) to the Wordfence Login Security setting, only if it differs.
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

// On every request make sure Wordfence uses the default value (also heals aborted overrides).
add_action('init', function () {
	wf2fagm_apply(wf2fagm_default_days());
}, 99);

register_deactivation_hook(__FILE__, function () {
	wf2fagm_apply(WF2FAGM_WF_DEFAULT_DAYS);
});

/* ---------- Per-user duration ----------
 * Wordfence only reads the duration when creating the cookie (create_remembered_device_cookie).
 * That happens in Controller_WordfenceLS::_set_logged_in_cookie(), attached to 'set_logged_in_cookie'.
 * We set the value to the user's value before it (priority 1) and reset it afterwards (PHP_INT_MAX).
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

/* ---------- Profile field (administrators only) ---------- */

function wf2fagm_profile_field($user) {
	if (!current_user_can('manage_options')) {
		return;
	}
	$days = wf2fagm_user_days($user->ID);
	?>
	<h2><?php echo esc_html__( '2FA Extended Duration for Wordfence', '2fa-extended-duration-for-wordfence'); ?></h2>
	<table class="form-table" role="presentation">
		<tr>
			<th><label for="wf2fagm_user_days"><?php echo esc_html__( '2FA duration (days)', '2fa-extended-duration-for-wordfence'); ?></label></th>
			<td>
				<input type="number" name="wf2fagm_user_days" id="wf2fagm_user_days" value="<?php echo $days ? esc_attr($days) : ''; ?>" min="1" max="<?php echo (int) WF2FAGM_MAX_DAYS; ?>" class="small-text">
				<p class="description">
					<?php
					printf(
						/* translators: %d: default number of days */
						esc_html__( 'Leave empty = default (%d days).', '2fa-extended-duration-for-wordfence'),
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

/* ---------- Settings page ---------- */

add_action('admin_menu', function () {
	add_options_page(
		__( '2FA Extended Duration for Wordfence', '2fa-extended-duration-for-wordfence'),
		__( '2FA Extended Duration for Wordfence', '2fa-extended-duration-for-wordfence'),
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
	array_unshift($links, '<a href="' . esc_url($url) . '">' . esc_html__( 'Settings', '2fa-extended-duration-for-wordfence') . '</a>');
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
		<h1><?php echo esc_html__( '2FA Extended Duration for Wordfence', '2fa-extended-duration-for-wordfence'); ?></h1>

		<?php if (!$settings) : ?>
			<div class="notice notice-error"><p><?php echo esc_html__( 'Wordfence Login Security was not found. The “Wordfence Security” plugin must be active.', '2fa-extended-duration-for-wordfence'); ?></p></div>
		<?php else : ?>
			<div class="notice notice-info inline"><p>
				<?php
				printf(
					/* translators: %d: number of days */
					esc_html__( 'Duration currently stored in Wordfence: %d days.', '2fa-extended-duration-for-wordfence'),
					$active
				);
				?>
			</p></div>
			<?php if (!$enabled) : ?>
				<div class="notice notice-warning inline"><p><?php echo esc_html__( 'The Wordfence option “Remember device” is turned off. Enable it under Wordfence → Login Security → Settings, otherwise the checkbox will not appear.', '2fa-extended-duration-for-wordfence'); ?></p></div>
			<?php endif; ?>
		<?php endif; ?>

		<form method="post" action="options.php">
			<?php settings_fields('wf2fagm'); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="wf2fagm_default_days"><?php echo esc_html__( 'Default for all users (days)', '2fa-extended-duration-for-wordfence'); ?></label></th>
					<td>
						<input type="number" id="wf2fagm_default_days" name="<?php echo esc_attr(WF2FAGM_OPTION_DEFAULT); ?>" value="<?php echo esc_attr(wf2fagm_default_days()); ?>" min="1" max="<?php echo (int) WF2FAGM_MAX_DAYS; ?>" class="small-text">
						<p class="description"><?php echo esc_html__( 'Applies to users without their own value. 30 days is the Wordfence default. A cookie always needs an expiry date, so “permanent” is not possible. The longer the value, the longer a stolen cookie stays valid.', '2fa-extended-duration-for-wordfence'); ?></p>
						<p class="description"><?php echo esc_html__( 'Set an individual value per user in the user profile. Cookies already set keep their old lifetime; a new value only applies at the next login with the checkbox ticked. The Wordfence label “30 days” on the login page stays unchanged.', '2fa-extended-duration-for-wordfence'); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>

		<h2><?php echo esc_html__( 'Users with their own value', '2fa-extended-duration-for-wordfence'); ?></h2>
		<?php if (!$users) : ?>
			<p><?php echo esc_html__( 'No users with their own value.', '2fa-extended-duration-for-wordfence'); ?></p>
		<?php else : ?>
			<table class="widefat striped" style="max-width:600px">
				<thead><tr>
					<th><?php echo esc_html__( 'User', '2fa-extended-duration-for-wordfence'); ?></th>
					<th><?php echo esc_html__( 'Days', '2fa-extended-duration-for-wordfence'); ?></th>
					<th></th>
				</tr></thead>
				<tbody>
				<?php foreach ($users as $u) : ?>
					<tr>
						<td><?php echo esc_html($u->user_login); ?></td>
						<td><?php echo (int) wf2fagm_user_days($u->ID); ?></td>
						<td><a href="<?php echo esc_url(get_edit_user_link($u->ID)); ?>"><?php echo esc_html__( 'Edit profile', '2fa-extended-duration-for-wordfence'); ?></a></td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
		<?php endif; ?>
		<p><small><?php echo esc_html(sprintf('v%s', WF2FAGM_VERSION)); ?></small></p>
	</div>
	<?php
}
