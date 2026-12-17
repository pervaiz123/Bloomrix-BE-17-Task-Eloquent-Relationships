<div class="card">
    <label for="name">Department Name</label>
    <input type="text" id="name" name="name" value="{{ old('name', $department?->name) }}" maxlength="100" required>
    @error('name')
        <div class="error">{{ $message }}</div>
    @enderror

    <label for="code">Department Code</label>
    <input type="text" id="code" name="code" value="{{ old('code', $department?->code) }}" maxlength="20" required>
    @error('code')
        <div class="error">{{ $message }}</div>
    @enderror

    <label for="description">Description</label>
    <textarea id="description" name="description">{{ old('description', $department?->description) }}</textarea>
    @error('description')
        <div class="error">{{ $message }}</div>
    @enderror

    <div class="actions" style="margin-top:20px">
        <button type="submit">{{ $submitLabel }}</button>
        <a href="{{ route('departments.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
</div>
