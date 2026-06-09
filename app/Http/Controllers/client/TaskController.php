<?php
namespace App\Http\Controllers\client;

use App\Http\Controllers\Controller;
use App\Http\Requests\TaskRequestForm;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $projects = Project::all();

        $tasks = Task::with('project')
            ->when(request('project'), function ($query) {
                $query->where('project_id', request('project'));
            })
            ->orderBy('priority', 'asc')
            ->get();

        return view('client.tasks.index', compact('tasks', 'projects'));
    }

    public function store(TaskRequestForm $request)
    {
        $maximum_priority = Task::max('priority') ?? 0;

        Task::create([
            'name' => $request->name,
            'project_id' => $request->project_id,
            'priority' => $maximum_priority + 1,
        ]);

        return back()->with('status', 'Task created successfully!');
    }

    public function edit(Task $task)
    {
        $projects = Project::all();

        return view('client.tasks.edit', compact('task', 'projects'));
    }

    public function update(TaskRequestForm $request, Task $task)
    {
        $task->update([
            'name' => $request->name,
            'project_id' => $request->project_id,
        ]);

        return redirect()->route('homepage')
            ->with('status', 'Task updated successfully!');
    }

    public function reorder(Request $request)
    {
        foreach ($request->order as $index => $id) {
            Task::where('id', $id)->update([
                'priority' => $index + 1,
            ]);
        }

        return response()->json(['status' => true]);
    }

    public function destroy(Request $request)
    {
        $task = Task::findOrFail($request->taskId);
        $task->delete();

        return redirect()->back()->with('status', 'Task Deleted Successfully!');
    }
}
