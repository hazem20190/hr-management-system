<div class="row">

    <div class="col-md-12 mb-3">
        <label class="form-label" for="checkin_date">
            <i class="mdi mdi-calendar-remove-outline mr-1"></i>
            {{ translate('Checkin Date') }}
            <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <input type="date" name="checkin_date" id="checkin_date" class="form-control" required>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="checkin_condition">
            <i class="mdi mdi-heart-outline mr-1"></i>
            {{ translate('Checkin Condition') }}
            <span class="text-danger">*</span>
        </label>
        <select name="checkin_condition" class="form-control" required>
            <option value="">-- Select Checkin Condition --</option>
            <option value="new">{{ translate('New') }}</option>
            <option value="good">{{ translate('Good') }}</option>
            <option value="fair">{{ translate('Fair') }}</option>
            <option value="poor">{{ translate('Poor') }}</option>
        </select>
    </div>

    <div class="col-12 mb-3">
        <label class="form-label" for="checkin_notes">
            <i class="mdi mdi-text mr-1"></i>
            {{ translate('Notes') }}
        </label>
        <textarea name="checkin_notes" rows="3" class="form-control" id="checkin_notes"
            placeholder="{{ translate('e.g. Returned in good condition, minor scratches on lid...') }}"></textarea>
    </div>

</div>
