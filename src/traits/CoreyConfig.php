<?php
/* ----------------------------------------------------------------------
 * @package		CoreyPHP
 * @name		CoreyConfig
 * @file		CoreyConfig.php
 * ---------------------------------------------------------------------*/
declare(strict_types=1);

trait CoreyConfig {
	/* ----------------------------------------------------------------------
	 * CoreyPHP::getConfig()
	 *
	 * @param string|null $key - Config key (optional)
	 * @return mixed - Config value or config array
	 * ----------------------------------------------------------------------*/
	public function getConfig(?string $key = null): mixed {
		if ($key === null) return $this->config;
		$parts = explode('.', $key);
		$config = $this->config;
		foreach ($parts as $part) {
			if (is_array($config) && array_key_exists($part, $config)) {
				$config = $config[$part];
			} else {
				return $this->error('Config key "' . $key . '" does not exist!', 'warning');
			}
		}
		return $config;
	}

	/* ----------------------------------------------------------------------
	 * CoreyPHP::setConfig()
	 *
	 * @param array|string|null $key - Config options in array or config key for key/value pair
	 * @param mixed $value - Config value for key/value pair
	 * @return bool true|false - True if successful
	 * ----------------------------------------------------------------------*/
	public function setConfig(array|string|null $key = null, mixed $value = null): bool {
		if ($key === null) return $this->error('Config key is empty!', 'warning');
		if (is_array($key)) {
			$success = true;
			foreach ($key as $k => $v) {
				if (!$this->setConfig((string)$k, $v)) $success = false;
			}
			return $success;
		}
		if ($value === null) return $this->error('Config value is empty!', 'warning');
		$parts = explode('.', $key);
		$config = &$this->config;
		foreach ($parts as $i => $part) {
			if ($i === count($parts) - 1) {
				if (!is_array($config) || !array_key_exists($part, $config)) return $this->error("Config key '$key' does not exist!", 'warning');
				$config[$part] = $value;
				return true;
			}
			if (isset($config[$part]) && is_array($config[$part])) {
				$config = &$config[$part];
			} else {
				return $this->error("Config key '$key' does not exist!", 'warning');
			}
		}
		return false;
	}
}
?>