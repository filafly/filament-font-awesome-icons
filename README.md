<p class="filament-hidden" align="center">
    <img src="images/filafly-filament-font-awesome-icons.png" alt="Banner" style="width: 100%; max-width: 800px;" />
</p>

# Filament FontAwesome Icons

A Font Awesome icon set implementation for [Filament Icons](https://github.com/filafly/filament-icons), providing a comprehensive set of Font Awesome icons that seamlessly integrate with Filament's interface.

This package extends the base Filament Icons package to replace Filament's default Heroicons with Font Awesome icons.

**Works on Filament 4 and 5, and Laravel 13 (v1.2.0).** If an earlier version broke your panel on Filament 4 or 5, run `composer update filafly/filament-font-awesome-icons -W` so its dependencies update too.

More about this package on FilaFly: [Font Awesome icons for Filament on FilaFly](https://filafly.com/plugins/font-awesome-icons).

## Installation

You can install the package via composer:

```bash
composer require filafly/filament-font-awesome-icons
```

Not sure which Laravel and PHP versions your Filament version needs? See the [Filament version compatibility guide](https://filafly.com/guides/filament-version-compatibility).

> **Note:** This package automatically installs the required `filafly/filament-icons` base package.

After the package is installed, you must register the plugin in your Filament Panel provider:

```php
use Filafly\Icons\FontAwesome\FontAwesomeIcons;

public function panel(Panel $panel): Panel
{
    return $panel
        ->plugins([
            FontAwesomeIcons::make(),
        ]);
}
```

## Icon Styles

The pack uses the free Font Awesome icons that [blade-fontawesome](https://github.com/owenvoke/blade-fontawesome) ships: Solid (the default), Regular and Brands.

```php
FontAwesomeIcons::make();           // Solid (default)
FontAwesomeIcons::make()->regular(); // Regular where an icon has a regular version, Solid otherwise
```

The styles cover the icons in blade-fontawesome 2.9 (Font Awesome 6 Free), which work with every supported version. Newer regular icons that only blade-fontawesome 3.x has aren't in the enum yet, so those spots stay solid.

`classicSolid()`, `classicRegular()` and `free()` from 1.x still work. Light, Thin, Duotone and Sharp are Font Awesome Pro styles and aren't available.

## Override Specific Icons

Icons are `Filafly\Icons\FontAwesome\Enums\FontAwesome` cases. Solid and Regular icons end in their style (`FontAwesome::TrashCanSolid`, `FontAwesome::TrashCanRegular`); brand icons end in `Brand` (`FontAwesome::GithubBrand`).

### Change the style of some icons

Icons without a regular version stay solid. Use `overrideStyleForAlias` with a [Filament icon alias](https://filamentphp.com/docs/4.x/styling/icons#replacing-the-default-icons), or `overrideStyleForIcon` with an icon. Both take one value or an array.

```php
use Filafly\Icons\FontAwesome\Enums\FontAwesome;

FontAwesomeIcons::make()
    ->overrideStyleForAlias(['actions::delete-action', 'actions::edit-action'], 'regular')
    ->overrideStyleForIcon(FontAwesome::EyeSolid, 'regular');
```

### Replace icons

```php
FontAwesomeIcons::make()
    ->overrideAlias('actions::delete-action', FontAwesome::EraserSolid)
    ->overrideIcons([
        FontAwesome::MagnifyingGlassSolid->value => FontAwesome::BinocularsSolid,
    ]);
```

### Use the icons yourself

The enum works anywhere Filament takes an icon:

```php
NavigationItem::make('Invoices')->icon(FontAwesome::FileInvoiceSolid);
```

In Blade, the icons are in the `filaflyfa` set: `<x-filament::icon icon="filaflyfa-solid.trash-can" />`.

The set is registered by `Filafly\Icons\FontAwesome\FontAwesomeIconsServiceProvider`, which Laravel discovers automatically. If your app turns off package discovery, add that provider yourself.

## From FilaFly

FilaFly also makes premium themes for Filament panels: Lucent, Prizm, Cypher and Citrus. [Browse the themes](https://filafly.com/themes?utm_source=github&utm_medium=readme&utm_campaign=font-awesome-icons).

## License
The MIT License (MIT). Please see [License](LICENSE.md) for more information.