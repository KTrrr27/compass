<x-sidebar>
  <div class="vh-100 d-flex">
    <div class="w-50 mt-5">
      <div class="m-3 detail_container rounded">
        <div class="p-3">
          <div class="detail_inner_head">
            <div>
            @error('post_title')
            <div class="text-danger">{{$message}}</div>
            @enderror
            @foreach($post->subCategory as $subCategory)
            <p class="def-text sub-text mb-0 p-1 float-left">{{ $subCategory->sub_category}}</p>
            @endforeach
          </div>
          @if (Auth::user()->id == $post->user_id)
          <div>
            <span class="edit-modal-open btn btn-primary" post_title="{{ $post->post_title }}" post_body="{{ $post->post }}" post_id="{{ $post->id }}">編集</span>
            <span class="delete-modal-open btn btn-danger" post_id="{{ $post->id }}">削除</span>
          </div>
          @endif
        </div>

        <div class="contributor d-flex">
          <p>
            <span>{{ $post->user->over_name }}</span>
            <span>{{ $post->user->under_name }}</span>
            さん
          </p>
          <span class="ml-5">{{ $post->created_at }}</span>
        </div>
        <div class="detsail_post_title">{{ $post->post_title }}</div>
        @error('post_body')
        <div class="text-danger">{{$message}}</div>
        @enderror
        <div class="mt-3 detsail_post">{{ $post->post }}</div>
      </div>
      <div class="p-3">
        <div class="comment_container">
          <span class="">コメント</span>
          @foreach($post->postComments as $comment)
          <div class="comment_area border-top">
            <p>
              <span>{{ $comment->commentUser($comment->user_id)->over_name }}</span>
              <span>{{ $comment->commentUser($comment->user_id)->under_name }}</span>さん
            </p>
            <p>{{ $comment->comment }}</p>
          </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
  <div class="w-50 p-3">
    <div class="comment_container border m-5 rounded">
      <div class="comment_area p-3">
        @error('comment')
        <div class="text-danger">{{ $message }}</div>
        @enderror
        <p class="m-0">コメントする</p>
        <textarea class="w-100" name="comment" form="commentRequest"></textarea>
        <input type="hidden" name="post_id" form="commentRequest" value="{{ $post->id }}">
        <div class="d-flex justify-content-lg-end">
          <input type="submit" class="btn btn-primary" form="commentRequest" value="投稿">
        </div>
        <form action="{{ route('comment.create') }}" method="post" id="commentRequest">{{ csrf_field() }}</form>
      </div>
    </div>
  </div>
</div>
<div class="modal js-modal">
  <div class="modal__bg js-modal-close"></div>
  <div class="modal__content">
    <form action="{{ route('post.edit') }}" method="post">
      <div class="w-100">
        <div class="modal-inner-title w-50 m-auto">
          <input type="text" name="post_title" placeholder="タイトル" class="w-100">
        </div>
        <div class="modal-inner-body w-50 m-auto pt-3 pb-3">
          <textarea placeholder="投稿内容" name="post_body" class="w-100"></textarea>
        </div>
        <div class="w-50 m-auto edit-modal-btn d-flex">
          <a class="js-modal-close btn btn-danger d-inline-block" href="">閉じる</a>
          <input type="hidden" class="edit-modal-hidden" name="post_id" value="">
          <input type="submit" class="btn btn-primary d-block" value="編集">
        </div>
      </div>
      {{ csrf_field() }}
    </form>
  </div>
</div>
<!--編集用のモーダルを引用して削除モーダル作成-->
<!--<div class="modal delete-js-modal">
  <div class="modal__bg js-modal-close"></div>
  <div class="modal__content">
    <form class="delete-form" method="get">
      <div class="w-100">
        <div class="modal-inner-body w-50 m-auto pt-3 pb-3">
          <p>削除してよろしいですか？</p>
        </div>
        <div class="w-50 m-auto delete-modal-btn d-flex">
          <a class="js-modal-close btn btn-outline-primary d-inline-block" href="">キャンセル</a>
          <input type="hidden" class="delete-modal-hidden" name="post_id" value="">
          <input type="submit" class="btn btn-primary d-block" value="OK">
        </div>
      </div>
    </form>
  </div>
</div>-->
</x-sidebar>
