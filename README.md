# CoreyPHP

Streamline your PHP development and accelerate your journey with this dual-purpose class library ecosystem. Built on a shared core architecture, you can integrate individual libraries standalone to speed up coding, or seamlessly link them together into a cross-communicating data pipeline. It's the power of simplicity for both seasoned developers and those learning PHP.

## Table of Contents

1. [Getting Started](#getting-started)
	- [Prerequisites](#prerequisites)
	- [Usage](#usage)
2. [Classes, Traits and Features](#classes-traits-and-features)
	- [Classes](#classes)
	- [Traits](#traits)
	- [Features](#features)
3. [Documentation](#documentation)
4. [License](#license)
5. [Contact & Links](#contact-and-links)

## Getting Started

### Prerequisites

- **Required**: PHP version 8.4 or above
- **Required Traits**: `CoreyConfig` and `CoreyError` must be present in `src/traits/` (enforced by `autoload.php`).
- **Database**: MySQLi is required if you plan on using the database component (`CoreyDB`).

> It is recommended to have a good general understanding of Object-Oriented PHP coding.

### Usage

1. Include the `autoload.php` file at the top of the page where you intend to use the libraries. It is highly recommended to use the `require_once()` php function.

```
require_once('autoload.php');
```

2. Create an instance of the specific library class you intend to use. Each class is standalone and loads its required traits automatically via the autoloader:

```
$db = new CoreyDB();
$fx = new CoreyFX();
```

3. Call the methods directly on the class instance (including and trait methods composed into that class, such as `setConfig()` or `arrayToJson()`):

```
$db->method();
```

## Classes, Traits and Features

All libraries are standalone classes that compose shared traits (`CoreyConfig`, `CoreyError`, and optional helper traits) rather than inheriting from a single base class.

### Classes

- **CoreyPHP**: Core Foundation, Cookie and Session Management
- **CoreyDB**: Database Management & Query Building
- **CoreyFile**: File System Management
- **CoreyFX**: Formulas and Equations
- **CoreySecurity**: Security Suite

### Traits

- **CoreyConfig** *(Required)*: Dot-notation configuration management (`src/traits/CoreyConfig.php`)
- **CoreyError** *(Required)*: Custom error and exception handling (`src/traits/CoreyError.php`)
- **CoreyConversion** *(Optional)*: Format conversion and serialization helpers (`src/traits/CoreyConversion.php`)
- **CoreyFormatting** *(Optional)*: Data and decimal formatting helpers (`src/traits/CoreyFormatting.php`)

### Features

- **CoreyPHP**:
	- Automatic Session Initialization
- **CoreyDB**:
	- Simple Database Startup and Management
- **CoreyFile**:
	- Color Code Utility System
	- Static Site Generator
- **CoreySecurity**:
	- Credential Generator

## Documentation

- For full documentation see [CoreyPHP Documentation](docs/Home.md)
- Check out the [Changelog](CHANGELOG.md) to see a history of changes, new features, and updates.

## License

CoreyPHP is licensed under the [GNU General Public License v3.0](LICENSE)

![GitHub License](https://img.shields.io/github/license/coreyavis/CoreyPHP?branch=main)

## Contact and Links

- [CoreyPHP on Github](https://github.com/coreyavis/CoreyPHP)
