<x-app-layout>
    @push('styles')
    <style>
        .show-grid {
            display: grid;
            grid-template-columns: 1fr 340px;
            gap: 1.5rem;
            align-items: start;
        }
        @media (max-width: 900px) {
            .show-grid { grid-template-columns: 1fr; }
        }

        /* Detail card */
        .detail-section {
            margin-bottom: 1.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid var(--slate-100);
        }
        .detail-section:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
        .detail-label {
            font-size: .72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: var(--slate-400);
            margin-bottom: .4rem;
        }
        .detail-value {
            font-size: .95rem;
            color: var(--slate-800);
            font-weight: 500;
            line-height: 1.6;
        }
        .detail-title {
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--slate-900);
            letter-spacing: -.3px;
            line-height: 1.3;
        }
        .description-box {
            background: var(--slate-50);
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-md);
            padding: 1rem 1.1rem;
            font-size: .9rem;
            line-height: 1.7;
            color: var(--slate-700);
            white-space: pre-wrap;
        }
        .no-description { color: var(--slate-400); font-style: italic; font-size: .9rem; }

        /* Deadline display */
        .deadline-display {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            padding: .4rem .9rem;
            border-radius: 999px;
            font-size: .85rem;
            font-weight: 600;
            font-family: var(--font-mono);
        }
        .deadline-normal  { background: var(--slate-100); color: var(--slate-700); }
        .deadline-soon    { background: #fef9c3; color: #92400e; }
        .deadline-overdue { background: #fef2f2; color: #991b1b; }
        .deadline-done    { background: #dcfce7; color: #166534; }

        /* Sidebar */
        .sidebar-card { margin-bottom: 1rem; }

        /* Audit log */
        .audit-list { list-style: none; margin: 0; padding: 0; }
        .audit-item {
            display: flex;
            gap: .75rem;
            padding: .75rem 0;
            border-bottom: 1px solid var(--slate-100);
            font-size: .82rem;
        }
        .audit-item:last-child { border-bottom: none; }
        .audit-icon {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .85rem;
            flex-shrink: 0;
        }
        .audit-icon-created { background: #dcfce7; }
        .audit-icon-updated { background: var(--blue-50); }
        .audit-icon-deleted { background: #fef2f2; }
        .audit-body { flex: 1; }
        .audit-action { font-weight: 700; color: var(--slate-700); }
        .audit-time   { color: var(--slate-400); font-size: .75rem; font-family: var(--font-mono); margin-top: .1rem; }
        .audit-change {
            margin-top: .25rem;
            display: flex;
            align-items: center;
            gap: .4rem;
            flex-wrap: wrap;
        }
        .audit-arrow { color: var(--slate-400); font-size: .8rem; }

        /* Action buttons row */
        .task-actions {
            display: flex;
            gap: .6rem;
            flex-wrap: wrap;
        }
    </style>
    @endpush

    {{-- Page Header --}}
    <div class="page-header">
        <div>
            <h1 class="page-title">Task Details</h1>
            <p class="page-subtitle">Viewing task #{{ $task->id }}</p>
        </div>
        <div style="display:flex;gap:.6rem;flex-wrap:wrap">
            <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-primary">✏️ Edit Task</a>
            <a href="{{ route('tasks.index') }}" class="btn btn-secondary">← Back to Tasks</a>
        </div>
    </div>

    <div class="show-grid">

        {{-- ── Left: Task Details ──────────────────────────────── --}}
        <div>
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">📋 Task Information</h2>
                    <span class="badge badge-{{ $task->status }}">
                        {{ \App\Models\Task::STATUSES[$task->status] ?? $task->status }}
                    </span>
                </div>
                <div class="card-body">

                    {{-- Title --}}
                    <div class="detail-section">
                        <div class="detail-label">Title</div>
                        <div class="detail-title">{{ $task->title }}</div>
                    </div>

                    {{-- Description --}}
                    <div class="detail-section">
                        <div class="detail-label">Description</div>
                        @if($task->description)
                            <div class="description-box">{{ $task->description }}</div>
                        @else
                            <div class="no-description">No description provided.</div>
                        @endif
                    </div>

                    {{-- Status --}}
                    <div class="detail-section">
                        <div class="detail-label">Status</div>
                        <div class="detail-value">
                            @php
                                $icons = ['pending' => '⏳', 'in_progress' => '🔄', 'done' => '✅'];
                            @endphp
                            {{ $icons[$task->status] ?? '' }}
                            {{ \App\Models\Task::STATUSES[$task->status] ?? $task->status }}
                        </div>
                    </div>

                    {{-- Deadline --}}
                    <div class="detail-section">
                        <div class="detail-label">Deadline</div>
                        @if($task->deadline)
                            @php
                                $dl         = \Carbon\Carbon::parse($task->deadline);
                                $isOverdue  = $dl->isPast() && $task->status !== 'done';
                                $isSoon     = !$isOverdue && $dl->diffInDays(now()) <= 3 && $task->status !== 'done';
                                $dlClass    = $task->status === 'done'
                                    ? 'deadline-done'
                                    : ($isOverdue ? 'deadline-overdue' : ($isSoon ? 'deadline-soon' : 'deadline-normal'));
                            @endphp
                            <span class="deadline-display {{ $dlClass }}">
                                📅 {{ $dl->format('F d, Y') }}
                                @if($isOverdue)
                                    — Overdue by {{ $dl->diffForHumans(null, true) }}
                                @elseif($isSoon)
                                    — Due soon
                                @endif
                            </span>
                        @else
                            <span class="no-description">No deadline set.</span>
                        @endif
                    </div>

                    {{-- Timestamps --}}
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
                        <div>
                            <div class="detail-label">Created At</div>
                            <div class="detail-value" style="font-family:var(--font-mono);font-size:.82rem">
                                {{ \Carbon\Carbon::parse($task->created_at)->format('M d, Y h:i A') }}
                            </div>
                        </div>
                        <div>
                            <div class="detail-label">Last Updated</div>
                            <div class="detail-value" style="font-family:var(--font-mono);font-size:.82rem">
                                {{ \Carbon\Carbon::parse($task->updated_at)->format('M d, Y h:i A') }}
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- ── Right: Sidebar ──────────────────────────────────── --}}
        <div>

            {{-- Quick Actions --}}
            <div class="card sidebar-card">
                <div class="card-header">
                    <h2 class="card-title">⚡ Actions</h2>
                </div>
                <div class="card-body">
                    <div class="task-actions">
                        <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-primary" style="flex:1">
                            ✏️ Edit Task
                        </a>
                        <form method="POST"
                              action="{{ route('tasks.destroy', $task->id) }}"
                              style="flex:1"
                              onsubmit="return confirm('Are you sure you want to delete this task?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="width:100%">
                                🗑 Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Audit Log --}}
            <div class="card sidebar-card">
                <div class="card-header">
                    <h2 class="card-title">🕓 Activity Log</h2>
                    <span style="font-size:.78rem;color:var(--slate-400)">
                        {{ count($auditLogs) }} event{{ count($auditLogs) !== 1 ? 's' : '' }}
                    </span>
                </div>
                <div class="card-body" style="padding:1rem 1.25rem">
                    @if(count($auditLogs) > 0)
                        <ul class="audit-list">
                            @foreach($auditLogs as $log)
                                @php
                                    $icons   = ['created' => '✅', 'updated' => '✏️', 'deleted' => '🗑'];
                                    $classes = ['created' => 'audit-icon-created', 'updated' => 'audit-icon-updated', 'deleted' => 'audit-icon-deleted'];
                                @endphp
                                <li class="audit-item">
                                    <div class="audit-icon {{ $classes[$log->action] ?? '' }}">
                                        {{ $icons[$log->action] ?? '📌' }}
                                    </div>
                                    <div class="audit-body">
                                        <div class="audit-action">Task {{ ucfirst($log->action) }}</div>
                                        @if($log->action === 'updated')
                                            @if($log->old_status !== $log->new_status)
                                                <div class="audit-change">
                                                    <span class="badge badge-{{ $log->old_status }}" style="font-size:.65rem">
                                                        {{ \App\Models\Task::STATUSES[$log->old_status] ?? $log->old_status }}
                                                    </span>
                                                    <span class="audit-arrow">→</span>
                                                    <span class="badge badge-{{ $log->new_status }}" style="font-size:.65rem">
                                                        {{ \App\Models\Task::STATUSES[$log->new_status] ?? $log->new_status }}
                                                    </span>
                                                </div>
                                            @endif
                                            @if($log->old_title !== $log->new_title)
                                                <div style="font-size:.75rem;color:var(--slate-500);margin-top:.2rem">
                                                    Title changed
                                                </div>
                                            @endif
                                        @endif
                                        <div class="audit-time">
                                            {{ \Carbon\Carbon::parse($log->logged_at)->format('M d, Y h:i A') }}
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p style="text-align:center;color:var(--slate-400);font-size:.85rem;padding:.5rem 0">
                            No activity recorded yet.
                        </p>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>