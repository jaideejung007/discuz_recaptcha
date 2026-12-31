<?php
/**
 * [Discuz! X5.0] Google reCAPTCHA Plugin (cdc_recaptcha) — สคริปต์ปิดใช้งานปลั๊กอินอย่างปลอดภัย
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

if(!defined('IN_DISCUZ') || !defined('IN_ADMINCP')) {
	exit('Access Denied');
}

// คืนค่าประเภทของรหัสยืนยันกลับเป็นค่าเริ่มต้นของระบบ (0) หากกำลังเลือกใช้ปลั๊กอินนี้อยู่ เพื่อป้องกันผู้ใช้ถูกล็อกหลังปิดปลั๊กอิน
$seccodedata = table_common_setting::t()->fetch_setting('seccodedata', true);
if(is_array($seccodedata) && ($seccodedata['type'] ?? '') === 'cdc_recaptcha:recaptcha') {
	$seccodedata['type'] = 0;
	table_common_setting::t()->update_setting('seccodedata', $seccodedata);
}
