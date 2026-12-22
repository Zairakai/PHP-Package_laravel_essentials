---
title: Usage
description: Examples of every helper and macro of the package.
sidebar:
  order: 2
---

## Examples of every helper and macro

```php
// Boolean helpers
is_true($value);                     // strict === true
is_false($value);                    // strict === false

// Math helpers
is_even(2);                          // true
is_odd(3);                           // true

// Number formatting
number_format_locale(1234.56, 2);   // '1 234,56' (the space is a no-break one, U+00A0)

// String helper
generate_random_string(10, 'ALPHA'); // e.g. 'QWERTYUIOP'

// Filesystem helper
sanitize_filename('été 2026.pdf');   // 'ete2026.pdf'
sanitize_filename('../etc/passwd');  // 'etcpasswd'

// Validation helpers
is_valid_email('alice@example.com'); // true
is_valid_ip('192.168.1.1');          // true
is_valid_mac('00:1A:2B:3C:4D:5E');   // true
is_valid_base64('dGVzdA==');         // true

// Array helper
recursive_array_replace('foo', 'bar', ['key' => 'foo value']); // ['key' => 'bar value']

// Str macros
Str::isEmail('alice@example.com');   // true
Str::isIp('192.168.1.1');            // true
Str::isMac('00:1A:2B:3C:4D:5E');     // true
Str::isBase64('dGVzdA==');           // true

// Stringable macros
Str::of('alice@example.com')->isEmail(); // true
Str::of('192.168.1.1')->isIp();          // true
Str::of('00:1A:2B:3C:4D:5E')->isMac();   // true
Str::of('dGVzdA==')->isBase64();         // true
```
