<div class="col-md-12 mb-3">
    <label class="form-label" for="employee">
        {{ translate('Employee') }} <span class="text-danger">*</span>
    </label>
    <select name="employee_id" class="form-control" id="employee" required>
        <option value="">-- {{ translate('Select employee') }} --</option>
        @foreach ($employees as $employee)
            <option value="{{ $employee->id }}"> {{ $employee->name }} </option>
        @endforeach
    </select>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="to_branch_id">
        {{ translate('To Branch') }} <span class="text-danger">*</span>
    </label>
    <select name="to_branch_id" class="form-control" id="to_branch_id" required>
        <option value="">-- {{ translate('Select To Branch') }} --</option>
        @foreach ($branches as $branch)
            <option value="{{ $branch->id }}"> {{ $branch->name }} </option>
        @endforeach
    </select>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="to_department_id">
        {{ translate('To Department') }} <span class="text-danger">*</span>
    </label>
    <select name="to_department_id" class="form-control" id="to_department_id" required>
        <option value="">-- {{ translate('Select To Department') }} --</option>
        @foreach ($departments as $department)
            <option value="{{ $department->id }}" data-branch="{{ $department->branch_id }}"> {{ $department->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="to_designation_id">
        {{ translate('To Designation') }} <span class="text-danger">*</span>
    </label>
    <select name="to_designation_id" class="form-control" id="to_designation_id" required>
        <option value="">-- {{ translate('Select To Designation') }} --</option>
        @foreach ($designations as $designation)
            <option value="{{ $designation->id }}" data-department="{{ $designation->department_id }}">
                {{ $designation->name }} </option>
        @endforeach
    </select>
</div>


<div class="col-md-12 mb-3">
    <label class="form-label" for="transfer_date">
        {{ translate('Transfer Date') }} <span class="text-danger">*</span>
    </label>
    <div class="input-group">
        <div class="input-group-prepend">
            <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
        </div>
        <input type="date" name="transfer_date" id="transfer_date" class="form-control" required>
    </div>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="effective_date">
        {{ translate('Effective Date') }} <span class="text-danger">*</span>
    </label>
    <div class="input-group">
        <div class="input-group-prepend">
            <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
        </div>
        <input type="date" name="effective_date" id="effective_date" class="form-control" required>
    </div>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="reason">
        {{ translate('Reason') }}
    </label>
    <textarea name="reason" rows="2" class="form-control" id="reason"
        placeholder="{{ translate('e.g. Business expansion, Employee request, Restructuring...') }}"></textarea>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="document_path">
        {{ translate('Document') }}
    </label>
    <div class="input-group mb-3">
        <div class="custom-file">
            <input type="file" name="document_path" class="custom-file-input" id="document_path"
                aria-describedby="inputGroupFileAddon01" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.webp">
            <label class="custom-file-label" for="document_path">{{ translate('Select document file...') }}</label>
        </div>
    </div>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="status">
        {{ translate('Status') }} <span class="text-danger">*</span>
    </label>
    <select name="status" class="form-control" id="status" required>
        <option value="pending" @selected(optional($transfer)->status == 'pending' || $transfer == null)>{{ translate('Pending') }}</option>
        <option value="approved" @selected(optional($transfer)->status == 'approved')> {{ translate('Approved') }}</option>
        <option value="rejected" @selected(optional($transfer)->status == 'rejected')>{{ translate('Rejected') }}</option>
    </select>
</div>


{{-- <script>
    const allDepartments = document.querySelectorAll('#to_department_id option[data-branch]');
    const allDesignations = document.querySelectorAll('#to_designation_id option[data-department]');

    document.getElementById('to_branch_id').addEventListener('change', function() {
        const toBranchId = this.value;

        // فلتر الـ departments
        allDepartments.forEach(opt => {
            opt.style.display = (!toBranchId || opt.dataset.branch === toBranchId) ? '' : 'none';
        });

        document.getElementById('to_department_id').value = '';
        document.getElementById('to_designation_id').value = '';

        // إخفاء كل الـ designations
        allDesignations.forEach(opt => opt.style.display = 'none');
    });

    document.getElementById('to_department_id').addEventListener('change', function() {
        const toDepartmentId = this.value;

        // فلتر الـ designations
        allDesignations.forEach(opt => {
            opt.style.display = (!toDepartmentId || opt.dataset.department === toDepartmentId) ? '' :
                'none';
        });

        document.getElementById('to_designation_id').value = '';
    });
</script> --}}

<script>
    (function() {
        const branchSelect = document.getElementById('to_branch_id');
        const deptSelect = document.getElementById('to_department_id');
        const desigSelect = document.getElementById('to_designation_id');

        const allDepartments = document.querySelectorAll('#to_department_id option[data-branch]');
        const allDesignations = document.querySelectorAll('#to_designation_id option[data-department]');

        @if (!$transfer)
            deptSelect.disabled = true;
            desigSelect.disabled = true;
        @endif

        branchSelect.addEventListener('change', function() {
            const toBranchId = this.value;

            allDepartments.forEach(opt => {
                opt.style.display = (!toBranchId || opt.dataset.branch === toBranchId) ? '' :
                    'none';
            });

            deptSelect.value = '';
            desigSelect.value = '';
            desigSelect.disabled = true;
            allDesignations.forEach(opt => opt.style.display = 'none');
            deptSelect.disabled = !toBranchId;
        });

        deptSelect.addEventListener('change', function() {
            const toDepartmentId = this.value;

            allDesignations.forEach(opt => {
                opt.style.display = (!toDepartmentId || opt.dataset.department === toDepartmentId) ?
                    '' : 'none';
            });

            desigSelect.value = '';
            desigSelect.disabled = !toDepartmentId;
        });
    })();
</script>
