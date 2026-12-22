
@extends('layouts.app')

@section('title', 'タスクの編集')

@section('content')
    <h1 class="page-title">タスクを編集する</h1>

    <div class="card">
        <form action="{{ route('tasks.update', $task->id) }}" method="post">
            @csrf
            @method('PUT')

            <label for="name">タスク名</label>
            <input
                type="text"
                name="name"
                id="name"
                value="{{ old('name', $task->name) }}"
            >

            @error('name')
                <p class="error">{{ $message }}</p>
            @enderror

            <label for="due_date">期限</label>
            <input
                type="date"
                name="due_date"
                id="due_date"
                value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}"
            >

            <label for="category_id">カテゴリ</label>
            <select name="category_id" id="category_id">
                <option value="">未設定</option>

                @foreach ($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        {{ old('category_id', $task->category_id) == $category->id ? 'selected' : '' }}
                    >
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            @error('category_id')
                <p class="error">{{ $message }}</p>
            @enderror

            <div class="form-actions">
                <button type="submit" class="btn-accent">更新する</button>
                <a href="{{ route('tasks.index') }}" class="btn-link">一覧に戻る</a>
            </div>
        </form>

        <form action="{{ route('tasks.complete', $task->id) }}" method="post">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn-success">完了にする</button>
        </form>

        <p class="muted">
            登録：{{ $task->created_at->format('Y/m/d H:i') }} ／
            更新：{{ $task->updated_at->format('Y/m/d H:i') }}
        </p>
    </div>
@endsection