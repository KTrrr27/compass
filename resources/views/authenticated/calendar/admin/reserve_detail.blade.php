<x-sidebar>
<div class="vh-100 d-flex" style="align-items:center; justify-content:center;">
  <div class="w-50 m-auto h-75">
    <p><span>{{\Carbon\Carbon::parse($date)->format('Y年m月d日')}}</span><span class="ml-3">{{$part}}部</span></p>
    <div class=" h-auto border bg-white rounded">
      <table class=" m-1" style="width: 99%;">
        <tr class="text-center text-white" style="background-color: #03AAD2;">
          <th class="w-25">ID</th>
          <th class="w-25">名前</th>
          <th class="w-25">場所</th>
        </tr>
        @foreach($reservePersons as $reserve)
          @foreach($reserve->users as $user)
          <tr class="text-center serve_detail mt-1">
            <td class="w-25">{{$user->id}}</td>
            <td class="w-25">{{$user->over_name}}{{$user->under_name}}</td>
            <td class="w-25">リモート</td>
          </tr>
          @endforeach
        @endforeach
      </table>
    </div>
  </div>
</div>
</x-sidebar>
