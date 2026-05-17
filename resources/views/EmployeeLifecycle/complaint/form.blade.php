<div class="col-md-12 mb-3">
    <label class="form-label" for="complainant_id">
        {{ translate('Complaint') }} <span class="text-danger">*</span>
    </label>
    <select name="complainant_id" class="form-control" id="complainant_id" required>
        <option value="">-- {{ translate('Select Complaint') }} --</option>
        @foreach ($employees as $employee)
            <option value="{{ $employee->id }}"> {{ $employee->name }} </option>
        @endforeach
    </select>
</div>


<div class="col-md-12 mb-3">
    <label class="form-label" for="againstable">
        {{ translate('Against') }} <span class="text-danger">*</span>
    </label>
    <select name="againstable" class="form-control" id="againstable" required>
        <option value="">-- {{ translate('Select Against') }} --</option>
        <optgroup label="{{ translate('Employees') }}">
            @foreach ($employees as $employee)
                <option value="{{ $employee->id }},App\Models\employee\Employee"> {{ $employee->name }} </option>
            @endforeach
        </optgroup>
        <optgroup label="{{ translate('Managers') }}">
            @foreach ($users as $user)
                <option value="{{ $user->id }},App\Models\User"> {{ $user->name }} </option>
            @endforeach
        </optgroup>
    </select>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="complaint_type">
        {{ translate('Complaint type') }} <span class="text-danger">*</span>
    </label>
    <select name="complaint_type" class="form-control" id="complaint_type" required>
        <option value="">-- {{ translate('Select complaint Type') }} --</option>
        @foreach (['harassment', 'discrimination', 'workplace_conditions', 'bullying', 'unfair_treatment', 'compensation_issues', 'work_schedule', 'safety_concerns', 'ethics_violation', 'management_issues'] as $type)
            <option value="{{ $type }}" @selected(optional($complaint)->complaint_type == $type)>{{ translate(ucfirst($type)) }}
            </option>
        @endforeach
    </select>
</div>


<div class="col-md-12 mb-3">
    <label class="form-label" for="subject">
        {{ translate('Subject') }} <span class="text-danger">*</span>
    </label>
    <input type="text" name="subject" class="form-control" id="subject" required
        placeholder="{{ translate('e.g. Workplace Harassment Incident') }}"></input>
</div>


<div class="col-md-12 mb-3">
    <label class="form-label" for="complaint_date">
        {{ translate('Complaint Date') }} <span class="text-danger">*</span>
    </label>
    <div class="input-group">
        <div class="input-group-prepend">
            <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
        </div>
        <input type="date" name="complaint_date" id="complaint_date" class="form-control" required>
    </div>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="description">
        {{ translate('Description') }} <span class="text-danger">*</span>
    </label>
    <textarea name="description" rows="2" class="form-control" id="description"
        placeholder="{{ translate('e.g. Detailed description of the complaint...') }}"></textarea>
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

<div class="col-12 mt-1">
    <div class="border rounded p-3">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="anonymous" id="anonymous" value="1"
                @checked(optional($complaint)->anonymous)>
            <label class="form-check-label" for="anonymous">{{ translate('Submit Anonymously') }}</label>
        </div>
    </div>
</div>
