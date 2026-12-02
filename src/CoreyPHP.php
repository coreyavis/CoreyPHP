<?php
/* ----------------------------------------------------------------------
 * @package		CoreyPHP
 * @name		CoreyPHP
 * @file		CoreyPHP.php
 * ---------------------------------------------------------------------*/
declare(strict_types=1);

class CoreyPHP {
	use CoreyConfig, CoreyConversion, CoreyError;

    /* ----------------------------------------------------------------------
	 * Public Resources - DO NOT EDIT
	 * ----------------------------------------------------------------------*/
	public private(set) string $sessionId = '';

    /* ----------------------------------------------------------------------
	 * Private Resources - DO NOT EDIT
	 * ----------------------------------------------------------------------*/
	private static bool $handlersRegistered = false;

    /* ----------------------------------------------------------------------
	 * Config Variables
	 * ----------------------------------------------------------------------*/
	protected array $config = [
		'cookie' => [
			'lifetime' => [
				'months' => 0,
				'weeks' => 0,
				'days' => 30,
				'hours' => 0,
				'minutes' => 0
			]
		],
		'debug' => false,
		'domain' => '',
		'dp' => 2,
		'override' => false,
		'session' => [
			'auto' => true,
			'id' => '',
			'name' => 'COREYSESSID'
		]
	];

    /* ----------------------------------------------------------------------
	 * Constants / Regular Expressions - DO NOT EDIT
	 * ----------------------------------------------------------------------*/
	protected const IPV4REGEX = '/^((25[0-5]|(2[0-4]|1\d|[1-9]|)\d)\.?\b){4}$/';
	protected const IPV6REGEX = '/^(?:(?:[0-9A-Fa-f]{1,4}:){6}(?:[0-9A-Fa-f]{1,4}:[0-9A-Fa-f]{1,4}|(?:(?:[0-9]|[1-9][0-9]|1[0-9]{2}|2[0-4][0-9]|25[0-5])\\.){3}(?:[0-9]|[1-9][0-9]|1[0-9]{2}|2[0-4][0-9]|25[0-5]))|::(?:[0-9A-Fa-f]{1,4}:){5}(?:[0-9A-Fa-f]{1,4}:[0-9A-Fa-f]{1,4}|(?:(?:[0-9]|[1-9][0-9]|1[0-9]{2}|2[0-4][0-9]|25[0-5])\\.){3}(?:[0-9]|[1-9][0-9]|1[0-9]{2}|2[0-4][0-9]|25[0-5]))|(?:[0-9A-Fa-f]{1,4})?::(?:[0-9A-Fa-f]{1,4}:){4}(?:[0-9A-Fa-f]{1,4}:[0-9A-Fa-f]{1,4}|(?:(?:[0-9]|[1-9][0-9]|1[0-9]{2}|2[0-4][0-9]|25[0-5])\\.){3}(?:[0-9]|[1-9][0-9]|1[0-9]{2}|2[0-4][0-9]|25[0-5]))|(?:(?:[0-9A-Fa-f]{1,4}:){0,1}[0-9A-Fa-f]{1,4})?::(?:[0-9A-Fa-f]{1,4}:){3}(?:[0-9A-Fa-f]{1,4}:[0-9A-Fa-f]{1,4}|(?:(?:[0-9]|[1-9][0-9]|1[0-9]{2}|2[0-4][0-9]|25[0-5])\\.){3}(?:[0-9]|[1-9][0-9]|1[0-9]{2}|2[0-4][0-9]|25[0-5]))|(?:(?:[0-9A-Fa-f]{1,4}:){0,2}[0-9A-Fa-f]{1,4})?::(?:[0-9A-Fa-f]{1,4}:){2}(?:[0-9A-Fa-f]{1,4}:[0-9A-Fa-f]{1,4}|(?:(?:[0-9]|[1-9][0-9]|1[0-9]{2}|2[0-4][0-9]|25[0-5])\\.){3}(?:[0-9]|[1-9][0-9]|1[0-9]{2}|2[0-4][0-9]|25[0-5]))|(?:(?:[0-9A-Fa-f]{1,4}:){0,3}[0-9A-Fa-f]{1,4})?::[0-9A-Fa-f]{1,4}:(?:[0-9A-Fa-f]{1,4}:[0-9A-Fa-f]{1,4}|(?:(?:[0-9]|[1-9][0-9]|1[0-9]{2}|2[0-4][0-9]|25[0-5])\\.){3}(?:[0-9]|[1-9][0-9]|1[0-9]{2}|2[0-4][0-9]|25[0-5]))|(?:(?:[0-9A-Fa-f]{1,4}:){0,4}[0-9A-Fa-f]{1,4})?::(?:[0-9A-Fa-f]{1,4}:[0-9A-Fa-f]{1,4}|(?:(?:[0-9]|[1-9][0-9]|1[0-9]{2}|2[0-4][0-9]|25[0-5])\\.){3}(?:[0-9]|[1-9][0-9]|1[0-9]{2}|2[0-4][0-9]|25[0-5]))|(?:(?:[0-9A-Fa-f]{1,4}:){0,5}[0-9A-Fa-f]{1,4})?::[0-9A-Fa-f]{1,4}|(?:(?:[0-9A-Fa-f]{1,4}:){0,6}[0-9A-Fa-f]{1,4})?::)$/';
	protected const SERIALMATCH = '/^([adObisfNrRChSt]):/';

	/* ----------------------------------------------------------------------
	 * Core
	 * ----------------------------------------------------------------------*/

    /* ----------------------------------------------------------------------
	 * CoreyPHP::__construct()
	 *
	 * @param array $userConfig - Config options (optional)
	 * ----------------------------------------------------------------------*/
    public function __construct(array $userConfig = []) {
		$this->setConfig($userConfig);
		if (!self::$handlersRegistered) {
			set_error_handler([$this, 'errorMsg']);
			set_exception_handler([$this, 'exceptionMsg']);
			self::$handlersRegistered = true;
		}
		$startSession = $this->getConfig('session.auto');
		if (($startSession === true) && (session_status() === PHP_SESSION_NONE)) {
			$defaultId = $this->getConfig('session.id');
			$this->sessionId = $this->startSession($defaultId);
		}
	}

	/* ----------------------------------------------------------------------
	 * Cookies
	 * ----------------------------------------------------------------------*/

	/* ----------------------------------------------------------------------
	 * CoreyPHP::getCookie()
	 *
	 * @param ?string $key - Cookie name/key or null
	 * @return mixed - Cookie value or all cookies
	 * ----------------------------------------------------------------------*/
	public function getCookie(?string $key = null): mixed {
		if ($key === null) {
			$cookies = [];
			foreach ($_COOKIE as $k => $v) {
				$cookies[$k] = $this->isJson($v)? $this->jsonToArray($v) : $v;
			}
			return $this->sanitizeData($cookies);
		}
		if (isset($_COOKIE[$key])) {
			$value = $_COOKIE[$key];
			if ($this->isJson($value)) {
				$value = $this->jsonToArray($value);
			}
			return $this->sanitizeData($value);
		}
		return null;
	}

	/* ----------------------------------------------------------------------
	 * CoreyPHP::removeCookie()
	 *
	 * @param string $key - Cookie name/key to remove
	 * @return bool - Successfully removed cookie
	 * ----------------------------------------------------------------------*/
	public function removeCookie(string $key): bool {
		if (!isset($_COOKIE[$key])) {
			$this->error('The cookie "' . $key . '" does not exist!', 'notice');
			return false;
		}
		unset($_COOKIE[$key]);
		return setcookie($key, "", [
			'expires' => (time() - 42000),
			'path' => '/',
			'domain' => $this->resolveDomain(),
			'secure' => $this->isHttps(),
			'httponly' => true,
			'samesite' => 'Lax'
		]);
	}

	/* ----------------------------------------------------------------------
	 * CoreyPHP::setCookie()
	 *
	 * @param string $key - Cookie name/key to create
	 * @param mixed $value - Cookie value
	 * @return bool - Successfully created cookie
	 * ----------------------------------------------------------------------*/
	public function setCookie(string $key, mixed $value): bool {
		$key = $this->sanitizeValue($key);
		$value = $this->sanitizeData($value);
		if (is_array($value)) $value = $this->arrayToJson($value);
		$months = (int) ($this->getConfig('cookie.lifetime.months') ?? 0);
		$weeks = (int) ($this->getConfig('cookie.lifetime.weeks') ?? 0);
		$days = (int) ($this->getConfig('cookie.lifetime.days') ?? 0);
		$hours = (int) ($this->getConfig('cookie.lifetime.hours') ?? 0);
		$minutes = (int) ($this->getConfig('cookie.lifetime.minutes') ?? 0);
		$seconds = ($months * 30 * 86400) + ($weeks * 7 * 86400) + ($days * 86400) + ($hours * 3600) + ($minutes * 60);
		if ($seconds <= 0) $seconds = 86400;
		$seconds = max(60, min(31536000, $seconds));
		$lifetime = time() + $seconds;
		return setcookie($key, $value, [
			'expires' => $lifetime,
			'path' => '/',
			'domain' => $this->resolveDomain(),
			'secure' => $this->isHttps(),
			'httponly' => true,
			'samesite' => 'Lax'
		]);
	}

	/* ----------------------------------------------------------------------
	 * IP Operations
	 * ----------------------------------------------------------------------*/

	/* ----------------------------------------------------------------------
	 * CoreyPHP::getIP()
	 *
	 * @param bool $long - Return long
	 * @return int|string|null $ip - IP address
	 * ----------------------------------------------------------------------*/
	public function getIP(bool $long = false): int|string|null {
		$ip = null;
		$headers = ['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP', 'REMOTE_ADDR'];
		foreach ($headers as $header) {
			$value = $_SERVER[$header] ?? getenv($header);
			if (!is_string($value) || ($value === '')) continue;
			foreach (explode(',', $value) as $currentIP) {
				$currentIP = trim($currentIP);
				if ($this->isPublicIP($currentIP)) {
					if (($long === true) && preg_match(self::IPV4REGEX, $currentIP)) return ip2long($currentIP);
					return $currentIP;
				}
			}
		}
		return $ip;
	}

	/* ----------------------------------------------------------------------
	 * CoreyPHP::isPublicIP()
	 *
	 * @param string $ip - IP Address
	 * @return bool true|false - True if public IP address
	 * ----------------------------------------------------------------------*/
	public function isPublicIP(string $ip): bool {
		if (!$this->validIP($ip)) return false;
		return filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false;
	}

	/* ----------------------------------------------------------------------
	 * CoreyPHP::reservedIP()
	 *
	 * @param string $ip - IP address
	 * @return bool true|false - True if reserved IP address
	 * ----------------------------------------------------------------------*/
	public function reservedIP(?string $ip = null): bool {
		if ($ip === null) {
			$this->error('IP address must not be empty!');
			return false;
		}
		if (!$this->validIP($ip)) return false;
		if (preg_match(self::IPV4REGEX, $ip)) {
			$reserved_ipv4 = array(
				array('0.0.0.0', '0.255.255.255'),
				array('10.0.0.0', '10.255.255.255'),
				array('100.64.0.0', '100.127.255.255'),
				array('127.0.0.0', '127.255.255.255'),
				array('169.254.0.0', '169.254.255.255'),
				array('172.16.0.0', '172.31.255.255'),
				array('192.0.0.0', '192.0.0.255'),
				array('192.0.2.0', '192.0.2.255'),
				array('192.88.99.0', '192.88.99.255'),
				array('192.168.0.0', '192.168.255.255'),
				array('198.18.0.0', '198.19.255.255'),
				array('198.51.100.0', '198.51.100.255'),
				array('203.0.113.0', '203.0.113.255'),
				array('224.0.0.0', '239.255.255.255'),
				array('240.0.0.0', '255.255.255.254'),
				array('255.255.255.0', '255.255.255.255')
			);
			foreach ($reserved_ipv4 as $ipv4) {
				$min = ip2long($ipv4[0]);
				$max = ip2long($ipv4[1]);
				if ((ip2long($ip) >= $min) && (ip2long($ip) <= $max)) return true;
			}
		} else {
			$ipBinary = inet_pton($ip);
			$reserved_ipv6 = array(
				array('::', '::'),
        		array('::1', '::1'),
        		array('::ffff:0:0', '::ffff:ffff:ffff'),
				array('::ffff:c0a8:0', '::ffff:c0a8:ffff:ffff'),
        		array('100::', '100::ffff:ffff:ffff:ffff'),
        		array('2001:db8::', '2001:db8:ffff:ffff:ffff:ffff:ffff:ffff'),
        		array('fc00::', 'fdff:ffff:ffff:ffff:ffff:ffff:ffff:ffff'),
        		array('fe80::', 'febf:ffff:ffff:ffff:ffff:ffff:ffff:ffff'),
        		array('ff00::', 'ffff:ffff:ffff:ffff:ffff:ffff:ffff:ffff')
			);
			foreach ($reserved_ipv6 as $ipv6) {
				$start = inet_pton($ipv6[0]);
				$end = inet_pton($ipv6[1]);
				if (strlen($ipBinary) === strlen($start)) {
					if (($ipBinary >= $start) && ($ipBinary <= $end)) return true;
				}
			}
		}
		return false;
	}

	/* ----------------------------------------------------------------------
	 * CoreyPHP::validIP()
	 *
	 * @param string $ip - IP address
	 * @param string &$version - IPv4 or IPv6 (passed by reference)
	 * @return bool true|false - True if valid IP address
	 * ----------------------------------------------------------------------*/
	public function validIP(?string $ip = null, ?string &$version = null): bool {
		if ($ip === null) {
			$this->error('IP address must not be empty!');
			return false;
		}
		if (preg_match(self::IPV4REGEX, $ip)) {
			if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
				$version = 'IPv4';
				return true;
			}
		} else if (preg_match(self::IPV6REGEX, $ip)) {
			if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
				$version = 'IPv6';
				return true;
			}
		} else if (filter_var($ip, FILTER_VALIDATE_IP)) {
			return true;
		}
		$this->error('Invalid IP address format!');
		return false;
	}

	/* ----------------------------------------------------------------------
	 * Sessions
	 * ----------------------------------------------------------------------*/

	/* ----------------------------------------------------------------------
	 * CoreyPHP::clearSession()
	 *
	 * @return bool - All session data cleared
	 * ----------------------------------------------------------------------*/
	public function clearSession(): bool {
		$_SESSION = [];
		if (session_status() === PHP_SESSION_ACTIVE) session_unset();
		return true;
	}

	/* ----------------------------------------------------------------------
	 * CoreyPHP::endSession()
	 *
	 * @return bool - Session destroyed
	 * ----------------------------------------------------------------------*/
	public function endSession(): bool {
		$_SESSION = [];
		if (ini_get('session.use_cookies')) {
			$params = session_get_cookie_params();
			setcookie(session_name(), '', [
				'expires' => time() - 42000,
				'path' => $params['path'],
				'domain' => $params['domain'],
				'secure' => $params['secure'],
				'httponly' => $params['httponly'],
				'samesite' => $params['samesite'] ?? 'Lax'
			]);
		}
		if (session_status() === PHP_SESSION_ACTIVE) session_destroy();
		return true;
	}

	/* ----------------------------------------------------------------------
	 * CoreyPHP::getSession()
	 *
	 * @param ?string $key - Session key or null
	 * @return mixed - Session value or all session data
	 * ----------------------------------------------------------------------*/
	public function getSession(?string $key = null): mixed {
		if ($key === null) return $_SESSION ?? [];
		return isset($_SESSION[$key])? $_SESSION[$key] : null;
	}

	/* ----------------------------------------------------------------------
	 * CoreyPHP::regenSession()
	 *
	 * @param bool $deleteOldSession - Delete old associative session
	 * @return bool - Regeneration successful
	 * ----------------------------------------------------------------------*/
	public function regenSession(bool $deleteOldSession = true): bool {
		if (session_status() === PHP_SESSION_ACTIVE) return session_regenerate_id($deleteOldSession);
		return false;
	}

	/* ----------------------------------------------------------------------
	 * CoreyPHP::removeSession()
	 *
	 * @param string $key - Session key to remove
	 * @return bool - Removal successful
	 * ----------------------------------------------------------------------*/
	public function removeSession(string $key): bool {
		if (!isset($_SESSION[$key])) {
			$this->error('The session variable "' . $key . '" does not exist!', 'notice');
			return false;
		}
		unset($_SESSION[$key]);
		return true;
	}

	/* ----------------------------------------------------------------------
	 * CoreyPHP::setSession()
	 *
	 * @param string $key - Session key
	 * @param mixed $value - Session value to store
	 * @return bool - true
	 * ----------------------------------------------------------------------*/
	public function setSession(string $key, mixed $value): bool {
		$key = $this->sanitizeValue($key);
		$value = $this->sanitizeData($value);
		$_SESSION[$key] = $value;
		return true;
	}

	/* ----------------------------------------------------------------------
	 * CoreyPHP::startSession()
	 *
	 * @param string $id - Custom Session ID
	 * @return string - Generated or returned Session ID
	 * ----------------------------------------------------------------------*/
	public function startSession(string $id): string {
		if (session_status() === PHP_SESSION_ACTIVE) return session_id();
		session_set_cookie_params([
			'lifetime' => 0,
			'path' => '/',
			'domain' => $this->resolveDomain(),
			'secure' => $this->isHttps(),
			'httponly' => true,
			'samesite' => 'Lax'
		]);
		session_name($this->getConfig('session.name'));
		if (!empty($id)) session_id($id);
		session_start();
		return session_id();
	}

	/* ----------------------------------------------------------------------
	 * Validation
	 * ----------------------------------------------------------------------*/

	/* ----------------------------------------------------------------------
	 * CoreyPHP::isJson()
	 *
	 * @param string $string - JSON string to validate
	 * @return bool - Valid JSON
	 * ----------------------------------------------------------------------*/
	public function isJson(mixed $string): bool {
		if (!is_string($string)) return false;
		$string = trim($string);
		if (!str_starts_with($string, '{') && !str_starts_with($string, '[')) return false;

		if (function_exists('json_validate')) {
			return json_validate($string);
		}
		json_decode($string);
		return (json_last_error() === JSON_ERROR_NONE);
	}

	/* ----------------------------------------------------------------------
	 * CoreyPHP::isSerial()
	 *
	 * @param mixed $data - Data to validate
	 * @return bool
	 * ----------------------------------------------------------------------*/
	public function isSerial(mixed $data = null): bool {
		if ($data === null) return $this->error('No data present in isSerial() method!');
		if (!is_string($data) || (trim($data) === '')) return false;
		if (!preg_match(self::SERIALMATCH, $data)) return false;
		return @unserialize($data, ['allowed_classes' => false]) !== false || ($data === 'b:0;');
	}

	/* ----------------------------------------------------------------------
	 * Helpers
	 * ----------------------------------------------------------------------*/

	/* ----------------------------------------------------------------------
	 * CoreyPHP::autoDetectDomain()
	 *
	 * @return string - Domain address detected
	 * ----------------------------------------------------------------------*/
	protected function autoDetectDomain(): string {
		$host = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? '';
		$host = strtolower(explode(':', $host)[0]);
		if (empty($host) || ($host === 'localhost') || filter_var($host, FILTER_VALIDATE_IP)) return '';
		if (str_starts_with($host, 'www.')) $host = substr($host, 4);
		return '.' . ltrim($host, '.');
	}

	/* ----------------------------------------------------------------------
	 * CoreyPHP::escape()
	 *
	 * @param mixed $value - Value to escape
	 * @return string - Escaped value
	 * ----------------------------------------------------------------------*/
	// NOTE: Not currently in use.
	protected function escape(mixed $value): string {
		return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
	}

	/* ----------------------------------------------------------------------
	 * CoreyPHP::isHttps()
	 *
	 * @return bool - Secure connection detected
	 * ----------------------------------------------------------------------*/
	protected function isHttps(): bool {
		if (!empty($_SERVER['HTTPS']) && (strtolower($_SERVER['HTTPS']) !== 'off')) return true;
		if (isset($_SERVER['SERVER_PORT']) && ((int) $_SERVER['SERVER_PORT'] === 443)) return true;
		if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && (strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https')) return true;
		if (isset($_SERVER['HTTP_FRONT_END_HTTPS']) && (strtolower($_SERVER['HTTP_FRONT_END_HTTPS']) !== 'off')) return true;
		return false;
	}

	/* ----------------------------------------------------------------------
	 * CoreyPHP::resolveDomain()
	 *
	 * @return string - Resolved domain address
	 * ----------------------------------------------------------------------*/
	protected function resolveDomain(): string {
		$domain = trim((string) $this->getConfig('domain'));
		if (!empty($domain)) {
			if (str_starts_with(strtolower($domain), 'www.')) {
				return '.' . ltrim(substr($domain, 4), '.');
			}
			return $domain;
		}
		return $this->autoDetectDomain();
	}

	/* ----------------------------------------------------------------------
	 * CoreyPHP::sanitizeData()
	 *
	 * @param mixed $data - Data to sanitize
	 * @return mixed - Sanitized data
	 * ----------------------------------------------------------------------*/
	protected function sanitizeData(mixed $data): mixed {
		if (is_array($data)) {
			$clean = [];
			foreach ($data as $key => $value) {
				$cleanKey = $this->sanitizeValue($key);
				$clean[$cleanKey] = $this->sanitizeData($value);
			}
			return $clean;
		}
		if (is_object($data)) {
			$cleanObj = clone $data;
			foreach ($data as $key => $value) {
				$cleanKey = $this->sanitizeValue($key);
				$cleanValue = $this->sanitizeData($value);
				if ($cleanKey !== $key) unset($cleanObj->$key);
				$cleanObj->$cleanKey = $cleanValue;
			}
			return $cleanObj;
		}
		return $this->sanitizeValue($data);
	}

	/* ----------------------------------------------------------------------
	 * CoreyPHP::sanitizeValue()
	 *
	 * @param mixed $value - Value to sanitize
	 * @return mixed - Sanitized value
	 * ----------------------------------------------------------------------*/
	protected function sanitizeValue(mixed $value): mixed {
		if (is_string($value)) {
			return trim(str_replace("\0", '', $value));
		}
		return $value;
	}

}

?>
