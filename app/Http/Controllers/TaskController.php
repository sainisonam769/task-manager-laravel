<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TaskController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Dashboard
    public function index(Request $request)
    {
        $tasks = Task::where('user_id', auth()->id());

        if ($request->status !== null && $request->status !== '') {
            $tasks->where('status', $request->status);
        }

        $tasks = $tasks->orderBy('id', 'desc')->paginate(5);

        return view('tasks.index', compact('tasks'));
    }

    // Create Page
    public function create()
    {
        return view('tasks.create');
    }

    // Store Task
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|min:3',
            'due_date' => 'required|date'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ]);
        }

        Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status ?? 0,
            'due_date' => $request->due_date,
            'user_id' => auth()->id()
        ]);

        return response()->json([
            'success' => true
        ]);
    }

    // Edit Page
    public function edit($id)
    {
        $task = Task::findOrFail($id);

        if ($task->user_id != auth()->id()) {
            return redirect()->route('tasks.index');
        }

        return view('tasks.edit', compact('task'));
    }

    // Update Task
    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);

        if ($task->user_id != auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ]);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|min:3',
            'due_date' => 'required|date'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ]);
        }

        $task->update([
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status ?? 0,
            'due_date' => $request->due_date
        ]);

        return response()->json([
            'success' => true
        ]);
    }

    // Delete Task
    public function destroy($id)
    {
        $task = Task::findOrFail($id);

        if ($task->user_id == auth()->id()) {
            $task->delete();
        }

        return response()->json([
            'success' => true
        ]);
    }

    // Toggle Status
    public function toggleStatus($id)
    {
        $task = Task::findOrFail($id);

        if ($task->user_id != auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Not allowed'
            ]);
        }

        $task->status = $task->status == 1 ? 0 : 1;
        $task->save();

        return response()->json([
            'success' => true,
            'status' => $task->status
        ]);
    }
}