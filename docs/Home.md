# CoreyPHP Documentation

This documentation will help give you a better understanding of how each class, trait, inheritance structure, and pipeline method within the CoreyPHP class library ecosystem works.

## Table of Contents

1. [Getting Started](#getting-started)
    - [Prerequisites](#prerequisites)
2. [Usage](#usage)
    - [Methods](#methods)
        - [Class Methods](#class-methods)
		- [Trait Methods](#trait-methods)
        - [Method Chaining & Pipelines](#method-chaining-and-pipelines)
        - [Returned Value](#returned-value)
    - [Configuration](#configuration)
        - [Configuration Options](#configuration-options)
    - [Error Handling](#error-handling)
3. [Classes, Traits and Features](#classes-traits-and-features)
	- [Classes](#classes)
	- [Traits](#traits)
	- [Features](#features)

## Getting Started

### Prerequisites

- **Required**: PHP version 8.4 or above
- **Required Traits**: `CoreyConfig` and `CoreyError` must be present in `src/traits/` (enforced by `autoload.php`).
- **Database**: MySQLi is required if you plan on using the database component (`CoreyDB`).

> It is recommended to have a good general understanding of Object-Oriented PHP coding.

## Usage

There are two clean ways you can load and interact with the ecosystem:

Option 1: Using the Autoloader (**Recommended**)

1. Include the `autoload.php` file at the top of the page where you intend to use the libraries. It is highly recommended to use the `require_once()` php function.

```
require_once('autoload.php');
```

2. Create an instance of the specific library class you intend to use. Each class is standalone and loads its required traits automatically:

```
$db = new CoreyDB();
$fx = new CoreyFX();
```

Option 2: Standalone Manual Includes

If you are not using the autoloader, you must explicitly require the mandatory `CoreyConfig` and `CoreyError` traits (plus any optional traits used by that class) before including the class file:

```
require_once('src/traits/CoreyConfig.php'); // Required
require_once('src/traits/CoreyError.php'); // Required
require_once('src/traits/CoreyConversion.php'); // Recommended if using CoreyDB or CoreyPHP
require_once('src/traits/CoreyFormatting.php'); // Recommended if using CoreyFX or CoreySecurity
require_once('src/CoreyDB.php');

$db = new CoreyDB();
```

### Methods

Within the class files, each method is documented with its parameters and return type.

#### Class Methods

"**Class methods**" are the functions defined within a class. These methods can accept zero, one, or multiple parameters (arguments), some of which may be optional.

```
$db->method($var);
```

A method's *return value* is entirely dependent on its task. While some methods return strings, integers, or arrays others return a boolean (`true` or `false`). A `true` return typically indicates the method executed successfully, while `false` indicates failure. If a method returns `$this`, it returns the class object itself, enabling **method chaining** to string multiple operations together.

#### Trait Methods

Because every library composes `CoreyConfig` and `CoreyError` (and classes like `CoreyDB` and `CoreyPHP` compose `CoreyConversion`), shared methods like `setConfig()`, `error()`, and `arrayToJson()` are available directly in the class instance:

```
$db = new CoreyDB();
$jsonString = $db->arrayToJson($array);
```

#### Method Signatures and Type Safety

CoreyPHP utilizes PHP's type hinting system to ensure data integrity and make the library easier to debug. Each method signature defines what data it expects and what it will return.

```
public function method(array|string|int|float|null $key = null, mixed $value = null): bool
```

#### Method Chaining and Pipelines

If a method returns `$this`, it returns the class object itself, enabling method chaining:

```
$db->select()->where()->execute();
```

> There is no limit to how many methods can be chained together but once a method returns a value of some kind like a array, string, integer, float or boolean the chain ends.

Example:
```
$cphp->method()->method()->method()->method()->method();
```

#### Returned Value

Once a value has been returned, you can assign it to a variable or display it directly.

```
$var = $db->method();
echo $db->method();
```

> When a method returns an array, you must first assign it to a variable for further processing, as the `echo` statement cannot directly output complex data types. Use functions like `print_r()` to display the array's contents or iterate over it using a loop to properly display or manipulate the data.

### Configuration

Every library composes the `CoreyConfig` trait, giving each instance its own dot-notation configuration engine. When you instantiate a class, any `$userConfig` array passed to the constructor is merged into that instance's default configuration array.

You can set parameters via the constructor or dynamically using the inherited `setConfig()` method:

```
// Set via instantiation array mapping.
$db = new CoreyDB(['int' => 5, 'bool' => true]);

// Set dynamically later
$db->setConfig('key', 'value');
```

#### Configuration Options

You have two ways to see the [configuration options](Config.md):

1. Check the documentation: Refer to the [Configuration Documentation](Config.md) section for a complete overview.
2. Use the method: Call the `getConfig()` method in each class to return the current configuration options as an array.

### Error Handling

Because every library composes the `CoreyError` trait, initializing any class registers the custom global error handlers and wraps the instance in the unified error tracking framework.

- See the documentation: Refer to the [Error Handling Documentation](ErrorHandling.md) section for a complete overview.

## Classes, Traits and Features

### Classes

Documentation by Class

- [CoreyPHP](CoreyPHP.md): Core Foundation, Cookie and Session Management
- [CoreyDB](CoreyDB.md): Database Management & Query Building
- [CoreyFile](CoreyFile.md): File System Management
- [CoreyFX](CoreyFX.md): Formulas and Equations
- [CoreySecurity](CoreySecurity.md): Security Suite

### Traits

Documentation by Trait: (See: [CoreyPHP Traits](Traits.md))

- [CoreyConfig](Traits.md#config-methods) *^(Required)^*: Dot-notation configuration management (`src/traits/CoreyConfig.php`)
- [CoreyError](Traits.md#error-handling) *^(Required)^*: Custom error and exception handling (`src/traits/CoreyError.php`)
- [CoreyConversion](Traits.md#conversion) *^(Recommended)^*: Format conversion and serialization helpers (`src/traits/CoreyConversion.php`)
- [CoreyFormatting](Traits.md#formatting) *^(Recommended)^*: Data and decimal formatting helpers (`src/traits/CoreyFormatting.php`)

### Features

Highlighted features from each class.

- **CoreyPHP**:
	- Automatic Session Initialization
- **CoreyDB**:
	- Simple Database Startup and Management
- **CoreyFile**:
	- [Color Code Utility System](ColorCodes.md)
	- [Static Site Generator](StaticSiteGenerator.md)
- **CoreySecurity**:
	- Credential Generator

---
Home
