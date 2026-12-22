@extends('layouts.app')

@section('title', 'タスク一覧')

@section('content')
    <h1 class="page-title">今日は何をする？</h1>
 <div class="card">
        <form action="{{ route('tasks.store') }}" method="post">
            @csrf
            <div class="form-row">
    <input
        type="text"
        name="name"
        value="{{ old('name') }}"
        placeholder="洗濯物をたたむ..."
    >

    <select name="category_id">
        <option value="">カテゴリを選択</option>

        @foreach ($categories as $category)
            <option value="{{ $category->id }}"
                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    <button type="submit">追加する</button>
</div>
            @error('name')
                <p class="error">{{ $message }}</p>
            @enderror
        </form>
    </div>
    <div class="card">
        <form action="{{ route('tasks.index') }}" method="get">
            <div class="form-row">
                <input
                    type="text"
                    name="keyword"
                    value="{{ request('keyword') }}"
                    placeholder="タスクを検索..."
                >
                <button type="submit">検索</button>
            </div>
        </form>
    </div>
    <p class="muted">登録件数：{{ $tasks->count() }} 件</p>
    @if ($tasks->isEmpty())
        <p class="empty">未完了のタスクはありません。</p>
    @else
    <table>
        <thead>
            <tr>
                <th>タスク</th>
                <th>登録日時</th>
                <th>カテゴリ</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($tasks as $task)
                <tr>
                    <td>{{ $task->name }}</td>
<td class="muted">{{ $task->created_at->format('Y/m/d H:i') }}</td>
<td>{{ $task->category?->name ?? '未設定' }}</td>
<td class="actions">
                        <form action="{{ route('tasks.complete', $task->id) }}" method="post">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-success btn-sm">完了</button>
                        </form>

                        <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-accent btn-sm">編集</a>

                        <form action="{{ route('tasks.destroy', $task->id) }}" method="post"
                              onsubmit="return confirm('「{{ $task->name }}」を削除します。よろしいですか？');">

                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger btn-sm">削除</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    {{-- ページネーション --}}
<div class="pagination">

    {{-- 前のページ --}}
    @if ($tasks->onFirstPage())
        <span class="disabled">前へ</span>
    @else
        <a href="{{ $tasks->appends(request()->query())->previousPageUrl() }}">
            前へ
        </a>
    @endif

    {{-- ページ番号 --}}
    @for ($page = 1; $page <= $tasks->lastPage(); $page++)
        @if ($page == $tasks->currentPage())
            <span class="current">{{ $page }}</span>
        @else
            <a href="{{ $tasks->appends(request()->query())->url($page) }}">
                {{ $page }}
            </a>
        @endif
    @endfor

    {{-- 次のページ --}}
    @if ($tasks->hasMorePages())
        <a href="{{ $tasks->appends(request()->query())->nextPageUrl() }}">
            次へ
        </a>
    @else
        <span class="disabled">次へ</span>
    @endif

</div>

    {{-- 完了済みタスク一覧 --}}
    @if ($doneTasks->isNotEmpty())
        <h2 class="page-title" style="margin-top: 48px;">
            完了したタスク
        </h2>

        <table>
            <tbody>
                @foreach ($doneTasks as $task)
                    <tr>
                        <td class="done">{{ $task->name }}</td>
                        <td class="actions">
                            <form action="{{ route('tasks.destroy', $task->id) }}" method="post"
                                  onsubmit="return confirm('本当に削除しますか？');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger btn-sm">削除</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <p style="text-align: center; margin-top: 24px;">
    <a href="{{ route('tasks.trash') }}">
        ゴミ箱を見る
    </a>
</p>

@endsection
