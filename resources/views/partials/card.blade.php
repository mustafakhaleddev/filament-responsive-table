@php
    $recordKey = $this->getTableRecordKey($record);
    $title = $config->resolveCardTitle($record);
    $actions = $config->shouldShowRecordActions()
        ? $this->getResponsiveTableRecordActions($record)
        : [];
    $showBulkSelection = $config->shouldShowBulkSelection() && $this->getTable()->isSelectionEnabled();
    $recordUrl = $this->getResponsiveTableRecordUrl($record);
    $isClickable = filled($recordUrl);
    $hasHeader = filled($title) || $showBulkSelection;
@endphp

<div
    wire:key="fi-responsive-table-card-{{ $recordKey }}"
    @class([
        'fi-responsive-table-card',
        'fi-responsive-table-card-clickable' => $isClickable,
    ])
>
    @if ($isClickable)
        <a
            href="{{ $recordUrl }}"
            class="fi-responsive-table-card-stretched-link"
            aria-label="{{ is_string($title) ? $title : __('filament-tables::table.buttons.open_record.label', ['record' => $recordKey]) }}"
        ></a>
    @endif

    @if ($hasHeader)
        <div class="fi-responsive-table-card-header">
            @if ($showBulkSelection)
                <input
                    aria-label="{{ __('filament-tables::table.fields.bulk_select_record.label', ['key' => $recordKey]) }}"
                    type="checkbox"
                    value="{{ $recordKey }}"
                    x-on:click.stop="toggleSelectedRecord(@js($recordKey))"
                    x-bind:checked="isRecordSelected(@js($recordKey)) ? 'checked' : null"
                    class="fi-checkbox-input fi-responsive-table-card-checkbox"
                />
            @endif

            @if (filled($title))
                <div class="fi-responsive-table-card-title">
                    {{ $title }}
                </div>
            @endif
        </div>
    @endif

    @if (count($columns))
        <dl class="fi-responsive-table-card-body">
            @foreach ($columns as $column)
                @include('filament-responsive-table::partials.field', [
                    'column' => $column,
                    'record' => $record,
                ])
            @endforeach
        </dl>
    @endif

    @if (count($actions))
        <div class="fi-responsive-table-card-footer">
            @foreach ($actions as $action)
                {{ $action }}
            @endforeach
        </div>
    @endif
</div>
