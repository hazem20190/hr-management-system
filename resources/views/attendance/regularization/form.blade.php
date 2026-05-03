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
        <label class="form-label">
            {{ translate('Date') }} <span class="text-danger">*</span>
        </label>

        <input type="date" name="date" class="form-control" required>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="clockin">
            {{ translate('Clock In') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="mdi mdi-clock-in"></i></span>
            </div>
            <input type="time" name="clockin" id="clockin" class="form-control" required>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="clockout">
            {{ translate('Clock Out') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="mdi mdi-clock-out"></i></span>
            </div>
            <input type="time" name="clockout" id="clockout" class="form-control">
        </div>
    </div>

    <div class="col-12 mb-3">
        <label class="form-label" for="reason">
            {{ translate('Reason') }} <span class="text-danger">*</span>
        </label>

        <textarea name="reason" rows="4" class="form-control" id="reason" required
            placeholder="{{ translate('Enter reason for regularization...') }}"></textarea>
    </div>
</div>
