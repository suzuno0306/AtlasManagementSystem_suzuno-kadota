<x-sidebar>
<div class="board_area w-100 border m-auto d-flex">
  <div class="post_view w-75 mt-5">
  @foreach($posts as $post)
  <div class="post_area border w-75 m-auto p-3">
      <p style="font-size:12px; color:#999999;"><span>{{ $post->user->over_name }}</span><span class="ml-3">{{ $post->user->under_name }}</span>さん</p>
      <p><a style="color:#000000; font-weight:bold; font-size:14px;" href="{{ route('post.detail', ['id' => $post->id]) }}">{{ $post->post_title }}</a></p>
@foreach($post->subCategories as $sub_category)
    <span style="background-color:#00a9cc; color:#fff; font-size:12px; padding:4px 8px; border-radius:5px;">
        {{ $sub_category->sub_category }}
    </span>
@endforeach
      <div class="post_bottom_area d-flex justify-content-end">
        <div class="d-flex post_status">
          <div class="mr-5" style="color:#999999;">
            <i class="fa fa-comment"></i><span class="">{{ $post->commentCounts($post->id) }}</span>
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
  <div class="other_area border w-25">
    <div class="border m-4">
      <div class="mb-3">
    <a href="{{ route('post.input') }}" class="btn w-100" style="background-color:#00a9cc; color:#fff; border-radius:8px; font-size:14px;">投稿</a>
</div>
      <div class="d-flex mb-3">
    <input type="text" placeholder="キーワードを検索" name="keyword" form="postSearchRequest" style="width:70%; min-width:0; border:1px solid #ddd; border-radius:6px 0 0 6px; padding:8px; font-size:12px; background:transparent;">
    <input type="submit" value="検索" form="postSearchRequest" style="width:30%; background-color:#00a9cc; color:#fff; border:none; border-radius:0 6px 6px 0; font-size:12px; cursor:pointer;">
</div>
      <div class="d-flex mb-3">
    <input type="submit" name="like_posts" class="category_btn" value="いいねした投稿" form="postSearchRequest" style="width:49%; background-color:#E58EAE; color:#fff; border:none; border-radius:6px; padding:8px 0; font-size:12px; cursor:pointer; margin-right:2%;">
    <input type="submit" name="my_posts" class="category_btn" value="自分の投稿" form="postSearchRequest" style="width:49%; background-color:#EBB858; color:#fff; border:none; border-radius:6px; padding:8px 0; font-size:12px; cursor:pointer;">
</div>
     <p style="font-size:14px; color:#555; margin-bottom:10px;">カテゴリー検索</p>
<ul style="list-style:none; padding:0;">
    @foreach($categories as $category)
    <li>
        <div class="main_categories d-flex justify-content-between align-items-center" category_id="{{ $category->id }}" style="font-size:14px; color:#555; border-bottom:1px solid #aaa; padding:8px 0; cursor:pointer;">
            <span>{{ $category->main_category }}</span>
            <i class="fas fa-chevron-down category_arrow"></i>
        </div>
        <div class="category_num{{ $category->id }}" style="display:none; padding:0 15px;">
            @foreach($category->subCategories as $sub_category)
            <a href="{{ route('post.show', ['category_word' => $sub_category->id]) }}" style="display:block; font-size:12px; color:#555; border-bottom:1px solid #aaa; padding:10px 0;">{{ $sub_category->sub_category }}</a>
            @endforeach
        </div>
    </li>
    @endforeach
</ul>
    </div>
  </div>
  <form action="{{ route('post.show') }}" method="get" id="postSearchRequest"></form>
</div>
</x-sidebar>
