<?php
/* ----------------------------------------------------------------------
 * @package		CoreyPHP
 * @name		CoreyConversion
 * @file		CoreyConversion.php
 * ---------------------------------------------------------------------*/
declare(strict_types=1);

trait CoreyConversion {
	/* ----------------------------------------------------------------------
	 * CoreyPHP::arrayToJson()
	 *
	 * @param array $array - Array to convert
	 * @return string - JSON output
	 * ----------------------------------------------------------------------*/
	public function arrayToJson(array $array = []): string {
		$json = json_encode($array, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
		if (json_last_error() !== JSON_ERROR_NONE) $this->error(json_last_error_msg(), 'warning');
		return $json;
	}

	/* ----------------------------------------------------------------------
	 * CoreyPHP::arrayToObject()
	 *
	 * @param array $array - Array to convert
	 * @return array|object - Object output or array with nested objects
	 * ----------------------------------------------------------------------*/
	public function arrayToObject(array $array = []): array|object {
		if ($this->isAssoc($array)) {
			return (object) array_map(function ($value) {
				return is_array($value) ? $this->arrayToObject($value) : $value;
			}, $array);
		}
		return array_map(function ($value) {
			return is_array($value) ? $this->arrayToObject($value) : $value;
		}, $array);
	}

	/* ----------------------------------------------------------------------
	 * CoreyPHP::arrayToSerial()
	 *
	 * @param array $array - Array to convert
	 * @return string - Serialized output
	 * ----------------------------------------------------------------------*/
	// TODO: Make sure is doesn't attempt to change resources.
	public function arrayToSerial(array $array = []): string {
		try {
			return serialize($array);
		} catch (\Throwable $e) {
			$this->error($e->getMessage(), 'warning');
			return '';
		}
	}

	/* ----------------------------------------------------------------------
	 * CoreyPHP::jsonToArray()
	 *
	 * @param string $json - JSON to convert
	 * @return array - Array output
	 * ----------------------------------------------------------------------*/
	public function jsonToArray(string $json): array {
		try {
			$array = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
		} catch (\JsonException $e) {
			$this->error($e->getMessage(), 'warning');
			return [];
		}
		return is_array($array)? $array : [];
	}

	/* ----------------------------------------------------------------------
	 * CoreyPHP::jsonToObject()
	 *
	 * @param string $json - JSON to convert
	 * @return array|object - Object output or array with nested object
	 * ----------------------------------------------------------------------*/
	public function jsonToObject(string $json): array|object {
		return $this->arrayToObject($this->jsonToArray($json));
	}

	/* ----------------------------------------------------------------------
	 * CoreyPHP::jsonToSerial()
	 *
	 * @param string $json - JSON to convert
	 * @return string - Serialized output
	 * ----------------------------------------------------------------------*/
	public function jsonToSerial(string $json): string {
		return $this->arrayToSerial($this->jsonToArray($json));
	}

	/* ----------------------------------------------------------------------
	 * CoreyPHP::objectToArray()
	 *
	 * @param array|object $object - Object or array with nested objects to convert
	 * @return array - Array output
	 * ----------------------------------------------------------------------*/
	public function objectToArray(array|object $object): array {
		if (is_object($object)) $object = get_object_vars($object);
		return array_map(function ($value) {
			if (is_object($value) || is_array($value)) return $this->objectToArray($value);
			return $value;
		}, $object);
	}

	/* ----------------------------------------------------------------------
	 * CoreyPHP::objectToJson()
	 *
	 * @param array|object $object - Object or array with nested objects to convert
	 * @return string - JSON output
	 * ----------------------------------------------------------------------*/
	public function objectToJson(array|object $object): string {
		return $this->arrayToJson($this->objectToArray($object));
	}

	/* ----------------------------------------------------------------------
	 * CoreyPHP::objectToSerial()
	 *
	 * @param array|object $object - Object or array with nested objects to convert
	 * @return string - Serialized output
	 * ----------------------------------------------------------------------*/
	public function objectToSerial(array|object $object): string {
		return $this->arrayToSerial($this->objectToArray($object));
	}

	/* ----------------------------------------------------------------------
	 * CoreyPHP::serialToArray()
	 *
	 * @param string $serial - Serial string to convert
	 * @return array - Array output
	 * ----------------------------------------------------------------------*/
	public function serialToArray(string $serial): array {
		set_error_handler(static function ($severity, $message, $file, $line) {
			throw new \ErrorException($message, 0, $severity, $file, $line);
		});
		try {
			$array = unserialize($serial, ['allowed_classes' => false]);
		} catch (\Throwable $e) {
			$this->error($e->getMessage(), 'warning');
			return [];
		} finally {
			restore_error_handler();
		}
		return is_array($array)? $array : [];
	}

	/* ----------------------------------------------------------------------
	 * CoreyPHP::serialToJson()
	 *
	 * @param string $serial - Serial string to convert
	 * @return string - JSON output
	 * ----------------------------------------------------------------------*/
	public function serialToJson(string $serial): string {
		return $this->arrayToJson($this->serialToArray($serial));
	}

	/* ----------------------------------------------------------------------
	 * CoreyPHP::serialToObject()
	 *
	 * @param string $serial - Serial string to convert
	 * @return array|object - Object output or array with nested objects
	 * ----------------------------------------------------------------------*/
	public function serialToObject(string $serial): array|object {
		return $this->arrayToObject($this->serialToArray($serial));
	}
}
?>