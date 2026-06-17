<div class="mb-3">
    <label class="form-label">Title</label>

    <input type="text"
           name="title"
           class="form-control"
           value="{{ old('title', $todo->title ?? '') }}"
           required>
</div>


<div class="mb-3">
    <label class="form-label">Priority</label>

    <select name="priority" class="form-select">

        <option value="normal"
        {{ old('priority', $todo->priority ?? '') == 'normal' ? 'selected' : '' }}>
            Normal
        </option>

        <option value="medium"
        {{ old('priority', $todo->priority ?? '') == 'medium' ? 'selected' : '' }}>
            Medium
        </option>

        <option value="high"
        {{ old('priority', $todo->priority ?? '') == 'high' ? 'selected' : '' }}>
            High
        </option>

    </select>
</div>


<div class="mb-3">
    <label class="form-label">Status</label>

    <select name="status" class="form-select">

        <option value="pending"
        {{ old('status', $todo->status ?? '') == 'pending' ? 'selected' : '' }}>
            Pending
        </option>

        <option value="completed"
        {{ old('status', $todo->status ?? '') == 'completed' ? 'selected' : '' }}>
            Completed
        </option>

    </select>
</div>


<div class="mb-4">
    <label class="form-label">Due Date</label>

    <input type="date"
           name="due_date"
           class="form-control"
           value="{{ old('due_date', isset($todo) ? $todo->due_date?->format('Y-m-d') : '') }}">
</div>


<button type="submit" class="btn btn-success">
    Save Task
</button>