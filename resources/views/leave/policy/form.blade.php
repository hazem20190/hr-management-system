<div class="row">

    <div class="col-md-12 mb-3">
        <label class="form-label" for="name">
            {{ translate('Policy Name') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="fa fa-file-alt"></i></span>
            </div>
            <input type="text" name="name" id="name" class="form-control"
                placeholder="{{ translate('e.g. Annual Leave Policy') }}" required>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="description">
            {{ translate('Description') }}
        </label>

        <textarea name="description" rows="2" class="form-control" id="description" required
            placeholder="{{ translate('e.g. Standard annual leave policy for all employees...') }}"></textarea>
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
        <label class="form-label" for="carry_forward_limit">
            {{ translate('Carry Forward Limit (Days)') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="fa fa-forward"></i></span>
            </div>
            <input type="number" name="carry_forward_limit" id="carry_forward_limit" class="form-control"
                placeholder="{{ translate('e.g. 10') }} " min="0" required>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="min_day_per_application">
            {{ translate('Min Days Per Application') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"> <i class="fa fa-calendar-minus"></i></span>
            </div>
            <input type="number" name="min_day_per_application" id="min_day_per_application" class="form-control"
                placeholder="{{ translate('e.g. 1') }}">
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="max_day_per_application">
            {{ translate('Max Days Per Application') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"> <i class="fa fa-calendar-plus"></i></span>
            </div>
            <input type="number" name="max_day_per_application" id="max_day_per_application" class="form-control"
                placeholder="{{ translate('e.g. 14') }}">
        </div>
    </div>

    <div class="col-12 mt-1">
        <div class="border rounded p-3">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="approval" id="approval"
                    @checked(!isset($Policy) || (isset($Policy->approval) && $Policy->approval == 'required'))>
                <label class="form-check-label" for="approval">{{ translate('Requires Approval') }}</label>
            </div>

            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="status" id="status"
                    @checked(!isset($Policy) || (isset($Policy->status) && $Policy->status == 'active'))>
                <label class="form-check-label" for="status">{{ translate('Is Active') }}</label>
            </div>

        </div>
    </div>

</div>
