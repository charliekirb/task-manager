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
        .form-hint {
            font-size: .78rem;
            color: var(--slate-400);
            margin-top: .3rem;
        }
        .required-star { color: #dc2626; margin-left: 2px; }
    </style>
    @endpush

    {{-- Page Header --}}
    <div class="page-header">
        <div>
            <h1 class="page-title">Create New Task</h1>
            <p class="page-subtitle">Fill in the details below to add a new task.</p>
        </div>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
            ← Back to Tasks
        </a>
    </div>

    <div class="form-card">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">📋 Task Details</h2>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('tasks.store') }}" novalidate>
                    @csrf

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
                            value="{{ old('title') }}"
                            placeholder="e.g. Design landing page mockup"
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
                            placeholder="Add more details about this task (optional)..."
                            rows="5"
                        >{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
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
                            value="{{ old('deadline') }}"
                            min="{{ date('Y-m-d') }}"
                        />
                        <p class="form-hint">Leave empty if there's no specific deadline.</p>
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
                            Create Task
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Character counter for title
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