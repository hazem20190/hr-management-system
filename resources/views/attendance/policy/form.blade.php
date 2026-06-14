<div class="row">

    <div class="col-md-12 mb-3">
        <label class="form-label" for="name">
            {{ translate('Policy Name') }} <span class="text-danger">*</span>
        </label>

        <input type="text" name="name" id="name" class="form-control"
            placeholder="e.g. Standard Attendance Policy" required>
    </div>

    <div class="col-12 mb-3">
        <label class="form-label">
            {{ translate('Description') }} <span class="text-danger">*</span>
        </label>

        <textarea name="description" rows="2" class="form-control"
            placeholder="e.g. Default attendance policy for all employees..." required></textarea>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="late_grace">
            {{ translate('Late Arrival Grace (minutes)') }} <span class="text-danger">*</span>
        </label>

        <div class="input-group">
            <input type="number" name="late_grace" id="late_grace" class="form-control" placeholder="e.g. 10"
                min="0" required>
            <span class="input-group-text">min</span>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="early_grace">
            {{ translate('Early Departure Grace (minutes)') }} <span class="text-danger">*</span>
        </label>

        <div class="input-group">
            <input type="number" name="early_grace" id="early_grace" class="form-control" placeholder="e.g. 5"
                min="0" required>
            <span class="input-group-text">min</span>
        </div>
    </div>


    <div class="col-md-12 mb-3">
        <label class="form-label" for="overtime_grace">
            {{ translate('Overtime Grace Hour') }} <span class="text-danger">*</span>
        </label>

        <div class="input-group">
            <input type="number" name="overtime_grace" id="overtime_grace" class="form-control" placeholder="e.g. 2"
                min="0" required>
            <span class="input-group-text">/hr</span>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="overtime_rate">
            {{ translate('Overtime Rate Per Hour') }} <span class="text-danger">*</span>
        </label>

        <div class="input-group">
            <input type="number" name="overtime_rate" id="overtime_rate" class="form-control" placeholder="e.g. 50"
                min="0" required>
            <span class="input-group-text">/hr</span>
        </div>
    </div>

    <div class="form-check form-switch mt-2">
        <input class="form-check-input" type="checkbox" name="status" id="is_active"
            @if (!isset($Shift) || (isset($Shift->status) && $Shift->status == 'active')) checked @endif>

        <label class="form-check-label ms-2" for="is_active">
            {{ translate('Active Policy') }}
        </label>
    </div>

</div>
