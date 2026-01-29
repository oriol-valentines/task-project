<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Mostrar todas las tareas
    public function index()
    {
        $tasks = Task::all();
        return response()->json($tasks);
    }

    // Mostrar usuario de una tarea específica
    public function user($id)
    {
        $task = Task::findOrFail($id);
        return response()->json([
            'task' => $task,
            'user' => $task->user
        ]);
    }
}
