<div
    @if($eventClickEnabled)
        wire:click.stop="onEventClick('{{ $event['id']  }}')"
    @endif
    class="event bg-white rounded border py-2 px-3 cursor-pointer">

    <p class="fs-sm">
        {{ $event['title'] }}
    </p>
    <p class="mt-2 fs-sm">
        {{ $event['description'] ?? 'No description' }}
    </p>
</div>
