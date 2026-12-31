<?php
/**
 * [Discuz! X5.0] Google reCAPTCHA Plugin (cdc_recaptcha) — Google reCAPTCHA v2 Provider Adapter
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

use filesock;

if(!defined('IN_DISCUZ')) {
	exit('Access Denied');
}

/**
 * คลาส Provider Adapter สำหรับ Google reCAPTCHA v2
 * ออกแบบแยกส่วนออกจากแกน SecCode เพื่อรองรับการสลับเปลี่ยนเป็น Cloudflare Turnstile ในอนาคต
 */
class lib_provider {

	public const PROVIDER_ID = 'recaptcha';
	public const RESPONSE_FIELD = 'g-recaptcha-response';
	public const GLOBAL_CALLBACK = 'dzthRecaptchaOnload';

	/** @var array<int, string> รายการโดเมนทางการที่อนุญาต */
	public const DOMAINS = [
		1 => 'www.google.com',
		2 => 'www.recaptcha.net',
	];

	/**
	 * คืนชื่อโดเมน API จากรายการ Whitelist
	 *
	 * @param int $domainId รหัสโดเมน (1 หรือ 2)
	 * @return string
	 */
	public static function getDomain(int $domainId): string {
		return self::DOMAINS[$domainId] ?? self::DOMAINS[2];
	}

	/**
	 * สร้าง URL สำหรับโหลดสคริปต์ฝั่งไคลเอนต์ในโหมด Explicit Render
	 *
	 * @param array<string, mixed> $config ค่าตั้งค่าปลั๊กอิน
	 * @return string
	 */
	public static function getApiScriptUrl(array $config): string {
		$domain = self::getDomain(intval($config['domain'] ?? 2));
		$query = [
			'onload' => self::GLOBAL_CALLBACK,
			'render' => 'explicit',
		];
		if(!empty($config['hlang'])) {
			$query['hl'] = (string)$config['hlang'];
		}
		return 'https://'.$domain.'/recaptcha/api.js?'.http_build_query($query);
	}

	/**
	 * คืน URL ปลายทางสำหรับตรวจสอบ Token ฝั่งเซิร์ฟเวอร์ (siteverify)
	 *
	 * @param array<string, mixed> $config ค่าตั้งค่าปลั๊กอิน
	 * @return string
	 */
	public static function getVerifyEndpoint(array $config): string {
		$domain = self::getDomain(intval($config['domain'] ?? 2));
		return 'https://'.$domain.'/recaptcha/api/siteverify';
	}

	/**
	 * ดึง Token ที่ส่งมาจากฟอร์มฝั่งผู้ใช้
	 *
	 * @param string $fallbackValue ค่าจากฟิลด์ seccodeverify กรณีส่งผ่าน AJAX
	 * @return string
	 */
	public static function extractToken(string $fallbackValue = ''): string {
		$token = '';
		if(isset($_POST[self::RESPONSE_FIELD]) && is_string($_POST[self::RESPONSE_FIELD])) {
			$token = trim($_POST[self::RESPONSE_FIELD]);
		} elseif(isset($_GET[self::RESPONSE_FIELD]) && is_string($_GET[self::RESPONSE_FIELD])) {
			$token = trim($_GET[self::RESPONSE_FIELD]);
		}
		if($token === '' && $fallbackValue !== '') {
			$candidate = trim($fallbackValue);
			if(self::isTokenFormatValid($candidate)) {
				$token = $candidate;
			}
		}
		return $token;
	}

	/**
	 * ตรวจสอบรูปแบบ Token เบื้องต้น (ใช้ในโหมด $verifyonly เพื่อไม่เผา Token แบบใช้ครั้งเดียว)
	 *
	 * @param string $token สตริง Token
	 * @return bool
	 */
	public static function isTokenFormatValid(string $token): bool {
		$len = strlen($token);
		if($len < 20 || $len > 4096) {
			return false;
		}
		return (bool)preg_match('/^[A-Za-z0-9._-]+$/', $token);
	}

	/**
	 * ตรวจสอบความถูกต้องของ Token กับ Google siteverify API ผ่าน filesock::open()
	 *
	 * @param string $token Token จากฝั่งผู้ใช้
	 * @param string $remoteIp IP ของผู้ใช้
	 * @param array<string, mixed> $config ค่าตั้งค่าปลั๊กอิน
	 * @param string $expectedHost โดเมนปัจจุบันของเว็บไซต์สำหรับตรวจ Hostname
	 * @return array<string, mixed>
	 */
	public static function verifyToken(string $token, string $remoteIp, array $config, string $expectedHost = ''): array {
		if(!self::isTokenFormatValid($token) || empty($config['privkey'])) {
			return [
				'ok' => false,
				'error_codes' => ['invalid-input-response'],
				'error' => '',
			];
		}

		$endpoint = self::getVerifyEndpoint($config);
		$timeout = intval($config['timeout'] ?? 5);
		$postdata = [
			'secret' => (string)$config['privkey'],
			'response' => $token,
		];
		if($remoteIp !== '') {
			$postdata['remoteip'] = $remoteIp;
		}

		$response = self::postRequest($endpoint, $postdata, $timeout);
		if($response['body'] === '' || !is_array($response['decoded'])) {
			return [
				'ok' => false,
				'error_codes' => ['network-error'],
				'error' => $response['error'],
			];
		}

		$decoded = $response['decoded'];
		$errorCodes = isset($decoded['error-codes']) && is_array($decoded['error-codes']) ? $decoded['error-codes'] : [];

		if(empty($decoded['success']) || $decoded['success'] !== true) {
			return [
				'ok' => false,
				'error_codes' => $errorCodes,
				'error' => '',
			];
		}

		// ตรวจสอบ Hostname ป้องกันการนำ Token จากโดเมนอื่นมาใช้ซ้ำ
		if(!empty($config['verify_hostname']) && $expectedHost !== '') {
			$returnedHost = self::normalizeHost((string)($decoded['hostname'] ?? ''));
			$currentHost = self::normalizeHost($expectedHost);
			if($returnedHost === '' || $currentHost === '' || $returnedHost !== $currentHost) {
				return [
					'ok' => false,
					'error_codes' => ['hostname-mismatch'],
					'error' => '',
				];
			}
		}

		return [
			'ok' => true,
			'error_codes' => [],
			'error' => '',
		];
	}

	/**
	 * ทดสอบการเชื่อมต่อ HTTPS จากเซิร์ฟเวอร์ไปยัง Google siteverify API สำหรับหน้า AdminCP
	 *
	 * @param array<string, mixed> $config ค่าตั้งค่าปลั๊กอิน
	 * @return array<string, mixed>
	 */
	public static function testConnectivity(array $config): array {
		$endpoint = self::getVerifyEndpoint($config);
		$timeout = intval($config['timeout'] ?? 5);
		$startedAt = microtime(true);

		$response = self::postRequest($endpoint, [
			'secret' => (string)($config['privkey'] ?? ''),
			'response' => '',
		], $timeout);

		$latency = (int)round((microtime(true) - $startedAt) * 1000);

		if($response['body'] === '' || !is_array($response['decoded'])) {
			return [
				'status' => 'network_error',
				'latency' => $latency,
				'endpoint' => $endpoint,
				'codes' => [],
				'error' => $response['error'] !== '' ? $response['error'] : 'Empty or invalid JSON response',
			];
		}

		$codes = isset($response['decoded']['error-codes']) && is_array($response['decoded']['error-codes']) ? $response['decoded']['error-codes'] : [];
		if(in_array('invalid-input-secret', $codes, true) || in_array('missing-input-secret', $codes, true)) {
			return [
				'status' => 'invalid_secret',
				'latency' => $latency,
				'endpoint' => $endpoint,
				'codes' => $codes,
				'error' => '',
			];
		}

		return [
			'status' => 'ok',
			'latency' => $latency,
			'endpoint' => $endpoint,
			'codes' => $codes,
			'error' => '',
		];
	}

	/**
	 * ส่งคำขอ HTTP POST ผ่านคลาส filesock ของ Discuz! X5.0
	 *
	 * @param string $url ปลายทาง API
	 * @param array<string, string> $postdata ข้อมูลฟอร์มที่ต้องการส่ง
	 * @param int $timeout เวลารอสูงสุด (วินาที)
	 * @return array<string, mixed>
	 */
	private static function postRequest(string $url, array $postdata, int $timeout): array {
		$fs = filesock::open([
			'url' => $url,
			'post' => $postdata,
			'timeout' => $timeout,
			'conntimeout' => min(3, $timeout),
			'encodetype' => 'URLENCODE',
			'allowcurl' => true,
			'failonerror' => false,
		]);

		$body = (string)$fs->request();
		$decoded = $body !== '' ? json_decode($body, true) : null;
		$error = '';
		if($fs->errno) {
			$error = '['.$fs->errno.'] '.$fs->errstr;
		}

		return [
			'body' => $body,
			'decoded' => is_array($decoded) ? $decoded : null,
			'error' => $error,
		];
	}

	/**
	 * ปรับชื่อ Host ให้เป็นตัวพิมพ์เล็กและตัดหมายเลขพอร์ตออก
	 *
	 * @param string $host ชื่อโดเมนดิบ
	 * @return string
	 */
	private static function normalizeHost(string $host): string {
		$host = strtolower(trim($host));
		if($host === '') {
			return '';
		}
		if(str_starts_with($host, '[')) {
			$end = strpos($host, ']');
			return $end !== false ? substr($host, 0, $end + 1) : $host;
		}
		$colon = strpos($host, ':');
		return $colon !== false ? substr($host, 0, $colon) : $host;
	}
}
