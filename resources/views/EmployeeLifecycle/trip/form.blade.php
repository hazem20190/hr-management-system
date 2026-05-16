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
    <label class="form-label" for="purpose">
        {{ translate('Purpose') }} <span class="text-danger">*</span>
    </label>
    <input type="text" name="purpose" class="form-control" id="purpose" required
        placeholder="{{ translate('e.g. Client Meeting, Conference, Site Visit') }}"></input>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="destination">
        {{ translate('Destination') }} <span class="text-danger">*</span>
    </label>
    <input type="text" name="destination" class="form-control" id="destination" required
        placeholder="{{ translate('e.g. New York, USA') }}"></input>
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
        {{ translate('End Date') }} <span class="text-danger">*</span>
    </label>
    <div class="input-group">
        <div class="input-group-prepend">
            <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
        </div>
        <input type="date" name="end_date" id="end_date" class="form-control" required>
    </div>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="description">
        {{ translate('Description') }}
    </label>
    <textarea name="description" rows="2" class="form-control" id="description"
        placeholder="{{ translate('e.g. Additional details about the trip...') }}"></textarea>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="expected_outcomes">
        {{ translate('Expected Outcomes') }}
    </label>
    <textarea name="expected_outcomes" rows="2" class="form-control" id="expected_outcomes"
        placeholder="{{ translate('e.g. Sign contract, Attend training sessions...') }}"></textarea>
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
    <label class="form-label" for="advance_amount">
        {{ translate('Advance Amount') }} <span class="text-danger">*</span>
    </label>
    <input type="number" name="advance_amount" class="form-control" id="advance_amount" min="0" step="1"
        placeholder="{{ translate('e.g. 500.00') }}"></input>
</div>
