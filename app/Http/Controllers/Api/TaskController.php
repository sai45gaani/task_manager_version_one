<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Task;

class TaskController extends Controller
{
    public function index(Request $request,$projectId){
        $project = $request->user()
                ->projects()
                ->where('id',$projectId)
                ->firstOrFail();

        return response()->json(
            $project->tasks()->latest()->get()
        );
    }

    public function store(Request $request,$projectId)
    {
        $project = $request->user()
                ->projects()
                ->where('id',$projectId)
                ->firstOrFail();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'in:pending,completed',
            'due_date' => 'nullable|date',
        ]);

        $task = $project->tasks()->create($validated);

        return response()->json([
            'message' => 'Task created successfully',
            'task' => $task,
        ],201);
    }

    public function update(Request $request,$taskId)
    {
        $task = Task::whereHas('project',function ($query) use ($request) {
            $query->where('user_id', $request->user()->id);
        })->where('id',$taskId)->firstOrFail();

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'in:pending,completed',
            'due_date' => 'nullable|date',
        ]);

        $task->update($validated);

        return response()->json([
            'messagae' => 'Task updated successfully',
            'task' => $task,
        ]);
    }

    public function destroy(Request $request,$taskId)
    {
        $task = Task::whereHas('project',function ($query) use ($request){
            $query->where('user_id',$request->user()->id);
        })->where('id',$taskId)->firstOrFail();

        $task->delete();

        return response()->json([
            'message' => 'Task Deleted Successfully',
        ]);

    }

    


}
