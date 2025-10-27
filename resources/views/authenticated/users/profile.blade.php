<x-sidebar>
<div class="vh-100 border p-3">
  <span>{{ $user->over_name }}</span><span>{{ $user->under_name }}さんのプロフィール</span>
  <div class="top_area w-75 m-auto pt-5 ">
    <div class="user_status p-3 shadow">
      <p>名前 : <span>{{ $user->over_name }}</span><span class="ml-1">{{ $user->under_name }}</span></p>
      <p>カナ : <span>{{ $user->over_name_kana }}</span><span class="ml-1">{{ $user->under_name_kana }}</span></p>
      <p>性別 : @if($user->sex == 1)<span>男</span>@else<span>女</span>@endif</p>
      <p>生年月日 : <span>{{ $user->birth_day }}</span></p>
      <div>選択科目 :
        @foreach($user->subjects as $subject)
        <span>{{ $subject->subject }}</span>
        @endforeach
      </div>
      <div class="">
        @can('admin')
        <span class="subject_edit_btn" style="color: #34C2E5;">選択科目の編集<span class="toggle_icon">
        <svg width="12" height="12" viewBox="0 0 671 428" fill="none" xmlns="http://www.w3.org/2000/svg">
        <line y1="-55" x2="483.543" y2="-55" transform="matrix(0.694401 0.719589 -0.694401 0.719589 0 79.1548)" stroke="#34C2E5" stroke-width="110"/>
        <line y1="-55" x2="483.543" y2="-55" transform="matrix(0.694401 -0.719589 0.694401 0.719589 335.228 427.155)" stroke="#34C2E5" stroke-width="110"/>
        </svg>
        </span>
      </span>
        <div class="subject_inner">
          <form action="{{ route('user.edit') }}" method="post" class=" d-flex align-content-center">
            @foreach($subject_lists as $subject_list)
            <div class=" d-flex align-content-center m-2">
              <label class="m-0 align-content-center pointer" style="line-height: 1.5;" for="subject_{{ $subject_list->id }}">{{ $subject_list->subject }}</label>
              <input class=" pointer" type="checkbox" name="subjects[]" value="{{ $subject_list->id }}" id="subject_{{ $subject_list->id }}">
            </div>
            @endforeach
            <input type="submit" value="登録" class="btn btn-primary">
            <input type="hidden" name="user_id" value="{{ $user->id }}">
            {{ csrf_field() }}
          </form>
        </div>
        @endcan
      </div>
    </div>
  </div>
</div>

</x-sidebar>
