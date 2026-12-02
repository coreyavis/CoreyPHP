# CoreyPHP

The CoreyPHP class is the foundational base class for the entire CoreyPHP framework ecosystem. This class encapsulates essential, high-frequency PHP utility methods, ensuring a unified, streamlined, and efficient development workflow across the application.

## Table of Contents

1. [Usage](#usage)
2. [Parameters](#parameters)
3. [Public Methods](#public-methods)
    - [Cookie Management](#cookie-management)
    - [IP Operations](#ip-operations)
    - [Session Management](#session-management)
    - [Validation](#validation)
4. [Internal Methods](#internal-methods)
    - [Helpers](#helpers)
5. [Public Properties](#public-properties)
6. [Configuration Options](#configuration-options)

## Usage

```
$cphp = new CoreyPHP(array $userConfig);
```

## Parameters

**userConfig**
: An array of initial configuration options merged into the class's default configuration array via `CoreyConfig`; alternatively, use `setConfig()` to update these values later.

## Public Methods

### Cookie Management

The following methods provide secure, developer-friendly interfaces for reading, writing, and removing HTTP cookies.

- [getCookie](CoreyPHP/getCookie.md) - Retrieves cookie data
- [removeCookie](CoreyPHP/removeCookie.md) - Deletes a cookie
- [setCookie](CoreyPHP/setCookie.md) - Sets an HTTP cookie

### IP Operations

The following methods retrieve, format-check, and categorize an IP address to make sure it's safe and ready to use.

- [getIP](CoreyPHP/getIP.md) - Get IP address
- [isPublicIP](CoreyPHP/isPublicIP.md) - Validate if not private
- [reservedIP](CoreyPHP/reservedIP.md) - Validate if reserved IP address
- [validIP](CoreyPHP/validIP.md) - Validate IP address

### Session Management

The following methods provide a wrapper around PHP's native session handling.

- [clearSession](CoreyPHP/clearSession.md) - Clears all session variables without destroying the session ID or cookie
- [endSession](CoreyPHP/endSession.md) - Destroys the current session, unsets memory data, and deletes the session cookie
- [getSession](CoreyPHP/getSession.md) - Retrieves a specific session value or the entire session array
- [regenSession](CoreyPHP/regenSession.md) - Regenerates the current session ID to prevent session fixation
- [removeSession](CoreyPHP/removeSession.md) - Removes a specific variable from the session
- [setSession](CoreyPHP/setSession.md) - Sanitizes and stores a key-value pair in the active session
- [startSession](CoreyPHP/startSession.md) - Initializes or resumes an active PHP session with secure cookie defaults

### Validation

The following methods validate data formats and types.

- [isJson](CoreyPHP/isJson.md) - Validates if string is JSON
- [isSerial](CoreyPHP/isSerial.md) - Validate serialized value

## Internal Methods

The following methods are either **private** or **protected**. They are documented here for developers who wish to extend this class.

### Helpers

- [autoDetectDomain](CoreyPHP/autoDetectDomain.md) - Detects server hostname
- [escape](CoreyPHP/escape.md) - Encode special characters
- [isHttps](CoreyPHP/isHttps.md) - Detects secure connection
- [resolveDomain](CoreyPHP/resolveDomain.md) - Resolves active domain
- [sanitizeData](CoreyPHP/sanitizeData.md) - Sanitize array keys and values
- [sanitizeValue](CoreyPHP/sanitizeValue.md) - Sanitize scalar values

## Public Properties

| Variable | Description | Example |
| --- | --- | --- |
| sessionId | The read-only session ID. | `$cphp->sessionId` |

## Configuration Options

Refer to the [Configuration Documentation](Config.md#coreyphp) section for a complete overview.

---
[Home](Home.md) | CoreyPHP
