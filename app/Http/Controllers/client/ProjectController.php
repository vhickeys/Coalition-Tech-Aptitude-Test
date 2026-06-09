<?php
namespace App\Http\Controllers\client;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request as HttpRequest;

class ProjectController extends Controller
{
    public function index()
    {
        return view('client.projects.index');
    }

    public function store(HttpRequest $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:projects,name'
        ]);

        Project::create([
            'name' => $request->name,
        ]);

        return redirect()->route('homepage')->with('status', 'Project created successfully!');
    }
}
