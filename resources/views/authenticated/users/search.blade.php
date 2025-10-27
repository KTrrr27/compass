<x-sidebar>
<!--<p>ユーザー検索</p>-->
<div class="search_content w-100 d-flex">
  <div class="reserve_users_area" style="background-color: #F5F5F5;">
    @foreach($users as $user)
    <div class="border one_person shadow m-1 rounded" style="background-color: #fff;">
      <a href="{{ route('user.profile', ['id' => $user->id]) }}" class="user_card rounded p-3">
        <div class="mb-2">
          <span>ID : </span><span class="font-weight-bold">{{ $user->id }}</span>
        </div>
        <div class="mb-2"><span>名前 : </span>
            <span style="color: #03AAD2;"  class="font-weight-bold">{{ $user->over_name }}</span>
            <span style="color: #03AAD2;"  class="font-weight-bold">{{ $user->under_name }}</span>
        </div>
        <div class="mb-2">
          <span>カナ : </span>
          <span class="font-weight-bold">({{ $user->over_name_kana }}</span>
          <span class="font-weight-bold">{{ $user->under_name_kana }})</span>
        </div>
        <div class="mb-2">
          @if($user->sex == 1)
          <span>性別 : </span><span class="font-weight-bold">男</span>
          @elseif($user->sex == 2)
          <span>性別 : </span><span class="font-weight-bold">女</span>
          @else
          <span>性別 : </span><span class="font-weight-bold">その他</span>
          @endif
        </div>
        <div class="mb-2">
          <span>生年月日 : </span><span class="font-weight-bold">{{ $user->birth_day }}</span>
        </div>
        <div class="mb-2">
          @if($user->role == 1)
          <span>権限 : </span><span class="font-weight-bold">教師(国語)</span>
          @elseif($user->role == 2)
          <span>権限 : </span><span class="font-weight-bold">教師(数学)</span>
          @elseif($user->role == 3)
          <span>権限 : </span><span class="font-weight-bold">講師(英語)</span>
          @else
          <span>権限 : </span><span class="font-weight-bold">生徒</span>
          @endif
        </div>
        <div class="mb-2">
          @if($user->role == 4)
          <span>選択科目 :</span>
            @foreach($user->subjects as $subject)
            <span class="font-weight-bold">{{ $subject->subject }}</span>
            @endforeach
          @endif
        </div>
      </a>
      </div>
    @endforeach
  </div>
  <div class="search_area w-25 p-4">
    <div class="">
      <p>検索</p>
      <div>
        <input type="text" class="free_word rounded w-100 p-3 border-0 pointer" name="keyword" placeholder="キーワードを検索" form="userSearchRequest" style="background-color: #E0E5E9;">
      </div>
      <div class=" d-flex flex-column mt-3">
        <lavel>カテゴリ</lavel>
        <select form="userSearchRequest" name="category" class=" col-5 p-2 border-0 rounded pointer" style="background-color: #E0E5E9;">
          <option value="name">名前</option>
          <option value="id">社員ID</option>
        </select>
      </div>
      <div class=" d-flex flex-column mt-3">
        <label>並び替え</label>
        <select name="updown" form="userSearchRequest"  class=" col-5 p-2 border-0 rounded pointer" style="background-color: #E0E5E9;">
          <option value="ASC">昇順</option>
          <option value="DESC">降順</option>
        </select>
      </div>
      <div class="">
        <p class="m-0 mt-3 mb-2 pb-2 search_conditions border-bottom border-dark"><span>検索条件の追加</span>
        <span class="toggle_icon float-right"><svg version="1.1" id="レイヤー_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 24 24" width="24px" height="24px" style="enable-background:new 0 0 24 24;" xml:space="preserve">
            <style type="text/css">.st0{fill:none;}</style>
            <path class="st0" d="M24,24H0V0h24V24z"/>
            <path d="M16.6,8.6L12,13.2L7.4,8.6L6,10l6,6l6-6L16.6,8.6z"/>
          </svg>
        </span></p>
        <div class="search_conditions_inner">
          <div class=" d-flex flex-column mt-3">
          <label>性別</label>
          <div>
            <label class="pointer" for="sea1">男</label><input class="pointer" id="sea1" type="radio" name="sex" value="1" form="userSearchRequest">
            <label class="pointer" for="sea2">女</label><input class="pointer" id="sea2" type="radio" name="sex" value="2" form="userSearchRequest">
            <label class="pointer" for="sea3">その他</label><input class="pointer" id="sea3" type="radio" name="sex" value="3" form="userSearchRequest">
          </div>
          </div>
          <div class=" d-flex flex-column mt-3 pointer">
            <label>権限</label>
            <select name="role" form="userSearchRequest" class="engineer col-5 p-2 border-0 rounded pointer" style="background-color: #E0E5E9;">
              <option selected disabled>----</option>
              <option value="1">教師(国語)</option>
              <option value="2">教師(数学)</option>
              <option value="3">教師(英語)</option>
              <option value="4" class="">生徒</option>
            </select>
          </div>
          <div class="selected_engineer d-flex flex-column mt-3">
            <label>選択科目</label>
            <div class="d-flex flex-row">
              @foreach($subjects as $subject)
              <div class=" mr-2">
                <label class="pointer" for="subject_{{ $subject->id }}">{{ $subject->subject }}</label>
                <input class="pointer" form="userSearchRequest" type="checkbox" name="subject[]" value="{{ $subject->id }}" id="subject_{{ $subject->id }}">
              </div>
              @endforeach
            </div>
          </div>
        </div>
      </div>
      <div>
        <input class="btn w-100 text-light btn-s mb-2" style="background-color: #03AAD2;" type="submit" name="search_btn" value="検索" form="userSearchRequest">
      </div>
      <div>
        <input class="btn w-100 btn-s" style="color: #03AAD2;" type="reset" value="リセット" form="userSearchRequest">
      </div>
    </div>
    <form action="{{ route('user.show') }}" method="get" id="userSearchRequest"></form>
  </div>
</div>
</x-sidebar>
