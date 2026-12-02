<?php
/* ----------------------------------------------------------------------
 * @package		CoreyPHP
 * @name		CoreyError
 * @file		CoreyError.php
 * ---------------------------------------------------------------------*/
declare(strict_types=1);

trait CoreyError {
	/* ----------------------------------------------------------------------
	 * CoreyPHP::errorMsg()
	 *
	 * @param int $e - Error level
	 * @param string $msg - Error message
	 * @param string $file - File causing error (optional)
	 * @param string|int $line - Line number causing error (optional)
	 * @return bool|null - Returns null if error reporting is disabled, true otherwise.
	 * ----------------------------------------------------------------------*/
	public function errorMsg(int $e, string $msg = '', string $file = '', string|int $line = ''): ?bool {
		if (error_reporting() === 0) return null;
		$title = match($e) {
			E_USER_ERROR 		=> 'CoreyPHP Fatal Error',
			E_USER_WARNING 		=> 'CoreyPHP Warning',
			E_USER_DEPRECATED	=> 'CoreyPHP Deprecated',
			default 			=> 'CoreyPHP Notice'
		};
		$errorText = "<b>$title</b>: $msg in $file on line $line. [$e]<br />\n";
		error_log(strip_tags($errorText));
		if ($e === E_USER_WARNING) {
			$displayErrors = ini_get('display_errors');
			if (in_array(strtolower((string)$displayErrors), ['1', 'on', 'true'], true)) echo $errorText;
		}
		if ($e === E_USER_ERROR) exit(1);
		return true;
	}

	/* ----------------------------------------------------------------------
	 * CoreyPHP::exceptionMsg()
	 *
	 * @param \Throwable $exception - The caught exception or error object.
	 * @return void - Terminates script execution vie exit(1).
	 * ----------------------------------------------------------------------*/
	public function exceptionMsg(\Throwable $exception): void {
		$debug = $this->config['debug'] ?? false;
		$title = 'CoreyPHP Exception';
		$errorHtml = <<<HTML
		<div style="border: 1px solid #990000; padding: 20px; margin: 10px; font-family: sans-serif;">
			<b style="color: #990000;">{$title}</b>: {$exception->getMessage()}<br />
			<b>File</b>: {$exception->getFile()} on line {$exception->getLine()}<br />
			<b>Code</b>: [{$exception->getCode()}]<br /><br />
			<b>Stack Trace</b>:<br />
			<pre style="background: #f4f4f4; padding: 10px;">{$exception->getTraceAsString()}</pre>
		</div>
		HTML;
		error_log($exception->getMessage() . ' in ' . $exception->getFile());
		$displayErrors = ini_get('display_errors');
		$shouldShow = in_array(strtolower((string)$displayErrors), ['1', 'on', 'true'], true) || $debug;
		if ($shouldShow) echo $errorHtml;
		exit(1);
	}

	/* ----------------------------------------------------------------------
	 * CoreyPHP::error()
	 *
	 * @param string $msg - Error message
	 * @param ErrorType|string $type - The severity level (error, warning, notice, deprecated)
	 * @return bool false
	 * @access protected
	 * ----------------------------------------------------------------------*/
	protected function error(string $msg = '', ErrorType|string $type = ErrorType::Notice): bool {
		if (is_string($type)) $type = ErrorType::tryFrom(strtolower($type)) ?? ErrorType::Notice;
		$debug = $this->config['debug'] ?? false;
		$finalMsg = strtoupper($type->value) . ': ' . trim($msg);
		$shouldThrow = match($type) {
			ErrorType::Error	=> true,
			ErrorType::Warning	=> ($debug === true),
			default				=> false
		};
		if ($shouldThrow) throw new \Exception($finalMsg);
		$severity = match($type) {
			ErrorType::Error		=> E_USER_ERROR,
			ErrorType::Warning		=> E_USER_WARNING,
			ErrorType::Deprecated	=> E_USER_DEPRECATED,
			default					=> E_USER_NOTICE
		};
		trigger_error($finalMsg, $severity);
		return false;
	}
}
?>