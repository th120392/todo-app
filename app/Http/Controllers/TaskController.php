<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Task;
use App\Http\Requests\TaskRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Models\Category;

class TaskController extends Controller
{
    /**
     * タスク一覧
     */
    public function index(Request $request): View
    {
        $query = Task::with('category')->where('status', false);

        if ($request->filled('keyword')) {
            $query->where(
                'name',
                'like',
                '%' . $request->input('keyword') . '%'
            );
        }

        $tasks = $query
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        $doneTasks = Task::with('category')
    ->where('status', true)
    ->orderBy('updated_at', 'desc')
    ->get();
     
        $categories = Category::all();
       return view('tasks.index', compact('tasks', 'doneTasks', 'categories'));
    }

    /**
     * タスク追加
     */
    public function store(TaskRequest $request): RedirectResponse
    {
        Task::create([
            'name' => $request->validated('name'),
            'status' => false,
        ]);

        return redirect()
            ->route('tasks.index')
            ->with('message', 'タスクを追加しました。');
    }

    /**
     * タスク編集画面
     */
    public function edit(Task $task): View
{
    $categories = Category::all();

    return view('tasks.edit', compact('task', 'categories'));
}
    /**
     * タスク更新
     */
    public function update(TaskRequest $request, Task $task): RedirectResponse
{
    $task->name = $request->validated('name');
    $task->category_id = $request->validated('category_id');
    $task->save();

    return redirect()->route('tasks.index')->with('message', 'タスクを更新しました。');
}
    /**
     * タスクをゴミ箱に移動
     */
    public function destroy(Task $task): RedirectResponse
    {
        $task->delete();

        return redirect()
            ->route('tasks.index')
            ->with('message', 'タスクをゴミ箱に移動しました。');
    }

    /**
     * タスク完了
     */
    public function complete(Task $task): RedirectResponse
    {
        $task->status = true;
        $task->save();

        return redirect()
            ->route('tasks.index')
            ->with('message', 'タスクを完了にしました。');
    }

    /**
     * ゴミ箱一覧
     */
    public function trash(): View
    {
        $tasks = Task::onlyTrashed()
            ->orderBy('deleted_at', 'desc')
            ->get();

        return view('tasks.trash', compact('tasks'));
    }

    /**
     * タスクを復元
     */
    public function restore(string $task): RedirectResponse
    {
        $task = Task::onlyTrashed()->findOrFail($task);
        $task->restore();

        return redirect()
            ->route('tasks.trash')
            ->with('message', 'タスクを復元しました。');
    }

    /**
     * タスクを完全削除
     */
    public function forceDelete(string $task): RedirectResponse
    {
        $task = Task::onlyTrashed()->findOrFail($task);
        $task->forceDelete();

        return redirect()
            ->route('tasks.trash')
            ->with('message', 'タスクを完全に削除しました。');
    }
}