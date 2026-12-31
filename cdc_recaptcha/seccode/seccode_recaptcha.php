<?php
/**
 * [Discuz! X5.0] Google reCAPTCHA Plugin (cdc_recaptcha) — คลาสเชื่อมต่อระบบรหัสยืนยัน (SecCode)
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
 * @version 2.0.4
 */

if(!defined('IN_DISCUZ')) {
	exit('Access Denied');
}

class seccode_recaptcha {

	public string $version = '2.0.4';
	public string $name = 'recaptcha';
	public string $description = '';
	public string $copyright = 'popcorner (Maintained by Discuz! TH)';
	public string $customname = '';

	/**
	 * ตรวจสอบความถูกต้องของรหัสยืนยัน Google reCAPTCHA v2
	 *
	 * @param mixed $value ค่าจากฟิลด์ seccodeverify
	 * @param string $idhash รหัสแฮชประจำตำแหน่งรหัสยืนยัน
	 * @param array<string, mixed> $seccheck ข้อมูลแถวจากตาราง common_seccheck
	 * @param int $fromjs ระบุว่าเรียกจาก AJAX หรือไม่
	 * @param string $modid รหัสโมดูลต้นทาง
	 * @param bool $verifyonly หากเป็น true จะตรวจรูปแบบเบื้องต้นเพื่อไม่เผา Token
	 * @return bool
	 */
	public function check($value, $idhash, $seccheck = [], $fromjs = 0, $modid = '', $verifyonly = false): bool {
		return cdc_recaptcha\lib_seccode::check(
			(string)$value,
			(string)$idhash,
			is_array($seccheck) ? $seccheck : [],
			intval($fromjs),
			(string)$modid,
			(bool)$verifyonly
		);
	}

	/**
	 * แสดงผลโค้ดสำหรับฝังวิดเจ็ต Google reCAPTCHA v2 บน PC, Mobile Touch และ AdminCP
	 *
	 * @param string $idhash รหัสแฮชประจำตำแหน่งรหัสยืนยัน
	 * @param string $modid รหัสโมดูลต้นทาง
	 * @return void
	 */
	public function make($idhash, $modid = ''): void {
		echo cdc_recaptcha\lib_seccode::make((string)$idhash, (string)$modid);
	}
}
