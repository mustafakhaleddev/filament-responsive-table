@php
    $column->record($record);
    $column->recordKey($this->getTableRecordKey($record));
    $column->rowLoop($loop);
    $column->inline();
@endphp

<div class="fi-responsive-table-card-field">
    <dt class="fi-responsive-table-card-field-label">
        {{ $column->getLabel() }}
    </dt>
    <dd class="fi-responsive-table-card-field-value">
        {!! $column->toHtml() !!}
    </dd>
</div>
