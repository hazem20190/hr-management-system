<div class="row">

    <div class="col-md-12 mb-3">
        <label class="form-label" for="name">
            {{ translate('Leave Type Name') }} <span class="text-danger">*</span>
        </label>

        <input type="text" name="name" id="name" class="form-control"
            placeholder="{{ translate('e.g., Casual Leave, Sick Leave') }}" required>
    </div>

    <div class="col-12 mb-3">
        <label class="form-label" for="description">
            {{ translate('Description') }}
        </label>

        <textarea name="description" rows="3" class="form-control" id="description"
            placeholder="{{ translate('Brief description of the leave policies') }}"></textarea>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="days_allowed">
            {{ translate('Max Days/Year') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="mdi mdi-calendar-month"></i></span>
            </div>
            <input type="number" name="days_allowed" id="days_allowed" min="0" max="365" step="1"
                placeholder="0" class="form-control" required>
        </div>
    </div>

    <div class="col-12 mt-4">
        <div class="border rounded p-3">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="carry_forward" id="carry_forward"
                    @checked(!isset($LeaveTypes) || (isset($LeaveTypes->carry_forward) && $LeaveTypes->carry_forward == 'true'))>
                <label class="form-check-label" for="carry_forward">{{ translate('Allow Carry Forward') }}</label>
            </div>

            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="paid_leave" id="paid_leave"
                    @checked(!isset($LeaveTypes) || (isset($LeaveTypes->paid_leave) && $LeaveTypes->paid_leave == 'true'))>
                <label class="form-check-label" for="paid_leave">{{ translate('Paid Leave') }}</label>
            </div>

            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="status" id="is_active"
                    @checked(!isset($LeaveTypes) || (isset($LeaveTypes->status) && $LeaveTypes->status == 'active'))>
                <label class="form-check-label" for="is_active">{{ translate('Is Active') }}</label>
            </div>
        </div>
    </div>

</div>
