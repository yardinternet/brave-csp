# Brave Content Security Policy

## Installation

```sh
composer require yard/brave-csp
```

## Features

This repository contains a basic Content Security Policy (CSP):

`Yard\Csp\Policies\Basic::class`

This preset implements:

`Spatie\Csp\Preset::class`

## Usage

This preset can be registered in the `csp` config file provided by the `spatie/laravel-csp` package:

```php
<?php

declare(strict_types=1);

return [

    /*
     * Presets will determine which CSP headers will be set. A valid CSP preset is
     * any class that implements `Spatie\Csp\Preset`
     */
    'presets' => [
        Yard\Csp\Policies\Basic::class,
    ],
    
    ...
];
```

It can also be extended to create a custom preset:

```php
<?php

declare(strict_types=1);

namespace App\Csp;

use Spatie\Csp\Policy as CspPolicy;
use Yard\Csp\Policies\Basic;

class Policy extends Basic
{
    public function configure(CspPolicy $policy): void
    {
        parent::configure($policy);

        // Add site specific csp directives below
    }
}
```

In this case the `presets` config should point to this custom preset:

```php
<?php

declare(strict_types=1);

return [

    /*
     * Presets will determine which CSP headers will be set. A valid CSP preset is
     * any class that implements `Spatie\Csp\Preset`
     */
    'presets' => [
        App\Csp\Policy::class,
    ],

    ...
];
```

## About us

[![banner](https://raw.githubusercontent.com/yardinternet/.github/refs/heads/main/profile/assets/small-banner-github.svg)](https://www.yard.nl/werken-bij/)
