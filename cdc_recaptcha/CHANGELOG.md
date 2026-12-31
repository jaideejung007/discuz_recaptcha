# CHANGELOG - Google reCAPTCHA for Discuz! X5.0 (`cdc_recaptcha`)

## v2.0.5 (2027-01-01)

🆙 v2.0.5: ย้ายการโหลด `static/recaptcha.js` จาก PHP ไปยังเทมเพลต `.htm` (PC & Mobile Touch) รองรับ `discuz-plugin-builder` แปลง `.min.js` อัตโนมัติ 100%
Description:
- 🚚 [UI/UX] ย้ายแท็ก Mount DOM และ `<script src="source/plugin/cdc_recaptcha/static/recaptcha.js?{VERHASH}">` ออกจาก `lib/lib_seccode.php` ไปยังเทมเพลตใหม่ `template/seccode_mount.htm` (PC/AdminCP) และ `template/touch/seccode_mount.htm` (Mobile Touch) แล้วเรียกผ่าน `include template('cdc_recaptcha:seccode_mount')` เพื่อให้เครื่องมือ `discuz-plugin-builder` แทนที่ลิงก์เป็น `static/recaptcha.min.js` อัตโนมัติครบทั้ง 4 ไฟล์เทมเพลตและได้ค่า `{VERHASH}` จริงของระบบเสมอ
- 📝 [UI/UX] อัปเดตเอกสาร `CHANGELOG.md`, `README.md` และ `AGENTS.md` ให้สอดคล้องกับรุ่น `v2.0.5`
- 🔖 [Version] อัปเดตเลขเวอร์ชันเป็น `v2.0.5` ใน `discuz_plugin_cdc_recaptcha.json`, `lib/lib_seccode.php`, `lib/lib_config.php` และ `seccode/seccode_recaptcha.php`

---

## v2.0.4 (2027-01-01)

🆙 v2.0.4: แก้ไขบั๊กหน้าตั้งกระทู้และตอบกระทู้เต็มหน้า (`forum_post.js`) แจ้งรหัสยืนยันไม่ถูกต้องแม้ติ๊ก reCAPTCHA แล้ว และจัดแนวป้าย "รหัสยืนยัน" ให้ชิดด้านบน
Description:
- 🐛 [Bug Fix] เพิ่ม `setCheckState()` ใน `static/recaptcha.js` เพื่อซิงก์เครื่องหมาย `check_right` ภายใน `<span id="checkseccodeverify_{idhash}">` เมื่อผู้ใช้ติ๊ก reCAPTCHA ผ่าน (`onSuccess`) และล้างออกอัตโนมัติเมื่อ Token หมดอายุ/Error/Reset ทำให้ `validate()` ของ `static/js/forum_post.js` ในหน้าตั้งกระทู้ใหม่ (`action=newthread`) และหน้าตอบกระทู้เต็มหน้า (`action=reply`) ส่งฟอร์มได้สมบูรณ์โดยไม่กระทบการตรวจ Token จริงฝั่งเซิร์ฟเวอร์
- 🎨 [UI/UX] ซ่อน `.dzth-cap-check` ด้วย `display: none !important;` พร้อมกำหนด `vertical-align: top;` ให้ `.dzth-cap-slot` และจัดแนว `.dzth-cap-host > .dzth-cap-label` ให้ป้าย "รหัสยืนยัน" ในหน้าตั้งกระทู้/ตอบกระทู้ชิดด้านบนตรงแนวกับกล่อง reCAPTCHA
- 📝 [UI/UX] อัปเดตเอกสาร `CHANGELOG.md`, `README.md` และ `AGENTS.md` ให้สอดคล้องกับรุ่น `v2.0.4`
- 🔖 [Version] อัปเดตเลขเวอร์ชันเป็น `v2.0.4` ใน `discuz_plugin_cdc_recaptcha.json`, `lib/lib_config.php`, `seccode/seccode_recaptcha.php`, `static/recaptcha.js` และ `static/recaptcha.css`

---

## v2.0.3 (2027-01-01)

🆙 v2.0.3: ปิดความเสี่ยง Lockout ตอนปิดใช้งานปลั๊กอิน, เพิ่มตัวตรวจจับ `seccodestatus = 0` และปรับข้อความหน้า AdminCP ให้ตรง Discuz! X5.0 ภาษาไทย
Description:
- 🔒 [Security] เพิ่มสคริปต์ `disable.php` (`disablefile`) เพื่อคืนค่า `seccodedata['type']` กลับเป็น `0` อัตโนมัติเมื่อแอดมินกดปิดใช้งานปลั๊กอิน ป้องกันผู้ใช้ถูกล็อกออกจากระบบ Login/Register/Post
- ✨ [Feature] อัปเกรด `lib/lib_admin.php` ให้อ่านค่า `seccodedata`, `secqaa` และ `seccodestatus` แบบ Real-Time จากฐานข้อมูล (`table_common_setting`) พร้อมแจ้งเตือนทันทีหากพบกับดัก `seccodestatus = 0` (ซึ่งทำให้ระบบข้ามการตรวจ Token ฝั่งเซิร์ฟเวอร์) หรือแคช `setting` ล้าสมัย และแสดงชื่อสถานการณ์เป็นภาษาไทยของระบบผ่าน `cplang()`
- 📝 [UI/UX] ปรับข้อความภาษาไทย/อังกฤษในหน้าตรวจสอบสถานะและคำแนะนำ (`i18n/th`, `i18n/en`) ให้ตรงศัพท์ Discuz! X5.0 ภาษาไทย (`ตั้งค่าประเภทของรหัสยืนยัน`, `ตั้งค่าการตรวจสอบ`, `สถานการณ์ที่ใช้งาน`, `ความปลอดภัย → ตั้งค่าการตรวจสอบ → รายการคอมโพเนนต์ → รหัสยืนยัน`)
- 🎨 [UI/UX] ปรับ `bindAutoRefresh()` ใน `static/recaptcha.js` ให้รีเซ็ตวิดเจ็ตหลังส่งฟอร์มเฉพาะเมื่อผู้ใช้ติ๊กยืนยันไปแล้ว (`seccodeverify` ไม่ว่าง) เพื่อไม่ล้างกล่องเปล่ากรณีฟอร์มไม่ผ่านการตรวจสอบเบื้องต้น
- 📝 [UI/UX] อัปเดตเอกสาร `CHANGELOG.md`, `README.md` และ `AGENTS.md` ให้สอดคล้องกับรุ่น `v2.0.3`
- 🔖 [Version] อัปเดตเลขเวอร์ชันเป็น `v2.0.3` ใน `discuz_plugin_cdc_recaptcha.json`, `disable.php`, `lib/lib_admin.php`, `lib/lib_config.php`, `seccode/seccode_recaptcha.php`, `static/recaptcha.js` และ `i18n/*/lang_plugin.php`

---

## v2.0.2 (2027-01-01)

🆙 v2.0.2: ลบแถบ Scrollbar ข้างกล่อง reCAPTCHA ทุกเทมเพลต และปรับปรุงการตรวจจับโหมดมืด/สว่างอัตโนมัติตามสีพื้นหลังหน้าเว็บจริง
Description:
- 🎨 [UI/UX] เปลี่ยน `.dzth-cap__widget` จาก `overflow-x: auto` เป็น `overflow: visible; line-height: 0;` พร้อมกำหนด `.dzth-cap__widget iframe { display: block; }` กำจัดแถบ Scrollbar แนวตั้งข้างกล่อง reCAPTCHA ในทุกเทมเพลต (`default`, `discuz_theme_n7`, `dzth_carbon_next`, Mobile Touch)
- ✨ [Feature] ปรับปรุง `detectTheme('auto')` ใน `static/recaptcha.js` ให้ตรวจสอบคลาสโหมดมืดของธีม (`body.dzth_hei`, `body.comiis_hei`) ตามด้วยค่าความสว่างพื้นหลังจริง (`getComputedStyle` Relative Luminance) ของคอนเทนเนอร์ฟอร์ม/หน้าเว็บก่อน Fallback ไปยัง `prefers-color-scheme: dark` เพื่อให้หน้าเว็บพื้นสีขาวแสดงวิดเจ็ตสีอ่อนตรงตามธีมจริงแม้ระบบปฏิบัติการเปิดโหมดมืด
- 📝 [UI/UX] อัปเดตเอกสาร `CHANGELOG.md`, `README.md` และ `AGENTS.md` ให้สอดคล้องกับรุ่น `v2.0.2`
- 🔖 [Version] อัปเดตเลขเวอร์ชันเป็น `v2.0.2` ใน `discuz_plugin_cdc_recaptcha.json`, `lib/lib_config.php`, `seccode/seccode_recaptcha.php`, `static/recaptcha.css` และ `static/recaptcha.js`

---

## v2.0.1 (2027-01-01)

🆙 v2.0.1: แก้ไขบั๊กกล่อง reCAPTCHA ไม่แสดงผลและแถว "รหัสยืนยัน:" ชิดซ้ายบนหน้า Login/Register ของธีม `discuz_theme_n7` และ `dzth_carbon_next`
Description:
- 🐛 [Bug Fix] รีเซ็ตสไตล์ทับซ้อนของธีม (`.comiis_login_sec span[id*="vseccode_"]` และ `.dzth_login_sec span[id*="vseccode_"]` ที่บังคับ `position: absolute; width: 100px; height: 36px; overflow: hidden;` สำหรับภาพ Captcha) ทำให้กล่อง Google reCAPTCHA v2 และปุ่มรีเฟรช/ช่วยเหลือแสดงผลเต็มขนาดทั้งบนหน้า Login, Register และ Popup Modal
- 🎨 [UI/UX] ถอด `display: inline-block` ออกจาก `.dzth-cap-host` เพื่อให้แถว `.rfm` ของรหัสยืนยันจัดกึ่งกลาง (`margin: 0 auto`) ตรงแนวเดียวกับช่องชื่อผู้ใช้/รหัสผ่าน 100% พร้อมรีเซ็ต `line-height: 1.5; text-align: left;` ภายใน `.dzth-cap`
- 🐛 [Bug Fix] ป้องกัน Event Bubbling บน `.dzth-cap` ไม่ให้การกดปุ่มรีเฟรช/ช่วยเหลือในหน้า Fastpost/Post ไปกระตุ้น `showMenu()` ของ `seccheck_post.php`, ปรับการคำนวณขนาดอัตโนมัติ (`size = auto`) ตามความกว้างคอนเทนเนอร์ และตัด `<br />` ว่างส่วนเกินใต้กล่องวิดเจ็ต
- 📝 [UI/UX] อัปเดตเอกสาร `CHANGELOG.md`, `README.md` และ `AGENTS.md` ให้สอดคล้องกับรุ่น `v2.0.1`
- 🔖 [Version] อัปเดตเลขเวอร์ชันเป็น `v2.0.1` ใน `discuz_plugin_cdc_recaptcha.json`, `lib/lib_config.php`, `seccode/seccode_recaptcha.php`, `static/recaptcha.css` และ `static/recaptcha.js`

---

## v2.0.0 (2027-01-01)

🆙 v2.0.0: ปรับโครงสร้างปลั๊กอิน `cdc_recaptcha` เต็มรูปแบบสู่มาตรฐาน Discuz! X5.0 (MitFrame / PHP 8.0–8.3) พร้อมสถาปัตยกรรม Provider-Adapter
Description:
- 🚚 [UI/UX] เปลี่ยนไฟล์ Manifest เป็น `discuz_plugin_cdc_recaptcha.json` (`"Version": "X5.0"`), ลบไฟล์ `.xml` เดิมตามกฎ `LANG-04`, แยก Business Logic เป็นคลาส Namespace `cdc_recaptcha\lib_*` (`lib_config`, `lib_provider`, `lib_seccode`, `lib_hook`, `lib_admin`), ทำ Entry Point เป็น Thin Controller และวาง `index.htm` (1 byte) ครบทุกโฟลเดอร์ย่อย
- ✨ [Feature] รองรับ Discuz! X5.0 Mobile Touch (`IN_MOBILE == 2`) แบบ Native ผ่าน `update_mobile.php` ครบทุกฉากยืนยันตัวตน (Login, Register, Post, Reply, Fastpost, Card และ Custom `seccheck`), เพิ่มโหมด Auto-Dark (`theme = auto`), Auto-Size (`size = auto`), ตรวจสอบ `hostname` (`verify_hostname`), กำหนด `timeout`, ปุ่มรีเฟรชทั้ง PC/Mobile และแท็บ AdminCP **ตรวจสอบสถานะและทดสอบการเชื่อมต่อ API** (`admin.inc.php`)
- ✨ [Feature] ออกแบบสถาปัตยกรรม **Provider-Adapter** (`lib/lib_provider.php` + ออบเจกต์ `PROVIDER` ใน `static/recaptcha.js`) เพื่อใช้เป็นแม่แบบสำหรับต่อยอดเป็นปลั๊กอิน **Cloudflare Turnstile** ได้ทันที
- ✨ [Feature] เพิ่มสคริปต์ Lifecycle ครบชุด (`install.php`, `upgrade.php` แยกบล็อกด้วย `$fromversion` + `version_compare()`, `uninstall.php` คืนค่า `seccodedata['type']` กลับเป็น `0` อัตโนมัติเมื่อถอนการติดตั้ง)
- 🐛 [Bug Fix] แก้บั๊ก PHP 8.3 Crash จาก `json_decode($resp, true)['success']`, แก้บั๊กหลายวิดเจ็ตชนกันจาก `id="recptc"` ซ้ำด้วย Explicit `grecaptcha.render()`, คงฟิลด์ `seccodemodid` ของ X5.0, ป้องกัน PHP 8.3 Warning ใน `plugins/config.php` จากคีย์ `seccode` เก่าใน `__modules` และถอดโดเมน/ฟีเจอร์ที่เลิกใช้ (`recaptcha.google.cn`, `BROWSER.ie < 10`)
- 🎨 [UI/UX] สร้าง BEM CSS (`static/recaptcha.css`, พรีฟิกซ์ `.dzth-cap*`) โหลดผ่าน `template/hook_style.htm` และ `template/touch/hook_style.htm` รองรับ `template/default`, `discuz_theme_n7` (Light/Dark), `dzth_carbon_next` (Light/Dark) และ Mobile Touch พร้อม CSS Spinner บริสุทธิ์
- 🔒 [Security] อุดช่องโหว่ XSS ใน `helplink` (Protocol Whitelist), `errormsg` (บังคับ Plain Text `.textContent`) และ `pubkey`/`helpcont` (`json_encode` + `dhtmlspecialchars`), เพิ่ม Entry Guard ครบทุกไฟล์ PHP, ใช้ `filesock::open()` แทนการเรียกภายนอกแบบเก่า, ตรวจ `$verifyonly` เพื่อไม่เผา Token แบบใช้ครั้งเดียวตอน AJAX pre-check และตรวจ CSRF `submitcheck()` ใน AdminCP
- ⚡ [Performance] ยกเลิกการเขียนไฟล์ JS ลง `data/cache/` (`cache/cache_conf.php`) และลบ Hook `cache.class.php` ที่ทำงานทุก Request เปลี่ยนมาใช้ Static Vanilla JS (`static/recaptcha.js`, Zero jQuery) โหลดสคริปต์ Google `api.js` เพียงครั้งเดียวต่อหน้า และโหลด CSS เฉพาะเมื่อเปิดใช้ `cdc_recaptcha:recaptcha` เท่านั้น
- 📝 [UI/UX] เพิ่มระบบหลายภาษา X5.0 i18n ครบทั้ง `th` และ `en` (`lang_plugin.php` + `lang_js.php`) 100% Parity ปลอด `LANG-05`, คงเครดิตผู้พัฒนาเดิม `popcorner` ภายใต้ Apache License 2.0 พร้อมระบุผู้ดูแลต่อ `Discuz! TH` และจัดทำเอกสาร `AGENTS.md`, `README.md`, `CHANGELOG.md` ครบถ้วน
- 🔖 [Version] อัปเดตเลขเวอร์ชันเป็น `v2.0.0` ใน `discuz_plugin_cdc_recaptcha.json`, ทุกไฟล์ PHP/JS/CSS, `README.md`, `CHANGELOG.md` และ `AGENTS.md`

---

## v1.1.3 (2020-01-11 — Upstream by `popcorner`)

🆙 v1.1.3: เวอร์ชันต้นน้ำล่าสุดจากผู้พัฒนาเดิม `popcorner` สำหรับ Discuz! X3.x
Description:
- ✨ [Feature] เชื่อมต่อ Google reCAPTCHA v2 Checkbox เข้ากับระบบ SecCode ของ Discuz! X3.4/X3.5 รองรับการสลับโดเมน, ธีมสีอ่อน/เข้ม, ขนาดมาตรฐาน/แคบ, ไอคอนช่วยเหลือ, รีเฟรชอัตโนมัติ และสคริปต์เสริมสำหรับมือถือบางหน้า
- 📝 [UI/UX] เผยแพร่ต้นฉบับภายใต้สัญญาอนุญาต Apache License 2.0 บน [https://github.com/popcorner/discuz_recaptcha](https://github.com/popcorner/discuz_recaptcha)
- 🔖 [Version] รุ่นต้นน้ำ `v1.1.3`
