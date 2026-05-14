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
    <label class="form-label" for="termination_type">
        {{ translate('Termination_type') }} <span class="text-danger">*</span>
    </label>
    <select name="termination_type" class="form-control" id="termination_type" required>
        <option value="">-- {{ translate('Select Termination Type') }} --</option>
        <option value="voluntary" @selected(optional($termination)->termination_type == 'voluntary')>{{ translate('voluntary') }}</option>
        <option value="involuntary" @selected(optional($termination)->termination_type == 'involuntary')> {{ translate('Involuntary') }}</option>
        <option value="layoff" @selected(optional($termination)->termination_type == 'layoff')>{{ translate('Layoff') }}</option>
        <option value="retirement" @selected(optional($termination)->termination_type == 'retirement')>{{ translate('Retirement') }}</option>
        <option value="contract_completion" @selected(optional($termination)->termination_type == 'contract_completion')>{{ translate('Contract Completion') }}
        </option>
        <option value="probation_failure" @selected(optional($termination)->termination_type == 'probation_failure')>{{ translate('Probation Failure') }}</option>
        <option value="misconduct" @selected(optional($termination)->termination_type == 'misconduct')>{{ translate('Misconduct') }}</option>
        <option value="performance_issues" @selected(optional($termination)->termination_type == 'performance_issues')>{{ translate('Performance Issues') }}</option>
    </select>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="notice_date">
        {{ translate('Notice Date') }} <span class="text-danger">*</span>
    </label>
    <div class="input-group">
        <div class="input-group-prepend">
            <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
        </div>
        <input type="date" name="notice_date" id="notice_date" class="form-control" required>
    </div>
</div>


<div class="col-md-12 mb-3">
    <label class="form-label" for="termination_date">
        {{ translate('Termination Date') }} <span class="text-danger">*</span>
    </label>
    <div class="input-group">
        <div class="input-group-prepend">
            <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
        </div>
        <input type="date" name="termination_date" id="termination_date" class="form-control" required>
    </div>
</div>


<div class="col-md-12 mb-3">
    <label class="form-label" for="reason">
        {{ translate('Reason') }} <span class="text-danger">*</span>
    </label>
    <input type="text" name="reason" class="form-control" id="reason" required
        placeholder="{{ translate('e.g. Performance issues, Misconduct') }}"></input>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="description">
        {{ translate('Description') }}
    </label>
    <textarea name="description" rows="2" class="form-control" id="description"
        placeholder="{{ translate('e.g. Additional details about the termination...') }}"></textarea>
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
        <option value="planned" @selected(optional($termination)->status == 'planned' || $termination == null)>{{ translate('Planned') }}</option>
        <option value="in_progress" @selected(optional($termination)->status == 'in_progress')> {{ translate('In Progress') }}</option>
        <option value="completed" @selected(optional($termination)->status == 'completed')>{{ translate('Completed') }}</option>
    </select>
</div>

<div class="col-12 mt-1">
    <div class="border rounded p-3">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="exit_interview" id="exit_interview" value="1"
                @checked(optional($termination)->exit_interview)>
            <label class="form-check-label" for="exit_interview">{{ translate('Exit Interview Conducted') }}</label>
        </div>
    </div>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="interview_date">
        {{ translate('Exit Interview Date') }}
    </label>
    <div class="input-group">
        <div class="input-group-prepend">
            <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
        </div>
        <input type="date" name="interview_date" id="interview_date" class="form-control"
            value="{{ optional($termination)->interview_date ?? '' }}">
    </div>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="exit_feedback"> {{ translate('Exit Feedback') }} </label>
    <textarea name="exit_feedback" rows="2" class="form-control" id="exit_feedback"
        placeholder="{{ translate('e.g. Employee feedback during exit interview...') }}">{{ optional($termination)->exit_feedback ?? '' }}</textarea>
</div>
