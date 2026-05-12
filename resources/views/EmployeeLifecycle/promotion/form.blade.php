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
    <label class="form-label" for="old_designation_id">
        {{ translate('Previous Designation') }} <span class="text-danger">*</span>
    </label>
    <select name="old_designation_id" class="form-control" id="old_designation_id" required>
        <option value="">-- {{ translate('Select Old Designation') }} --</option>
        @foreach ($designations as $designation)
            <option value="{{ $designation->id }}"> {{ $designation->name }} </option>
        @endforeach
    </select>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="new_designation_id">
        {{ translate('New Designation') }} <span class="text-danger">*</span>
    </label>
    <select name="new_designation_id" class="form-control" id="new_designation_id" required>
        <option value="">-- {{ translate('Select New Designation') }} --</option>
        @foreach ($designations as $designation)
            <option value="{{ $designation->id }}"> {{ $designation->name }} </option>
        @endforeach
    </select>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="promotion_date">
        {{ translate('Promotion Date') }} <span class="text-danger">*</span>
    </label>
    <div class="input-group">
        <div class="input-group-prepend">
            <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
        </div>
        <input type="date" name="promotion_date" id="promotion_date" class="form-control" required>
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
        {{ translate('Reason For Promotion') }}
    </label>
    <textarea name="reason" rows="2" class="form-control" id="reason"
        placeholder="{{ translate('e.g. Exceptional performance and leadership skills...') }}"></textarea>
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
        <option value="pending" @selected(optional($promotion)->status == 'pending' || $promotion == null)>{{ translate('Pending') }}</option>
        <option value="approved" @selected(optional($promotion)->status == 'approved')> {{ translate('Approved') }}</option>
        <option value="rejected" @selected(optional($promotion)->status == 'rejected')>{{ translate('Rejected') }}</option>
    </select>
</div>
