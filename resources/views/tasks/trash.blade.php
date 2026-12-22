
@extends('layouts.app')

@section('title', 'ゴミ箱')

@section('content')

    <h1 class="page-title">ゴミ箱</h1>

    <div class="card">

        @if ($tasks->isEmpty())

            <p class="empty">ゴミ箱は空です。</p>

        @else

            <table>
                <thead>
                    <tr>
                        <th>タスク名</th>
                        <th>削除日時</th>
                        <th>操作</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($tasks as $task)
                        <tr>
                            <td>{{ $task->name }}</td>

                            <td>
                                {{ $task->deleted_at->format('Y/m/d H:i') }}
                            </td>

                            <td class="actions">

                                {{-- 復元ボタン --}}
                                <form action="{{ route('tasks.restore', $task->id) }}"
                                      method="post">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="btn-success btn-sm">
                                        復元
                                    </button>
                                </form>

                                {{-- 完全削除ボタン --}}
                                <form action="{{ route('tasks.forceDelete', $task->id) }}"
                                      method="post"
                                      onsubmit="return confirm('完全に削除しますか？');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-danger btn-sm">
                                        完全削除
                                    </button>
                                </form>

                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        @endif

    </div>

    <a href="{{ route('tasks.index') }}" class="btn">
        タスク一覧に戻る
    </a>

@endsection
