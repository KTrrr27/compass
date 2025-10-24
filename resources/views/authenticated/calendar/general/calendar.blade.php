<x-sidebar>
<div class="vh-100 pt-5" style="background:#ECF1F6;">
  <div class="border w-75 m-auto pt-5 pb-5" style="border-radius:5px; background:#FFF;">
    <div class=" m-auto border" style="width:90%;">

      <p class="text-center">{{ $calendar->getTitle() }}</p>
      <div class="calendar_table">
        {!! $calendar->render() !!}
      </div>
    </div>
    <div class="text-right m-auto" style="width: 90%;">
      <input type="submit" class="btn btn-primary mt-4" value="予約する" form="reserveParts">
    </div>
  </div>
</div>
</x-sidebar>
