<div class="row">

    <div class="col-md-12 mb-3">
        <label class="form-label" for="employee_id">
            <i class="ti ti-user mr-1"></i>
            {{ translate('Employee') }} <span class="text-danger">*</span>
        </label>
        <select name="employee_id" class="form-control" id="employee_id" required>
            <option value="">-- {{ translate('Select Employee') }} --</option>
            @foreach ($employees as $employee)
                <option value="{{ $employee->id }}">{{ $employee->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="onboarding_checklist_id">
            <i class="ti ti-user mr-1"></i>
            {{ translate('Onboarding Checklist') }} <span class="text-danger">*</span>
        </label>
        <select name="onboarding_checklist_id" class="form-control" id="onboarding_checklist_id" required>
            <option value="">-- {{ translate('Select Onboarding Checklist') }} --</option>
            @foreach ($onboardingChecklists as $checklist)
                <option value="{{ $checklist->id }}">{{ $checklist->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="start_date">
            <i class="mdi mdi-calendar mr-1"></i>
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
        <label class="form-label" for="buddy_employee_id">
            <i class="ti ti-user mr-1"></i>
            {{ translate('Buddy Employee') }} <span class="text-danger">*</span>
        </label>
        <select name="buddy_employee_id" class="form-control" id="buddy_employee_id" required>
            <option value="">-- {{ translate('Select Buddy Employee') }} --</option>
            @foreach ($employees as $buddy)
                <option value="{{ $buddy->id }}">{{ $buddy->name }}</option>
            @endforeach
        </select>
    </div>

</div>
