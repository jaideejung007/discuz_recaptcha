<?php
/**
 * [Discuz! X5.0] Google reCAPTCHA Plugin (cdc_recaptcha) — คลาส Page Hook (PC และ Mobile Touch)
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

if(!defined('IN_DISCUZ')) {
	exit('Access Denied');
}

class plugin_cdc_recaptcha {

	/**
	 * โหลดสไตล์ CSS สำหรับหน้า PC เมื่อระบบเปิดใช้ Google reCAPTCHA อยู่
	 *
	 * @return string
	 */
	public function global_header(): string {
		return cdc_recaptcha\lib_hook::renderStyle();
	}
}

class mobileplugin_cdc_recaptcha extends plugin_cdc_recaptcha {

	/**
	 * โหลดสไตล์ CSS สำหรับหน้า Mobile Touch เมื่อระบบเปิดใช้ Google reCAPTCHA อยู่
	 *
	 * @return string
	 */
	public function global_header_mobile(): string {
		return cdc_recaptcha\lib_hook::renderStyle();
	}
}
