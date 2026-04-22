<?php

namespace Wezlo\FilamentResponsiveTable;

use Closure;
use Filament\Tables\Columns\Column;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;

class ResponsiveTableConfiguration
{
    public const ALLOWED_BREAKPOINTS = ['sm', 'md', 'lg', 'xl', '2xl'];

    protected ?string $breakpoint = null;

    /** @var array<int, string>|null */
    protected ?array $onlyColumns = null;

    /** @var array<int, string>|null */
    protected ?array $exceptColumns = null;

    protected ?Closure $cardTitleUsing = null;

    protected ?bool $showRecordActions = null;

    protected ?bool $showBulkSelection = null;

    protected ?string $cardView = null;

    public static function make(): static
    {
        return app(static::class);
    }

    public function breakpoint(string $breakpoint): static
    {
        if (! in_array($breakpoint, self::ALLOWED_BREAKPOINTS, strict: true)) {
            throw new \InvalidArgumentException(sprintf(
                'Responsive table breakpoint [%s] is invalid. Allowed values: %s.',
                $breakpoint,
                implode(', ', self::ALLOWED_BREAKPOINTS),
            ));
        }

        $this->breakpoint = $breakpoint;

        return $this;
    }

    /**
     * @param  array<int, string>  $columns
     */
    public function only(array $columns): static
    {
        $this->onlyColumns = $columns;

        return $this;
    }

    /**
     * @param  array<int, string>  $columns
     */
    public function except(array $columns): static
    {
        $this->exceptColumns = $columns;

        return $this;
    }

    public function cardTitle(Closure $callback): static
    {
        $this->cardTitleUsing = $callback;

        return $this;
    }

    public function showRecordActions(bool $condition = true): static
    {
        $this->showRecordActions = $condition;

        return $this;
    }

    public function showBulkSelection(bool $condition = true): static
    {
        $this->showBulkSelection = $condition;

        return $this;
    }

    public function cardView(string $view): static
    {
        $this->cardView = $view;

        return $this;
    }

    public function getBreakpoint(): string
    {
        if ($this->breakpoint !== null) {
            return $this->breakpoint;
        }

        $plugin = FilamentResponsiveTablePlugin::current();

        if ($plugin && filled($plugin->getDefaultBreakpoint())) {
            return $plugin->getDefaultBreakpoint();
        }

        return config('filament-responsive-table.breakpoint', 'md');
    }

    public function shouldShowRecordActions(): bool
    {
        if ($this->showRecordActions !== null) {
            return $this->showRecordActions;
        }

        $plugin = FilamentResponsiveTablePlugin::current();

        if ($plugin && $plugin->getDefaultShowRecordActions() !== null) {
            return $plugin->getDefaultShowRecordActions();
        }

        return (bool) config('filament-responsive-table.show_record_actions', true);
    }

    public function shouldShowBulkSelection(): bool
    {
        if ($this->showBulkSelection !== null) {
            return $this->showBulkSelection;
        }

        $plugin = FilamentResponsiveTablePlugin::current();

        if ($plugin && $plugin->getDefaultShowBulkSelection() !== null) {
            return $plugin->getDefaultShowBulkSelection();
        }

        return (bool) config('filament-responsive-table.show_bulk_selection', false);
    }

    public function getCardView(): string
    {
        return $this->cardView ?? 'filament-responsive-table::partials.card';
    }

    /**
     * @return array<int, Column>
     */
    public function getVisibleCardColumns(Table $table): array
    {
        return $this->filterCardColumns($table->getVisibleColumns());
    }

    /**
     * @param  array<int, Column>  $columns
     * @return array<int, Column>
     */
    public function filterCardColumns(array $columns): array
    {
        if ($this->onlyColumns !== null) {
            $allowed = $this->onlyColumns;
            $columns = array_filter(
                $columns,
                static fn (Column $column): bool => in_array($column->getName(), $allowed, strict: true),
            );
        }

        if ($this->exceptColumns !== null) {
            $excluded = $this->exceptColumns;
            $columns = array_filter(
                $columns,
                static fn (Column $column): bool => ! in_array($column->getName(), $excluded, strict: true),
            );
        }

        return array_values($columns);
    }

    public function resolveCardTitle(Model $record): string|Htmlable|null
    {
        if ($this->cardTitleUsing === null) {
            return null;
        }

        return ($this->cardTitleUsing)($record);
    }
}
