<x-guest-layout>
  <form action="{{ route('registerPost') }}" method="POST">
    <div class="w-100 vh-100 d-flex" style="align-items:center; justify-content:center; background-color:#F5F5F5;">
      <div class="w-25 vh-75 border p-4 bg-white shadow-lg" style="border-radius: 15px;">
        <div class="register_form">
          @error('over_name')
          <div class="text-danger">{{ $message }}</div>
          @enderror
          @error('under_name')
          <div class="text-danger">{{ $message }}</div>
          @enderror
          <div class="d-flex mt-2" style="justify-content:space-between">
            <div class="" style="width:140px">
              <label class="d-block m-0" style="font-size:13px" for="reg1">姓</label>
              <div class="border-bottom border-primary" style="width:140px;">
                <input type="text" style="width:140px;" class="border-0 over_name" name="over_name" id="reg1">
              </div>
            </div>
            <div class="" style="width:140px">
              <label class=" d-block m-0" style="font-size:13px" for="reg2">名</label>
              <div class="border-bottom border-primary" style="width:140px;">
                <input type="text" style="width:140px;" class="border-0 under_name" name="under_name" id="reg2" >
              </div>
            </div>
          </div>
          @error('over_name_kana')
          <div class="text-danger">{{ $message }}</div>
          @enderror
          @error('under_name_kana')
          <div class="text-danger">{{ $message }}</div>
          @enderror
          <div class="d-flex mt-2" style="justify-content:space-between">
            <div class="" style="width:140px">
              <label class="d-block m-0" style="font-size:13px" for="reg3">セイ</label>
              <div class="border-bottom border-primary" style="width:140px;">
                <input type="text" style="width:140px;" class="border-0 over_name_kana" name="over_name_kana" id="reg3">
              </div>
            </div>
            <div class="" style="width:140px">
              <label class="d-block m-0" style="font-size:13px" for="reg4">メイ</label>
              <div class="border-bottom border-primary" style="width:140px;">
                <input type="text" style="width:140px;" class="border-0 under_name_kana" name="under_name_kana" id="reg4">
              </div>
            </div>
          </div>
          <div class="mt-2">
            @error('mail_address')
            <div class="text-danger">{{ $message }}</div>
            @enderror
            <label class="m-0 d-block" style="font-size:13px" for="reg5">メールアドレス</label>
            <div class="border-bottom border-primary">
              <input type="mail" class="w-100 border-0 mail_address" name="mail_address" id="reg5">
            </div>
          </div>
        </div>
        <div class="mt-2">
          @error('sex')
          <div class="text-danger">{{ $message }}</div>
          @enderror
          <div class="d-flex justify-content-around">
            <div class="d-flex align-content-center">
              <input type="radio" name="sex" class="sex" value="1"  id="reg6">
              <label class="mb-0 ml-2" style="font-size:13px" for="reg6">男性</label>
            </div>
            <div class="d-flex align-content-center">
              <input type="radio" name="sex" class="sex" value="2"  id="reg7">
              <label class="mb-0 ml-2" style="font-size:13px" for="reg7">女性</label>
            </div>
            <div class="d-flex align-content-center">
              <input type="radio" name="sex" class="sex" value="3" id="reg8">
              <label class="mb-0 ml-2" style="font-size:13px" for="reg8">その他</label>
            </div>
          </div>
        </div>
        <div class="mt-2">
          @error('birth_day')
          <div class="text-danger">{{ $message }}</div>
          @enderror
          <label class="d-block m-0 aa" style="font-size:13px">生年月日</label>
          <div class="d-flex justify-content-center">
            <div class="ymd-se">
              <select class="old_year" name="old_year" id="ymd-select">
                <option value="none">-----</option>
                <option value="1985">1985</option>
                <option value="1986">1986</option>
                <option value="1987">1987</option>
                <option value="1988">1988</option>
                <option value="1989">1989</option>
                <option value="1990">1990</option>
                <option value="1991">1991</option>
                <option value="1992">1992</option>
                <option value="1993">1993</option>
                <option value="1994">1994</option>
                <option value="1995">1995</option>
                <option value="1996">1996</option>
                <option value="1997">1997</option>
                <option value="1998">1998</option>
                <option value="1999">1999</option>
                <option value="2000">2000</option>
                <option value="2001">2001</option>
                <option value="2002">2002</option>
                <option value="2003">2003</option>
                <option value="2004">2004</option>
                <option value="2005">2005</option>
                <option value="2006">2006</option>
                <option value="2007">2007</option>
                <option value="2008">2008</option>
                <option value="2009">2009</option>
                <option value="2010">2010</option>
              </select>
              <label style="font-size:13px">年</label>
            </div>
            <div class="ymd-se">
              <select class="old_month" name="old_month" id="ymd-select">
                <option value="none">-----</option>
                <option value="01">1</option>
                <option value="02">2</option>
                <option value="03">3</option>
                <option value="04">4</option>
                <option value="05">5</option>
                <option value="06">6</option>
                <option value="07">7</option>
                <option value="08">8</option>
                <option value="09">9</option>
                <option value="10">10</option>
                <option value="11">11</option>
                <option value="12">12</option>
              </select>
              <label style="font-size:13px">月</label>
            </div>
            <div class="ymd-se">
              <select class="old_day" name="old_day" id="ymd-select">
                <option value="none">-----</option>
                <option value="01">1</option>
                <option value="02">2</option>
                <option value="03">3</option>
                <option value="04">4</option>
                <option value="05">5</option>
                <option value="06">6</option>
                <option value="07">7</option>
                <option value="08">8</option>
                <option value="09">9</option>
                <option value="10">10</option>
                <option value="11">11</option>
                <option value="12">12</option>
                <option value="13">13</option>
                <option value="14">14</option>
                <option value="15">15</option>
                <option value="16">16</option>
                <option value="17">17</option>
                <option value="18">18</option>
                <option value="19">19</option>
                <option value="20">20</option>
                <option value="21">21</option>
                <option value="22">22</option>
                <option value="23">23</option>
                <option value="24">24</option>
                <option value="25">25</option>
                <option value="26">26</option>
                <option value="27">27</option>
                <option value="28">28</option>
                <option value="29">29</option>
                <option value="30">30</option>
                <option value="31">31</option>
              </select>
              <label style="font-size:13px">日</label>
            </div>
          </div>
        </div>
        <div class="mt-2">
          @error('role')
          <div class="text-danger">{{ $message }}</div>
          @enderror
          <label class="d-block m-0" style="font-size:13px">役職</label>
          <div class="d-flex justify-content-between">
            <input type="radio" name="role" class="admin_role role" value="1" id="reg9">
            <label style="font-size:13px" for="reg9">教師(国語)</label>
            <input type="radio" name="role" class="admin_role role" value="2" id="reg10">
            <label style="font-size:13px" for="reg10">教師(数学)</label>
            <input type="radio" name="role" class="admin_role role" value="3" id="reg11">
            <label style="font-size:13px" for="reg11">教師(英語)</label>
            <input type="radio" name="role" class="other_role role" value="4" id="reg14">
            <label style="font-size:13px" class="other_role" for="reg14">生徒</label>
          </div>
        </div>
        <div class="select_teacher d-none">
          <label class="d-block m-0" style="font-size:13px">選択科目</label>
          @foreach($subjects as $subject)
          <div class="">
            <input type="checkbox" name="subject[]" value="{{ $subject->id }} " id="reg_{{$subject->id}}">
            <label for="reg_{{$subject->id}}">{{ $subject->subject }}</label>
          </div>
          @endforeach
        </div>
        <div class="mt-2">
          @error('password')
          <div class="text-danger">{{ $message }}</div>
          @enderror
          <label class="d-block m-0" style="font-size:13px" for="reg12">パスワード</label>
          <div class="border-bottom border-primary">
            <input type="password" class="border-0 w-100 password" name="password" id="reg12">
          </div>
        </div>
        <div class="mt-2">
          @error('password_confirmation')
          <div class="text-danger">{{ $message }}</div>
          @enderror
          <label class="d-block m-0" style="font-size:13px" for="reg13">確認用パスワード</label>
          <div class="border-bottom border-primary">
            <input type="password" class="border-0 w-100 password_confirmation" name="password_confirmation" id="reg13">
          </div>
        </div>
        <div class="mt-3 text-right">
          <input type="submit" class="btn btn-primary register_btn" disabled value="新規登録" onclick="return confirm('登録してよろしいですか？')">
        </div>
        <div class="text-center">
          <a href="{{ route('loginView') }}">ログイン</a>
        </div>
      </div>
      {{ csrf_field() }}
    </div>
  </form>
  </div>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
  <script src="{{ asset('js/register.js') }}" rel="stylesheet"></script>
</x-guest-layout>
