<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TaskController extends Controller
{
    // ── INDEX — Read all tasks via Stored Procedure ─────────────────────────────
    public function index(Request $request): View
    {
        $userId  = Auth::id();
        $status  = $request->get('status', '');
        $perPage = 10;
        $page    = max(1, (int) $request->get('page', 1));
        $offset  = ($page - 1) * $perPage;

        // Call stored procedure
        $tasks = DB::select('CALL sp_get_user_tasks(?, ?, ?, ?)', [
            $userId,
            $status ?: null,
            $perPage,
            $offset,
        ]);

        // Task statistics via stored procedure
        $stats = DB::select('CALL sp_task_statistics(?)', [$userId]);
        $stats = $stats[0] ?? (object)[
            'total'       => 0,
            'pending'     => 0,
            'in_progress' => 0,
            'done'        => 0,
            'overdue'     => 0,
        ];

        // Total count for pagination (use view)
        $totalQuery = DB::table('vw_active_tasks')
            ->where('user_id', $userId);

        if ($status) {
            $totalQuery->where('status', $status);
        }

        $total     = $totalQuery->count();
        $lastPage  = (int) ceil($total / $perPage);

        return view('tasks.index', compact('tasks', 'stats', 'status', 'page', 'lastPage', 'total'));
    }

    // ── CREATE — Show form ──────────────────────────────────────────────────────
    public function create(): View
    {
        return view('tasks.create');
    }

    // ── STORE — Insert via Stored Procedure ─────────────────────────────────────
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'deadline'    => ['nullable', 'date', 'after_or_equal:today'],
        ]);

        // Call stored procedure with OUT parameters
        DB::statement('CALL sp_create_task(?, ?, ?, ?, @task_id, @error)', [
            Auth::id(),
            $validated['title'],
            $validated['description'] ?? null,
            $validated['deadline']    ?? null,
        ]);

        $result = DB::select('SELECT @task_id AS task_id, @error AS error')[0];

        if ($result->error) {
            return back()
                ->withInput()
                ->with('error', $result->error);
        }

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task created successfully!');
    }

    // ── SHOW — Single task via View ─────────────────────────────────────────────
    public function show(int $id): View
    {
        $task = DB::table('vw_active_tasks')
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->first();

        abort_if(! $task, 404, 'Task not found.');

        // Audit logs for this task
        $auditLogs = DB::table('task_audit_logs')
            ->where('task_id', $id)
            ->orderByDesc('logged_at')
            ->limit(20)
            ->get();

        return view('tasks.show', compact('task', 'auditLogs'));
    }

    // ── EDIT — Pre-filled form ──────────────────────────────────────────────────
    public function edit(int $id): View
    {
        $task = Task::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('tasks.edit', compact('task'));
    }

    // ── UPDATE — Update via Stored Procedure ────────────────────────────────────
    public function update(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status'      => ['required', 'in:pending,in_progress,done'],
            'deadline'    => ['nullable', 'date'],
        ]);

        // Call update stored procedure
        DB::statement('CALL sp_update_task(?, ?, ?, ?, ?, ?, @affected, @error)', [
            $id,
            Auth::id(),
            $validated['title'],
            $validated['description'] ?? null,
            $validated['status'],
            $validated['deadline']    ?? null,
        ]);

        $result = DB::select('SELECT @affected AS affected, @error AS error')[0];

        if ($result->error) {
            return back()
                ->withInput()
                ->with('error', $result->error);
        }

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task updated successfully!');
    }

    // ── DESTROY — Soft-delete via Stored Procedure ──────────────────────────────
    public function destroy(int $id): RedirectResponse
    {
        DB::statement('CALL sp_delete_task(?, ?, @affected, @error)', [
            $id,
            Auth::id(),
        ]);

        $result = DB::select('SELECT @affected AS affected, @error AS error')[0];

        if ($result->error) {
            return back()->with('error', $result->error);
        }

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task deleted successfully!');
    }
}