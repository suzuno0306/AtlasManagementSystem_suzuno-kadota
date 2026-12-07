<x-sidebar>
<div class="reserve_setting_page">
  <div class="reserve_setting_card">
    <div class="reserve_setting_title">
        {{ $calendar->getTitle() }}
    </div>
    {!! $calendar->render() !!}
    <div class="reserve_setting_button text-right">
      <input type="submit" class="btn btn-primary" value="登録" form="reserveSetting" onclick="return confirm('登録してよろしいですか？')">
    </div>
  </div>
</div>
</x-sidebar>
