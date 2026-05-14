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
    <label class="form-label" for="manager_id">
        {{ translate('Warning By') }} <span class="text-danger">*</span>
    </label>
    <select name="manager_id" class="form-control" id="manager_id" required>
        <option value="">-- {{ translate('Select Manager') }} --</option>
        @foreach ($managers as $manager)
            <option value="{{ $manager->id }}"> {{ $manager->name }} </option>
        @endforeach
    </select>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="warning_type">
        {{ translate('Warning Type') }} <span class="text-danger">*</span>
    </label>
    <select name="warning_type" class="form-control" id="warning_type" required>
        <option value="">-- {{ translate('Select Warning Type') }} --</option>
        <option value="attendance" @selected(optional($warning)->warning_type == 'attendance')> {{ translate('Attendance') }} </option>
        <option value="performance" @selected(optional($warning)->warning_type == 'performance')> {{ translate('Performance') }} </option>
        <option value="conduct" @selected(optional($warning)->warning_type == 'conduct')> {{ translate('Conduct') }} </option>
        <option value="policy_violation" @selected(optional($warning)->warning_type == 'policy_violation')> {{ translate('Policy Violation') }} </option>
        <option value="safety" @selected(optional($warning)->warning_type == 'safety')> {{ translate('Safety') }} </option>
        <option value="communication" @selected(optional($warning)->warning_type == 'communication')> {{ translate('Communication') }} </option>
        <option value="insubordination" @selected(optional($warning)->warning_type == 'insubordination')> {{ translate('Insubordination') }} </option>
        <option value="confidentiality" @selected(optional($warning)->warning_type == 'confidentiality')> {{ translate('Confidentiality') }} </option>
    </select>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="subject">
        {{ translate('Subject') }} <span class="text-danger">*</span>
    </label>
    <input type="text" name="subject" rows="2" class="form-control" id="subject" required
        placeholder="{{ translate('e.g. Attendance Policy Violation') }}"></input>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="severity">
        {{ translate('Severity') }} <span class="text-danger">*</span>
    </label>
    <select name="severity" class="form-control" id="severity" required>
        <option value="">-- {{ translate('Select Severity') }} --</option>
        <option value="verbal">{{ translate('Verbal') }}</option>
        <option value="written">{{ translate('Written') }}</option>
        <option value="final">{{ translate('Final') }}</option>
    </select>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="warning_date">
        {{ translate('Warning Date') }} <span class="text-danger">*</span>
    </label>
    <div class="input-group">
        <div class="input-group-prepend">
            <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
        </div>
        <input type="date" name="warning_date" id="warning_date" class="form-control" required>
    </div>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="description">
        {{ translate('Description') }}
    </label>
    <textarea name="description" rows="2" class="form-control" id="description"
        placeholder="{{ translate('e.g. Details about the warning issued...') }}"></textarea>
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
    <label class="form-label" for="expiry_date">
        {{ translate('Expiry Date') }}
    </label>
    <div class="input-group">
        <div class="input-group-prepend">
            <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
        </div>
        <input type="date" name="expiry_date" id="expiry_date" class="form-control">
    </div>
</div>

<div class="col-12 mt-1">
    <div class="border rounded p-3">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="has_improvement" id="has_improvement"
                value="1" @checked(optional($warning)->has_improvement)>
            <label class="form-check-label" for="has_improvement">{{ translate('Has Improvement Plan') }}</label>
        </div>
    </div>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="improvement_plan">
        {{ translate('Improvement Plan Goals') }}
    </label>
    <textarea name="improvement_plan" rows="2" class="form-control" id="improvement_plan"
        placeholder="{{ translate('e.g. Improve attendance, Meet performance targets...') }}"></textarea>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="improvement_start_date">
        {{ translate('Improvement Plan Start Date') }}
    </label>
    <div class="input-group">
        <div class="input-group-prepend">
            <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
        </div>
        <input type="date" name="improvement_start_date" id="improvement_start_date" class="form-control">
    </div>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="improvement_end_date">
        {{ translate('Improvement Plan End Date') }}
    </label>
    <div class="input-group">
        <div class="input-group-prepend">
            <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
        </div>
        <input type="date" name="improvement_end_date" id="improvement_end_date" class="form-control">
    </div>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="status">
        {{ translate('Status') }} <span class="text-danger">*</span>
    </label>
    <select name="status" class="form-control" id="status" required>
        <option value="draft" @selected(optional($warning)->status == 'draft' || $warning == null)>{{ translate('Draft') }}</option>
        <option value="issued" @selected(optional($warning)->status == 'issued')> {{ translate('Issued') }}</option>
        <option value="acknowledged" @selected(optional($warning)->status == 'acknowledged')>{{ translate('Acknowledged') }}</option>
        <option value="expired" @selected(optional($warning)->status == 'expired')>{{ translate('Expired') }}</option>
    </select>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="acknowledged_date">
        {{ translate('Acknowledged_Date') }}
    </label>
    <div class="input-group">
        <div class="input-group-prepend">
            <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
        </div>
        <input type="date" name="acknowledged_date" id="acknowledged_date" class="form-control">
    </div>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="reason">
        {{ translate('Employee Reason') }}
    </label>
    <textarea name="reason" rows="2" class="form-control" id="reason"
        placeholder="{{ translate('e.g. Employee comments or response to the warning...') }}"></textarea>
</div>
