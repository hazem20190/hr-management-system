<div class="row">

    <div class="col-md-12 mb-3">
        <label class="form-label">
            {{ translate('Employee') }} <span class="text-danger">*</span>
        </label>
        <select name="employee_id" class="form-control" required>
            <option value="">-- {{ translate('Select Employee') }} --</option>
            @foreach ($Employees as $employee)
                <option value="{{ $employee->id }}"> {{ $employee->name }} </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="Leave_type">
            {{ translate('Leave_type') }} <span class="text-danger">*</span>
        </label>
        <select name="leave_type_id" class="form-control" id="Leave_type" required>
            <option value="">-- {{ translate('Select Leave Type') }} --</option>
            @foreach ($Leaves as $Leave)
                <option value="{{ $Leave->id }}"> {{ $Leave->name }} </option>
            @endforeach
        </select>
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
                <span class="input-group-text"> <i class="mdi mdi-calendar"></i></span>
            </div>
            <input type="date" name="end_date" id="end_date" class="form-control">
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="reason">
            {{ translate('Reason') }}
        </label>

        <textarea name="reason" rows="4" class="form-control" id="reason" required
            placeholder="{{ translate('e.g. Family emergency, Medical appointment...') }}"></textarea>
    </div>
</div>
