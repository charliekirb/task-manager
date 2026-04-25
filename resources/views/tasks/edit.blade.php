<x-app-layout>
    @push('styles')
    <style>
        .form-card {
            max-width: 680px;
            margin: 0 auto;
        }
        .form-actions {
            display: flex;
            align-items: center;
            gap: .75rem;
            justify-content: flex-end;
            padding-top: .5rem;
            border-top: 1px solid var(--slate-100);
            margin-top: 1.25rem;
        }
        .char-count {
            font-size: .75rem;
            color: var(--slate-400);
            text-align: right;
            margin-top: .25rem;
            font-family: var(--font-mono);
        }
        .form-hint { font-size: .78rem; color: var(--slate-400); margin-top: .3rem; }
        .required-star { color: #dc2626; margin-left: 2px; }

        /* Status selector */
        .status-selector {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: .6rem;
            margin-top: .4rem;
        }
        .status-option { display: none; }
        .status-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: .4rem;
            padding: .8rem .5rem;
            border-radius: var(--radius-md);
            border: 2px solid var(--slate-200);
            cursor: pointer;
            transition: all .15s;
            text-align: center;
            font-size: .8rem;
            font-weight: 600;
            color: var(--slate-500);
        }
        .status-label:hover { border-color: var(--blue-300); }
        .status-label .icon { font-size: 1.5rem; }

        .status-option:checked + .status-label {
            border-color: var(--blue-500);
            background: var(--blue-50);
            color: var(--blue-700);
        }
        .status-option[value="pending"]:checked + .status-label      { border-color: #d97706; background: #fef9c3; color: #92400e; }
        .status-option[value="in_progress"]:checked + .status-label  { border-color: var(--blue-500); background: var(--blue-50); color: var(--blue-800); }
        .status-option[value="done"]:checked + .status-label         { border-color: #16a34a; background: #dcfce7; color: #14532d; }

        .meta-info {
            background: var(--slate-50);
            border-radius: var(--radius-md);
            border: 1px solid var(--slate-200);
            padding: .9rem 1.1rem;
            margin-bottom: 1.25rem;
            display: flex;
            gap: 1.5rem;
            flex-wrap: wrap;
        }
        .meta-item { font-size: .8rem; }
        .meta-item strong { display: block; color: var(--slate-500); text-transform: uppercase; font-size: .7rem; letter-spacing: .05em; margin-bottom: .15rem; }
        .meta-item span   { color: var(--slate-700); font-family: var(--font-mono); }
    </style>
    @endpush

    {{-- Page Header --}}
    <div class="page-header">
        <div>
            <h1 class="page-title">Edit Task</h1>
            <p class="page-subtitle">Update the details for this task.</p>
        </div>
        <div style="display:flex;gap:.6rem">
            <a href="{{ route('tasks.show', $task->id) }}" class="btn btn-secondary">👁 View</a>
            <a href="{{ route('tasks.index') }}" class="btn btn-secondary">← Back</a>
        </div>
    </div>

    <div class="form-card">
        {{-- Meta info --}}
        <div class="meta-info">
            <div class="meta-item">
                <strong>Task ID</strong>
                <span>#{{ $task->id }}</span>
            </div>
            <div class="meta-item">
                <strong>Created</strong>
                <span>{{ $task->created_at->format('M d, Y') }}</span>
            </div>
            <div class="meta-item">
                <strong>Last Updated</strong>
                <span>{{ $task->updated_at->format('M d, Y h:i A') }}</span>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="card-title">✏️ Edit Task Details</h2>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('tasks.update', $task->id) }}" novalidate>
                    @csrf
                    @method('PUT')

                    {{-- Title --}}
                    <div class="form-group">
                        <label for="title" class="form-label">
                            Task Title <span class="required-star">*</span>
                        </label>
                        <input
                            type="text"
                            id="title"
                            name="title"
                            class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}"
                            value="{{ old('title', $task->title) }}"
                            placeholder="Task title"
                            maxlength="255"
                            required
                            autofocus
                        />
                        <div class="char-count" id="title-count">0 / 255</div>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div class="form-group">
                        <label for="description" class="form-label">Description</label>
                        <textarea
                            id="description"
                            name="description"
                            class="form-control {{ $errors->has('description') ? 'is-invalid' : '' }}"
                            rows="5"
                            placeholder="Task description..."
                        >{{ old('description', $task->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Status (visual radio buttons) --}}
                    <div class="form-group">
                        <label class="form-label">Status <span class="required-star">*</span></label>
                        <div class="status-selector">
                            @foreach(\App\Models\Task::STATUSES as $value => $label)
                                @php
                                    $icons = ['pending' => '⏳', 'in_progress' => '🔄', 'done' => '✅'];
                                    $current = old('status', $task->status);
                                @endphp
                                <input
                                    type="radio"
                                    id="status_{{ $value }}"
                                    name="status"
                                    value="{{ $value }}"
                                    class="status-option"
                                    {{ $current === $value ? 'checked' : '' }}
                                />
                                <label for="status_{{ $value }}" class="status-label">
                                    <span class="icon">{{ $icons[$value] }}</span>
                                    {{ $label }}
                                </label>
                            @endforeach
                        </div>
                        @error('status')
                            <div class="invalid-feedback" style="display:block;margin-top:.4rem">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Deadline --}}
                    <div class="form-group">
                        <label for="deadline" class="form-label">Deadline</label>
                        <input
                            type="date"
                            id="deadline"
                            name="deadline"
                            class="form-control {{ $errors->has('deadline') ? 'is-invalid' : '' }}"
                            value="{{ old('deadline', $task->deadline?->format('Y-m-d')) }}"
                        />
                        <p class="form-hint">You can change or clear the deadline.</p>
                        @error('deadline')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Actions --}}
                    <div class="form-actions">
                        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <svg width="16" height="16" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
                            </svg>
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        const titleInput = document.getElementById('title');
        const titleCount = document.getElementById('title-count');
        function updateCount() {
            const len = titleInput.value.length;
            titleCount.textContent = `${len} / 255`;
            titleCount.style.color = len > 230 ? '#dc2626' : '';
        }
        titleInput.addEventListener('input', updateCount);
        updateCount();
    </script>
    @endpush
</x-app-layout>