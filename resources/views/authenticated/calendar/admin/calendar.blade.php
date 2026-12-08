<x-sidebar>
<div class="reserve_confirm_page">
    <div class="reserve_confirm_card">
        <div class="reserve_confirm_title">
            {{ $calendar->getTitle() }}
        </div>

        {!! $calendar->render() !!}

    </div>
</div>
</x-sidebar>
