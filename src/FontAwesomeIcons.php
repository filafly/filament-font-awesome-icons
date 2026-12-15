<?php

namespace Filafly\Icons\FontAwesome;

use Filafly\Icons\FontAwesome\Enums\FontAwesome;
use Filafly\Icons\FontAwesome\Enums\FontAwesomeStyle;
use Filafly\Icons\IconSet;
use Filament\Tables\View\TablesIconAlias;

class FontAwesomeIcons extends IconSet
{
    protected string $pluginId = 'font-awesome-for-filament';

    protected mixed $iconEnum = FontAwesome::class;

    protected string $iconPrefix = 'filaflyfa';

    protected mixed $styleEnum = FontAwesomeStyle::class;

    /** Solid is Font Awesome's default, so regular() and the style overrides can switch from it. */
    protected mixed $currentStyle = FontAwesomeStyle::Solid;

    /**
     * Every Filament icon alias, mapped to a Font Awesome Free icon. The query builder
     * constraints use TablesIconAlias constants, whose value changed in Filament 4.2. Icons with solid and
     * regular versions use the solid one; regular() switches those that have a regular version.
     */
    protected array $iconMap = [
        'panels::global-search.field' => FontAwesome::MagnifyingGlassSolid,
        'panels::pages.dashboard.actions.filter' => FontAwesome::FilterSolid,
        'panels::pages.dashboard.navigation-item' => FontAwesome::HouseSolid,
        'panels::pages.password-reset.request-password-reset.actions.login' => FontAwesome::ArrowRightSolid,
        'panels::pages.password-reset.request-password-reset.actions.login.rtl' => FontAwesome::ArrowLeftSolid,
        'panels::resources.pages.edit-record.navigation-item' => FontAwesome::PenToSquareSolid,
        'panels::resources.pages.manage-related-records.navigation-item' => FontAwesome::TableCellsSolid,
        'panels::resources.pages.view-record.navigation-item' => FontAwesome::EyeSolid,
        'panels::sidebar.collapse-button' => FontAwesome::AngleLeftSolid,
        'panels::sidebar.collapse-button.rtl' => FontAwesome::AngleRightSolid,
        'panels::sidebar.expand-button' => FontAwesome::AngleRightSolid,
        'panels::sidebar.expand-button.rtl' => FontAwesome::AngleLeftSolid,
        'panels::sidebar.group.collapse-button' => FontAwesome::AngleUpSolid,
        'panels::tenant-menu.billing-button' => FontAwesome::CreditCardSolid,
        'panels::tenant-menu.profile-button' => FontAwesome::GearSolid,
        'panels::tenant-menu.registration-button' => FontAwesome::PlusSolid,
        'panels::tenant-menu.toggle-button' => FontAwesome::AngleDownSolid,
        'panels::theme-switcher.light-button' => FontAwesome::SunSolid,
        'panels::theme-switcher.dark-button' => FontAwesome::MoonSolid,
        'panels::theme-switcher.system-button' => FontAwesome::DesktopSolid,
        'panels::topbar.close-sidebar-button' => FontAwesome::XmarkSolid,
        'panels::topbar.open-sidebar-button' => FontAwesome::BarsSolid,
        'panels::topbar.group.toggle-button' => FontAwesome::AngleDownSolid,
        'panels::topbar.open-database-notifications-button' => FontAwesome::BellSolid,
        'panels::user-menu.profile-item' => FontAwesome::CircleUserSolid,
        'panels::user-menu.logout-button' => FontAwesome::RightFromBracketSolid,
        'panels::widgets.account.logout-button' => FontAwesome::RightFromBracketSolid,
        'panels::widgets.filament-info.open-documentation-button' => FontAwesome::BookSolid,
        'panels::widgets.filament-info.open-github-button' => FontAwesome::GithubBrand,

        'forms::components.builder.actions.clone' => FontAwesome::CopySolid,
        'forms::components.builder.actions.collapse' => FontAwesome::AngleUpSolid,
        'forms::components.builder.actions.delete' => FontAwesome::TrashCanSolid,
        'forms::components.builder.actions.expand' => FontAwesome::AngleDownSolid,
        'forms::components.builder.actions.move-down' => FontAwesome::ArrowDownSolid,
        'forms::components.builder.actions.move-up' => FontAwesome::ArrowUpSolid,
        'forms::components.builder.actions.reorder' => FontAwesome::ArrowsUpDownSolid,
        'forms::components.checkbox-list.search-field' => FontAwesome::MagnifyingGlassSolid,
        'forms::components.file-upload.editor.actions.drag-crop' => FontAwesome::CropSolid,
        'forms::components.file-upload.editor.actions.drag-move' => FontAwesome::ArrowsUpDownLeftRightSolid,
        'forms::components.file-upload.editor.actions.flip-horizontal' => FontAwesome::LeftRightSolid,
        'forms::components.file-upload.editor.actions.flip-vertical' => FontAwesome::UpDownSolid,
        'forms::components.file-upload.editor.actions.move-down' => FontAwesome::CircleDownSolid,
        'forms::components.file-upload.editor.actions.move-left' => FontAwesome::CircleLeftSolid,
        'forms::components.file-upload.editor.actions.move-right' => FontAwesome::CircleRightSolid,
        'forms::components.file-upload.editor.actions.move-up' => FontAwesome::CircleUpSolid,
        'forms::components.file-upload.editor.actions.rotate-left' => FontAwesome::RotateLeftSolid,
        'forms::components.file-upload.editor.actions.rotate-right' => FontAwesome::RotateRightSolid,
        'forms::components.file-upload.editor.actions.zoom-100' => FontAwesome::MaximizeSolid,
        'forms::components.file-upload.editor.actions.zoom-in' => FontAwesome::MagnifyingGlassPlusSolid,
        'forms::components.file-upload.editor.actions.zoom-out' => FontAwesome::MagnifyingGlassMinusSolid,
        'forms::components.key-value.actions.delete' => FontAwesome::TrashCanSolid,
        'forms::components.key-value.actions.reorder' => FontAwesome::ArrowsUpDownSolid,
        'forms::components.repeater.actions.clone' => FontAwesome::CopySolid,
        'forms::components.repeater.actions.collapse' => FontAwesome::AngleUpSolid,
        'forms::components.repeater.actions.delete' => FontAwesome::TrashCanSolid,
        'forms::components.repeater.actions.expand' => FontAwesome::AngleDownSolid,
        'forms::components.repeater.actions.move-down' => FontAwesome::ArrowDownSolid,
        'forms::components.repeater.actions.move-up' => FontAwesome::ArrowUpSolid,
        'forms::components.repeater.actions.reorder' => FontAwesome::ArrowsUpDownSolid,
        'forms::components.select.actions.create-option' => FontAwesome::PlusSolid,
        'forms::components.select.actions.edit-option' => FontAwesome::PenToSquareSolid,
        'forms::components.text-input.actions.hide-password' => FontAwesome::EyeSlashSolid,
        'forms::components.text-input.actions.show-password' => FontAwesome::EyeSolid,
        'forms::components.toggle-buttons.boolean.false' => FontAwesome::XmarkSolid,
        'forms::components.toggle-buttons.boolean.true' => FontAwesome::CheckSolid,
        'forms::components.wizard.completed-step' => FontAwesome::CheckSolid,

        'tables::actions.disable-reordering' => FontAwesome::CheckSolid,
        'tables::actions.enable-reordering' => FontAwesome::ArrowsUpDownSolid,
        'tables::actions.filter' => FontAwesome::FilterSolid,
        'tables::actions.group' => FontAwesome::TableCellsSolid,
        'tables::actions.open-bulk-actions' => FontAwesome::EllipsisVerticalSolid,
        'tables::actions.toggle-columns' => FontAwesome::TableColumnsSolid,
        'tables::columns.collapse-button' => FontAwesome::AngleDownSolid,
        'tables::columns.icon-column.false' => FontAwesome::CircleXmarkSolid,
        'tables::columns.icon-column.true' => FontAwesome::CircleCheckSolid,
        'tables::empty-state' => FontAwesome::XmarkSolid,
        TablesIconAlias::FILTERS_QUERY_BUILDER_CONSTRAINTS_BOOLEAN => FontAwesome::CircleCheckSolid,
        TablesIconAlias::FILTERS_QUERY_BUILDER_CONSTRAINTS_DATE => FontAwesome::CalendarSolid,
        TablesIconAlias::FILTERS_QUERY_BUILDER_CONSTRAINTS_NUMBER => FontAwesome::HashtagSolid,
        TablesIconAlias::FILTERS_QUERY_BUILDER_CONSTRAINTS_RELATIONSHIP => FontAwesome::ArrowsLeftRightSolid,
        TablesIconAlias::FILTERS_QUERY_BUILDER_CONSTRAINTS_SELECT => FontAwesome::SortSolid,
        TablesIconAlias::FILTERS_QUERY_BUILDER_CONSTRAINTS_TEXT => FontAwesome::FontSolid,
        'tables::filters.remove-all-button' => FontAwesome::XmarkSolid,
        'tables::grouping.collapse-button' => FontAwesome::AngleUpSolid,
        'tables::header-cell.sort-asc-button' => FontAwesome::AngleUpSolid,
        'tables::header-cell.sort-button' => FontAwesome::AngleDownSolid,
        'tables::header-cell.sort-desc-button' => FontAwesome::AngleDownSolid,
        'tables::reorder.handle' => FontAwesome::GripVerticalSolid,
        'tables::search-field' => FontAwesome::MagnifyingGlassSolid,

        'notifications::database.modal.empty-state' => FontAwesome::XmarkSolid,
        'notifications::notification.close-button' => FontAwesome::XmarkSolid,
        'notifications::notification.danger' => FontAwesome::CircleXmarkSolid,
        'notifications::notification.info' => FontAwesome::CircleInfoSolid,
        'notifications::notification.success' => FontAwesome::CircleCheckSolid,
        'notifications::notification.warning' => FontAwesome::CircleExclamationSolid,

        'actions::action-group' => FontAwesome::EllipsisVerticalSolid,
        'actions::create-action.grouped' => FontAwesome::PlusSolid,
        'actions::delete-action' => FontAwesome::TrashCanSolid,
        'actions::delete-action.grouped' => FontAwesome::TrashCanSolid,
        'actions::delete-action.modal' => FontAwesome::TrashCanSolid,
        'actions::detach-action' => FontAwesome::LinkSlashSolid,
        'actions::detach-action.modal' => FontAwesome::LinkSlashSolid,
        'actions::dissociate-action' => FontAwesome::LinkSlashSolid,
        'actions::dissociate-action.modal' => FontAwesome::LinkSlashSolid,
        'actions::edit-action' => FontAwesome::PenToSquareSolid,
        'actions::edit-action.grouped' => FontAwesome::PenToSquareSolid,
        'actions::export-action.grouped' => FontAwesome::DownloadSolid,
        'actions::force-delete-action' => FontAwesome::TrashCanSolid,
        'actions::force-delete-action.grouped' => FontAwesome::TrashCanSolid,
        'actions::force-delete-action.modal' => FontAwesome::TrashCanSolid,
        'actions::import-action.grouped' => FontAwesome::UploadSolid,
        'actions::modal.confirmation' => FontAwesome::TriangleExclamationSolid,
        'actions::replicate-action' => FontAwesome::CopySolid,
        'actions::replicate-action.grouped' => FontAwesome::CopySolid,
        'actions::restore-action' => FontAwesome::ArrowRotateLeftSolid,
        'actions::restore-action.grouped' => FontAwesome::ArrowRotateLeftSolid,
        'actions::restore-action.modal' => FontAwesome::ArrowRotateLeftSolid,
        'actions::view-action' => FontAwesome::EyeSolid,
        'actions::view-action.grouped' => FontAwesome::EyeSolid,

        'infolists::components.icon-entry.false' => FontAwesome::CircleXmarkSolid,
        'infolists::components.icon-entry.true' => FontAwesome::CircleCheckSolid,

        'badge.delete-button' => FontAwesome::XmarkSolid,
        'breadcrumbs.separator' => FontAwesome::AngleRightSolid,
        'breadcrumbs.separator.rtl' => FontAwesome::AngleLeftSolid,
        'modal.close-button' => FontAwesome::XmarkSolid,
        'pagination.first-button' => FontAwesome::AnglesLeftSolid,
        'pagination.first-button.rtl' => FontAwesome::AnglesRightSolid,
        'pagination.last-button' => FontAwesome::AnglesRightSolid,
        'pagination.last-button.rtl' => FontAwesome::AnglesLeftSolid,
        'pagination.next-button' => FontAwesome::AngleRightSolid,
        'pagination.next-button.rtl' => FontAwesome::AngleLeftSolid,
        'pagination.previous-button' => FontAwesome::AngleLeftSolid,
        'pagination.previous-button.rtl' => FontAwesome::AngleRightSolid,
        'section.collapse-button' => FontAwesome::AngleDownSolid,

        // Aliases from later Filament 4.x and 5.x releases. Font Awesome Free has no heading
        // (h1-h6) icons and none that tell the table and grid insert-before/after, delete-row/column
        // and toggle-header actions apart, so those keep Filament's own toolbar glyphs.
        // Forms
        'forms::components.builder.actions.edit' => FontAwesome::PenToSquareSolid,
        'forms::components.modal-table-select.actions.select' => FontAwesome::ArrowPointerSolid,
        'forms::components.rich-editor.panels.custom-block.delete-button' => FontAwesome::TrashCanSolid,
        'forms::components.rich-editor.panels.custom-block.edit-button' => FontAwesome::PenToSquareSolid,
        'forms::components.rich-editor.panels.custom-blocks.close-button' => FontAwesome::XmarkSolid,
        'forms::components.rich-editor.panels.merge-tags.close-button' => FontAwesome::XmarkSolid,
        'forms::components.text-input.actions.copy' => FontAwesome::CopySolid,
        'forms:components.rich-editor.toolbar.align-center' => FontAwesome::AlignCenterSolid,
        'forms:components.rich-editor.toolbar.align-end' => FontAwesome::AlignRightSolid,
        'forms:components.rich-editor.toolbar.align-justify' => FontAwesome::AlignJustifySolid,
        'forms:components.rich-editor.toolbar.align-start' => FontAwesome::AlignLeftSolid,
        'forms:components.rich-editor.toolbar.attach-files' => FontAwesome::PaperclipSolid,
        'forms:components.rich-editor.toolbar.blockquote' => FontAwesome::QuoteLeftSolid,
        'forms:components.rich-editor.toolbar.bold' => FontAwesome::BoldSolid,
        'forms:components.rich-editor.toolbar.bullet-list' => FontAwesome::ListUlSolid,
        'forms:components.rich-editor.toolbar.clear_formatting' => FontAwesome::TextSlashSolid,
        'forms:components.rich-editor.toolbar.code' => FontAwesome::CodeSolid,
        'forms:components.rich-editor.toolbar.code-block' => FontAwesome::FileCodeSolid,
        'forms:components.rich-editor.toolbar.custom-blocks' => FontAwesome::CubesSolid,
        'forms:components.rich-editor.toolbar.details' => FontAwesome::SquareCaretDownSolid,
        'forms:components.rich-editor.toolbar.grid' => FontAwesome::TableCellsLargeSolid,
        'forms:components.rich-editor.toolbar.grid_delete' => FontAwesome::TrashCanSolid,
        'forms:components.rich-editor.toolbar.highlight' => FontAwesome::HighlighterSolid,
        'forms:components.rich-editor.toolbar.horizontal-rule' => FontAwesome::MinusSolid,
        'forms:components.rich-editor.toolbar.italic' => FontAwesome::ItalicSolid,
        'forms:components.rich-editor.toolbar.lead' => FontAwesome::TextHeightSolid,
        'forms:components.rich-editor.toolbar.link' => FontAwesome::LinkSolid,
        'forms:components.rich-editor.toolbar.merge-tags' => FontAwesome::TagSolid,
        'forms:components.rich-editor.toolbar.ordered-list' => FontAwesome::ListOlSolid,
        'forms:components.rich-editor.toolbar.paragraph' => FontAwesome::ParagraphSolid,
        'forms:components.rich-editor.toolbar.redo' => FontAwesome::ArrowRotateRightSolid,
        'forms:components.rich-editor.toolbar.small' => FontAwesome::FontSolid,
        'forms:components.rich-editor.toolbar.strike' => FontAwesome::StrikethroughSolid,
        'forms:components.rich-editor.toolbar.subscript' => FontAwesome::SubscriptSolid,
        'forms:components.rich-editor.toolbar.superscript' => FontAwesome::SuperscriptSolid,
        'forms:components.rich-editor.toolbar.table' => FontAwesome::TableSolid,
        'forms:components.rich-editor.toolbar.table_delete' => FontAwesome::TrashCanSolid,
        'forms:components.rich-editor.toolbar.table_merge_cells' => FontAwesome::ObjectGroupSolid,
        'forms:components.rich-editor.toolbar.table_split_cell' => FontAwesome::ObjectUngroupSolid,
        'forms:components.rich-editor.toolbar.text-color' => FontAwesome::PaletteSolid,
        'forms:components.rich-editor.toolbar.underline' => FontAwesome::UnderlineSolid,
        'forms:components.rich-editor.toolbar.undo' => FontAwesome::ArrowRotateLeftSolid,
        // Panels
        'panels::auth.multi-factor.app.actions.disable' => FontAwesome::LockOpenSolid,
        'panels::auth.multi-factor.app.actions.disable.modal' => FontAwesome::LockOpenSolid,
        'panels::auth.multi-factor.app.actions.disable.notification' => FontAwesome::LockOpenSolid,
        'panels::auth.multi-factor.app.actions.regenerate-recovery-codes' => FontAwesome::ArrowsRotateSolid,
        'panels::auth.multi-factor.app.actions.regenerate-recovery-codes.modal' => FontAwesome::ArrowsRotateSolid,
        'panels::auth.multi-factor.app.actions.regenerate-recovery-codes.notification' => FontAwesome::KeySolid,
        'panels::auth.multi-factor.app.actions.set-up' => FontAwesome::ShieldHalvedSolid,
        'panels::auth.multi-factor.app.actions.set-up.modal' => FontAwesome::ShieldHalvedSolid,
        'panels::auth.multi-factor.app.actions.set-up.notification' => FontAwesome::ShieldHalvedSolid,
        'panels::auth.multi-factor.email.actions.disable' => FontAwesome::EnvelopeOpenSolid,
        'panels::auth.multi-factor.email.actions.disable.modal' => FontAwesome::EnvelopeOpenSolid,
        'panels::auth.multi-factor.email.actions.disable.notification' => FontAwesome::EnvelopeOpenSolid,
        'panels::auth.multi-factor.email.actions.set-up' => FontAwesome::EnvelopeCircleCheckSolid,
        'panels::auth.multi-factor.email.actions.set-up.modal' => FontAwesome::EnvelopeCircleCheckSolid,
        'panels::auth.multi-factor.email.actions.set-up.notification' => FontAwesome::EnvelopeCircleCheckSolid,
        'panels::sidebar.open-database-notifications-button' => FontAwesome::BellSolid,
        'panels::sub-navigation.mobile-menu.button' => FontAwesome::AngleDownSolid,
        'panels::user-menu.toggle-button' => FontAwesome::AngleDownSolid,
        // Query builder
        'query-builder::add-rule-action' => FontAwesome::PlusSolid,
        'query-builder::or-group.add-group-action' => FontAwesome::SquarePlusSolid,
        'query-builder::or-group.block' => FontAwesome::LayerGroupSolid,
        // Schema
        'schema::components.callout.danger' => FontAwesome::CircleXmarkSolid,
        'schema::components.callout.info' => FontAwesome::CircleInfoSolid,
        'schema::components.callout.success' => FontAwesome::CircleCheckSolid,
        'schema::components.callout.warning' => FontAwesome::TriangleExclamationSolid,
        'schema::components.tabs.dropdown-trigger-button' => FontAwesome::AngleDownSolid,
        'schema::components.tabs.more-tabs-button' => FontAwesome::EllipsisSolid,
        'schema::components.wizard.completed-step' => FontAwesome::CheckSolid,
        // Tables
        'tables::actions.column-manager' => FontAwesome::TableColumnsSolid,
        // Widgets
        'widgets::chart-widget.empty-state' => FontAwesome::ChartSimpleSolid,
        'widgets::chart-widget.filter' => FontAwesome::FilterSolid,
    ];

    /**
     * Kept from 1.x, where it limited the icons to Font Awesome Free. Every icon in the
     * enum is free now, so there is nothing left to do.
     */
    public function free(): static
    {
        return $this;
    }
}
