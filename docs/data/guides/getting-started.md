---
title: Getting started
description: The requirements and the installation of the package.
sidebar:
  order: 1
---

## Requirements

PHP 8.4 or higher and Laravel 12 or 13.

## Install

```bash
composer require zairakai/laravel-essentials
```

No additional configuration is needed: the helpers are available globally after the install.

## PHPStan

With Larastan, PHPStan finds the macros by itself. Without it (in a package, for example), include their declaration:

```neon
includes:
  - vendor/zairakai/laravel-essentials/extension.neon
```

With Larastan and the strict rules, a macro of `Stringable` is reported as `staticMethod.dynamicCall`: Larastan treats every
macro written as a closure as a static method.
