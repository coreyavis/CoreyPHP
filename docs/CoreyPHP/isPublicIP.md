# isPublicIP

Checks whether an IP address string is valid and falls outside private and reserved IP ranges.

## Usage

```
isPublicIP(string $ip): bool
```

## Parameters

**ip** (string)
: IP address string to validate.

## Return Value

(bool)
: Returns `true` if the address is valid and not in a private or reserved range; otherwise `false`.

## Examples

```
$cphp->isPublicIP('203.0.113.42') = true
$cphp->isPublicIP('127.0.0.1') = false
$cphp->isPublicIP('192.168.1.10') = false
```

## Debug Errors

- No debug errors.

## Related Methods

[getIP](getIP.md) | [reservedIP](reservedIP.md) | [validIP](validIP.md)

---
[Home](../Home.md) | [CoreyPHP](../CoreyPHP.md) | [IP Operations](../CoreyPHP.md#ip-operations)
