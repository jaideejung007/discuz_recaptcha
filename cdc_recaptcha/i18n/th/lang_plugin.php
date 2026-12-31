<?php
/**
 * [Discuz! X5.0] Google reCAPTCHA Plugin (cdc_recaptcha) — ไฟล์ภาษาปลั๊กอิน (ภาษาไทย / TH)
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
	'captcha' => 'รหัสยืนยัน',
	'nokey_error' => 'ยังไม่ได้ตั้งค่า Site Key และ Secret Key สำหรับ Google reCAPTCHA โปรดตั้งค่าในหน้าปลั๊กอินก่อนใช้งาน',
	'default_helpcont' => 'คลิกเพื่อดูวิธีแก้ไขปัญหาหากไม่สามารถโหลดรหัสยืนยันได้',
	'default_errormsg' => 'ไม่สามารถโหลด Google reCAPTCHA ได้ โปรดตรวจสอบการเชื่อมต่ออินเทอร์เน็ตหรือปิดส่วนขยายบล็อกโฆษณา',
	'btn_refresh' => 'รีเฟรช',
	'btn_help' => 'ช่วยเหลือ',
	'loading_text' => 'กำลังโหลดรหัสยืนยัน...',
	'php_version_error' => 'ปลั๊กอินนี้ต้องการ PHP เวอร์ชัน 8.0 ขึ้นไป',

	// หน้า AdminCP ตรวจสอบสถานะและทดสอบการเชื่อมต่อ
	'admin_title_status' => 'สถานะการทำงานของปลั๊กอิน Google reCAPTCHA',
	'admin_tips' => '<li>ปลั๊กอินนี้เชื่อมต่อกับระบบรหัสยืนยันหลัก (SecCode) ของ Discuz! X5.0 โดยตรง รองรับทั้ง PC และ Mobile Touch อัตโนมัติ</li><li>หลังบันทึก Site Key และ Secret Key แล้ว โปรดไปเลือกใช้ <strong>Google reCAPTCHA v2</strong> ที่เมนู <strong>ความปลอดภัย → ตั้งค่าการตรวจสอบ → รายการคอมโพเนนต์ → รหัสยืนยัน (แก้ไข)</strong></li><li><strong>หมายเหตุ Google Cloud (2025–2027):</strong> Google ย้ายคีย์ Classic ทั้งหมดเข้า Google Cloud Console แล้ว โดยให้โควตาฟรี <strong>10,000 การตรวจสอบ/เดือน</strong> ต่อโปรเจกต์ หากเกินโควตาต้องผูกบัญชี Billing ใน Google Cloud</li>',
	'admin_item' => 'รายการตรวจสอบ',
	'admin_value' => 'สถานะ / ค่าปัจจุบัน',
	'admin_action' => 'การดำเนินการ',
	'admin_status_ok' => 'พร้อมใช้งาน',
	'admin_status_warn' => 'ต้องตั้งค่าเพิ่มเติม',
	'admin_status_err' => 'ยังไม่พร้อมใช้งาน',
	'admin_row_keys' => 'คีย์การเชื่อมต่อ (Site Key / Secret Key)',
	'admin_keys_configured' => 'ตั้งค่าครบแล้ว (Site Key: {sitekey} / Secret Key: {secretkey})',
	'admin_keys_missing' => 'ยังไม่ได้กรอก Site Key หรือ Secret Key',
	'admin_row_seccode' => 'ประเภทของรหัสยืนยัน (Seccode Type)',
	'admin_seccode_active' => 'เปิดใช้งาน Google reCAPTCHA v2 แล้ว (cdc_recaptcha:recaptcha)',
	'admin_seccode_inactive' => 'ระบบกำลังใช้ประเภทอื่นอยู่ ({type}) — ยังไม่ได้เลือก Google reCAPTCHA v2',
	'admin_row_scenes' => 'สถานการณ์ที่ใช้งาน (Seccheck Scenes)',
	'admin_scenes_none' => 'ยังไม่ได้เลือกสถานการณ์ที่ใช้งานใดเลย',
	'admin_scenes_code_disabled' => 'ยังไม่ได้ติ๊กเปิดใช้ "รหัสยืนยัน" ในรายการคอมโพเนนต์ (หน้าตั้งค่าการตรวจสอบ)',
	'admin_scenes_status_off' => 'คำเตือนสำคัญ: ค่า seccodestatus เป็น 0 (ระบบจะข้ามการตรวจ Token ฝั่งเซิร์ฟเวอร์!) โปรดเข้าไปกด "ส่งข้อมูล" ที่หน้า ตั้งค่าประเภทของรหัสยืนยัน ซ้ำอีกครั้ง',
	'admin_cache_outdated' => 'หมายเหตุ: แคช setting ยังไม่ตรงกับฐานข้อมูล โปรดกดอัปเดตแคช',
	'admin_row_config' => 'การตั้งค่าการเชื่อมต่อและแสดงผล',
	'admin_config_summary' => 'โดเมน: {domain} | ตรวจ Hostname: {verify_host} | Timeout: {timeout} วินาที | ธีม: {theme} | ขนาด: {size}',
	'admin_link_plugin_config' => 'ตั้งค่าพารามิเตอร์ปลั๊กอิน',
	'admin_link_seccode_type' => 'ตั้งค่าประเภทของรหัสยืนยัน',
	'admin_link_seccheck_scenes' => 'ตั้งค่าการตรวจสอบ',
	'admin_link_gcp_console' => 'เปิด Google Cloud reCAPTCHA Console',
	'admin_on' => 'เปิด',
	'admin_off' => 'ปิด',
	'admin_theme_light' => 'สีอ่อน (Light)',
	'admin_theme_dark' => 'สีเข้ม (Dark)',
	'admin_theme_auto' => 'อัตโนมัติ (Auto)',
	'admin_size_normal' => 'มาตรฐาน (Normal)',
	'admin_size_compact' => 'แคบ (Compact)',
	'admin_size_auto' => 'อัตโนมัติ (Auto)',
	'admin_title_test' => 'ทดสอบการเชื่อมต่อเซิร์ฟเวอร์กับ Google siteverify API',
	'admin_test_desc' => 'ระบบจะส่งคำขอ HTTPS POST ทดสอบไปยัง {endpoint} เพื่อตรวจสอบว่าเซิร์ฟเวอร์เชื่อมต่อ Google API ได้หรือไม่ และตรวจสอบความถูกต้องของ Secret Key',
	'admin_test_btn' => 'ทดสอบการเชื่อมต่อตอนนี้',
	'admin_test_ok' => 'เชื่อมต่อสำเร็จ ({latency} ms) — เซิร์ฟเวอร์ติดต่อ {endpoint} ได้ปกติ และ Secret Key พร้อมใช้งาน (รหัสตอบกลับ: {codes})',
	'admin_test_invalid_secret' => 'เชื่อมต่อ API ได้ ({latency} ms) แต่ Secret Key ไม่ถูกต้อง โปรดตรวจสอบคีย์ใน Google Cloud Console (รหัสตอบกลับ: {codes})',
	'admin_test_network_fail' => 'ไม่สามารถเชื่อมต่อ {endpoint} ได้ ({latency} ms) — ข้อผิดพลาด: {error}',
	'admin_test_nokey' => 'กรุณากรอก Site Key และ Secret Key ในหน้าตั้งค่าปลั๊กอินก่อนทดสอบ',
	'admin_title_credits' => 'ข้อมูลรุ่นและเครดิตผู้พัฒนา',
	'admin_row_version' => 'เวอร์ชันปลั๊กอิน / แพลตฟอร์ม',
	'admin_row_author' => 'ผู้พัฒนาต้นฉบับ (Original Author)',
	'admin_row_maintainer' => 'ผู้ดูแลและพัฒนาต่อสำหรับ X5.0 (Maintainer)',
	'admin_row_license' => 'สัญญาอนุญาต (License)',
];

$templatelang['cdc_recaptcha'] = [
	'captcha' => 'รหัสยืนยัน',
	'btn_refresh' => 'รีเฟรช',
	'btn_help' => 'ช่วยเหลือ',
	'loading_text' => 'กำลังโหลดรหัสยืนยัน...',
];

$installlang['cdc_recaptcha'] = [
	'name' => 'รหัสยืนยัน Google reCAPTCHA',
	'description' => 'ปลั๊กอิน Google reCAPTCHA v2 มาตรฐาน Discuz! X5.0 รองรับ PC และ Mobile Touch อัตโนมัติ พร้อมโหมดมืดอัตโนมัติและตรวจสอบ Hostname',
	'copyright' => 'popcorner (Maintained by Discuz! TH)',
	'mod_admin_status' => 'ตรวจสอบสถานะ',
	'intro' => 'ปลั๊กอินนี้เชื่อมต่อกับโมดูลรหัสยืนยันหลัก (SecCode) ของ Discuz! X5.0 โดยตรง กรุณากรอก Site Key และ Secret Key ในหน้าตั้งค่าพารามิเตอร์ปลั๊กอิน จากนั้นไปเปิดใช้งานที่ ศูนย์ดูแลระบบ → ความปลอดภัย → ตั้งค่าการตรวจสอบ → รายการคอมโพเนนต์ → รหัสยืนยัน (แก้ไข)',
	'license' => "[b]ข้อควรทราบก่อนติดตั้ง:[/b] ปลั๊กอินนี้ใช้บริการ Google reCAPTCHA v2 ผ่าน Google Cloud Console ([url]https://console.cloud.google.com/security/recaptcha[/url]) ซึ่งมีโควตาฟรี 10,000 การตรวจสอบต่อเดือน\n\n[b]ขั้นตอนการตั้งค่า:[/b] 1) สร้างคีย์ประเภท v2 Checkbox ใน Google Cloud Console 2) นำ Site Key และ Secret Key มากรอกในหน้าตั้งค่าพารามิเตอร์ปลั๊กอิน 3) ไปที่ ศูนย์ดูแลระบบ → ความปลอดภัย → ตั้งค่าการตรวจสอบ → รายการคอมโพเนนต์ → รหัสยืนยัน (แก้ไข) → เลือก Google reCAPTCHA v2\n\n[b]เครดิตผู้พัฒนา (Credits):[/b]\n- Original Author: popcorner ([url]https://github.com/popcorner/discuz_recaptcha[/url])\n- X5.0 Maintainer: Discuz! TH ([url]https://github.com/jaideejung007/discuz_recaptcha[/url] | [url]https://www.discuzth.com[/url])\n\nCopyright 2019 popcorner\nCopyright 2027 Discuz! TH\n\nLicensed under the Apache License, Version 2.0 (the \"License\");\nyou may not use this file except in compliance with the License.\nYou may obtain a copy of the License at\n\n    http://www.apache.org/licenses/LICENSE-2.0\n\nUnless required by applicable law or agreed to in writing, software\ndistributed under the License is distributed on an \"AS IS\" BASIS,\nWITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.\nSee the License for the specific language governing permissions and\nlimitations under the License.\n\nNOTICE: Removing or modifying any content about the author will be regarded as \"remove attribution notices\" and is prohibited, including name, description and relevant URLs.",

	// ตัวแปรตั้งค่า (title <= 100 ตัวอักษร, description <= 255 ตัวอักษร)
	'var_domain_title' => 'โดเมนเนมของบริการ API',
	'var_domain_desc' => 'โดเมนสำหรับโหลดวิดเจ็ตและตรวจสอบ Token ฝั่งเซิร์ฟเวอร์ แนะนำใช้ www.recaptcha.net ตามคำแนะนำทางการของ Google',
	'var_domain_extra' => "2 = www.recaptcha.net (โดเมนสากล แนะนำโดย Google)\n1 = www.google.com (โดเมนหลักของ Google)",

	'var_pubkey_title' => 'Site Key (กุญแจสาธารณะ)',
	'var_pubkey_desc' => 'คีย์สาธารณะสำหรับแสดงวิดเจ็ต reCAPTCHA v2 ขอรับได้จาก Google Cloud Console (console.cloud.google.com/security/recaptcha)',

	'var_privkey_title' => 'Secret Key (กุญแจส่วนตัว)',
	'var_privkey_desc' => 'คีย์ส่วนตัวสำหรับตรวจสอบ Token ฝั่งเซิร์ฟเวอร์ โปรดเก็บรักษาเป็นความลับและห้ามเปิดเผยเด็ดขาด',

	'var_verify_hostname_title' => 'ตรวจสอบโดเมนต้นทาง (Verify Hostname)',
	'var_verify_hostname_desc' => 'แนะนำให้เปิด เพื่อตรวจสอบว่า hostname จากผลตอบกลับของ Google ตรงกับโดเมนเว็บปัจจุบัน ป้องกันการนำ Token จากเว็บอื่นมาใช้ซ้ำ',

	'var_timeout_title' => 'เวลารอสูงสุดของ API (วินาที)',
	'var_timeout_desc' => 'กำหนดเวลารอสูงสุด (3–15 วินาที) สำหรับการเชื่อมต่อ siteverify เพื่อป้องกันหน้าเว็บค้างนานหากเครือข่ายมีปัญหา',

	'var_cname_title' => 'ชื่อป้ายกำกับรหัสยืนยัน',
	'var_cname_desc' => 'ข้อความที่จะแสดงหน้ารหัสยืนยัน หากเว้นว่างไว้จะใช้ข้อความเริ่มต้นตามภาษาของระบบ',

	'var_theme_title' => 'ธีมสีของวิดเจ็ต',
	'var_theme_desc' => 'เลือกโทนสีของกล่อง reCAPTCHA โหมดอัตโนมัติจะตรวจจับโหมดมืด/สว่างของธีม Discuz! และเบราว์เซอร์ให้อัตโนมัติ',
	'var_theme_extra' => "2 = อัตโนมัติ (ตามโหมดมืด/สว่างของเว็บ)\n0 = สีอ่อน (Light)\n1 = สีเข้ม (Dark)",

	'var_size_title' => 'ขนาดการแสดงผลวิดเจ็ต',
	'var_size_desc' => 'เลือกขนาดกล่อง reCAPTCHA โหมดอัตโนมัติจะใช้ขนาดมาตรฐานบนคอมพิวเตอร์และสลับเป็นแบบแคบอัตโนมัติบนมือถือจอเล็ก',
	'var_size_extra' => "2 = อัตโนมัติ (แคบบนมือถือจอเล็ก)\n0 = มาตรฐาน (Normal)\n1 = แคบ (Compact)",

	'var_hlang_title' => 'รหัสภาษาที่บังคับแสดง',
	'var_hlang_desc' => 'เว้นว่างไว้เพื่อให้แสดงตามภาษาเบราว์เซอร์ หรือกรอกรหัสภาษา เช่น th, en, zh-CN (ดูรายการได้ที่ developers.google.com/recaptcha/docs/language)',

	'var_loadicon_title' => 'ไอคอนสถานะขณะโหลด',
	'var_loadicon_desc' => 'เลือกการแสดงตัวหมุนโหลด (Spinner) ระหว่างรอสคริปต์ reCAPTCHA โหลดเสร็จ',
	'var_loadicon_extra' => "0 = ไม่แสดง\n1 = แสดงขณะโหลด\n2 = แสดงต่อหากโหลดเกินเวลาที่กำหนด",

	'var_helpicon_title' => 'ไอคอนช่วยเหลือ',
	'var_helpicon_desc' => 'แสดงปุ่มไอคอนช่วยเหลือด้านข้างวิดเจ็ต เพื่อช่วยผู้ใช้แก้ปัญหาหากโหลดไม่สำเร็จ',
	'var_helpicon_extra' => "0 = ไม่แสดง\n1 = แสดงตลอดเวลา\n2 = แสดงเมื่อโหลดเกินเวลาที่กำหนด",

	'var_helptype_title' => 'รูปแบบการทำงานของไอคอนช่วยเหลือ',
	'var_helptype_desc' => 'กำหนดพฤติกรรมของไอคอนช่วยเหลือว่าจะเปิดลิงก์ แสดงข้อความช่วยเหลือ หรือทั้งสองอย่าง',
	'var_helptype_extra' => "0 = ลิงก์ที่คลิกได้\n1 = แสดงข้อความเมื่อวางเมาส์\n2 = แสดงข้อความเมื่อคลิก\n3 = แสดงทั้งข้อความและลิงก์",

	'var_helpcont_title' => 'ข้อความช่วยเหลือ',
	'var_helpcont_desc' => 'ข้อความที่จะแสดงในป๊อปอัปช่วยเหลือ (เว้นว่างไว้เพื่อใช้ข้อความเริ่มต้นตามภาษาของระบบ)',

	'var_helplink_title' => 'ลิงก์หน้าช่วยเหลือ',
	'var_helplink_desc' => 'URL ปลายทางเมื่อคลิกไอคอนช่วยเหลือ รองรับ Relative Path หรือลิงก์ http:// และ https:// เท่านั้น',

	'var_refresh_title' => 'แสดงปุ่มรีเฟรชวิดเจ็ต',
	'var_refresh_desc' => 'เปิดปุ่มให้ผู้ใช้กดรีเซ็ตกล่อง reCAPTCHA ใหม่ได้ทันทีโดยไม่ต้องโหลดหน้าเว็บใหม่ รองรับทั้ง PC และ Mobile',

	'var_autoref_title' => 'รีเฟรชอัตโนมัติหลังส่งฟอร์ม',
	'var_autoref_desc' => 'แนะนำให้เปิด สำหรับฟอร์ม AJAX เพราะ Token ของ reCAPTCHA ใช้ได้ครั้งเดียว ระบบจะรีเซ็ตวิดเจ็ตให้อัตโนมัติหลังส่งฟอร์ม',

	'var_refdelay_title' => 'ระยะเวลาหน่วงก่อนรีเฟรชอัตโนมัติ (ms)',
	'var_refdelay_desc' => 'หน่วยเป็นมิลลิวินาที (1000 = 1 วินาที) เวลาหน่วงหลังส่งฟอร์มก่อนรีเซ็ตกล่อง reCAPTCHA ใหม่',

	'var_errormsg_title' => 'ข้อความแจ้งเตือนเมื่อโหลดไม่สำเร็จ',
	'var_errormsg_desc' => 'ข้อความล้วน (Plain Text) ที่จะแสดงหากโหลดวิดเจ็ตไม่สำเร็จภายในเวลาที่กำหนด (เว้นว่างไว้เพื่อใช้ข้อความเริ่มต้น)',

	'var_delaytime_title' => 'ระยะเวลาหน่วงก่อนแสดงข้อความแจ้งเตือน (ms)',
	'var_delaytime_desc' => 'หน่วยเป็นมิลลิวินาที (1000 = 1 วินาที) หากโหลดวิดเจ็ตไม่สำเร็จภายในเวลานี้จะแสดงข้อความแจ้งเตือน',

	'var_tabindex_title' => 'ลำดับการกดปุ่ม Tab (Tab Index)',
	'var_tabindex_desc' => 'ปรับลำดับการสลับโฟกัสด้วยปุ่ม Tab ในฟอร์ม (ใส่ 0 เพื่อใช้ลำดับเริ่มต้นของเบราว์เซอร์)',
];
