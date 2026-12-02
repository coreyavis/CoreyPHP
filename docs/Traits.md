# CoreyPHP Traits

The CoreyPHP traits let the classes share reusable behavior without single-inheritance limits, with each class composing only the traits it needs.

## Table of Contents

1. [Required Traits](#required-traits)
    - [Config Methods](#config-methods)
    - [Error Handling](#error-handling)
2. [Recommended Traits](#recommended-traits)
    - [Conversion](#conversion)
    - [Formatting](#formatting)

## Required Traits

### Config Methods

The following methods are provided by the `CoreyConfig` trait to read and update configuration options using dot-notation.

- [getConfig](Traits/getConfig.md)
- [setConfig](Traits/setConfig.md)

See the documentation: Refer to the [Configuration Documentation](Config.md) section for a complete overview.

### Error Handling

The following methods are provided by the `CoreyError` trait to format errors, trigger PHP error levels, or throw exceptions based on severity and debug mode.

- [error](Traits/error.md) - Error handler
- [errorMsg](Traits/errorMsg.md) - Error message
- [exceptionMsg](Traits/exceptionMsg.md) - Exception message

See the documentation: Refer to the [Error Handling Documentation](ErrorHandling.md) section for a complete overview.

## Recommended Traits

### Conversion

The following methods are provided by the `CoreyConversion` trait to facilitate format conversion and serialization, allowing for seamless transformation between array, JSON, object and serialized data structures.

- [arrayToJson](Traits/arrayToJson.md) - Array to JSON conversion
- [arrayToObject](Traits/arrayToObject.md) - Array to Object conversion
- [arrayToSerial](Traits/arrayToSerial.md) - Array to Serialized string conversion
- [jsonToArray](Traits/jsonToArray.md) - JSON to Array conversion
- [jsonToObject](Traits/jsonToObject.md) - JSON to Object conversion
- [jsonToSerial](Traits/jsonToSerial.md) - JSON to Serialized string conversion
- [objectToArray](Traits/objectToArray.md) - Object to Array conversion
- [objectToJson](Traits/objectToJson.md) - Object to JSON conversion
- [objectToSerial](Traits/objectToSerial.md) - Object to Serialized string conversion
- [serialToArray](Traits/serialToArray.md) - Serialized string to Array conversion
- [serialToJson](Traits/serialToJson.md) - Serialized string to JSON conversion
- [serialToObject](Traits/serialToObject.md) - Serialized string to Object conversion

### Formatting

The following methods are provided by the `CoreyFormatting` trait to format data.

- [decimals](Traits/decimals.md) - Formats decimals

---
[Home](Home.md) | CoreyPHP Traits
