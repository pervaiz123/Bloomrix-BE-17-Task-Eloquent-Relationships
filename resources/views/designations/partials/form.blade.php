<div class="card">
    <label for="department_id">Department</label>
    <select id="department_id" name="department_id" required>
        <option value="">Select department</option>
        @foreach ($departments as $departmentOption)
            <option value="{{ $departmentOption->id }}" @selected(old('department_id', $designation?->department_id) == $departmentOption->id)>
                {{ $departmentOption->name }}
            </option>
        @endforeach
    </select>
    @error('department_id')
        <div class="error">{{ $message }}</div>
    @enderror

    <label for="name">Designation Name</label>
    <input type="text" id="name" name="name" value="{{ old('name', $designation?->name) }}" maxlength="100" required>
    @error('name')
        <div class="error">{{ $message }}</div>
    @enderror

    <label for="code">Designation Code</label>
    <input type="text" id="code" name="code" value="{{ old('code', $designation?->code) }}" maxlength="30" required>
    @error('code')
        <div class="error">{{ $message }}</div>
    @enderror

    <label for="description">Description</label>
    <textarea id="description" name="description">{{ old('description', $designation?->description) }}</textarea>
    @error('description')
        <div class="error">{{ $message }}</div>
    @enderror

    <div class="actions" style="margin-top:20px">
        <button type="submit">{{ $submitLabel }}</button>
        <a href="{{ route('designations.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
</div>
