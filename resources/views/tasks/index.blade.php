<x-app-layout>
    @push('styles')
    <style>
        /* ── Filter Bar ─────────────────────────────────────── */
        .filter-bar {
            display: flex;
            align-items: center;
            gap: .75rem;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
        }
        .filter-btn {
            padding: .4rem 1rem;
            border-radius: 999px;
            font-size: .8rem;
            font-weight: 700;
            border: 1.5px solid var(--slate-200);
            background: #fff;
            color: var(--slate-600);
            cursor: pointer;
            text-decoration: none;
            transition: all .15s;
            letter-spacing: .02em;
        }
        .filter-btn:hover { border-color: var(--blue-300); color: var(--blue-700); }
        .filter-btn.active {
            background: var(--blue-600);
            border-color: var(--blue-600);
            color: #fff;
        }

        /* ── Table ──────────────────────────────────────────── */
        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: .875rem;
        }
        thead th {
            padding: .75rem 1rem;
            text-align: left;
            font-size: .75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: var(--slate-500);
            background: var(--slate-50);
            border-bottom: 1px solid var(--slate-200);
            white-space: nowrap;
        }
        tbody tr {
            border-bottom: 1px solid var(--slate-100);
            transition: background .12s;
        }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: var(--blue-50); }
        tbody td {
            padding: .9rem 1rem;
            color: var(--slate-700);
            vertical-align: middle;
        }

        .task-title {
            font-weight: 700;
            color: var(--slate-900);
            max-width: 280px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .task-title a {
            color: inherit;
            text-decoration: none;
        }
        .task-title a:hover { color: var(--blue-700); }

        .deadline-text { font-family: var(--font-mono); font-size: .8rem; }
        .deadline-overdue { color: #dc2626; font-weight: 700; }
        .deadline-soon    { color: #d97706; font-weight: 600; }
        .deadline-ok      { color: var(--slate-500); }

        .actions { display: flex; gap: .4rem; align-items: center; }

        /* ── Empty State ─────────────────────────────────────── */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--slate-500);
        }
        .empty-icon { font-size: 3.5rem; margin-bottom: .75rem; }
        .empty-title { font-size: 1.1rem; font-weight: 700; color: var(--slate-700); margin-bottom: .4rem; }
        .empty-desc  { font-size: .875rem; margin-bottom: 1.5rem; }

        /* ── Pagination ──────────────────────────────────────── */
        .pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: .75rem;
            padding: 1rem 1.5rem;
            border-top: 1px solid var(--slate-100);
            font-size: .85rem;
            color: var(--slate-500);
        }
        .pagination-links { display: flex; gap: .3rem; }
        .page-link {
            padding: .35rem .7rem;
            border-radius: var(--radius-sm);
            border: 1.5px solid var(--slate-200);
            font-size: .8rem;
            font-weight: 600;
            color: var(--slate-600);
            text-decoration: none;
            transition: all .15s;
        }
        .page-link:hover { border-color: var(--blue-300); color: var(--blue-700); }
        .page-link.active {
            background: var(--blue-600);
            border-color: var(--blue-600);
            color: #fff;
        }
        .page-link.disabled {
            opacity: .4;
            pointer-events: none;
        }
    </style>
    @endpush

    {{-- Page Header --}}
    <div class="page-header">
        <div>
            <h1 class="page-title">My Tasks</h1>
            <p class="page-subtitle">Manage and track all your tasks in one place.</p>
        </div>
        <a href="{{ route('tasks.create') }}" class="btn btn-primary">
            <svg width="16" height="16" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z"/>
            </svg>
            Add Task
        </a>
    </div>

    {{-- Filter Bar --}}
    <div class="filter-bar">
        <a href="{{ route('tasks.index') }}"
           class="filter-btn {{ $status === '' ? 'active' : '' }}">
            All <span style="opacity:.7">({{ $stats->total ?? 0 }})</span>
        </a>
        <a href="{{ route('tasks.index', ['status' => 'pending']) }}"
           class="filter-btn {{ $status === 'pending' ? 'active' : '' }}">
            ⏳ Pending <span style="opacity:.7">({{ $stats->pending ?? 0 }})</span>
        </a>
        <a href="{{ route('tasks.index', ['status' => 'in_progress']) }}"
           class="filter-btn {{ $status === 'in_progress' ? 'active' : '' }}">
            🔄 In Progress <span style="opacity:.7">({{ $stats->in_progress ?? 0 }})</span>
        </a>
        <a href="{{ route('tasks.index', ['status' => 'done']) }}"
           class="filter-btn {{ $status === 'done' ? 'active' : '' }}">
            ✅ Done <span style="opacity:.7">({{ $stats->done ?? 0 }})</span>
        </a>
    </div>

    {{-- Tasks Table --}}
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">
                Task List
                @if($total > 0)
                    <span style="font-weight:500;color:var(--slate-400);font-size:.85rem;margin-left:.4rem">({{ $total }} task{{ $total !== 1 ? 's' : '' }})</span>
                @endif
            </h2>
            @if($stats->overdue ?? 0)
                <span class="badge badge-overdue">🚨 {{ $stats->overdue }} Overdue</span>
            @endif
        </div>

        <div class="table-wrap">
            @if(count($tasks) > 0)
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Deadline</th>
                            <th>Created</th>
                            <th style="text-align:center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tasks as $index => $task)
                            @php
                                $deadline    = $task->deadline ? \Carbon\Carbon::parse($task->deadline) : null;
                                $isOverdue   = $deadline && $deadline->isPast() && $task->status !== 'done';
                                $isSoon      = $deadline && ! $isOverdue && $deadline->diffInDays(now()) <= 3 && $task->status !== 'done';
                                $deadlineClass = $isOverdue ? 'deadline-overdue' : ($isSoon ? 'deadline-soon' : 'deadline-ok');
                            @endphp
                            <tr>
                                <td style="color:var(--slate-400);font-family:var(--font-mono);font-size:.78rem">
                                    {{ (($page - 1) * 10) + $index + 1 }}
                                </td>
                                <td>
                                    <div class="task-title">
                                        <a href="{{ route('tasks.show', $task->id) }}">
                                            {{ $task->title }}
                                        </a>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-{{ $task->status }}">
                                        {{ \App\Models\Task::STATUSES[$task->status] ?? $task->status }}
                                    </span>
                                    @if($isOverdue)
                                        <span class="badge badge-overdue" style="margin-left:.3rem">Overdue</span>
                                    @endif
                                </td>
                                <td>
                                    @if($deadline)
                                        <span class="deadline-text {{ $deadlineClass }}">
                                            {{ $deadline->format('M d, Y') }}
                                            @if($isOverdue)
                                                <br><small>{{ $deadline->diffForHumans() }}</small>
                                            @endif
                                        </span>
                                    @else
                                        <span style="color:var(--slate-300);font-size:.8rem">—</span>
                                    @endif
                                </td>
                                <td style="color:var(--slate-400);font-size:.8rem;font-family:var(--font-mono)">
                                    {{ \Carbon\Carbon::parse($task->created_at)->format('M d, Y') }}
                                </td>
                                <td>
                                    <div class="actions" style="justify-content:center">
                                        <a href="{{ route('tasks.show', $task->id) }}"
                                           class="btn btn-secondary btn-sm" title="View">
                                            👁 View
                                        </a>
                                        <a href="{{ route('tasks.edit', $task->id) }}"
                                           class="btn btn-secondary btn-sm" title="Edit">
                                            ✏️ Edit
                                        </a>
                                        <form method="POST"
                                              action="{{ route('tasks.destroy', $task->id) }}"
                                              onsubmit="return confirm('Delete this task? This cannot be undone.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Delete">
                                                🗑 Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- Pagination --}}
                @if($lastPage > 1)
                    <div class="pagination">
                        <span>
                            Showing {{ (($page - 1) * 10) + 1 }}–{{ min($page * 10, $total) }} of {{ $total }} tasks
                        </span>
                        <div class="pagination-links">
                            <a href="{{ route('tasks.index', ['status' => $status, 'page' => $page - 1]) }}"
                               class="page-link {{ $page <= 1 ? 'disabled' : '' }}">← Prev</a>

                            @for($i = max(1, $page - 2); $i <= min($lastPage, $page + 2); $i++)
                                <a href="{{ route('tasks.index', ['status' => $status, 'page' => $i]) }}"
                                   class="page-link {{ $i == $page ? 'active' : '' }}">{{ $i }}</a>
                            @endfor

                            <a href="{{ route('tasks.index', ['status' => $status, 'page' => $page + 1]) }}"
                               class="page-link {{ $page >= $lastPage ? 'disabled' : '' }}">Next →</a>
                        </div>
                    </div>
                @endif

            @else
                <div class="empty-state">
                    <div class="empty-icon">📭</div>
                    <div class="empty-title">No tasks found</div>
                    <div class="empty-desc">
                        @if($status)
                            No <strong>{{ \App\Models\Task::STATUSES[$status] ?? $status }}</strong> tasks yet.
                        @else
                            You haven't created any tasks yet. Get started!
                        @endif
                    </div>
                    <a href="{{ route('tasks.create') }}" class="btn btn-primary">+ Create First Task</a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>