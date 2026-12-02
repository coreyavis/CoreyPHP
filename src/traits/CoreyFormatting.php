<?php
/* ----------------------------------------------------------------------
 * @package		CoreyPHP
 * @name		CoreyFormatting
 * @file		CoreyFormatting.php
 * ---------------------------------------------------------------------*/
declare(strict_types=1);

trait CoreyFormatting {
	/* ----------------------------------------------------------------------
	 * CoreyPHP::decimals()
	 *
	 * @param int|float $arg - Number to round or format
	 * @param int $dp - Decimal points (defaults to config)
	 * @param bool $asString - Return as string with trailing zeros
	 * @return string|float $seconds - Formatted string or rounded float
	 * ----------------------------------------------------------------------*/
	public function decimals(int|float $arg = 0, int $dp = -1, bool $asString = false): string|float {
		$dp = ($dp >= 0? $dp : $this->getConfig('dp'));
		if ($asString === true) {
			return number_format((float) $arg, $dp, '.', '');
		} else {
			return round((float) $arg, $dp);
		}
	}
}
?>