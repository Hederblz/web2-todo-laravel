<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TodoList;
use App\Models\Task;

class TodoController extends Controller
{
    public function index(Request $request)
    {
        // Busca as listas do usuário logado, já trazendo as tarefas junto (Eager Loading)
        $todoLists = $request->user()->todoLists()->with('tasks')->get();
        
        return view('dashboard', compact('todoLists'));
    }

    public function storeList(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        
        $request->user()->todoLists()->create([
            'name' => $request->name
        ]);

        return back();
    }

    public function storeTask(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'todo_list_id' => 'required|exists:todo_lists,id',
        ]);

        // Garante que a lista pertence a este usuário por segurança
        $list = $request->user()->todoLists()->findOrFail($request->todo_list_id);

        $request->user()->tasks()->create([
            'title' => $request->title,
            'todo_list_id' => $list->id,
            'is_completed' => false,
        ]);

        return back();
    }

    public function toggleTask(Request $request, Task $task)
    {
        // Garante que o usuário só altere a própria tarefa
        if ($task->user_id === $request->user()->id) {
            $task->update(['is_completed' => !$task->is_completed]);
        }
        return back();
    }
}