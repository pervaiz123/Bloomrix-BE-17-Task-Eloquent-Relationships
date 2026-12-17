<div class="card">
    <label for="first_name">First Name</label>
    <input type="text" id="first_name" name="first_name" value="{{ old('first_name', $employee?->first_name) }}"
        required>
    @error('first_name')
    <div class="error">{{ $message }}</div> @enderror

    <label for="last_name">Last Name</label>
    <input type="text" id="last_name" name="last_name" value="{{ old('last_name', $employee?->last_name) }}" required>
    @error('last_name')
    <div class="error">{{ $message }}</div> @enderror

    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="{{ old('email', $employee?->email) }}" required>
    @error('email')
    <div class="error">{{ $message }}</div> @enderror

    <label for="phone">Phone</label>
    <input type="text" id="phone" name="phone" value="{{ old('phone', $employee?->phone) }}">
    @error('phone')
    <div class="error">{{ $message }}</div> @enderror

    <label for="department_id">Department</label>
    <select name="department_id" id="department_id" required>
        <option value="">Select department</option>

        @foreach ($departments as $department)
            <option value="{{ $department->id }}" @selected(old('department_id', $employee?->department_id) == $department->id)>
                {{ $department->name }}
            </option>
        @endforeach
    </select>
    @error('department_id')
    <div class="error">{{ $message }}</div> @enderror

    <label for="designation_id">Designation</label>
    <select name="designation_id" id="designation_id" required>
        <option value="">Select designation</option>

        @foreach ($designations as $designation)
            <option value="{{ $designation->id }}" data-department="{{ $designation->department_id }}"
                @selected(old('designation_id', $employee?->designation_id) == $designation->id)>
                {{ $designation->name }} — {{ $designation->department->name }}
            </option>
        @endforeach
    </select>
    @error('designation_id')
    <div class="error">{{ $message }}</div> @enderror

    <label for="date_of_joining">Joining Date</label>
    <input type="date" id="date_of_joining" name="date_of_joining"
        value="{{ old('date_of_joining', $employee?->date_of_joining?->format('Y-m-d')) }}" required>
    @error('date_of_joining')
    <div class="error">{{ $message }}</div> @enderror

    <label for="employment_type">Employment Type</label>
    <select name="employment_type" id="employment_type" required>
        @foreach (['permanent', 'contract', 'part_time'] as $type)
            <option value="{{ $type }}" @selected(old('employment_type', $employee?->employment_type ?? 'permanent') === $type)>
                {{ ucfirst(str_replace('_', ' ', $type)) }}
            </option>
        @endforeach
    </select>

    <label for="salary">Salary</label>
    <input type="number" id="salary" name="salary" min="0" step="0.01" value="{{ old('salary', $employee?->salary) }}"
        required>
    @error('salary')
    <div class="error">{{ $message }}</div> @enderror

    <label for="status">Status</label>
    <select name="status" id="status" required>
        @foreach (['active', 'inactive', 'on_leave'] as $status)
            <option value="{{ $status }}" @selected(old('status', $employee?->status ?? 'active') === $status)>
                {{ ucfirst(str_replace('_', ' ', $status)) }}
            </option>
        @endforeach
    </select>

    <label for="address">Address</label>
    <textarea id="address" name="address">{{ old('address', $employee?->address) }}</textarea>
    @error('address')
    <div class="error">{{ $message }}</div> @enderror

    <div class="actions" style="margin-top:20px">
        <button type="submit">{{ $submitLabel }}</button>

        <a href="{{ route('employees.index') }}" class="btn btn-secondary">
            Cancel
        </a>
    </div>
</div>

<script>
    const departmentSelect = document.getElementById('department_id');
    const designationSelect = document.getElementById('designation_id');

    function filterDesignations() {
        const departmentId = departmentSelect.value;

        Array.from(designationSelect.options).forEach(option => {
            if (!option.value) return;

            const visible =
                !departmentId || option.dataset.department === departmentId;

            option.hidden = !visible;
            option.disabled = !visible;

            if (!visible && option.selected) {
                designationSelect.value = '';
            }
        });
    }

    departmentSelect.addEventListener('change', filterDesignations);
    filterDesignations();
</script>