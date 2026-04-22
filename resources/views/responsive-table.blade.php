@php
    $config = $this->getResponsiveTableConfiguration();
    $breakpoint = $config->getBreakpoint();
    $columns = $this->getResponsiveTableCardColumns();
    $isLoaded = $this->isTableLoaded();
    $records = $isLoaded ? $this->getTableRecords() : null;
    $hasRecords = $isLoaded && $records !== null && count($records);
    $isPaginated = $records instanceof \Illuminate\Contracts\Pagination\Paginator
        || $records instanceof \Illuminate\Contracts\Pagination\CursorPaginator;
@endphp

<div class="fi-responsive-table" data-breakpoint="{{ $breakpoint }}">
    <div class="fi-responsive-table-desktop">
        {{ $this->getTable()->render() }}
    </div>

    <div class="fi-responsive-table-cards">
        @if ($hasRecords)
            <div class="fi-responsive-table-cards-list">
                @foreach ($records as $record)
                    @include($config->getCardView(), [
                        'record' => $record,
                        'columns' => $columns,
                        'config' => $config,
                    ])
                @endforeach
            </div>

            @if ($isPaginated)
                <div class="fi-responsive-table-cards-pagination">
                    <x-filament::pagination :paginator="$records" />
                </div>
            @endif
        @endif
    </div>
</div>
