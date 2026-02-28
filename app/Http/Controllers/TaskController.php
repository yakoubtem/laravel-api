<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
        public function index()
    {
        $tasks = Task::all();  

        return response()->json([
            'message' => 'Tasks retrieved successfully',
            'tasks' => $tasks
        ], 200);
    }

    public function store(StoreTaskRequest $request)
    {
        // $validatedData = request()->validate([
        //     'title'=> 'required|string|max:50',
        //     'description'=>'nullable',
        //     'priority'=>'required|integer|between:1,5'
        // ]); nkhadmo b form request tsema ndiro validation f form request w n3ayto lih hna
        $task = Task::create($request->validated()); // $request->validated() dir return validated data li 3mlna lih validation f StoreTaskRequest
        return response()->json([
            'message' => 'Task created successfully',
            'task' => $task
        ], 201);
    }
    public function update(UpdateTaskRequest $request, $id)
    {

        $task = Task::findOrFail($id); //if else exeption handling

        // $validatedData = $request->validate([
        //     'title'=> 'sometimes|required|string|max:50',
        //     'description'=>'sometimes|nullable',
        //     'priority'=>'sometimes|required|integer|between:1,5'
        // ]);
        $task->update($request->validated());

        return response()->json([
            'message' => 'Task updated successfully',
            'task' => $task
        ], 200);
    }

    public function show($id)
    {
        $task = Task::findOrFail($id);

        return response()->json([
            'task' => $task
        ], 200);
    }
    public function destroy($id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return response()->json([
            'message' => 'Task deleted successfully'
        ], 200);
    }
    public function showUser($id){
        $task = Task::findOrfail($id);
        $user = $task->user ;
        return response()->json([
            'message' => 'User retrieved successfully',
            'data' => $user
        ],200);
    }

    function addCategoriesToTask(Request $request ,$task_id)
    {
        $task = Task::findOrFail($task_id);   
        $task->categories()->attach($request->category_id);
        return response()->json([
            'message' => 'Category added to task successfully',
        ], 200);
    }

    function getTaskCategories($task_id)
    {
        $task = Task::findOrFail($task_id);   
        $categories = $task->categories;
        return response()->json([
            'message' => 'Categories retrieved successfully',
            'data' => $categories
        ], 200);
    }
}
