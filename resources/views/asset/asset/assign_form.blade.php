<div class="row">

    <div class="col-md-12 mb-3">
        <label class="form-label" for="employee_id">
            <i class="mdi mdi-shape-outline mr-1"></i>
            {{ translate('Employee') }}
            <span class="text-danger">*</span>
        </label>
        <select name="employee_id" class="form-control" id="employee_id" required>
            <option value="">-- {{ translate('Select Employee') }} --</option>
            @foreach ($employees as $employee)
                <option value="{{ $employee->id }}">{{ $employee->name }}</option>
            @endforeach
        </select>
    </div>


    <div class="col-md-12 mb-3">
        <label class="form-label" for="checkout_condition">
            <i class="mdi mdi-heart-outline mr-1"></i>
            {{ translate('checkout_condition') }}
            <span class="text-danger">*</span>
        </label>
        <select name="checkout_condition" class="form-control" required>
            <option value="">-- Select Checkout Condition --</option>
            <option value="new">{{ translate('New') }}</option>
            <option value="good">{{ translate('Good') }}</option>
            <option value="fair">{{ translate('Fair') }}</option>
            <option value="poor">{{ translate('Poor') }}</option>
        </select>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="checkout_date">
            <i class="mdi mdi-calendar-remove-outline mr-1"></i>
            {{ translate('Checkout Date') }}
            <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <input type="date" name="checkout_date" id="checkout_date" class="form-control" required>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="expected_return_date">
            <i class="mdi mdi-calendar-remove-outline mr-1"></i>
            {{ translate('Expected Return Date') }}
            <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <input type="date" name="expected_return_date" id="expected_return_date" class="form-control" required>
        </div>
    </div>


    <div class="col-12 mb-3">
        <label class="form-label" for="checkout_notes">
            <i class="mdi mdi-text mr-1"></i>
            {{ translate('Notes') }}
        </label>
        <textarea name="checkout_notes" rows="3" class="form-control" id="checkout_notes"
            placeholder="{{ translate('e.g. Assigned for project use until end of quarter...') }}"></textarea>
    </div>

</div>
