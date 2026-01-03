<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $pagination = $this->getPagination($request);

        $tasks = Task::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->skip($pagination['offset'])
            ->take($pagination['limit'])
            ->get();

        $total = Task::where('user_id', $userId)->count();

        return $this->paginatedResponse(
            $tasks,
            $total,
            $pagination['page'],
            $pagination['limit'],
            'Tasks retrieved successfully'
        );
    }

    public function store(CreateTaskRequest $request)
    {
        $task = Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status ?? 'pending',
            'user_id' => $request->user()->id,
        ]);

        return $this->successResponse($task, 'Task created successfully', 201);
    }

    public function show(Request $request, $id)
    {
        $userId = $request->user()->id;

        $task = Task::where('id', $id)
            ->where('user_id', $userId)
            ->first();

        if (!$task) {
            return $this->errorResponse('Task not found', 404);
        }

        return $this->successResponse($task, 'Task retrieved successfully');
    }

    public function update(UpdateTaskRequest $request, $id)
    {
        $userId = $request->user()->id;

        $task = Task::where('id', $id)
            ->where('user_id', $userId)
            ->first();

        if (!$task) {
            return $this->errorResponse('Task not found', 404);
        }

        if ($request->has('title')) {
            $task->title = $request->title;
        }
        if ($request->has('description')) {
            $task->description = $request->description;
        }
        if ($request->has('status')) {
            $task->status = $request->status;
        }

        $task->save();

        return $this->successResponse($task, 'Task updated successfully');
    }

    public function destroy(Request $request, $id)
    {
        $userId = $request->user()->id;

        $task = Task::where('id', $id)
            ->where('user_id', $userId)
            ->first();

        if (!$task) {
            return $this->errorResponse('Task not found', 404);
        }

        $task->delete();

        return $this->successResponse(null, 'Task deleted successfully');
    }
}
