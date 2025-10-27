<x-sidebar>
<div class="board_area w-100 m-auto d-flex">
  <div class="post_view w-75 mt-5">
    <!--<p class="w-75 m-auto">投稿一覧</p>-->
    @foreach($posts as $post)
    <div class="post_area border w-75 m-auto p-3 position-relative">
      <p class="text-secondary"><span>{{ $post->user->over_name }}</span><span class="ml-3">{{ $post->user->under_name }}</span>さん</p>
      <a class="font-weight-bold text-body d-block pb-3 post_link" href="{{ route('post.detail', ['id' => $post->id]) }}">{{ $post->post_title }}</a>
      @foreach($post->subCategory as $subCategory)
      <p class="def-text sub-text mb-0 p-1">{{ $subCategory->sub_category}}</p>
      @endforeach
      <div class="post_bottom_area d-flex icon_item">
        <div class="d-flex post_status">
          <div class="mr-5">
            <i class="fa fa-comment"></i><span class="comment_counts{{ $post->id }}">{{ $post->postComments->count() }}</span>
          </div>
          <div>
            @if(Auth::user()->is_Like($post->id))
            <p class="m-0"><i class="fas fa-heart un_like_btn" post_id="{{ $post->id }}"></i><span class="like_counts{{ $post->id }}">{{ $like->likeCounts($post->id) }}</span></p>
            @else
            <p class="m-0"><i class="fas fa-heart like_btn" post_id="{{ $post->id }}"></i><span class="like_counts{{ $post->id }}">{{ $like->likeCounts($post->id) }}</span></p>
            @endif
          </div>
        </div>
      </div>
    </div>
    @endforeach
  </div>
  <div class="other_area w-25">
    <div class=" m-5">
      <div class=""><a class="def-text p-2 mb-3 d-inline-block w-100 btn-s" href="{{ route('post.input') }}">投稿</a></div>
      <div class=" mb-3 d-flex">
        <input class="p-2 ser_key col-8" type="text" placeholder="キーワードを検索" name="keyword" form="postSearchRequest">
        <input class="def-text p-2 ser_sub col-4 btn-s" type="submit" value="検索" form="postSearchRequest">
      </div>
      <div class=" mb-3 d-flex">
        <input type="submit" name="like_posts" class="category_btn def-text bg-danger-pink p-2 col-6 l_post btn-s" value="いいねした投稿" form="postSearchRequest">
        <input type="submit" name="my_posts" class="category_btn def-text p-2 col-6 m_post btn-s" value="自分の投稿" form="postSearchRequest">
      </div>
      <p>カテゴリー検索</p>
      <ul>
        @foreach($categories as $category)
        <li class="main_categories border_cate m-3 pointer" category_id="{{ $category->id }}" >
          <span>{{ $category->main_category }}</span>
          <span class="toggle_icon float-right"><svg version="1.1" id="レイヤー_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 24 24" width="24px" height="24px" style="enable-background:new 0 0 24 24;" xml:space="preserve">
            <style type="text/css">.st0{fill:none;}</style>
            <path class="st0" d="M24,24H0V0h24V24z"/>
            <path d="M16.6,8.6L12,13.2L7.4,8.6L6,10l6,6l6-6L16.6,8.6z"/>
          </svg>
        </span></li>
          @foreach($category->subCategories as $sub)
          <li class=" border_cate sub_categories category_num{{ $category->id }}"><a class=" text-body pointer" href="{{ route('post.show' ,['category_word' => $sub->sub_category]) }}">{{ $sub->sub_category }}</a></li>
          @endforeach
        @endforeach
      </ul>
    </div>
  </div>
  <form action="{{ route('post.show') }}" method="get" id="postSearchRequest"></form>
</div>
</x-sidebar>
