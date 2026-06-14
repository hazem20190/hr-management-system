<div class="row">

    <div class="col-md-12 mb-3">
        <label class="form-label" for="name">
            <i class="mdi mdi-format-title mr-1"></i>
            {{ translate('Title') }}
            <span class="text-danger">*</span>
        </label>
        <input type="text" name="name" id="name" class="form-control"
            placeholder="{{ translate('e.g. April 2025 Monthly Payroll') }}" required>
    </div>


    <div class="col-md-12 mb-3">
        <label class="form-label">
            <i class="mdi mdi-calendar-clock mr-1"></i>
            {{ translate('Payroll Frequency') }}
            <span class="text-danger">*</span>
        </label>
        <select name="payroll_frequency" class="form-control" required>
            <option value="weekly" @selected($payrollRun?->payroll_frequency == 'weekly')> {{ translate('Weekly') }} </option>
            <option value="bi_weekly" @selected($payrollRun?->payroll_frequency == 'bi_weekly')> {{ translate('Bi-Weekly') }} </option>
            <option value="monthly" @selected($payrollRun?->payroll_frequency == 'monthly')> {{ translate('Monthly') }} </option>
        </select>
    </div>


    <div class="col-md-12 mb-3">
        <label class="form-label" for="start_date">
            <i class="mdi mdi-calendar-check mr-1"></i>
            {{ translate('Pay Period Start') }}
            <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <input type="date" name="start_date" id="start_date" class="form-control" required>
        </div>
    </div>


    <div class="col-md-12 mb-3">
        <label class="form-label" for="end_date">
            <i class="mdi mdi-calendar-check mr-1"></i>
            {{ translate('Pay Period End') }}
        </label>
        <div class="input-group">
            <input type="date" name="end_date" id="end_date" class="form-control">
        </div>
    </div>


    <div class="col-md-12 mb-3">
        <label class="form-label" for="pay_date">
            <i class="mdi mdi-calpayar-check mr-1"></i>
            {{ translate('Pay Date') }}
        </label>
        <div class="input-group">
            <input type="date" name="pay_date" id="pay_date" class="form-control">
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="notes">
            <i class="mdi mdi-note-text mr-1"></i>
            {{ translate('Notes') }}
        </label>
        <textarea name="notes" rows="2" class="form-control" id="notes"
            placeholder="{{ translate('e.g. Additional notes about this payroll run...') }}"></textarea>
    </div>


    <div class="col-md-12 mb-3">
        <label class="form-label">
            <i class="mdi mdi-check-circle-outline mr-1"></i>
            {{ translate('Status') }}
            <span class="text-danger">*</span>
        </label>
        <select name="status" class="form-control" required>
            <option value="draft" @selected($payrollRun?->status == 'draft')> {{ translate('Draft') }} </option>
            <option value="completed" @selected($payrollRun?->status == 'completed')> {{ translate('Completed') }} </option>
        </select>
    </div>

</div>
