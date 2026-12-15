<?php

namespace Filafly\Icons\FontAwesome\Tests;

use BladeUI\Icons\Factory;
use Filafly\Icons\FontAwesome\Enums\FontAwesome;
use Filafly\Icons\FontAwesome\Enums\FontAwesomeStyle;
use Filafly\Icons\FontAwesome\FontAwesomeIcons;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Panel;
use Filament\Support\Enums\IconSize;
use Filament\Support\Facades\FilamentIcon;
use Filament\Support\Icons\IconManager;
use Filament\Tables\View\TablesIconAlias;
use InvalidArgumentException;
use ReflectionClass;

class FontAwesomeIconsTest extends TestCase
{
    /**
     * Rich editor buttons Font Awesome Free has no distinct icon for (headings, and table/grid
     * insert-before/after, delete-row/column and toggle-header, which would look identical).
     * Filament draws these with its own fi-o-* glyphs (not Heroicons), which stay distinct.
     */
    private const UNMAPPED = [
        'forms:components.rich-editor.toolbar.grid_add_column_after',
        'forms:components.rich-editor.toolbar.grid_add_column_before',
        'forms:components.rich-editor.toolbar.grid_delete_column',
        'forms:components.rich-editor.toolbar.h1',
        'forms:components.rich-editor.toolbar.h2',
        'forms:components.rich-editor.toolbar.h3',
        'forms:components.rich-editor.toolbar.h4',
        'forms:components.rich-editor.toolbar.h5',
        'forms:components.rich-editor.toolbar.h6',
        'forms:components.rich-editor.toolbar.table_add_column_after',
        'forms:components.rich-editor.toolbar.table_add_column_before',
        'forms:components.rich-editor.toolbar.table_add_row_after',
        'forms:components.rich-editor.toolbar.table_add_row_before',
        'forms:components.rich-editor.toolbar.table_delete_column',
        'forms:components.rich-editor.toolbar.table_delete_row',
        'forms:components.rich-editor.toolbar.table_toggle_header_cell',
        'forms:components.rich-editor.toolbar.table_toggle_header_row',
    ];

    /**
     * Every alias Filament defines in its *IconAlias classes, read from the installed version.
     *
     * @return array<string, string> constant => alias
     */
    public static function filamentAliases(): array
    {
        $aliases = [];

        foreach (glob(dirname(__DIR__).'/vendor/filament/*/src/View/*IconAlias.php') as $file) {
            preg_match('/^namespace\s+([^;]+);/m', file_get_contents($file), $matches);
            $class = $matches[1].'\\'.basename($file, '.php');

            foreach ((new ReflectionClass($class))->getConstants() as $name => $alias) {
                $aliases[class_basename($class).'::'.$name] = $alias;
            }
        }

        return $aliases;
    }

    /**
     * Filament's own alias normalization, or the alias unchanged on 4.0 and 4.1,
     * which have no normalizeAlias() and no renamed keys.
     */
    private static function normalize(string $alias): string
    {
        return method_exists(IconManager::class, 'normalizeAlias')
            ? IconManager::normalizeAlias($alias)
            : $alias;
    }

    /** @return array<string, FontAwesome> */
    private function iconMap(): array
    {
        $property = (new ReflectionClass(FontAwesomeIcons::class))->getProperty('iconMap');

        return $property->getValue(new FontAwesomeIcons);
    }

    public function test_it_finds_filaments_alias_classes(): void
    {
        // Filament 4.0 defines 141; later releases add more.
        $this->assertGreaterThan(100, count(self::filamentAliases()));
    }

    public function test_every_filament_alias_is_mapped(): void
    {
        $mapped = array_map(self::normalize(...), array_keys($this->iconMap()));

        $missing = array_filter(
            self::filamentAliases(),
            fn (string $alias): bool => ! in_array(self::normalize($alias), $mapped, true) && ! in_array($alias, self::UNMAPPED, true),
        );

        $this->assertSame([], $missing, 'Filament aliases with no FontAwesome icon: '.implode(', ', array_keys($missing)));
    }

    public function test_icons_are_mapped_to_a_solid_or_brand_icon(): void
    {
        foreach ($this->iconMap() as $alias => $icon) {
            $this->assertInstanceOf(FontAwesome::class, $icon, "{$alias} is not mapped to a FontAwesome case");
            $this->assertMatchesRegularExpression('/^(solid|brands)\./', $icon->value, "{$alias} is mapped to a regular icon");
        }
    }

    public function test_every_enum_case_has_an_svg_in_blade_fontawesome(): void
    {
        $factory = app(Factory::class);
        $missing = [];

        foreach (FontAwesome::cases() as $case) {
            try {
                $factory->svg($case->getIconForSize(IconSize::Medium));
            } catch (\Throwable) {
                $missing[] = $case->value;
            }
        }

        $this->assertSame([], $missing, 'Enum cases with no SVG: '.implode(', ', $missing));
    }

    public function test_enum_cases_resolve_to_the_fa_blade_set(): void
    {
        $this->assertSame('filaflyfa-solid.trash-can', FontAwesome::TrashCanSolid->getIconForSize(IconSize::Small));
        $this->assertSame('filaflyfa-regular.trash-can', FontAwesome::TrashCanRegular->getIconForSize(IconSize::Large));
        $this->assertSame('filaflyfa-brands.github', FontAwesome::GithubBrand->getIconForSize(IconSize::Medium));
        $this->assertStringContainsString('<svg', svg('filaflyfa-solid.trash-can')->toHtml());
    }

    public function test_registering_replaces_filaments_icons_with_solid_icons(): void
    {
        FontAwesomeIcons::make()->registerIcons();

        $this->assertSame('filaflyfa-solid.magnifying-glass', FilamentIcon::resolve('panels::global-search.field'));
        $this->assertSame('filaflyfa-solid.trash-can', FilamentIcon::resolve('actions::delete-action'));
        $this->assertSame('filaflyfa-solid.font', FilamentIcon::resolve(TablesIconAlias::FILTERS_QUERY_BUILDER_CONSTRAINTS_TEXT));

        foreach (array_diff(self::filamentAliases(), self::UNMAPPED) as $constant => $alias) {
            $this->assertNotNull(FilamentIcon::resolve($alias), "{$constant} resolves to nothing");
            $this->assertStringStartsWith('filaflyfa-', FilamentIcon::resolve($alias), "{$constant} is not a Font Awesome icon");
        }
    }

    public function test_regular_switches_every_icon_that_has_a_regular_version(): void
    {
        FontAwesomeIcons::make()->regular()->registerIcons();

        $this->assertSame('filaflyfa-regular.trash-can', FilamentIcon::resolve('actions::delete-action'));
        $this->assertSame('filaflyfa-solid.magnifying-glass', FilamentIcon::resolve('tables::search-field'));
        $this->assertSame('filaflyfa-brands.github', FilamentIcon::resolve('panels::widgets.filament-info.open-github-button'));

        foreach ($this->iconMap() as $alias => $icon) {
            $expected = FontAwesome::tryFrom(preg_replace('/^solid\./', 'regular.', $icon->value)) ?? $icon;

            $this->assertSame("filaflyfa-{$expected->value}", FilamentIcon::resolve($alias), "{$alias} did not switch to regular");
        }
    }

    public function test_the_1x_style_names_still_work(): void
    {
        FontAwesomeIcons::make()->classicRegular()->free()->overrideStyleForAlias('actions::edit-action', 'classicSolid')->registerIcons();

        $this->assertSame('filaflyfa-regular.trash-can', FilamentIcon::resolve('actions::delete-action'));
        $this->assertSame('filaflyfa-solid.pen-to-square', FilamentIcon::resolve('actions::edit-action'));
    }

    public function test_style_can_be_overridden_per_alias_and_per_icon_without_a_global_style(): void
    {
        FontAwesomeIcons::make()
            ->overrideStyleForAlias('actions::delete-action', FontAwesomeStyle::Regular)
            ->overrideStyleForIcon(FontAwesome::EyeSolid, 'regular')
            ->registerIcons();

        $this->assertSame('filaflyfa-regular.trash-can', FilamentIcon::resolve('actions::delete-action'));
        $this->assertSame('filaflyfa-solid.trash-can', FilamentIcon::resolve('actions::force-delete-action'));
        $this->assertSame('filaflyfa-regular.eye', FilamentIcon::resolve('actions::view-action'));
        $this->assertSame('filaflyfa-solid.house', FilamentIcon::resolve('panels::pages.dashboard.navigation-item'));
    }

    public function test_aliases_and_icons_can_be_overridden(): void
    {
        FontAwesomeIcons::make()
            ->overrideAlias('actions::delete-action', FontAwesome::EraserSolid)
            ->overrideIcons([FontAwesome::MagnifyingGlassSolid->value => FontAwesome::BinocularsSolid])
            ->registerIcons();

        $this->assertSame('filaflyfa-solid.eraser', FilamentIcon::resolve('actions::delete-action'));
        $this->assertSame('filaflyfa-solid.trash-can', FilamentIcon::resolve('actions::force-delete-action'));
        $this->assertSame('filaflyfa-solid.binoculars', FilamentIcon::resolve('tables::search-field'));
    }

    public function test_query_builder_constraint_icons_resolve_and_can_be_overridden(): void
    {
        FontAwesomeIcons::make()
            ->overrideAlias(TablesIconAlias::FILTERS_QUERY_BUILDER_CONSTRAINTS_DATE, FontAwesome::ClockSolid)
            ->registerIcons();

        $this->assertSame('filaflyfa-solid.font', FilamentIcon::resolve(TablesIconAlias::FILTERS_QUERY_BUILDER_CONSTRAINTS_TEXT));
        $this->assertSame('filaflyfa-solid.clock', FilamentIcon::resolve(TablesIconAlias::FILTERS_QUERY_BUILDER_CONSTRAINTS_DATE));
    }

    public function test_notification_icons_survive_the_database_round_trip(): void
    {
        // Filament 4.0 to 4.3 put an action's enum icon into the JSON as is.
        $data = json_decode(json_encode(
            Notification::make()
                ->title('Saved')
                ->icon(FontAwesome::CircleCheckSolid)
                ->actions([Action::make('view')->icon(FontAwesome::EyeSolid)])
                ->toArray()
        ), true);

        $this->assertSame('filaflyfa-solid.circle-check', $data['icon']);
        $this->assertSame('filaflyfa-solid.eye', $data['actions'][0]['icon']);
        $this->assertStringContainsString('<svg', svg($data['actions'][0]['icon'])->toHtml());
    }

    public function test_unknown_styles_are_rejected(): void
    {
        $this->assertSame(['solid', 'regular'], FontAwesomeIcons::make()->getAvailableStyleNames());

        $this->expectException(InvalidArgumentException::class);

        FontAwesomeIcons::make()->style('sharpSolid');
    }

    public function test_the_plugin_registers_icons_when_a_panel_boots(): void
    {
        $panel = Panel::make()->id('admin')->default()->plugin(FontAwesomeIcons::make()->regular());
        Filament::registerPanel($panel);

        $panel->boot();

        $this->assertSame('filaflyfa-regular.trash-can', FilamentIcon::resolve('actions::delete-action'));
    }
}
