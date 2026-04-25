<x-app-layout>
    <x-slot name="header"></x-slot>

    @push('styles')
    <style>
        .dashboard-hero {
            background: linear-gradient(135deg, var(--blue-700) 0%, var(--blue-900) 100%);
            border-radius: var(--radius-xl);
            padding: 2.5rem;
            color: #fff;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }
        .dashboard-hero::before {
            content: '';
            position: absolute;
            top: -60px; right: -60px;
            width: 240px; height: 240px;
            background: rgba(255,255,255,.06);
            border-radius: 50%;
        }
        .dashboard-hero::after {
            content: '';
            position: absolute;
            bottom: -40px; left: 40%;
            width: 160px; height: 160px;
            background: rgba(255,255,255,.04);
            border-radius: 50%;
        }
        .hero-greeting {
            font-size: .875rem;
            font-weight: 600;
            opacity: .75;
            letter-spacing: .05em;
            text-transform: uppercase;
            margin-bottom: .4rem;
        }
        .hero-title {
            font-size: 2rem;
            font-weight: 800;
            margin: 0 0 .75rem;
            letter-spacing: -.5px;
        }
        .hero-subtitle {
            opacity: .8;
            font-size: .95rem;
            margin-bottom: 1.5rem;
        }

        /* Stats grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: #fff;
            border-radius: var(--radius-lg);
            border: 1px solid var(--slate-200);
            padding: 1.25rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            box-shadow: var(--shadow-sm);
            transition: box-shadow .2s, transform .2s;
        }
        .stat-card:hover {
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
        }
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
        }
        .stat-icon-blue   { background: var(--blue-50);  }
        .stat-icon-yellow { background: #fef9c3; }
        .stat-icon-green  { background: #dcfce7; }
        .stat-icon-red    { background: #fef2f2; }
        .stat-icon-purple { background: #f3e8ff; }
        .stat-value {
            font-size: 1.9rem;
            font-weight: 800;
            color: var(--slate-900);
            line-height: 1;
        }
        .stat-label {
            font-size: .8rem;
            font-weight: 600;
            color: var(--slate-500);
            text-transform: uppercase;
            letter-spacing: .05em;
            margin-top: .2rem;
        }

        /* Quick actions */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1rem;
        }
        .quick-action-card {
            background: #fff;
            border-radius: var(--radius-lg);
            border: 1.5px solid var(--slate-200);
            padding: 1.5rem;
            text-decoration: none;
            color: inherit;
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: all .2s;
        }
        .quick-action-card:hover {
            border-color: var(--blue-300);
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
            color: inherit;
        }
        .quick-action-icon {
            width: 44px;
            height: 44px;
            background: linear-gradient(135deg, var(--blue-500), var(--blue-700));
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.2rem;
            flex-shrink: 0;
        }
        .quick-action-title {
            font-weight: 700;
            font-size: .95rem;
            color: var(--slate-800);
        }
        .quick-action-desc {
            font-size: .8rem;
            color: var(--slate-500);
            margin-top: .1rem;
        }

        .section-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--slate-700);
            margin: 0 0 1rem;
            display: flex;
            align-items: center;
            gap: .5rem;
        }
    </style>
    @endpush

    {{-- Hero --}}
    <div class="dashboard-hero">
        <div class="hero-greeting">Welcome back</div>
        <h1 class="hero-title">{{ Auth::user()->name }} 👋</h1>
        <p class="hero-subtitle">Here's what's happening with your tasks today.</p>
        <a href="{{ route('tasks.create') }}" class="btn" style="background:#fff;color:var(--blue-700);font-weight:700;">
            + Add New Task
        </a>
    </div>

    {{-- Stats --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon stat-icon-blue">📋</div>
            <div>
                <div class="stat-value">{{ $stats->total ?? 0 }}</div>
                <div class="stat-label">Total Tasks</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-icon-yellow">⏳</div>
            <div>
                <div class="stat-value">{{ $stats->pending ?? 0 }}</div>
                <div class="stat-label">Pending</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-icon-blue">🔄</div>
            <div>
                <div class="stat-value">{{ $stats->in_progress ?? 0 }}</div>
                <div class="stat-label">In Progress</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-icon-green">✅</div>
            <div>
                <div class="stat-value">{{ $stats->done ?? 0 }}</div>
                <div class="stat-label">Completed</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-icon-red">🚨</div>
            <div>
                <div class="stat-value">{{ $stats->overdue ?? 0 }}</div>
                <div class="stat-label">Overdue</div>
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <p class="section-title">⚡ Quick Actions</p>
    <div class="quick-actions">
        <a href="{{ route('tasks.index') }}" class="quick-action-card">
            <div class="quick-action-icon">📋</div>
            <div>
                <div class="quick-action-title">View All Tasks</div>
                <div class="quick-action-desc">See your full task list</div>
            </div>
        </a>
        <a href="{{ route('tasks.create') }}" class="quick-action-card">
            <div class="quick-action-icon">➕</div>
            <div>
                <div class="quick-action-title">Create Task</div>
                <div class="quick-action-desc">Add a new task quickly</div>
            </div>
        </a>
        <a href="{{ route('tasks.index', ['status' => 'pending']) }}" class="quick-action-card">
            <div class="quick-action-icon">⏳</div>
            <div>
                <div class="quick-action-title">Pending Tasks</div>
                <div class="quick-action-desc">Tasks waiting to start</div>
            </div>
        </a>
        <a href="{{ route('tasks.index', ['status' => 'in_progress']) }}" class="quick-action-card">
            <div class="quick-action-icon">🔄</div>
            <div>
                <div class="quick-action-title">In Progress</div>
                <div class="quick-action-desc">Tasks currently active</div>
            </div>
        </a>
    </div>
</x-app-layout>