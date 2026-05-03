{{-- <div class="form-check form-switch">
     <input class="form-check-input" type="checkbox" name="status" id="is_active"
         @if (!isset($branch) || (isset($branch->status) && $branch->status == 'active')) checked @endif>
     <label class="form-check-label" for="flexSwitchCheckChecked">{{ translate('Is Active') }}</label>
</div> --}}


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
        <label class="form-label">
            {{ translate('Hours') }} <span class="text-danger">*</span>
        </label>

        <input type="number" name="hours" class="form-control placeholder=" e.g. 8" step="0.1" min="0"
            required>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label"> {{ translate('Project') }} </label>

        <input type="text" name="project" class="form-control" placeholder="e.g. Website Redesign">
    </div>

    <div class="col-12 mb-3">
        <label class="form-label">
            {{ translate('Description') }} <span class="text-danger">*</span>
        </label>

        <textarea name="description" rows="4" class="form-control"
            placeholder="e.g. Worked on frontend development and bug fixes..." required></textarea>
    </div>

</div>
