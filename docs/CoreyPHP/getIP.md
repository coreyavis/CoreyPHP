# getIP

Retrieves the first valid public IP address from common request headers, skipping private, loopback, and reserved ranges.

## Usage

```
getIP(bool $long = false): string|integer|null
```

## Parameters

**long** (bool)
: If set to `true`, IPv4 addresses will be returned as a long integer. *^(optional)^*

## Return Value

(string|integer|null)
: Returns the first public IP address found (string or long integer for IPv4), or `null` when none is available (such as on `localhost`).

## Examples

```
$cphp->getIP() = NULL (if on localhost)
$cphp->getIP() = 203.0.113.42
$cphp->getIP(true) = 3405803818
```

## Debug Errors

- No debug errors.

## Related Methods

[isPublicIP](isPublicIP.md) | [reservedIP](reservedIP.md) | [validIP](validIP.md)

---
[Home](../Home.md) | [CoreyPHP](../CoreyPHP.md) | [IP Operations](../CoreyPHP.md#ip-operations)
