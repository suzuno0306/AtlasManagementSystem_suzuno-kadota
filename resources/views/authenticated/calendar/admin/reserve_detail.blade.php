<x-sidebar>
    <div class="reserve_detail_page">
        <div class="reserve_detail_area">

            <p class="reserve_detail_title">
                <span>{{ \Carbon\Carbon::parse($date)->format('Y年m月d日') }}</span>
                <span class="ml-3">{{ $part }}部</span>
            </p>

            <div class="reserve_detail_card">
                <table class="reserve_detail_table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>名前</th>
                            <th>場所</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($reservePersons as $reservePerson)
                            @foreach($reservePerson->users as $user)
                                <tr>
                                    <td>{{ $user->id }}</td>
                                    <td>{{ $user->over_name }}{{ $user->under_name }}</td>
                                    <td>リモート</td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-sidebar>
