<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;


class ProjectController extends Controller
{
    public function index(Request $request){
        return response()->json(
            $request->user()->projects()->latest()->get()
        );
    }

    public function store(Request $request){
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $project = $request->user()->projects()->create($validated);

        return response()->json([
            'message' => 'Project created successfully',
            'project' => $project,
        ],201);

    }

    public function show(Request $request,$id)
    {
        $project = $request->user()
                ->projects()
                ->where('id',$id)
                ->firstOrFail();
        
        return response()->json($project);
    }

    public function update(Request $request,$id)
    {
        $project = $request->user()
                ->projects()
                ->where('id',$id)
                ->firstOrFail();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $project->update($validated);

        return response()->json([
            'message' => 'Project updated successfully',
            'project' => $project,
        ]);


    }

    public function destroy(Request $request,$id)
    {
        $project = $request->user()
                ->projects()
                ->where('id',$id)
                ->firstOrfail();

        $project->delete();

        return response()->json([
            'message' => 'Project Deleted Successfully',
        ]);
    }


}
