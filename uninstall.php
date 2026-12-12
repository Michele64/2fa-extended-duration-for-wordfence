<?php
if (!defined('WP_UNINSTALL_PLUGIN')) {
	exit;
}
delete_option('wf2fagm_default_days');
delete_option('wf2fagm_version');
delete_option('wf2fagm_days');
delete_metadata('user', 0, 'wf2fagm_days', '', true);
