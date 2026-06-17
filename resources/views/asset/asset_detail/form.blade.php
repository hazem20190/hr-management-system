<div class="row">


    <div class="col-md-12 mb-3">
        <label class="form-label" for="maintenance_type">
            <i class="mdi mdi-heart-outline mr-1"></i>
            {{ translate('Maintenance Type') }}
            <span class="text-danger">*</span>
        </label>
        <select name="maintenance_type" class="form-control" required>
            <option value="">-- Select Maintenance Type --</option>
            <option value="repair">{{ translate('Repair') }}</option>
            <option value="preventive">{{ translate('Preventive') }}</option>
            <option value="calibration">{{ translate('Calibration') }}</option>
            <option value="software_update">{{ translate('Software Update') }}</option>
            <option value="hardware_upgrade">{{ translate('Hardware Upgrade') }}</option>
        </select>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="start_date">
            <i class="mdi mdi-calendar-remove-outline mr-1"></i>
            {{ translate('Start Date') }}
            <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <input type="date" name="start_date" id="start_date" class="form-control" required>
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


    <div class="col-md-12 mb-3">
        <label class="form-label" for="end_date">
            <i class="mdi mdi-calendar-remove-outline mr-1"></i>
            {{ translate('End Date') }}
            <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <input type="date" name="end_date" id="end_date" class="form-control" required>
        </div>
    </div>


    <div class="col-md-12
                mb-3">
        <label class="form-label" for="cost">
            <i class="mdi mdi-currency-usd mr-1"></i>
            {{ translate('Cost') }}
            <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <input type="number" name="cost" id="cost" class="form-control" min="0" step="0.01"
                placeholder="{{ translate('e.g. 1500.00') }}" required>
        </div>
    </div>


    <div class="col-12 mb-3">
        <label class="form-label" for="details">
            <i class="mdi mdi-text mr-1"></i>
            {{ translate('Details') }}
            <span class="text-danger">*</span>
        </label>
        <textarea name="details" rows="3" class="form-control" id="details" required
            placeholder="{{ translate('e.g. Replace battery and clean internal components...') }}"></textarea>
    </div>


    <div class="col-md-12 mb-3">
        <label class="form-label" for="supplier">
            <i class="ti ti-truck mr-1"></i>
            {{ translate('Supplier') }}
        </label>
        <input type="text" name="supplier" id="supplier" class="form-control"
            placeholder="{{ translate('e.g. TechFix Services Ltd.') }}">
    </div>

</div>
