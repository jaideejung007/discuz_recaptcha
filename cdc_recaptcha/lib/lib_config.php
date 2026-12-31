<?php
/**
 * [Discuz! X5.0] Google reCAPTCHA Plugin (cdc_recaptcha) — จัดการและตรวจสอบค่าตั้งค่าปลั๊กอิน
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
 * @version 2.0.1
 */

namespace cdc_recaptcha;

if(!defined('IN_DISCUZ')) {
	exit('Access Denied');
}

class lib_config {

	public const PLUGIN_ID = 'cdc_recaptcha';
	public const PLUGIN_VERSION = '2.0.1';
	public const SECCODE_TYPE = 'cdc_recaptcha:recaptcha';

	/**
	 * อ่านและปรับมาตรฐานค่าตั้งค่าทั้งหมดของปลั๊กอินจากแคชระบบ
	 *
	 * @return array<string, mixed>
	 */
	public static function getAll(): array {
		global $_G;

		if(!isset($_G['cache']['plugin'][self::PLUGIN_ID])) {
			loadcache('plugin');
		}
		$raw = $_G['cache']['plugin'][self::PLUGIN_ID] ?? [];
		if(!is_array($raw)) {
			$raw = [];
		}

		$domain = intval($raw['domain'] ?? 2);
		if(!in_array($domain, [1, 2], true)) {
			$domain = 2;
		}

		$theme = intval($raw['theme'] ?? 2);
		if(!in_array($theme, [0, 1, 2], true)) {
			$theme = 2;
		}

		$size = intval($raw['size'] ?? 2);
		if(!in_array($size, [0, 1, 2], true)) {
			$size = 2;
		}

		$loadicon = intval($raw['loadicon'] ?? 1);
		if(!in_array($loadicon, [0, 1, 2], true)) {
			$loadicon = 1;
		}

		$helpicon = intval($raw['helpicon'] ?? 1);
		if(!in_array($helpicon, [0, 1, 2], true)) {
			$helpicon = 1;
		}

		$helptype = intval($raw['helptype'] ?? 3);
		if(!in_array($helptype, [0, 1, 2, 3], true)) {
			$helptype = 3;
		}

		$timeout = intval($raw['timeout'] ?? 5);
		$timeout = max(3, min(15, $timeout));

		$refdelay = intval($raw['refdelay'] ?? 2000);
		$refdelay = max(500, min(30000, $refdelay));

		$delaytime = intval($raw['delaytime'] ?? 3000);
		$delaytime = max(0, min(30000, $delaytime));

		$tabindex = intval($raw['tabindex'] ?? 0);
		$tabindex = max(0, min(32767, $tabindex));

		return [
			'domain' => $domain,
			'pubkey' => trim((string)($raw['pubkey'] ?? '')),
			'privkey' => trim((string)($raw['privkey'] ?? '')),
			'verify_hostname' => isset($raw['verify_hostname']) ? (intval($raw['verify_hostname']) ? 1 : 0) : 1,
			'timeout' => $timeout,
			'cname' => trim((string)($raw['cname'] ?? '')),
			'theme' => $theme,
			'size' => $size,
			'hlang' => self::sanitizeLangCode((string)($raw['hlang'] ?? '')),
			'loadicon' => $loadicon,
			'helpicon' => $helpicon,
			'helptype' => $helptype,
			'helpcont' => trim((string)($raw['helpcont'] ?? '')),
			'helplink' => self::sanitizeHelpLink((string)($raw['helplink'] ?? 'misc.php?mod=faq')),
			'refresh' => isset($raw['refresh']) ? (intval($raw['refresh']) ? 1 : 0) : 1,
			'autoref' => isset($raw['autoref']) ? (intval($raw['autoref']) ? 1 : 0) : 1,
			'refdelay' => $refdelay,
			'errormsg' => trim((string)($raw['errormsg'] ?? '')),
			'delaytime' => $delaytime,
			'tabindex' => $tabindex,
		];
	}

	/**
	 * ตรวจสอบว่ามีการตั้งค่า Site Key และ Secret Key ครบถ้วนหรือไม่
	 *
	 * @param array<string, mixed>|null $config ค่าตั้งค่าที่โหลดไว้แล้ว (ไม่บังคับ)
	 * @return bool
	 */
	public static function isConfigured(?array $config = null): bool {
		$config = $config ?? self::getAll();
		return !empty($config['pubkey']) && !empty($config['privkey']);
	}

	/**
	 * ตรวจสอบว่าระบบหลักของ Discuz! กำลังเลือกใช้ปลั๊กอินนี้เป็นรหัสยืนยันหรือไม่
	 *
	 * @return bool
	 */
	public static function isActiveSeccode(): bool {
		global $_G;
		$type = $_G['setting']['seccodedata']['type'] ?? '';
		return $type === self::SECCODE_TYPE;
	}

	/**
	 * แปลงค่าตัวเลขธีมเป็นชื่อโหมดสำหรับฝั่ง JavaScript
	 *
	 * @param int $theme รหัสธีม (0=light, 1=dark, 2=auto)
	 * @return string
	 */
	public static function getThemeMode(int $theme): string {
		$map = [
			0 => 'light',
			1 => 'dark',
			2 => 'auto',
		];
		return $map[$theme] ?? 'auto';
	}

	/**
	 * แปลงค่าตัวเลขขนาดวิดเจ็ตเป็นชื่อโหมดสำหรับฝั่ง JavaScript
	 *
	 * @param int $size รหัสขนาด (0=normal, 1=compact, 2=auto)
	 * @return string
	 */
	public static function getSizeMode(int $size): string {
		$map = [
			0 => 'normal',
			1 => 'compact',
			2 => 'auto',
		];
		return $map[$size] ?? 'auto';
	}

	/**
	 * กรองลิงก์หน้าช่วยเหลือให้อนุญาตเฉพาะ http/https หรือ Relative Path ที่ปลอดภัย
	 *
	 * @param string $url URL จากการตั้งค่า
	 * @return string
	 */
	public static function sanitizeHelpLink(string $url): string {
		$url = trim(preg_replace('/[\x00-\x1F\x7F]+/', '', $url));
		if($url === '') {
			return '';
		}
		if(preg_match('/^https?:\/\/[^\s"\'<>]+$/i', $url)) {
			return $url;
		}
		if(str_starts_with($url, '//') || str_contains($url, ':')) {
			return '';
		}
		if(preg_match('/^[a-zA-Z0-9_\-\.\/\?\=\&\%\#]+$/', $url)) {
			return $url;
		}
		return '';
	}

	/**
	 * กรองรหัสภาษาสำหรับส่งพารามิเตอร์ hl ของ Google reCAPTCHA
	 *
	 * @param string $code รหัสภาษา เช่น th, en, zh-CN
	 * @return string
	 */
	public static function sanitizeLangCode(string $code): string {
		$code = trim($code);
		if($code !== '' && preg_match('/^[a-zA-Z]{2,3}(?:-[a-zA-Z0-9]{2,4})?$/', $code)) {
			return $code;
		}
		return '';
	}

	/**
	 * ปิดบังอักขระตรงกลางของคีย์เพื่อแสดงผลในหน้า AdminCP อย่างปลอดภัย
	 *
	 * @param string $key คีย์ต้นฉบับ
	 * @return string
	 */
	public static function maskKey(string $key): string {
		$len = strlen($key);
		if($len === 0) {
			return '';
		}
		if($len <= 8) {
			return str_repeat('*', $len);
		}
		return substr($key, 0, 4).str_repeat('*', 8).substr($key, -4);
	}
}
