<?php
/**
 * [Discuz! X5.0] Google reCAPTCHA Plugin (cdc_recaptcha) — ตรรกะหลักสำหรับสร้างและตรวจสอบรหัสยืนยัน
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

class lib_seccode {

	/**
	 * สร้างโค้ด HTML + Mount Trigger สำหรับฝังวิดเจ็ตใน PC, Mobile Touch และ AdminCP
	 *
	 * @param string $idhash รหัสแฮชประจำตำแหน่งรหัสยืนยัน
	 * @param string $modid รหัสโมดูลต้นทาง (เช่น forum::post)
	 * @return string
	 */
	public static function make(string $idhash, string $modid = ''): string {
		global $_G;

		$idhash = preg_match('/^\w+$/', $idhash) ? $idhash : '';
		$modid = preg_match('/^[\w:]+$/', $modid) ? $modid : '';
		if($idhash === '') {
			return '';
		}

		$config = lib_config::getAll();
		if(!lib_config::isConfigured($config)) {
			return '<span class="dzth-cap-notice">'.dhtmlspecialchars(lang('plugin/cdc_recaptcha', 'nokey_error'), ENT_QUOTES).'</span>';
		}

		$isMobile = defined('IN_MOBILE') && constant('IN_MOBILE');
		$label = $config['cname'] !== '' ? $config['cname'] : lang('plugin/cdc_recaptcha', 'captcha');
		$helpcont = $config['helpcont'] !== '' ? $config['helpcont'] : lang('plugin/cdc_recaptcha', 'default_helpcont');
		$errormsg = $config['errormsg'] !== '' ? $config['errormsg'] : lang('plugin/cdc_recaptcha', 'default_errormsg');

		$payload = [
			'idhash' => $idhash,
			'modid' => $modid,
			'isMobile' => (bool)$isMobile,
			'sitekey' => $config['pubkey'],
			'apiUrl' => lib_provider::getApiScriptUrl($config),
			'theme' => lib_config::getThemeMode($config['theme']),
			'size' => lib_config::getSizeMode($config['size']),
			'tabindex' => $config['tabindex'],
			'label' => $label,
			'loadicon' => $config['loadicon'],
			'helpicon' => $config['helpicon'],
			'helptype' => $config['helptype'],
			'helpcont' => $helpcont,
			'helplink' => $config['helplink'],
			'refresh' => (bool)$config['refresh'],
			'autoref' => (bool)$config['autoref'],
			'refdelay' => $config['refdelay'],
			'errormsg' => $errormsg,
			'delaytime' => $config['delaytime'],
			'lang' => [
				'refresh' => lang('plugin/cdc_recaptcha', 'btn_refresh'),
				'help' => lang('plugin/cdc_recaptcha', 'btn_help'),
				'loading' => lang('plugin/cdc_recaptcha', 'loading_text'),
			],
		];

		$json = json_encode(
			$payload,
			JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
		);
		if($json === false) {
			return '';
		}

		$verhash = defined('VERHASH') ? (string)constant('VERHASH') : (string)($_G['style']['verhash'] ?? lib_config::PLUGIN_VERSION);
		$verhash = preg_replace('/[^a-zA-Z0-9._-]/', '', $verhash);
		$scriptUrl = 'source/plugin/'.lib_config::PLUGIN_ID.'/static/recaptcha.js?'.$verhash;

		return '<div id="dzth_rc_mount_'.$idhash.'" class="dzth-cap-mount" data-idhash="'.$idhash.'" data-config="'.dhtmlspecialchars($json, ENT_QUOTES).'"></div>'
			.'<script src="'.$scriptUrl.'"></script>'
			.'<script reload="1">setTimeout(function(){if(window.dzthRecaptcha){window.dzthRecaptcha.mount("'.$idhash.'");}},0);</script>';
	}

	/**
	 * ตรวจสอบรหัสยืนยันที่ส่งมาจากผู้ใช้
	 *
	 * @param string $value ค่าจากฟิลด์ seccodeverify
	 * @param string $idhash รหัสแฮชประจำตำแหน่งรหัสยืนยัน
	 * @param array<string, mixed> $seccheck ข้อมูลแถวจากตาราง common_seccheck
	 * @param int $fromjs ระบุว่าเรียกจาก AJAX หรือไม่
	 * @param string $modid รหัสโมดูลต้นทาง
	 * @param bool $verifyonly หากเป็น true จะตรวจเฉพาะรูปแบบเพื่อไม่เผา Token แบบใช้ครั้งเดียว
	 * @return bool
	 */
	public static function check(string $value, string $idhash, array $seccheck = [], int $fromjs = 0, string $modid = '', bool $verifyonly = false): bool {
		global $_G;

		$config = lib_config::getAll();
		if(!lib_config::isConfigured($config)) {
			return false;
		}

		$token = lib_provider::extractToken($value);
		if($token === '') {
			return false;
		}

		// กรณี AJAX pre-check ให้ตรวจรูปแบบเบื้องต้นเท่านั้น เพื่อป้องกันการเผา Token ก่อนส่งฟอร์มจริง
		if($verifyonly) {
			return lib_provider::isTokenFormatValid($token);
		}

		$remoteIp = (string)($_G['clientip'] ?? '');
		$expectedHost = (string)($_SERVER['HTTP_HOST'] ?? '');
		$result = lib_provider::verifyToken($token, $remoteIp, $config, $expectedHost);

		return !empty($result['ok']);
	}
}
