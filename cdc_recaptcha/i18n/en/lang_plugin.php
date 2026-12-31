<?php
/**
 * [Discuz! X5.0] Google reCAPTCHA Plugin (cdc_recaptcha) — Plugin Language Pack (English / EN)
 *
 * Originally created by popcorner (https://github.com/popcorner/discuz_recaptcha)
 * Refactored & maintained for Discuz! X5.0 by Discuz! TH (https://www.discuzth.com)
 * Repository: https://github.com/jaideejung007/discuz_recaptcha
 *
 * @package cdc_recaptcha
 * @author popcorner (Original Author)
 * @maintainer jaideejung007 — Discuz! TH (https://www.discuzth.com)
 * @copyright 2019 popcorner; 2027 Discuz! TH
 * @license https://www.apache.org/licenses/LICENSE-2.0 Apache License 2.0
 * @version 2.0.3
 */

if(!defined('IN_DISCUZ')) {
	exit('Access Denied');
}

$scriptlang['cdc_recaptcha'] = [
	'recaptcha' => 'Google reCAPTCHA v2',
	'captcha' => 'Verification',
	'nokey_error' => 'Google reCAPTCHA Site Key and Secret Key are not configured yet. Please configure them in the plugin settings.',
	'default_helpcont' => 'Click to view troubleshooting tips if the verification widget fails to load.',
	'default_errormsg' => 'Unable to load Google reCAPTCHA. Please check your network connection or disable ad blockers.',
	'btn_refresh' => 'Refresh',
	'btn_help' => 'Help',
	'loading_text' => 'Loading verification...',
	'php_version_error' => 'This plugin requires PHP 8.0 or higher.',

	// AdminCP Status & Connectivity Test
	'admin_title_status' => 'Google reCAPTCHA Plugin Status',
	'admin_tips' => '<li>This plugin integrates directly into the native Discuz! X5.0 SecCode system, supporting both PC and Mobile Touch automatically.</li><li>After saving your Site Key and Secret Key, select <strong>Google reCAPTCHA v2</strong> under <strong>Security → Verification Settings → Component List → Seccode (Edit)</strong>.</li><li><strong>Google Cloud Notice (2025–2027):</strong> Google has migrated all Classic keys to Google Cloud Console with a free allowance of <strong>10,000 assessments/month</strong> per project. Higher traffic requires a linked Google Cloud Billing account.</li>',
	'admin_item' => 'Check Item',
	'admin_value' => 'Current Status / Value',
	'admin_action' => 'Action',
	'admin_status_ok' => 'Ready',
	'admin_status_warn' => 'Attention Needed',
	'admin_status_err' => 'Not Configured',
	'admin_row_keys' => 'API Keys (Site Key / Secret Key)',
	'admin_keys_configured' => 'Configured (Site Key: {sitekey} / Secret Key: {secretkey})',
	'admin_keys_missing' => 'Site Key or Secret Key is missing',
	'admin_row_seccode' => 'Seccode Type',
	'admin_seccode_active' => 'Google reCAPTCHA v2 is active (cdc_recaptcha:recaptcha)',
	'admin_seccode_inactive' => 'System is using another type ({type}) — Google reCAPTCHA v2 is not selected yet',
	'admin_row_scenes' => 'Active Scenarios (Seccheck Scenes)',
	'admin_scenes_none' => 'No active scenarios selected',
	'admin_scenes_code_disabled' => 'Seccode checkbox is not enabled under Component List (Verification Settings)',
	'admin_scenes_status_off' => 'Critical warning: seccodestatus is 0 (server-side token verification will be bypassed!). Please open Configure Seccode Type and click Submit again.',
	'admin_cache_outdated' => 'Notice: setting cache is out of sync with the database. Please run Update Cache.',
	'admin_row_config' => 'Active Connection & Display Settings',
	'admin_config_summary' => 'Domain: {domain} | Verify Hostname: {verify_host} | Timeout: {timeout}s | Theme: {theme} | Size: {size}',
	'admin_link_plugin_config' => 'Plugin Parameters',
	'admin_link_seccode_type' => 'Configure Seccode Type',
	'admin_link_seccheck_scenes' => 'Verification Settings',
	'admin_link_gcp_console' => 'Open Google Cloud reCAPTCHA Console',
	'admin_on' => 'Enabled',
	'admin_off' => 'Disabled',
	'admin_theme_light' => 'Light',
	'admin_theme_dark' => 'Dark',
	'admin_theme_auto' => 'Auto',
	'admin_size_normal' => 'Normal',
	'admin_size_compact' => 'Compact',
	'admin_size_auto' => 'Auto',
	'admin_title_test' => 'Server-to-Google siteverify API Connectivity Test',
	'admin_test_desc' => 'Sends a test HTTPS POST request to {endpoint} to verify outbound connectivity and validate your Secret Key.',
	'admin_test_btn' => 'Run Connectivity Test',
	'admin_test_ok' => 'Connection succeeded ({latency} ms) — Server reached {endpoint} and Secret Key is valid (response codes: {codes}).',
	'admin_test_invalid_secret' => 'API reachable ({latency} ms), but the Secret Key is invalid. Please check Google Cloud Console (response codes: {codes}).',
	'admin_test_network_fail' => 'Failed to reach {endpoint} ({latency} ms) — Error: {error}',
	'admin_test_nokey' => 'Please save your Site Key and Secret Key in Plugin Settings before running the test.',
	'admin_title_credits' => 'Version & Developer Credits',
	'admin_row_version' => 'Plugin Version / Platform',
	'admin_row_author' => 'Original Author',
	'admin_row_maintainer' => 'Discuz! X5.0 Maintainer',
	'admin_row_license' => 'License',
];

$templatelang['cdc_recaptcha'] = [
	'captcha' => 'Verification',
	'btn_refresh' => 'Refresh',
	'btn_help' => 'Help',
	'loading_text' => 'Loading verification...',
];

$installlang['cdc_recaptcha'] = [
	'name' => 'Google reCAPTCHA Verification',
	'description' => 'Discuz! X5.0 native Google reCAPTCHA v2 plugin with PC and Mobile Touch support, Auto Dark Mode, and Hostname Verification.',
	'copyright' => 'popcorner (Maintained by Discuz! TH)',
	'mod_admin_status' => 'Status & Test',
	'intro' => 'This plugin hooks directly into the Discuz! X5.0 native SecCode module. Enter your Site Key and Secret Key in Plugin Parameters, then select Google reCAPTCHA v2 under AdminCP → Security → Verification Settings → Component List → Seccode (Edit).',
	'license' => "[b]Notice before installing:[/b] This plugin uses Google reCAPTCHA v2 via Google Cloud Console ([url]https://console.cloud.google.com/security/recaptcha[/url]), which includes a free tier of 10,000 assessments per month.\n\n[b]Setup Steps:[/b] 1) Create a v2 Checkbox key pair in Google Cloud Console. 2) Paste your Site Key and Secret Key in Plugin Parameters. 3) Go to AdminCP → Security → Verification Settings → Component List → Seccode (Edit) → select Google reCAPTCHA v2.\n\n[b]Credits:[/b]\n- Original Author: popcorner ([url]https://github.com/popcorner/discuz_recaptcha[/url])\n- X5.0 Maintainer: Discuz! TH ([url]https://github.com/jaideejung007/discuz_recaptcha[/url] | [url]https://www.discuzth.com[/url])\n\nCopyright 2019 popcorner\nCopyright 2027 Discuz! TH\n\nLicensed under the Apache License, Version 2.0 (the \"License\");\nyou may not use this file except in compliance with the License.\nYou may obtain a copy of the License at\n\n    http://www.apache.org/licenses/LICENSE-2.0\n\nUnless required by applicable law or agreed to in writing, software\ndistributed under the License is distributed on an \"AS IS\" BASIS,\nWITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.\nSee the License for the specific language governing permissions and\nlimitations under the License.\n\nNOTICE: Removing or modifying any content about the author will be regarded as \"remove attribution notices\" and is prohibited, including name, description and relevant URLs.",

	// Plugin Variables (title <= 100 chars, description <= 255 chars)
	'var_domain_title' => 'API Service Domain',
	'var_domain_desc' => 'Domain used for loading the client widget and server-side verification. Google recommends www.recaptcha.net for global access.',
	'var_domain_extra' => "2 = www.recaptcha.net (Global domain recommended by Google)\n1 = www.google.com (Standard Google domain)",

	'var_pubkey_title' => 'Site Key (Public Key)',
	'var_pubkey_desc' => 'Public key used to render the reCAPTCHA v2 widget. Obtain it from Google Cloud Console (console.cloud.google.com/security/recaptcha).',

	'var_privkey_title' => 'Secret Key (Private Key)',
	'var_privkey_desc' => 'Private key used for server-side token verification. Keep it strictly confidential and never expose it publicly.',

	'var_verify_hostname_title' => 'Verify Response Hostname',
	'var_verify_hostname_desc' => 'Recommended. Ensures the hostname returned by Google matches your current site host to prevent cross-domain token replay.',

	'var_timeout_title' => 'API Request Timeout (Seconds)',
	'var_timeout_desc' => 'Maximum time (3–15 seconds) to wait for Google siteverify responses to prevent slow network hangs.',

	'var_cname_title' => 'Custom Field Label',
	'var_cname_desc' => 'Text displayed before the verification widget. Leave blank to use the default localized label.',

	'var_theme_title' => 'Widget Color Theme',
	'var_theme_desc' => 'Choose widget theme. Auto detects Discuz! dark mode (dzth_hei / comiis_hei) and browser dark preference automatically.',
	'var_theme_extra' => "2 = Auto (Follow site/browser dark mode)\n0 = Light\n1 = Dark",

	'var_size_title' => 'Widget Display Size',
	'var_size_desc' => 'Choose widget size. Auto uses Normal on desktop and switches to Compact automatically on narrow mobile screens.',
	'var_size_extra' => "2 = Auto (Compact on narrow mobile)\n0 = Normal\n1 = Compact",

	'var_hlang_title' => 'Force Display Language',
	'var_hlang_desc' => 'Leave empty for browser auto-detection, or enter a language code such as en, th, zh-CN (developers.google.com/recaptcha/docs/language).',

	'var_loadicon_title' => 'Loading Spinner Indicator',
	'var_loadicon_desc' => 'Controls whether a loading spinner is shown while the reCAPTCHA script is initializing.',
	'var_loadicon_extra' => "0 = Hidden\n1 = Show while loading\n2 = Keep showing on slow load",

	'var_helpicon_title' => 'Help Icon Display',
	'var_helpicon_desc' => 'Displays a help icon beside the widget to assist users if the captcha fails to load.',
	'var_helpicon_extra' => "0 = Hidden\n1 = Always visible\n2 = Show only on load timeout",

	'var_helptype_title' => 'Help Icon Behavior',
	'var_helptype_desc' => 'Choose whether the help icon opens a link, shows a help tooltip/message, or both.',
	'var_helptype_extra' => "0 = Clickable link\n1 = Show tooltip on hover\n2 = Show tooltip on click\n3 = Show both tooltip and link",

	'var_helpcont_title' => 'Help Message Content',
	'var_helpcont_desc' => 'Text shown inside the help tooltip/message. Leave empty to use the default localized message.',

	'var_helplink_title' => 'Help Page URL',
	'var_helplink_desc' => 'Destination URL when clicking the help icon. Only relative paths or http:// and https:// URLs are allowed.',

	'var_refresh_title' => 'Show Manual Refresh Button',
	'var_refresh_desc' => 'Adds a refresh button allowing users to reset the reCAPTCHA widget without reloading the page (PC & Mobile).',

	'var_autoref_title' => 'Auto-Refresh After Form Submit',
	'var_autoref_desc' => 'Recommended for AJAX forms. Since reCAPTCHA tokens are single-use, this automatically resets the widget after submission.',

	'var_refdelay_title' => 'Auto-Refresh Delay (ms)',
	'var_refdelay_desc' => 'Delay in milliseconds (1000 = 1 second) after form submission before resetting the widget.',

	'var_errormsg_title' => 'Load Failure Fallback Message',
	'var_errormsg_desc' => 'Plain text message shown if the widget does not finish loading within the timeout (leave empty for default message).',

	'var_delaytime_title' => 'Fallback Message Delay (ms)',
	'var_delaytime_desc' => 'Delay in milliseconds (1000 = 1 second) before displaying the fallback message if loading stalls.',

	'var_tabindex_title' => 'Tab Index Order',
	'var_tabindex_desc' => 'Controls keyboard Tab navigation order for the widget. Set to 0 to use the browser default.',
];
