<?php

namespace Filafly\Icons\FontAwesome;

use BladeUI\Icons\Factory;
use Illuminate\Support\ServiceProvider;
use OwenVoke\BladeFontAwesome\BladeFontAwesomeServiceProvider;
use ReflectionClass;

class FontAwesomeIconsServiceProvider extends ServiceProvider
{
    /**
     * One Blade Icons set over blade-fontawesome's solid, regular and brands folders,
     * so an enum value such as "solid.trash-can" resolves as filaflyfa-solid.trash-can.
     */
    public function register(): void
    {
        $this->callAfterResolving(Factory::class, function (Factory $factory): void {
            $package = dirname((new ReflectionClass(BladeFontAwesomeServiceProvider::class))->getFileName(), 2);

            $factory->add('filafly-font-awesome', [
                'path' => $package.'/resources/svg',
                'prefix' => 'filaflyfa',
            ]);
        });
    }
}
