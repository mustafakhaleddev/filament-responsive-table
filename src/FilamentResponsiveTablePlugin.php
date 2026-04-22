<?php

namespace Wezlo\FilamentResponsiveTable;

use Filament\Contracts\Plugin;
use Filament\Panel;

class FilamentResponsiveTablePlugin implements Plugin
{
    protected ?string $defaultBreakpoint = null;

    protected ?bool $defaultShowRecordActions = null;

    protected ?bool $defaultShowBulkSelection = null;

    public static function make(): static
    {
        return app(static::class);
    }

    public function getId(): string
    {
        return 'filament-responsive-table';
    }

    public function register(Panel $panel): void {}

    public function boot(Panel $panel): void {}

    public function defaultBreakpoint(string $breakpoint): static
    {
        $this->defaultBreakpoint = $breakpoint;

        return $this;
    }

    public function getDefaultBreakpoint(): ?string
    {
        return $this->defaultBreakpoint;
    }

    public function defaultShowRecordActions(bool $condition = true): static
    {
        $this->defaultShowRecordActions = $condition;

        return $this;
    }

    public function getDefaultShowRecordActions(): ?bool
    {
        return $this->defaultShowRecordActions;
    }

    public function defaultShowBulkSelection(bool $condition = true): static
    {
        $this->defaultShowBulkSelection = $condition;

        return $this;
    }

    public function getDefaultShowBulkSelection(): ?bool
    {
        return $this->defaultShowBulkSelection;
    }

    public static function current(): ?static
    {
        try {
            return filament()->getCurrentOrDefaultPanel()->getPlugin('filament-responsive-table');
        } catch (\Throwable) {
            return null;
        }
    }
}
