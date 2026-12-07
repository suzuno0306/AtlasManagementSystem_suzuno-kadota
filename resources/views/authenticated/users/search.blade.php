<x-sidebar>
<p>ユーザー検索</p>
<div class="search_content w-100 d-flex">
  <div class="reserve_users_area">
    @foreach($users as $user)
    <div class="one_person">
      <div>
        <span>ID : </span><span>{{ $user->id }}</span>
      </div>
      <div><span>名前 : </span>
        <a href="{{ route('user.profile', ['id' => $user->id]) }}">
          <span>{{ $user->over_name }}</span>
          <span>{{ $user->under_name }}</span>
        </a>
      </div>
      <div>
        <span>カナ : </span>
        <span>({{ $user->over_name_kana }}</span>
        <span>{{ $user->under_name_kana }})</span>
      </div>
      <div>
        @if($user->sex == 1)
        <span>性別 : </span><span>男</span>
        @elseif($user->sex == 2)
        <span>性別 : </span><span>女</span>
        @else
        <span>性別 : </span><span>その他</span>
        @endif
      </div>
      <div>
        <span>生年月日 : </span><span>{{ $user->birth_day }}</span>
      </div>
      <div>
        @if($user->role == 1)
        <span>権限 : </span><span>教師(国語)</span>
        @elseif($user->role == 2)
        <span>権限 : </span><span>教師(数学)</span>
        @elseif($user->role == 3)
        <span>権限 : </span><span>講師(英語)</span>
        @else
        <span>権限 : </span><span>生徒</span>
        @endif
      </div>
      <div>
        @if($user->role == 4)
        <span>選択科目 :</span>
	@foreach($user->subjects as $subject)
	<span>{{ $subject->subject }}</span>
	@endforeach
        @endif
      </div>
    </div>
    @endforeach
  </div>
  <div class="search_area w-25">
    <div class="search_form_inner">

        <p class="search_heading">検索</p>

        <div class="search_item">
            <input type="text" class="free_word" name="keyword" placeholder="キーワードを検索" form="userSearchRequest">
        </div>

        <div class="search_item">
            <label>カテゴリ</label>
            <select form="userSearchRequest" name="category">
    <option value="name" {{ request('category', 'name') == 'name' ? 'selected' : '' }}>名前</option>
    <option value="id" {{ request('category') == 'id' ? 'selected' : '' }}>社員ID</option>
</select>
        </div>

        <div class="search_item">
            <label>並び替え</label>
            <select name="updown" form="userSearchRequest">
    <option value="ASC" {{ request('updown', 'ASC') == 'ASC' ? 'selected' : '' }}>昇順</option>
    <option value="DESC" {{ request('updown') == 'DESC' ? 'selected' : '' }}>降順</option>
</select>
        </div>

        <div class="search_detail">
            <p class="m-0 search_conditions">
                <span>検索条件の追加</span>
                <span class="search_arrow"></span>
            </p>

            <div class="search_conditions_inner">
                <div class="search_item">
                    <label>性別</label>
                    <span>男</span><input type="radio" name="sex" value="1" form="userSearchRequest">
                    <span>女</span><input type="radio" name="sex" value="2" form="userSearchRequest">
                    <span>その他</span><input type="radio" name="sex" value="3" form="userSearchRequest">
                </div>

                <div class="search_item">
                    <label>権限</label>
                    <select name="role" form="userSearchRequest" class="engineer">
                        <option selected disabled>----</option>
                        <option value="1">教師（国語）</option>
                        <option value="2">教師（数学）</option>
                        <option value="3">教師（英語）</option>
                        <option value="4">生徒</option>
                    </select>
                </div>

                <div class="selected_engineer search_item">
                    <label>選択科目</label>
                    @foreach($subjects as $subject)
                    <label class="subject_option">
                        <input type="checkbox" name="subjects[]" value="{{ $subject->id }}" form="userSearchRequest">
                        {{ $subject->subject }}
                    </label>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="search_button_area">
            <input type="submit" class="user_search_btn" name="search_btn" value="検索" form="userSearchRequest">
        </div>

        <div class="reset_button_area">
    <a href="{{ route('user.show') }}" class="user_reset_btn">リセット</a>
</div>

    </div>
    <form action="{{ route('user.show') }}" method="get" id="userSearchRequest"></form>
  </div>
</div>
</x-sidebar>
