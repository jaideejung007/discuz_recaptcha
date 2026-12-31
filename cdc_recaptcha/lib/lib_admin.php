<?php
/**
 * [Discuz! X5.0] Google reCAPTCHA Plugin (cdc_recaptcha) — ตรรกะหน้าตรวจสอบสถานะและทดสอบ API ใน AdminCP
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

namespace cdc_recaptcha;

use table_common_setting;

if(!defined('IN_DISCUZ') || !defined('IN_ADMINCP')) {
	exit('Access Denied');
}

class lib_admin {

	/**
	 * แสดงหน้าตรวจสอบสถานะปลั๊กอินและดำเนินการทดสอบการเชื่อมต่อ Google API
	 *
	 * @return void
	 */
	public static function run(): void {
		global $_G, $pluginid, $do;

		$plang = lang('plugin/'.lib_config::PLUGIN_ID);
		if(!is_array($plang)) {
			$plang = [];
		}

		$config = lib_config::getAll();
		$isConfigured = lib_config::isConfigured($config);
		$pid = intval($pluginid ?: $do);
		$baseAction = 'plugins&operation=config&do='.$pid.'&identifier='.lib_config::PLUGIN_ID.'&pmod=admin';

		// อ่านค่าตั้งค่าจริงจากฐานข้อมูล (ป้องกันแคชล้าสมัยในแท็บ AdminCP) และเทียบกับแคชระบบ
		$dbSettings = table_common_setting::t()->fetch_all_setting(['seccodedata', 'secqaa', 'seccodestatus']);
		$dbSeccodedata = isset($dbSettings['seccodedata']) ? dunserialize($dbSettings['seccodedata']) : null;
		if(!is_array($dbSeccodedata)) {
			$dbSeccodedata = is_array($_G['setting']['seccodedata'] ?? null) ? $_G['setting']['seccodedata'] : [];
		}
		$dbSecqaa = isset($dbSettings['secqaa']) ? dunserialize($dbSettings['secqaa']) : null;
		if(!is_array($dbSecqaa)) {
			$dbSecqaa = is_array($_G['setting']['secqaa'] ?? null) ? $_G['setting']['secqaa'] : [];
		}
		$dbSeccodeStatus = isset($dbSettings['seccodestatus'])
			? intval($dbSettings['seccodestatus'])
			: intval($_G['setting']['seccodestatus'] ?? 0);

		$currentType = (string)($dbSeccodedata['type'] ?? '0');
		$isActive = ($currentType === lib_config::SECCODE_TYPE);
		$cacheType = (string)($_G['setting']['seccodedata']['type'] ?? '0');
		$cacheAllowCode = !empty($_G['setting']['secqaa']['allowcode']);
		$cacheSeccodeStatus = intval($_G['setting']['seccodestatus'] ?? 0);
		$allowCode = !empty($dbSecqaa['allowcode']);
		$statuses = is_array($dbSecqaa['statuses'] ?? null) ? $dbSecqaa['statuses'] : [];
		$isCacheOutdated = ($cacheType !== $currentType)
			|| ($cacheAllowCode !== $allowCode)
			|| ($cacheSeccodeStatus !== $dbSeccodeStatus);

		$testNotice = '';
		if(submitcheck('testsubmit')) {
			if(!$isConfigured) {
				$testNotice = self::renderAlert('err', $plang['admin_test_nokey'] ?? 'Site Key / Secret Key not configured.');
			} else {
				$res = lib_provider::testConnectivity($config);
				$codesStr = !empty($res['codes']) ? implode(', ', $res['codes']) : 'none';
				if($res['status'] === 'ok') {
					$msg = str_replace(
						['{latency}', '{endpoint}', '{codes}'],
						[(string)$res['latency'], dhtmlspecialchars($res['endpoint'], ENT_QUOTES), dhtmlspecialchars($codesStr, ENT_QUOTES)],
						$plang['admin_test_ok'] ?? 'OK ({latency} ms)'
					);
					$testNotice = self::renderAlert('ok', $msg);
				} elseif($res['status'] === 'invalid_secret') {
					$msg = str_replace(
						['{latency}', '{codes}'],
						[(string)$res['latency'], dhtmlspecialchars($codesStr, ENT_QUOTES)],
						$plang['admin_test_invalid_secret'] ?? 'Invalid Secret Key ({latency} ms)'
					);
					$testNotice = self::renderAlert('warn', $msg);
				} else {
					$msg = str_replace(
						['{latency}', '{endpoint}', '{error}'],
						[(string)$res['latency'], dhtmlspecialchars($res['endpoint'], ENT_QUOTES), dhtmlspecialchars((string)$res['error'], ENT_QUOTES)],
						$plang['admin_test_network_fail'] ?? 'Network error ({latency} ms): {error}'
					);
					$testNotice = self::renderAlert('err', $msg);
				}
			}
		}

		showtips($plang['admin_tips'] ?? '');

		// ตารางที่ 1: สรุปสถานะการตั้งค่าและการทำงาน
		showtableheader($plang['admin_title_status'] ?? 'Status');
		showsubtitle([
			$plang['admin_item'] ?? 'Item',
			$plang['admin_value'] ?? 'Status',
			$plang['admin_action'] ?? 'Action',
		]);

		// แถวที่ 1: สถานะคีย์
		if($isConfigured) {
			$keyText = str_replace(
				['{sitekey}', '{secretkey}'],
				[dhtmlspecialchars(lib_config::maskKey($config['pubkey']), ENT_QUOTES), dhtmlspecialchars(lib_config::maskKey($config['privkey']), ENT_QUOTES)],
				$plang['admin_keys_configured'] ?? 'Configured'
			);
			$keyStatus = self::renderBadge('ok', $plang['admin_status_ok'] ?? 'Ready').' '.$keyText;
		} else {
			$keyStatus = self::renderBadge('err', $plang['admin_status_err'] ?? 'Missing').' '.dhtmlspecialchars($plang['admin_keys_missing'] ?? 'Missing keys', ENT_QUOTES);
		}
		showtablerow('', ['class="td25"', '', 'class="td24"'], [
			dhtmlspecialchars($plang['admin_row_keys'] ?? 'API Keys', ENT_QUOTES),
			$keyStatus,
			'<a href="'.ADMINSCRIPT.'?action=plugins&operation=config&do='.$pid.'" class="act">'.dhtmlspecialchars($plang['admin_link_plugin_config'] ?? 'Settings', ENT_QUOTES).'</a>',
		]);

		// แถวที่ 2: สถานะประเภทของรหัสยืนยันหลัก
		if($isActive) {
			$seccodeStatus = self::renderBadge('ok', $plang['admin_status_ok'] ?? 'Ready').' '.dhtmlspecialchars($plang['admin_seccode_active'] ?? 'Active', ENT_QUOTES);
		} else {
			$inactiveText = str_replace('{type}', dhtmlspecialchars($currentType, ENT_QUOTES), $plang['admin_seccode_inactive'] ?? 'Inactive ({type})');
			$seccodeStatus = self::renderBadge('warn', $plang['admin_status_warn'] ?? 'Action needed').' '.$inactiveText;
		}
		if($isCacheOutdated) {
			$seccodeStatus .= '<div style="margin-top:4px;color:#9a6700;font-size:12px;">'
				.dhtmlspecialchars($plang['admin_cache_outdated'] ?? 'Setting cache is outdated.', ENT_QUOTES)
				.' <a href="'.ADMINSCRIPT.'?action=tools&operation=updatecache" class="act">'.dhtmlspecialchars(function_exists('cplang') ? (string)cplang('menu_tools_updatecaches') : 'Update Cache', ENT_QUOTES).'</a>'
				.'</div>';
		}
		showtablerow('', ['class="td25"', '', 'class="td24"'], [
			dhtmlspecialchars($plang['admin_row_seccode'] ?? 'Seccode Type', ENT_QUOTES),
			$seccodeStatus,
			'<a href="'.ADMINSCRIPT.'?action=setting&operation=seccheck_code" class="act">'.dhtmlspecialchars($plang['admin_link_seccode_type'] ?? 'Seccode Settings', ENT_QUOTES).'</a>',
		]);

		// แถวที่ 3: สถานการณ์ที่ใช้งานและสถานะ seccodestatus
		if($allowCode && !empty($statuses)) {
			$sceneNames = [];
			foreach($statuses as $scene) {
				$sceneStr = (string)$scene;
				$sceneKey = 'setting_sec_seccode_status_'.$sceneStr;
				$translated = function_exists('cplang') ? (string)cplang($sceneKey) : $sceneKey;
				if($translated !== '' && $translated !== $sceneKey) {
					$sceneNames[] = dhtmlspecialchars($translated, ENT_QUOTES).' ('.dhtmlspecialchars($sceneStr, ENT_QUOTES).')';
				} else {
					$sceneNames[] = dhtmlspecialchars($sceneStr, ENT_QUOTES);
				}
			}
			$sceneList = implode(', ', $sceneNames);
			if(!$dbSeccodeStatus) {
				$sceneStatus = self::renderBadge('err', $plang['admin_status_err'] ?? 'Error').' '.$sceneList
					.'<div style="margin-top:4px;color:#b42318;font-size:12px;">'.dhtmlspecialchars($plang['admin_scenes_status_off'] ?? 'seccodestatus is 0', ENT_QUOTES).'</div>';
			} else {
				$sceneStatus = self::renderBadge('ok', $plang['admin_status_ok'] ?? 'Ready').' '.$sceneList;
			}
		} elseif(!$allowCode) {
			$sceneStatus = self::renderBadge('warn', $plang['admin_status_warn'] ?? 'Disabled').' '.dhtmlspecialchars($plang['admin_scenes_code_disabled'] ?? 'Seccode disabled', ENT_QUOTES);
		} else {
			$sceneStatus = self::renderBadge('warn', $plang['admin_status_warn'] ?? 'None').' '.dhtmlspecialchars($plang['admin_scenes_none'] ?? 'No scenes', ENT_QUOTES);
		}
		showtablerow('', ['class="td25"', '', 'class="td24"'], [
			dhtmlspecialchars($plang['admin_row_scenes'] ?? 'Scenes', ENT_QUOTES),
			$sceneStatus,
			'<a href="'.ADMINSCRIPT.'?action=setting&operation=seccheck" class="act">'.dhtmlspecialchars($plang['admin_link_seccheck_scenes'] ?? 'Seccheck Scenes', ENT_QUOTES).'</a>',
		]);

		// แถวที่ 4: สรุปค่าการเชื่อมต่อและแสดงผล
		$themeMap = [
			0 => $plang['admin_theme_light'] ?? 'Light',
			1 => $plang['admin_theme_dark'] ?? 'Dark',
			2 => $plang['admin_theme_auto'] ?? 'Auto',
		];
		$sizeMap = [
			0 => $plang['admin_size_normal'] ?? 'Normal',
			1 => $plang['admin_size_compact'] ?? 'Compact',
			2 => $plang['admin_size_auto'] ?? 'Auto',
		];
		$summaryText = str_replace(
			['{domain}', '{verify_host}', '{timeout}', '{theme}', '{size}'],
			[
				lib_provider::getDomain($config['domain']),
				$config['verify_hostname'] ? ($plang['admin_on'] ?? 'On') : ($plang['admin_off'] ?? 'Off'),
				(string)$config['timeout'],
				$themeMap[$config['theme']] ?? 'Auto',
				$sizeMap[$config['size']] ?? 'Auto',
			],
			$plang['admin_config_summary'] ?? ''
		);
		showtablerow('', ['class="td25"', '', 'class="td24"'], [
			dhtmlspecialchars($plang['admin_row_config'] ?? 'Configuration', ENT_QUOTES),
			dhtmlspecialchars($summaryText, ENT_QUOTES),
			'<a href="https://console.cloud.google.com/security/recaptcha" target="_blank" rel="noopener noreferrer" class="act">'.dhtmlspecialchars($plang['admin_link_gcp_console'] ?? 'Google Cloud Console', ENT_QUOTES).'</a>',
		]);
		showtablefooter();

		// ตารางที่ 2: ทดสอบการเชื่อมต่อ Google siteverify API
		$endpoint = lib_provider::getVerifyEndpoint($config);
		$testDesc = str_replace('{endpoint}', dhtmlspecialchars($endpoint, ENT_QUOTES), $plang['admin_test_desc'] ?? 'Test {endpoint}');
		showformheader($baseAction);
		showtableheader($plang['admin_title_test'] ?? 'Connectivity Test');
		if($testNotice !== '') {
			showtablerow('', ['colspan="2"'], [$testNotice]);
		}
		showtablerow('', ['colspan="2"'], [$testDesc]);
		showsubmit('testsubmit', $plang['admin_test_btn'] ?? 'Run Test');
		showtablefooter();
		showformfooter();

		// ตารางที่ 3: ข้อมูลเวอร์ชันและเครดิตผู้พัฒนา
		showtableheader($plang['admin_title_credits'] ?? 'Credits');
		showtablerow('', ['class="td25"', ''], [
			dhtmlspecialchars($plang['admin_row_version'] ?? 'Version', ENT_QUOTES),
			'v'.lib_config::PLUGIN_VERSION.' (Discuz! X5.0 / PHP '.PHP_VERSION.')',
		]);
		showtablerow('', ['class="td25"', ''], [
			dhtmlspecialchars($plang['admin_row_author'] ?? 'Original Author', ENT_QUOTES),
			'popcorner — <a href="https://github.com/popcorner/discuz_recaptcha" target="_blank" rel="noopener noreferrer">https://github.com/popcorner/discuz_recaptcha</a>',
		]);
		showtablerow('', ['class="td25"', ''], [
			dhtmlspecialchars($plang['admin_row_maintainer'] ?? 'Maintainer', ENT_QUOTES),
			'Discuz! TH (jaideejung007) — <a href="https://github.com/jaideejung007/discuz_recaptcha" target="_blank" rel="noopener noreferrer">GitHub Fork</a> | <a href="https://www.discuzth.com" target="_blank" rel="noopener noreferrer">https://www.discuzth.com</a>',
		]);
		showtablerow('', ['class="td25"', ''], [
			dhtmlspecialchars($plang['admin_row_license'] ?? 'License', ENT_QUOTES),
			'<a href="https://www.apache.org/licenses/LICENSE-2.0" target="_blank" rel="noopener noreferrer">Apache License 2.0</a> (Copyright 2019 popcorner; 2027 Discuz! TH)',
		]);
		showtablefooter();
	}

	/**
	 * สร้างป้ายสถานะขนาดเล็กสำหรับแสดงผลในตาราง AdminCP
	 *
	 * @param string $type ชนิดสถานะ (ok, warn, err)
	 * @param string $label ข้อความบนป้าย
	 * @return string
	 */
	private static function renderBadge(string $type, string $label): string {
		$colors = [
			'ok' => 'background:#e8f8f0;color:#0f7b44;border:1px solid #a7e3c3;',
			'warn' => 'background:#fff8e6;color:#9a6700;border:1px solid #f5d68b;',
			'err' => 'background:#fdecec;color:#b42318;border:1px solid #f5b5b0;',
		];
		$style = $colors[$type] ?? $colors['warn'];
		return '<span style="display:inline-block;padding:1px 8px;border-radius:3px;font-size:12px;font-weight:600;'.$style.'">'.dhtmlspecialchars($label, ENT_QUOTES).'</span>';
	}

	/**
	 * สร้างกล่องแจ้งเตือนผลการทดสอบการเชื่อมต่อ
	 *
	 * @param string $type ชนิดสถานะ (ok, warn, err)
	 * @param string $message ข้อความแจ้งเตือน (ผ่านการ Escape แล้ว)
	 * @return string
	 */
	private static function renderAlert(string $type, string $message): string {
		$colors = [
			'ok' => 'background:#e8f8f0;color:#0f5132;border-left:4px solid #198754;',
			'warn' => 'background:#fff8e6;color:#664d03;border-left:4px solid #ffc107;',
			'err' => 'background:#fdecec;color:#842029;border-left:4px solid #dc3545;',
		];
		$style = $colors[$type] ?? $colors['warn'];
		return '<div style="padding:10px 14px;border-radius:4px;'.$style.'">'.$message.'</div>';
	}
}
