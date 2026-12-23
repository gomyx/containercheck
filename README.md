# containercheck

Experimental. A tiny PHP library that tells you whether a freight container number such as CSQU3054383 is well formed and carries the right check digit.

Status: experimental, written as a small learning project. The API may change; pin a version if you use it.

## Install

```
composer require gomyx/containercheck
```

Requires PHP 8.1 or newer. No other dependencies.

## Usage

```php
use ContainerCheck\ContainerCode;

ContainerCode::isValid('CSQU3054383'); // true
ContainerCode::checkDigit('CSQU305438'); // 3
```

## Tests

```
composer test
```

The test script exits non-zero on failure, so it can run in CI as is.

## License

MIT
