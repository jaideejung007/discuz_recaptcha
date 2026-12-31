<?php
/**
 * [Discuz! X5.0] Google reCAPTCHA Plugin (cdc_recaptcha) — ตรรกะโหลดไฟล์สไตล์สำหรับ PC และ Mobile Touch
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

namespace cdc_recaptcha;

if(!defined('IN_DISCUZ')) {
	exit('Access Denied');
}

class lib_hook {

	/**
	 * โหลดไฟล์สไตล์ CSS ของปลั๊กอินผ่านเทมเพลตเฉพาะเมื่อระบบเปิดใช้ reCAPTCHA อยู่เท่านั้น
	 *
	 * @return string
	 */
	public static function renderStyle(): string {
		if(!lib_config::isActiveSeccode()) {
			return '';
		}
		$return = '';
		include template(lib_config::PLUGIN_ID.':hook_style');
		return (string)$return;
	}
}
