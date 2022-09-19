<div
    @if($eventClickEnabled)
        wire:click.stop="onEventClick('{{ $event['id']  }}')"
    @endif
    class="{{ Wa\LivewireCalendar\LivewireCalendarHelpers::event_class($event)  }}">

    <p class="fs-sm">
        {{ $event['title'] }}
    </p>
    <p class="mt-2 fs-sm">
        {{ $event['description'] ?? 'No description' }}
    </p>
</div>
