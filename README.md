# Zerotoprod\Rdf

![](art/logo.png)

[![Repo](https://img.shields.io/badge/github-gray?logo=github)](https://github.com/zero-to-prod/rdf)
[![GitHub Actions Workflow Status](https://img.shields.io/github/actions/workflow/status/zero-to-prod/rdf/test.yml?label=test)](https://github.com/zero-to-prod/rdf/actions)
[![GitHub Actions Workflow Status](https://img.shields.io/github/actions/workflow/status/zero-to-prod/rdf/backwards_compatibility.yml?label=backwards_compatibility)](https://github.com/zero-to-prod/rdf/actions)
[![Packagist Downloads](https://img.shields.io/packagist/dt/zero-to-prod/rdf?color=blue)](https://packagist.org/packages/zero-to-prod/rdf/stats)
[![php](https://img.shields.io/packagist/php-v/zero-to-prod/rdf.svg?color=purple)](https://packagist.org/packages/zero-to-prod/rdf/stats)
[![Packagist Version](https://img.shields.io/packagist/v/zero-to-prod/rdf?color=f28d1a)](https://packagist.org/packages/zero-to-prod/rdf)
[![License](https://img.shields.io/packagist/l/zero-to-prod/rdf?color=pink)](https://github.com/zero-to-prod/rdf/blob/main/LICENSE.md)
[![wakatime](https://wakatime.com/badge/github/zero-to-prod/rdf.svg)](https://wakatime.com/badge/github/zero-to-prod/rdf)
[![Hits-of-Code](https://hitsofcode.com/github/zero-to-prod/rdf?branch=main)](https://hitsofcode.com/github/zero-to-prod/rdf/view?branch=main)

## Contents

- [Introduction](#introduction)
- [Requirements](#requirements)
- [Installation](#installation)
- [Documentation Publishing](#documentation-publishing)
    - [Automatic Documentation Publishing](#automatic-documentation-publishing)
- [Usage](#usage)
- [Local Development](./LOCAL_DEVELOPMENT.md)
- [Contributing](#contributing)

## Introduction

Rdf Sdk

## Requirements

- PHP 7.1 or higher.

## Installation

Install `Zerotoprod\Rdf` via [Composer](https://getcomposer.org/):

```bash
composer require zero-to-prod/rdf
```

This will add the package to your project’s dependencies and create an autoloader entry for it.

## Documentation Publishing

You can publish this README to your local documentation directory.

This can be useful for providing documentation for AI agents.

This can be done using the included script:

```bash
# Publish to default location (./docs/zero-to-prod/rdf)
vendor/bin/zero-to-prod-rdf

# Publish to custom directory
vendor/bin/zero-to-prod-rdf /path/to/your/docs
```

#### Automatic Documentation Publishing

You can automatically publish documentation by adding the following to your `composer.json`:

```json
{
  "scripts": {
    "post-install-cmd": [
      "zero-to-prod-rdf"
    ],
    "post-update-cmd": [
      "zero-to-prod-rdf"
    ]
  }
}
```


## Usage



## Contributing

Contributions, issues, and feature requests are welcome!
Feel free to check the [issues](https://github.com/zero-to-prod/rdf/issues) page if you want to contribute.

1. Fork the repository.
2. Create a new branch (`git checkout -b feature-branch`).
3. Commit changes (`git commit -m 'Add some feature'`).
4. Push to the branch (`git push origin feature-branch`).
5. Create a new Pull Request.
