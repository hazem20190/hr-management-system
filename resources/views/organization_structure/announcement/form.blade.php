<div class="row">

    <div class="col-md-12 mb-3">
        <label class="form-label" for="name">
            {{ translate('Title') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <input type="text" name="name" id="name" class="form-control"
                placeholder="{{ translate('e.g. Annual Company Picnic 2025') }}" required>
        </div>
    </div>


    <div class="col-md-12 mb-3">
        <label class="form-label" for="category">
            {{ translate('category') }} <span class="text-danger">*</span>
        </label>
        <select name="category" class="form-control" id="category" required>
            <option value="">-- {{ translate('Select Category') }} --</option>
            <option value="company_news"> {{ translate('Company News') }} </option>
            <option value="policy_updates"> {{ translate('Policy Updates') }} </option>
            <option value="events"> {{ translate('Events') }} </option>
            <option value="hr"> {{ translate('HR') }} </option>
            <option value="it_updates"> {{ translate('It Updates') }} </option>
        </select>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="description">
            {{ translate('Short Description') }} <span class="text-danger">*</span>
        </label>
        <textarea name="description" rows="2" class="form-control" id="description" required
            placeholder="{{ translate('e.g. Brief summary of the announcement...') }}"></textarea>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="content">
            {{ translate('Content') }} <span class="text-danger">*</span>
        </label>
        <textarea name="content" rows="6" class="form-control" id="content" required></textarea>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="start_date">
            {{ translate('Start Date') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
            </div>
            <input type="date" name="start_date" id="start_date" class="form-control" required>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="end_date">
            {{ translate('End Date') }}
        </label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"> <i class="mdi mdi-calendar"></i></span>
            </div>
            <input type="date" name="end_date" id="end_date" class="form-control">
        </div>
    </div>


    <div class="col-md-12 mb-3">
        <label class="form-label" for="document_path">
            {{ translate('Documents') }}
        </label>
        <div class="input-group mb-3">
            <div class="custom-file">
                <input type="file" name="document_path" class="custom-file-input" id="document_path"
                    aria-describedby="inputGroupFileAddon01" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.webp">
                <label class="custom-file-label" for="document_path">{{ translate('Select document file...') }}</label>
            </div>
        </div>
    </div>


    <div class="col-12 mb-3">
        <div class="border rounded p-2">
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="featured_announcement" id="featured_announcement"
                    value="1" @checked(optional($announcement)->featured_announcement)>
                <label class="form-check-label" for="featured_announcement">
                    {{ translate('Featured Announcement') }}
                </label>
            </div>
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="high_priority" id="high_priority" value="1"
                    @checked(optional($announcement)->high_priority)>
                <label class="form-check-label" for="high_priority">
                    {{ translate('High Priority') }}
                </label>
            </div>
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="company_wide_announcement"
                    id="company_wide_announcement" value="1" @checked(optional($announcement)->company_wide_announcement)>
                <label class="form-check-label" for="company_wide_announcement">
                    {{ translate('Company Wide Announcement') }}
                </label>
            </div>
        </div>
    </div>

    <div class="col-12 mb-3">
        <label for="branch_id">{{ translate('Branch') }}</label>
        <select name="branch_id" id="branch_id" class="form-control">
            <option value="">-- Select Branch --</option>
            @foreach ($branches as $branch)
                <option value="{{ $branch->id }}" @selected(optional($announcement)->branch?->id == $branch->id)>{{ $branch->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-12 mb-3">
        <label for="department_id">{{ translate('Department') }}</label>
        <select name="department_id" id="department_id" class="form-control">
            <option value="">-- Select Department --</option>
            @foreach ($departments as $department)
                <option value="{{ $department->id }}" @selected(optional($announcement)->department?->id == $department->id)
                    data-branch="{{ $department->branch_id }}">
                    {{ $department->name }}
                </option>
            @endforeach
        </select>
    </div>

</div>



<script>
    const companyWide = document.getElementById('company_wide_announcement');
    const branchSelect = document.getElementById('branch_id');
    const deptSelect = document.getElementById('department_id');
    const branchCol = branchSelect.closest('.col-12');
    const deptCol = deptSelect.closest('.col-12');

    // ==================
    // Toggle Branch & Department بناءً على Company Wide
    // ==================
    function toggleBranchDept() {
        if (companyWide.checked) {
            branchCol.style.display = 'none';
            deptCol.style.display = 'none';
            branchSelect.value = '';
            deptSelect.value = '';
            branchSelect.removeAttribute('required');
            deptSelect.removeAttribute('required');
        } else {
            branchCol.style.display = 'block';
            branchSelect.setAttribute('required', 'required');
            filterDepartments();
        }
    }

    // ==================
    // Filter Departments بناءً على Branch المختارة
    // ==================
    function filterDepartments() {
        const selectedBranch = branchSelect.value;
        const options = deptSelect.querySelectorAll('option');
        let visible = 0;

        options.forEach(option => {
            if (!option.value) return; // الـ placeholder

            if (!selectedBranch || option.dataset.branch == selectedBranch) {
                option.style.display = '';
                visible++;
            } else {
                option.style.display = 'none';
                if (option.selected) {
                    option.selected = false;
                    deptSelect.value = '';
                }
            }
        });

        // لو في branch مختارة: ظهر الـ department
        if (selectedBranch) {
            deptCol.style.display = 'block';
        } else {
            deptCol.style.display = 'none';
            deptSelect.value = '';
        }
    }

    // ==================
    // Start Date: منع تاريخ في الماضي
    // ==================
    const today = new Date().toISOString().split('T')[0];
    const startDate = document.getElementById('start_date');
    const endDate = document.getElementById('end_date');

    startDate.setAttribute('min', today);

    startDate.addEventListener('change', function() {
        endDate.setAttribute('min', this.value);
        if (endDate.value && endDate.value < this.value) {
            endDate.value = '';
        }
    });

    // ==================
    // Events
    // ==================
    companyWide.addEventListener('change', toggleBranchDept);
    branchSelect.addEventListener('change', filterDepartments);

    // ==================
    // Init عند تحميل الصفحة (مهم للـ Edit)
    // ==================
    toggleBranchDept();
</script>
