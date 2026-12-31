# 🛡️ รหัสยืนยัน Google reCAPTCHA สำหรับ Discuz! X5.0 (`cdc_recaptcha`)

![Version](https://img.shields.io/badge/version-v2.0.5-blue.svg)
![Discuz](https://img.shields.io/badge/Discuz!-X5.0-orange.svg)
![PHP](https://img.shields.io/badge/PHP-8.0_--_8.3-777BB4.svg)
![i18n](https://img.shields.io/badge/i18n-TH_%7C_EN-10B981.svg)
![Frontend](https://img.shields.io/badge/UI-BEM_CSS_+_Vanilla_JS_+_Dark_Mode-0EA5E9.svg)
![License](https://img.shields.io/badge/license-Apache_2.0-green.svg)

ปลั๊กอินเชื่อมต่อบริการ **Google reCAPTCHA v2 Checkbox** เข้ากับระบบรหัสยืนยันหลัก (**SecCode**) ของระบบเว็บบอร์ด **Discuz! X5.0 (สถาปัตยกรรม MitFrame)** อย่างเต็มรูปแบบ รองรับทั้งหน้า **PC**, **Mobile Touch (`IN_MOBILE == 2`)**, **AJAX Modal (`showWindow`)** และหลายวิดเจ็ตในหน้าเดียวกัน พัฒนาต่อยอดจากโปรเจกต์ต้นฉบับของ **`popcorner`** โดยทีมงาน **Discuz! TH** เพื่อรองรับ PHP 8.0–8.3, โหมดมืดอัตโนมัติ (`discuz_theme_n7` / `dzth_carbon_next`), หลายภาษา (`th` / `en`) และวางสถาปัตยกรรมแบบ **Provider-Adapter** เพื่อใช้เป็นแม่แบบสำหรับสร้างปลั๊กอิน **Cloudflare Turnstile** ได้ทันที

> **แจ้งเตือนสถานะ Google reCAPTCHA (อัปเดต 2025–2027):**
> 1. **การย้ายสู่ Google Cloud Console:** Google ยุติระบบจัดการ reCAPTCHA Classic แบบไม่จำกัดโควตาแล้ว และย้ายคีย์ทั้งหมดเข้า [Google Cloud Console](https://console.cloud.google.com/security/recaptcha) โดยให้โควตาฟรี **10,000 การตรวจสอบ/เดือน** ต่อโปรเจกต์ (หากเกินโควตาต้องผูกบัญชี Billing ใน Google Cloud)
> 2. **ปลายทาง `siteverify` ยังใช้งานได้:** Google ยังคงรองรับวิดเจ็ต v2 Checkbox และ `siteverify` API ตามปกติสำหรับคีย์ที่ย้ายเข้า Google Cloud แล้ว
> 3. **ฟีเจอร์/โดเมนที่ถูกถอดออกใน v2.0.0:** ถอดโดเมน `recaptcha.google.cn` (ไม่เสถียรภายใต้กฎข้ามพรมแดนและการรวมระบบ Google Cloud) และถอดโค้ดตรวจจับ Internet Explorer `< IE10` ที่ยุติการรองรับไปแล้ว

---

## 📝 1. ภาพรวมสถาปัตยกรรมและจุดเด่น (Architecture Highlights)

* **มาตรฐาน Discuz! X5.0 (MitFrame & PHP 8.3 Strict):** แยก Business Logic ไว้ใน `lib/` ภายใต้ `namespace cdc_recaptcha;` (Autoload อัตโนมัติ), ใช้ไฟล์ Manifest รูปแบบ JSON (`discuz_plugin_cdc_recaptcha.json`, `"Version": "X5.0"`), ไม่สร้างตาราง DB เพิ่มเติม และใช้งาน Core APIs (`filesock::open()`, `DISCUZ_PLUGIN()`, `DISCUZ_DATA`, `table_common_setting::t()`)
* **Native PC + Mobile Touch & Multi-Widget Support:** ทำงานผ่าน `misc.php?mod=seccode&action=update` (`update.php` และ `update_mobile.php`) ของ Discuz! X5.0 โดยตรง ครอบคลุมทุกฉากยืนยันตัวตน (ล็อกอิน, สมัครสมาชิก, ตั้งกระทู้, ตอบกลับ, ตอบด่วน, บัตรเติมเงิน และ Custom `seccheck`) พร้อม Explicit `grecaptcha.render()` แยกตาม `idhash` ไม่ชนกันแม้เปิดหลายฟอร์มหรือ `showWindow` พร้อมกัน
* **Dual-Theme Auto Dark Mode & `replace_rules` Compatibility:** ไฟล์ `static/recaptcha.css` ใช้ BEM พรีฟิกซ์ `.dzth-cap*` พร้อม CSS Variable Chain `var(--dzth-*, var(--comiis-*, fallback))` และกฎคู่ `body.comiis_hei` / `body.dzth_hei` อีกทั้งโหมดธีม `auto` จะตรวจจับโหมดมืดของธีมและเบราว์เซอร์เพื่อเรนเดอร์กล่อง reCAPTCHA สีมืด/สว่างให้อัตโนมัติ
* **Zero `data/cache/*.js` Writes & Zero jQuery:** ยกเลิกการเขียนไฟล์ `.js` ลง `data/cache/` ของ v1.x เปลี่ยนเป็น Static Vanilla JS (`static/recaptcha.js`) ที่โหลดสคริปต์ Google `api.js` เพียงครั้งเดียวต่อหน้า และโหลด CSS เฉพาะเมื่อเปิดใช้ `cdc_recaptcha:recaptcha` เท่านั้น
* **Provider-Adapter Blueprint (พร้อมต่อยอด Cloudflare Turnstile):** แยกจุดเชื่อมต่อของ Google reCAPTCHA ไว้เฉพาะใน `lib/lib_provider.php` และออบเจกต์ `PROVIDER` ด้านบนของ `static/recaptcha.js` ทำให้สามารถนำโค้ดชุดนี้ไปปรับสร้างปลั๊กอิน Cloudflare Turnstile ได้อย่างรวดเร็ว
* **Full i18n (`th` / `en`) & Zero `LANG-05`:** แยกไฟล์ภาษาใน `i18n/th/` และ `i18n/en/` (`lang_plugin.php` + `lang_js.php`) ครบ 100% Parity พร้อมแยก `$installlang` อิสระ

---

## 📂 2. โครงสร้างโฟลเดอร์ (Directory Structure)

```text
cdc_recaptcha/
├── discuz_plugin_cdc_recaptcha.json      # ไฟล์ Manifest มาตรฐาน Discuz! X5.0 (Version 2.0.5)
├── index.htm                             # ไฟล์ว่าง 1 byte ป้องกัน Directory Listing (ครบทุกโฟลเดอร์ย่อย)
├── install.php                           # สคริปต์ติดตั้ง X5.0 (ตรวจ PHP 8.0+ & อัปเดตแคช)
├── upgrade.php                           # สคริปต์อัปเกรดแบบ Versioned ($fromversion + version_compare)
├── disable.php                           # สคริปต์ปิดใช้งาน (คืนค่า seccodedata['type']=0 ป้องกันผู้ใช้ถูกล็อก)
├── uninstall.php                         # สคริปต์ถอนการติดตั้ง (คืนค่า seccodedata['type']=0 & ล้างแคชเก่า)
├── hook.class.php                        # Thin Hook Class (PC type:11 & Mobile type:28)
├── admin.inc.php                         # Thin Entry Point หน้าตรวจสอบสถานะและทดสอบการเชื่อมต่อ AdminCP
├── AGENTS.md                             # กฎและบริบทหลักของโปรเจกต์สำหรับ AI Agent (ครบทั้ง 6 หมวด)
├── CHANGELOG.md                          # ประวัติการเปลี่ยนแปลงฉบับเต็มแยกตามเวอร์ชัน (Gitmoji)
├── README.md                             # คู่มือการติดตั้ง, ตั้งค่า, ใช้งาน และทดสอบระบบ
├── lib/                                  # คลาสธุรกิจ (namespace cdc_recaptcha; X5.0 Autoload)
│   ├── index.htm
│   ├── lib_config.php                    # โหลด/ตรวจสอบ/Normalize ค่าตั้งค่าปลั๊กอิน (Lazy-load cache)
│   ├── lib_provider.php                  # Google reCAPTCHA v2 Provider Adapter (จุดสลับเมื่อทำ Turnstile)
│   ├── lib_seccode.php                   # ตรรกะหลักสร้าง Mount HTML และตรวจสอบ Token (+ $verifyonly Guard)
│   ├── lib_hook.php                      # ตรรกะโหลดสไตล์ผ่านเทมเพลตเฉพาะเมื่อเปิดใช้ปลั๊กอินนี้
│   └── lib_admin.php                     # ตรรกะหน้า Status Dashboard และทดสอบ siteverify API ใน AdminCP
├── seccode/
│   ├── index.htm
│   └── seccode_recaptcha.php             # Thin SecCode Bridge Class สำหรับแกน Discuz! X5.0
├── static/
│   ├── index.htm
│   ├── recaptcha.css                     # BEM CSS (.dzth-cap*) รองรับ default + comiis/dzth Light/Dark Mode
│   └── recaptcha.js                      # Pure Vanilla JS (Zero jQuery, Explicit Render, Auto-Dark, Multi-Widget)
├── template/
│   ├── index.htm
│   ├── hook_style.htm                    # โหลด static/recaptcha.css?{VERHASH} บน PC
│   ├── seccode_mount.htm                 # Mount DOM + โหลด static/recaptcha.js?{VERHASH} บน PC/AdminCP
│   └── touch/
│       ├── index.htm
│       ├── hook_style.htm                # โหลด static/recaptcha.css?{VERHASH} บน Mobile Touch (IN_MOBILE)
│       └── seccode_mount.htm             # Mount DOM + โหลด static/recaptcha.js?{VERHASH} บน Mobile Touch
└── i18n/                                 # ระบบหลายภาษา Discuz! X5.0 (TH/EN 100% Parity)
    ├── index.htm
    ├── th/
    │   ├── index.htm
    │   ├── lang_plugin.php               # ภาษาไทยเริ่มต้น ($scriptlang, $templatelang, $installlang)
    │   └── lang_js.php                   # ภาษาฝั่ง JavaScript ($L)
    └── en/
        ├── index.htm
        ├── lang_plugin.php               # ภาษาอังกฤษ ($scriptlang, $templatelang, $installlang)
        └── lang_js.php                   # ภาษาฝั่ง JavaScript ($L)
```

---

## 🛠️ 3. การติดตั้งและตั้งค่าระบบ (Installation & Setup)

### 3.1 ความต้องการของระบบ (System Requirements)

* **Platform:** Discuz! X5.0 ขึ้นไป (สถาปัตยกรรม MitFrame)
* **PHP:** `8.0` ถึง `8.3` (รองรับ PHP 8.3 โดยไม่มี Warning/Deprecated) พร้อม Extension `curl` หรือ `openssl` สำหรับ HTTPS ขาออก
* **Database:** ไม่สร้างตารางฐานข้อมูลเพิ่มเติม
* **Template:** รองรับ `template/default`, `template/default/touch`, `template/discuz_theme_n7` และ `template/dzth_carbon_next`

### 3.2 ขั้นตอนการติดตั้ง, อัปเกรด และเปิดใช้งาน

1. นำโฟลเดอร์ `cdc_recaptcha` ไปวางไว้ที่ `source/plugin/cdc_recaptcha/` *(หากอัปเกรดจาก v1.x ให้ลบไฟล์เดิมที่ไม่ใช้แล้วทั้งหมด โดยเฉพาะ `discuz_plugin_cdc_recaptcha.xml`, `cache.class.php`, `lib.class.php`, `mobile.class.php`, โฟลเดอร์ `cache/` และไฟล์ `index.html` เดิม)*
2. เข้าสู่ระบบหลังบ้าน (**AdminCP**) → **ปลั๊กอิน (Plugins) → จัดการปลั๊กอิน**
3. **กรณีติดตั้งใหม่:** ค้นหา **"รหัสยืนยัน Google reCAPTCHA"** คลิก **ติดตั้ง (Install)** และ **เปิดใช้งาน (Enable)**
4. **กรณีอัปเกรดจาก v1.x:** คลิก **อัปเกรด (Upgrade)** ใน AdminCP (ระบบจะเก็บ Site Key / Secret Key เดิมไว้ให้ และล้างไฟล์แคชเก่าใน `data/cache/` อัตโนมัติ)
5. ขอรับคีย์ประเภท **v2 Checkbox** ที่ [Google Cloud Console — reCAPTCHA](https://console.cloud.google.com/security/recaptcha) แล้วนำ **Site Key** และ **Secret Key** มากรอกในหน้าตั้งค่าปลั๊กอิน
6. ไปที่แท็บ **ตรวจสอบสถานะ (Status & Test)** ของปลั๊กอินเพื่อกด **ทดสอบการเชื่อมต่อตอนนี้** ยืนยันว่าเซิร์ฟเวอร์ติดต่อ Google API และ Secret Key ถูกต้อง
7. ไปที่ **AdminCP → ความปลอดภัย → ตั้งค่าการตรวจสอบ** เลือก **สถานการณ์ที่ใช้งาน** และติ๊กเปิด **รหัสยืนยัน** ใน **รายการคอมโพเนนต์** จากนั้นกด **แก้ไข** เพื่อเลือก **ประเภทของรหัสยืนยัน** เป็น **Google reCAPTCHA v2** แล้วกด **ส่งข้อมูล** (เพื่อให้ระบบบันทึก `seccodestatus = 1` ครบถ้วน)

### 3.3 การตั้งค่าปลั๊กอินใน AdminCP (20 ตัวแปร)

ไปที่ **AdminCP → ปลั๊กอิน → รหัสยืนยัน Google reCAPTCHA → ตั้งค่า (Settings)**:

| ตัวแปร (`variable`) | ชนิด | ค่าเริ่มต้น | คำอธิบาย |
|---|---|---|---|
| `domain` | `select` | `2` | โดเมน API (`2 = www.recaptcha.net` แนะนำโดย Google, `1 = www.google.com`) |
| `pubkey` | `text` | `''` | Site Key (กุญแจสาธารณะสำหรับแสดงวิดเจ็ต) |
| `privkey` | `text` | `''` | Secret Key (กุญแจส่วนตัวสำหรับตรวจสอบฝั่งเซิร์ฟเวอร์) |
| `verify_hostname` | `radio` | `1` | ตรวจสอบความตรงกันของ `hostname` จากผลตอบกลับ Google API ป้องกัน Token Replay |
| `timeout` | `number` | `5` | เวลารอสูงสุดในการเชื่อมต่อ `siteverify` (3–15 วินาที) |
| `cname` | `text` | `''` | ชื่อป้ายกำกับหน้ารหัสยืนยัน (เว้นว่างเพื่อใช้ค่าเริ่มต้นตามภาษา) |
| `theme` | `select` | `2` | ธีมสีวิดเจ็ต (`2 = อัตโนมัติ`, `0 = สีอ่อน`, `1 = สีเข้ม`) |
| `size` | `select` | `2` | ขนาดวิดเจ็ต (`2 = อัตโนมัติ`, `0 = มาตรฐาน`, `1 = แคบ`) |
| `hlang` | `text` | `''` | รหัสภาษาบังคับ เช่น `th`, `en`, `zh-CN` (เว้นว่างเพื่อให้ตรวจจากเบราว์เซอร์) |
| `loadicon` | `select` | `1` | ตัวหมุนโหลด (`0 = ไม่แสดง`, `1 = ขณะโหลด`, `2 = แสดงต่อเมื่อเกินเวลา`) |
| `helpicon` | `select` | `1` | ปุ่มช่วยเหลือ (`0 = ไม่แสดง`, `1 = แสดงตลอด`, `2 = แสดงเมื่อโหลดเกินเวลา`) |
| `helptype` | `select` | `3` | รูปแบบปุ่มช่วยเหลือ (`0 = ลิงก์`, `1 = ป๊อปอัปชี้เมาส์`, `2 = ป๊อปอัปคลิก`, `3 = ทั้งสองอย่าง`) |
| `helpcont` | `textarea` | `''` | ข้อความช่วยเหลือ (เว้นว่างเพื่อใช้ข้อความเริ่มต้นตามภาษา) |
| `helplink` | `text` | `misc.php?mod=faq` | URL หน้าช่วยเหลือ (อนุญาตเฉพาะ Relative Path หรือ `http(s)://`) |
| `refresh` | `radio` | `1` | แสดงปุ่มรีเฟรชวิดเจ็ตด้วยมือ (รองรับทั้ง PC และ Mobile) |
| `autoref` | `radio` | `1` | รีเซ็ตวิดเจ็ตอัตโนมัติหลังส่งฟอร์ม AJAX |
| `refdelay` | `number` | `2000` | หน่วงเวลาก่อนรีเซ็ตอัตโนมัติ (มิลลิวินาที) |
| `errormsg` | `textarea` | `''` | ข้อความแจ้งเตือนเมื่อโหลดไม่สำเร็จ (แสดงเป็น Plain Text เสมอ) |
| `delaytime` | `number` | `3000` | หน่วงเวลาก่อนแสดงข้อความแจ้งเตือนหากโหลดช้า (มิลลิวินาที) |
| `tabindex` | `number` | `0` | ลำดับการสลับโฟกัสด้วยปุ่ม Tab (`0` = ค่าเริ่มต้น) |

---

## 👥 4. สิทธิ์และการทำงานในระบบ (Core Modules)

### 4.1 ฝั่งผู้ใช้งานทั่วไป / สมาชิก (PC & Mobile Touch)
* แสดงวิดเจ็ต Google reCAPTCHA v2 อัตโนมัติในทุกหน้าที่มี `{subtemplate common/seccheck}` (ล็อกอิน, สมัครสมาชิก, กู้รหัสผ่าน, ตั้งกระทู้, ตอบกลับ, ตอบด่วน, บัตรเติมเงิน และ Custom `seccheck` ของปลั๊กอินอื่น) ทั้งบน PC และ Mobile Touch (`IN_MOBILE == 2`)
* รองรับการเปิดหลายฟอร์มพร้อมกันในหน้าเดียว (เช่น ฟอร์มตอบด่วน + Popup Login) และการรีเซ็ตวิดเจ็ตอัตโนมัติหลังส่งฟอร์ม AJAX
* ตรวจสอบ Token ฝั่งเซิร์ฟเวอร์แบบ Fail-Closed พร้อมตรวจรูปแบบเบื้องต้นในจังหวะ `$verifyonly` เพื่อไม่ให้ AJAX pre-check เผา Token แบบใช้ครั้งเดียวทิ้งก่อนส่งฟอร์มจริง

### 4.2 ฝั่งผู้ดูแลระบบ (AdminCP — `admin.inc.php`)
* แท็บ **ตรวจสอบสถานะ (Status & Test)** สำหรับผู้ดูแลระบบ (`adminid: 1`, Guard `IN_DISCUZ` + `IN_ADMINCP`) แสดงสถานะคีย์ (แบบ Mask ปิดบังบางส่วน), สถานะประเภทของรหัสยืนยันหลักพร้อมลิงก์ลัด, สถานการณ์ที่ใช้งาน (อ่านตรงจากฐานข้อมูลพร้อมเตือนหากพบ `seccodestatus = 0` หรือแคช `setting` ล้าสมัย), สรุปค่าการตั้งค่า และปุ่ม **ทดสอบการเชื่อมต่อ Google `siteverify` API** ที่วัดค่า Latency (ms) และยืนยันความถูกต้องของ Secret Key แบบ Real-Time

---

## 🎨 5. มาตรฐาน UI, โหมดมืด และ Security Architecture

* **BEM CSS + Dual-Theme Dark Mode (`static/recaptcha.css`):** ใช้พรีฟิกซ์ `.dzth-cap*` ประยุกต์ CSS Variables Fallback Chain `var(--dzth-*, var(--comiis-*, fallback))` รองรับการสลับโหมดมืด/สว่างแบบ Real-Time ทั้ง `discuz_theme_n7` (`body.comiis_hei`), `dzth_carbon_next` (`body.dzth_hei`) และ `template/default`
* **Defense-in-Depth Security (ผ่านเกณฑ์ `discuz-x5-plugin`):**
  * **Entry Guards & CSRF:** ตรวจ `IN_DISCUZ` ทุกไฟล์ PHP, ตรวจ `IN_ADMINCP` + `submitcheck('testsubmit')` ในหน้า AdminCP และใช้ค่าคงที่ `ADMINSCRIPT`
  * **XSS Prevention:** กรอง `helplink` ด้วย Protocol Whitelist (บล็อก `javascript:`, `data:`, `vbscript:`), ส่ง Config เข้า JS ผ่าน `json_encode(..., JSON_HEX_*)` + `dhtmlspecialchars(..., ENT_QUOTES)`, แสดงข้อความผู้ใช้ใน DOM ด้วย `.textContent` เสมอ
  * **Token Security:** ใช้ `filesock::open()` ส่งคำขอ HTTPS POST พร้อมกำหนด Timeout, รองรับ `$verifyonly` ไม่เผา Token และตรวจสอบ `hostname` ป้องกัน Token Replay ข้ามโดเมน
  * **Safe Disable/Uninstall & Directory Guards:** คืนค่า `seccodedata['type']` กลับเป็น `0` อัตโนมัติทั้งเมื่อปิดใช้งาน (`disable.php`) และถอนการติดตั้ง (`uninstall.php`) เพื่อป้องกันการล็อกผู้ใช้ และวาง `index.htm` (1 byte) ป้องกัน Directory Listing ครบทุกโฟลเดอร์ย่อย

---

## 🔌 6. คู่มือสำหรับนักพัฒนา การทดสอบ และแม่แบบ Cloudflare Turnstile

### 6.1 การตรวจสอบอัตโนมัติ (Automated Checks)

```powershell
# ตรวจสอบ PHP 8+ Syntax ทุกไฟล์
Get-ChildItem -Path "source/plugin/cdc_recaptcha" -Filter "*.php" -Recurse | ForEach-Object { php -l $_.FullName }

# ตรวจสอบความถูกต้องของ JSON Manifest
php -r "var_dump(json_decode(file_get_contents('source/plugin/cdc_recaptcha/discuz_plugin_cdc_recaptcha.json'), true) !== null);"

# ตรวจสอบ JavaScript Syntax
node --check "source/plugin/cdc_recaptcha/static/recaptcha.js"
```

### 6.2 แนวทางการต่อยอดเป็นปลั๊กอิน Cloudflare Turnstile

โครงสร้างของ `cdc_recaptcha` v2.0.0 ออกแบบเป็น **Provider-Adapter** จึงสามารถนำไปเป็นแม่แบบสร้างปลั๊กอิน Cloudflare Turnstile ได้โดยแก้ไขเพียง 3 ส่วนหลัก:
1. **`lib/lib_provider.php`:** เปลี่ยน API JS เป็น `https://challenges.cloudflare.com/turnstile/v0/api.js?onload=...&render=explicit`, เปลี่ยน Verify URL เป็น `https://challenges.cloudflare.com/turnstile/v0/siteverify` และเปลี่ยนชื่อฟิลด์ Token เป็น `cf-turnstile-response`
2. **ออบเจกต์ `PROVIDER` ใน `static/recaptcha.js`:** เปลี่ยนจาก `window.grecaptcha.render/reset` เป็น `window.turnstile.render/reset` (Core Engine, Multi-Widget, Auto-Dark, Auto-Refresh และ CSS `.dzth-cap*` ใช้ต่อได้ 100%)
3. **Manifest, `seccode/seccode_*.php` และ `i18n/`:** เปลี่ยน Identifier/Namespace และข้อความภาษาเป็น Cloudflare Turnstile

### 6.3 รายการทดสอบหลักบนสภาพแวดล้อมจริง

1. **ติดตั้ง/อัปเกรด & i18n:** ทดสอบติดตั้งใหม่หรืออัปเกรดจาก v1.1.3 และสลับภาษา `TH` / `EN` ใน AdminCP และหน้าเว็บ
2. **AdminCP Connectivity Test:** กดปุ่มทดสอบการเชื่อมต่อในแท็บ `ตรวจสอบสถานะ` เพื่อตรวจ Latency และความถูกต้องของ Secret Key
3. **PC, Multi-Widget & AJAX Modal:** ทดสอบหน้า Login, Register, Post, Fastpost พร้อมเปิด Popup Login (`showWindow`) ในหน้าเดียวกัน
4. **Dark Mode & Mobile Touch:** ทดสอบโหมด `theme = auto` และ `size = auto` บน `discuz_theme_n7`, `dzth_carbon_next` และ Mobile Touch (`IN_MOBILE == 2`)
5. **Security & Uninstall:** ทดสอบส่งฟอร์มโดยไม่ยืนยัน, ทดสอบใส่ `helplink = javascript:alert(1)` และทดสอบถอนการติดตั้งเพื่อตรวจว่า `seccodedata['type']` กลับเป็น `0` อัตโนมัติ

---

## 🔄 7. สรุปประวัติการอัปเดตและแผนพัฒนา (Changelog Summary & Roadmap)

> ดูรายละเอียดการเปลี่ยนแปลงทั้งหมดแบบเต็มได้ที่ **[CHANGELOG.md](CHANGELOG.md)**

* **v2.0.5 (2027-01-01):** ย้ายการโหลด `static/recaptcha.js?{VERHASH}` ออกจาก `lib/lib_seccode.php` ไปยัง `template/seccode_mount.htm` และ `template/touch/seccode_mount.htm` เพื่อให้ `discuz-plugin-builder` แปลงลิงก์เป็น `.min.js` อัตโนมัติครบทั้ง PC, Mobile Touch และ AdminCP
* **v2.0.4 (2027-01-01):** แก้ไขบั๊ก `forum_post.js` ในหน้าตั้งกระทู้ใหม่และตอบกระทู้เต็มหน้าแจ้งรหัสยืนยันไม่ถูกต้องด้วยการซิงก์ `check_right` บน `checkseccodeverify_{idhash}` พร้อมจัดป้าย "รหัสยืนยัน" ให้ชิดด้านบนตรงแนวกล่อง reCAPTCHA
* **v2.0.3 (2027-01-01):** เพิ่ม `disable.php` ป้องกันล็อกผู้ใช้เมื่อปิดใช้งานปลั๊กอิน, อ่านสถานะตรงจากฐานข้อมูลพร้อมตรวจจับกับดัก `seccodestatus = 0`/แคชล้าสมัย, ปรับข้อความหน้า AdminCP ให้ตรง Discuz! X5.0 ภาษาไทย และปรับ `bindAutoRefresh()` ไม่ให้ล้างกล่องเปล่า
* **v2.0.2 (2027-01-01):** ลบแถบ Scrollbar แนวตั้งข้างกล่อง reCAPTCHA ในทุกเทมเพลต (`default`, `discuz_theme_n7`, `dzth_carbon_next`) และปรับโหมด `theme = auto` ให้ตรวจความสว่างพื้นหลังหน้าเว็บจริงก่อน Fallback ไปยังโหมดมืดของ OS
* **v2.0.1 (2027-01-01):** แก้ไขบั๊กกล่อง reCAPTCHA ถูกตัดซ่อนโดย `.comiis_login_sec`/`.dzth_login_sec` และแก้แถว "รหัสยืนยัน:" ชิดซ้ายไม่ตรงแนว `.rfm` บนหน้า Login/Register พร้อมป้องกัน Event Bubbling ใน Fastpost
* **v2.0.0 (2027-01-01):** Refactor เต็มรูปแบบสู่มาตรฐาน Discuz! X5.0 (MitFrame / PHP 8.0–8.3), Manifest JSON, Namespace `lib/*`, Native Mobile Touch, Auto-Dark Mode, Hostname Verification, AdminCP Status & Connectivity Test, Provider-Adapter Blueprint และ i18n TH/EN ครบ 100%
* **v1.1.3 (2020-01-11):** รุ่นต้นน้ำจาก `popcorner` สำหรับ Discuz! X3.4/X3.5

### 🚀 แผนพัฒนาในอนาคต (Roadmap)
* ⏳ **v2.1.0 — reCAPTCHA Enterprise & Invisible v2:** เพิ่มโหมดเชื่อมต่อ Google Cloud `CreateAssessment` API และ v2 Invisible
* ⏳ **v2.2.0 — Operation Log Integration:** เพิ่มตัวเลือกบันทึก Log เหตุการณ์ยืนยันล้มเหลว/Timeout ผ่าน `logger()` ของ Discuz! X5.0
* ⏳ **Cloudflare Turnstile Plugin:** นำแม่แบบสถาปัตยกรรมนี้ไปพัฒนาปลั๊กอิน Cloudflare Turnstile สำหรับ Discuz! X5.0
* ⏳ **Production Release:** ทดสอบครบทุกสภาพแวดล้อมและแพ็กไฟล์เผยแพร่ใช้งานจริง

---

## 📄 8. ลิขสิทธิ์และการพัฒนา (Copyright & Credits)

* **ผู้พัฒนาต้นฉบับ (Original Author):** **`popcorner`** — [https://github.com/popcorner/discuz_recaptcha](https://github.com/popcorner/discuz_recaptcha)
* **ผู้ดูแลและพัฒนาต่อสำหรับ Discuz! X5.0 (Maintainer):** **`jaideejung007`** — ทีมงาน **Discuz! TH** ([https://www.discuzth.com](https://www.discuzth.com)) | Fork Repository: [https://github.com/jaideejung007/discuz_recaptcha](https://github.com/jaideejung007/discuz_recaptcha)
* **สัญญาอนุญาต (License):** [Apache License, Version 2.0](https://www.apache.org/licenses/LICENSE-2.0) *(คงข้อความลิขสิทธิ์และ attribution NOTICE ของผู้พัฒนาเดิมไว้อย่างครบถ้วน)*
* Copyright 2019 `popcorner`; Copyright 2027 **Discuz! TH**
