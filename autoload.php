<?php
/* ----------------------------------------------------------------------
 * @package		CoreyPHP
 * @name		Autoload
 * @file		autoload.php
 * ---------------------------------------------------------------------*/
declare(strict_types=1);
if (!enum_exists('ErrorType', false)) {
	enum ErrorType: string {
		case Error		= 'error';
		case Warning	= 'warning';
		case Notice		= 'notice';
		case Deprecated	= 'deprecated';
	}
}

/* ----------------------------------------------------------------------
 * CoreyPHP::autoload()
 *
 * @return NULL
 * ----------------------------------------------------------------------*/
spl_autoload_register(function (string $className): void {
	if (strncmp('Corey', $className, 5) !== 0) return;
	$baseDir = __DIR__ . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR;
	$traitDir = $baseDir . 'traits' . DIRECTORY_SEPARATOR;
	if (in_array($className, ['CoreyConfig', 'CoreyError'], true)) {
		$traitFile = $traitDir . $className .  '.php';
		if (!is_file($traitFile)) {
			throw new \RuntimeException("Required trait file missing: {$traitFile}");
		}
		require_once($traitFile);
		return;
	}
	if (in_array($className, ['CoreyConversion', 'CoreyFormatting'], true)) {
		foreach ([$traitDir . $className . '.php', $baseDir . $className . '.php'] as $optionalTraitFile) {
			if (is_file($optionalTraitFile)) {
				require_once ($optionalTraitFile);
				return;
			}
		}
		return;
	}
	$classFile = $baseDir . $className . '.php';
	if (is_file($classFile)) {
		require_once($classFile);
	}
});

?>