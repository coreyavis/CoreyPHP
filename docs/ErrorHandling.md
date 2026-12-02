# Error Handling Documentation

This documentation explains how errors and exceptions are handled across the CoreyPHP library via the `CoreyError` trait and `ErrorType` enum.

## Table of Contents

1. [Error Handling Strategy](#error-handling-strategy)
2. [Public Error Management Methods](#public-error-management-methods)
3. [Internal Error Dispatching](#internal-error-dispatching)
4. [Custom Error Views](#custom-error-views)

## Error Handling Strategy

Error handling is provided by the mandatory `CoreyError` trait (`src/traits/CoreyError.php`) using the `ErrorType` enum (`Error`, `Warning`, `Notice`, `Deprecated`). Each class registers `errorMsg()` and `exceptionMsg()` once per process in its constructor, and `error()` either throws an `\Exception` or triggers a PHP user-level error based on severity and the instance's `debug` setting.

## Public Error Management Methods

These public methods in classes using `CoreyError` format logged errors or render uncaught exceptions:

- [errorMsg](Traits/errorMsg.md)
- [exceptionMsg](Traits/exceptionMsg.md)

## Internal Error Dispatching

Protected error-dispatching helper defined in `CoreyError`:

- [error](Traits/error.md)

## Custom Error Views

When an uncaught `\Throwable` reaches `exceptionMsg()`, CoreyPHP logs the message and file path, renders an HTML block when `display_errors` is enabled or `debug` is `true`, and terminates with `exit(1)`:

- Error Title: Labeled prominently as `CoreyPHP Exception`.
- File metadata: Explicit line references tracking the origin.
- Stack Trace: A boxed preformatted trace dump highlighting execution steps.

> NOTE: In production environments, ensure `debug` is turned off and `display_errors` is set to `0` in your php.ini settings to prevent leaking these detailed code views to users.

---
[Home](Home.md) | Error Handling
