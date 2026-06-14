<div class="row">

    <div class="col-md-12 mb-3">
        <label for="employee_id">
            <i class="mdi mdi-account-tie-outline mr-1"></i>
            {{ translate('Employee') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <select name="employee_id" id="employee_id" class="form-control" required>
                <option value="">-- {{ translate('Select Employee') }} --</option>
                @foreach ($employees as $employee)
                    <option value="{{ $employee->id }}">{{ $employee->name . ' (' . $employee->code . ')' }}</option>
                @endforeach
            </select>
        </div>
    </div>


    <div class="col-md-12 mb-3" id="basic_salary">
        <label class="form-label" for="basic_salary">
            <i class="mdi mdi-currency-usd mr-1"></i>
            {{ translate('Basic Salary') }}
            <span class="text-danger">*</span>
        </label>
        <input type="number" name="basic_salary" id="basic_salary" class="form-control" min="0" step="0.01"
            value="{{ $employeeSalary?->basic_salary }}" placeholder="0.00">
    </div>


    <div class="col-md-12 mb-3">
        <label class="form-label" for="component_ids">
            <i class="mdi mdi-account-tie-outline mr-1"></i>
            {{ translate('Salary Component') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <select name="component_ids[]" id="component_ids" class="form-control select2" multiple required>
                @foreach ($salaryComponents as $component)
                    <option value="{{ $component->id }}" @selected($employeeSalary?->salaryComponents->contains($component->id))>
                        {{ $component->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>


    <div class="col-md-12 mb-3">
        <label class="form-label">
            <i class="mdi mdi-check-circle-outline mr-1"></i>
            {{ translate('Status') }}
            <span class="text-danger">*</span>
        </label>
        <select name="status" class="form-control" required>
            <option value="active" @selected($employeeSalary?->status == 'active')> {{ translate('Active') }} </option>
            <option value="inactive" @selected($employeeSalary?->status == 'inactive')>{{ translate('Inactive') }} </option>
        </select>
    </div>


    <div class="col-md-12 mb-3">
        <label class="form-label" for="notes">
            <i class="mdi mdi-note-text mr-1"></i>
            {{ translate('notes') }}
        </label>
        <textarea name="notes" rows="2" class="form-control" id="notes"
            placeholder="{{ translate('Brief notes of the component') }}">{{ $employeeSalary?->notes }}</textarea>
    </div>


</div>
