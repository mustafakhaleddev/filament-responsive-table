<?php

namespace Wezlo\FilamentResponsiveTable\Concerns;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Wezlo\FilamentResponsiveTable\ResponsiveTableConfiguration;

trait HasResponsiveTable
{
    protected ?ResponsiveTableConfiguration $cachedResponsiveTableConfiguration = null;

    public function responsiveTable(ResponsiveTableConfiguration $configuration): ResponsiveTableConfiguration
    {
        return $configuration;
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            $this->getTabsContentComponent(),
            View::make('filament-responsive-table::responsive-table'),
        ]);
    }

    public function getResponsiveTableConfiguration(): ResponsiveTableConfiguration
    {
        if ($this->cachedResponsiveTableConfiguration !== null) {
            return $this->cachedResponsiveTableConfiguration;
        }

        $configuration = ResponsiveTableConfiguration::make();

        $breakpoint = $this->getResponsiveBreakpointShortcut();

        if (filled($breakpoint)) {
            $configuration->breakpoint($breakpoint);
        }

        return $this->cachedResponsiveTableConfiguration = $this->responsiveTable($configuration);
    }

    protected function getResponsiveBreakpointShortcut(): ?string
    {
        if (! property_exists($this, 'responsiveBreakpoint')) {
            return null;
        }

        $value = $this->responsiveBreakpoint;

        return is_string($value) ? $value : null;
    }

    /**
     * @return array<int, \Filament\Tables\Columns\Column>
     */
    public function getResponsiveTableCardColumns(): array
    {
        return $this->getResponsiveTableConfiguration()->getVisibleCardColumns($this->getTable());
    }

    public function getResponsiveTableRecordUrl(Model $record): ?string
    {
        return $this->getTable()->getRecordUrl($record);
    }

    /**
     * @return array<int, Action|ActionGroup>
     */
    public function getResponsiveTableRecordActions(Model $record): array
    {
        return array_reduce(
            $this->getTable()->getRecordActions(),
            static function (array $carry, Action|ActionGroup $action) use ($record): array {
                $action = $action->getClone();

                if (! $action instanceof BulkAction) {
                    $action->record($record);
                }

                if ($action->isHidden()) {
                    return $carry;
                }

                $carry[] = $action;

                return $carry;
            },
            initial: [],
        );
    }
}
