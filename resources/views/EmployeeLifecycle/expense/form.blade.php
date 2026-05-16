<input type="hidden" name="employee_id" value="{{ optional($expense)->employee_id ?? $employee_id }}">
<input type="hidden" name="trip_id" value="{{ optional($expense)->trip_id ?? $trip_id }}">

<div class="col-md-12 mb-3">
    <label class="form-label" for="expense_type">
        {{ translate('expense_type') }} <span class="text-danger">*</span>
    </label>
    <select name="expense_type" class="form-control" id="expense_type" required>
        <option value="">-- {{ translate('Select Expense Type') }} --</option>
        <option value="transportation" @selected(optional($expense)->expense_type == 'transportation')>{{ translate('Transportation') }}</option>
        <option value="accommodation" @selected(optional($expense)->expense_type == 'accommodation')> {{ translate('Accommodation') }}</option>
        <option value="meals" @selected(optional($expense)->expense_type == 'meals')>{{ translate('meals') }}</option>
        <option value="registration_fees" @selected(optional($expense)->expense_type == 'registration_fees')>{{ translate('Registration Fees') }}</option>
        <option value="entertainment" @selected(optional($expense)->expense_type == 'entertainment')>{{ translate('Entertainment') }} </option>
        <option value="miscellaneous" @selected(optional($expense)->expense_type == 'miscellaneous')>{{ translate('Miscellaneous') }}</option>
    </select>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="expense_date">
        {{ translate('Expense Date') }} <span class="text-danger">*</span>
    </label>
    <div class="input-group">
        <div class="input-group-prepend">
            <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
        </div>
        <input type="date" name="expense_date" id="expense_date" class="form-control" required>
    </div>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="amount">
        {{ translate('Amount') }} <span class="text-danger">*</span>
    </label>
    <input type="number" name="amount" class="form-control" id="amount" min="0" step="1"
        placeholder="{{ translate('e.g. 150.00') }}"></input>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="currency">
        {{ translate('Currency') }} <span class="text-danger">*</span>
    </label>
    <select name="currency" class="form-control" id="currency" required>
        <option value="">-- {{ translate('Select Currency') }} --</option>
        <option value="USD" @selected(optional($expense)->currency == 'USD')>USD - {{ translate('US Dollar') }}</option>
        <option value="EUR" @selected(optional($expense)->currency == 'EUR')>EUR - {{ translate('Euro') }}</option>
        <option value="GBP" @selected(optional($expense)->currency == 'GBP')>GBP - {{ translate('British Pound') }}</option>
        <option value="AED" @selected(optional($expense)->currency == 'AED')>AED - {{ translate('UAE Dirham') }}</option>
        <option value="SAR" @selected(optional($expense)->currency == 'SAR')>SAR - {{ translate('Saudi Riyal') }}</option>
        <option value="EGP" @selected(optional($expense)->currency == 'EGP')>EGP - {{ translate('Egyptian Pound') }}</option>
        <option value="KWD" @selected(optional($expense)->currency == 'KWD')>KWD - {{ translate('Kuwaiti Dinar') }}</option>
        <option value="QAR" @selected(optional($expense)->currency == 'QAR')>QAR - {{ translate('Qatari Riyal') }}</option>
        <option value="OMR" @selected(optional($expense)->currency == 'OMR')>OMR - {{ translate('Omani Rial') }}</option>
        <option value="BHD" @selected(optional($expense)->currency == 'BHD')>BHD - {{ translate('Bahraini Dinar') }}</option>
        <option value="JOD" @selected(optional($expense)->currency == 'JOD')>JOD - {{ translate('Jordanian Dinar') }}</option>
        <option value="INR" @selected(optional($expense)->currency == 'INR')>INR - {{ translate('Indian Rupee') }}</option>
        <option value="CAD" @selected(optional($expense)->currency == 'CAD')>CAD - {{ translate('Canadian Dollar') }}</option>
        <option value="AUD" @selected(optional($expense)->currency == 'AUD')>AUD - {{ translate('Australian Dollar') }}</option>
        <option value="SGD" @selected(optional($expense)->currency == 'SGD')>SGD - {{ translate('Singapore Dollar') }}</option>
    </select>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="description">
        {{ translate('Description') }}
    </label>
    <textarea name="description" rows="2" class="form-control" id="description"
        placeholder="{{ translate('e.g. Taxi fare from airport to hotel...') }}"></textarea>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="receipt_path">
        {{ translate('Receipt') }}
    </label>
    <div class="input-group mb-3">
        <div class="custom-file">
            <input type="file" name="receipt_path" class="custom-file-input" id="receipt_path"
                aria-describedby="inputGroupFileAddon01" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.webp">
            <label class="custom-file-label" for="receipt_path">{{ translate('Select receipt file...') }}</label>
        </div>
    </div>
</div>


<div class="col-12 mt-1">
    <div class="border rounded p-3">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="reimbursable" id="reimbursable" value="1"
                @checked(optional($expense)->reimbursable)>
            <label class="form-check-label" for="reimbursable">{{ translate('Reimbursable') }}</label>
        </div>
    </div>
</div>
