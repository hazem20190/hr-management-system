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
    <label class="form-label" for="resignation_date">
        {{ translate('Resignation Date') }} <span class="text-danger">*</span>
    </label>
    <div class="input-group">
        <div class="input-group-prepend">
            <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
        </div>
        <input type="date" name="resignation_date" id="resignation_date" class="form-control" required>
    </div>
</div>


<div class="col-md-12 mb-3">
    <label class="form-label" for="reason">
        {{ translate('Reason') }} <span class="text-danger">*</span>
    </label>
    <input type="text" name="reason" class="form-control" id="reason" required
        placeholder="{{ translate('e.g. Personal reasons, Better opportunity') }}"></input>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="description">
        {{ translate('Description') }}
    </label>
    <textarea name="description" rows="2" class="form-control" id="description"
        placeholder="{{ translate('e.g. Additional details about the resignation...') }}"></textarea>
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
    <label class="form-label" for="last_working_day">
        {{ translate('Last Working Day') }} <span class="text-danger">*</span>
    </label>
    <div class="input-group">
        <div class="input-group-prepend">
            <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
        </div>
        <input type="date" name="last_working_day" id="last_working_day" class="form-control" required>
    </div>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="status">
        {{ translate('Status') }} <span class="text-danger">*</span>
    </label>
    <select name="status" class="form-control" id="status" required>
        <option value="pending" @selected(optional($resignation)->status == 'pending' || $resignation == null)>{{ translate('Pending') }}</option>
        <option value="approved" @selected(optional($resignation)->status == 'approved')> {{ translate('Approved') }}</option>
        <option value="rejected" @selected(optional($resignation)->status == 'rejected')>{{ translate('Rejected') }}</option>
        <option value="completed" @selected(optional($resignation)->status == 'completed')>{{ translate('Completed') }}</option>
    </select>
</div>



<div class="col-12 mt-1">
    <div class="border rounded p-3">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="exit_interview" id="exit_interview" value="1"
                @checked(optional($resignation)->exit_interview)>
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
        <input type="date" name="interview_date" id="interview_date" class="form-control">
    </div>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="exit_feedback"> {{ translate('Exit Feedback') }} </label>
    <textarea name="exit_feedback" rows="2" class="form-control" id="exit_feedback"
        placeholder="{{ translate('e.g. Employee feedback during exit interview...') }}"></textarea>
</div>
