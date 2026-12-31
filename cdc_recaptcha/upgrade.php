<?php
/**
 * [Discuz! X5.0] Google reCAPTCHA Plugin (cdc_recaptcha) — สคริปต์อัปเกรดปลั๊กอินแบบแยกเวอร์ชัน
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
 * @version 2.0.0
 */

if(!defined('IN_DISCUZ') || !defined('IN_ADMINCP')) {
	exit('Access Denied');
}

if(PHP_VERSION_ID < 80000) {
	cpmsg(lang('plugin/cdc_recaptcha', 'php_version_error'), '', 'error');
}

$fromversion = isset($_GET['fromversion']) ? (string)$_GET['fromversion'] : '0';

// บล็อกอัปเกรดสู่ v2.0.0 — ทำความสะอาดไฟล์แคช JS และ Syscache ที่หลงเหลือจาก v1.x
if(version_compare($fromversion, '2.0.0', '<')) {
	foreach(['recaptcha.js', 'recaptcham.js'] as $legacyFile) {
		$legacyPath = DISCUZ_DATA.'cache/'.$legacyFile;
		if(is_file($legacyPath)) {
			@unlink($legacyPath);
		}
	}
	table_common_syscache::t()->delete('cdc_recaptcha');
}

if(!function_exists('updatecache')) {
	require_once libfile('function/cache');
}
updatecache(['plugin', 'setting']);

$finish = TRUE;
