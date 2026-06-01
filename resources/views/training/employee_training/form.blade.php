<div class="row">

    <div class="col-md-12 mb-3">
        <label for="employee_id">
            <i class="mdi mdi-account-tie-outline mr-1"></i>
            {{ translate('Employee') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <select name="employee_id" id="employee_id" class="form-control" required>
                <option value="">-- {{ translate('Select Training Program') }} --</option>
                @foreach ($employees as $employee)
                    <option value="{{ $employee->id }}">{{ $employee->name . ' (' . $employee->code . ')' }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label for="training_program_id">
            <i class="mdi mdi-clipboard-text-outline mr-1"></i>
            {{ translate('Training Program') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <select name="training_program_id" id="training_program_id" class="form-control" required>
                <option value="">-- {{ translate('Select Training Program') }} --</option>
                @foreach ($trainingPrograms as $program)
                    <option value="{{ $program->id }}">{{ $program->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label">
            <i class="mdi mdi-toggle-switch-outline mr-1"></i>
            {{ translate('Status') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <select name="status" class="form-control" required>
                <option value="assigned" @selected($employeeTraining?->status == 'assigned')>{{ translate('Assigned') }}</option>
                <option value="in_progress" @selected($employeeTraining?->status == 'in_progress')>{{ translate('In Progress') }}</option>
                <option value="completed" @selected($employeeTraining?->status == 'completed')>{{ translate('Completed') }}</option>
                <option value="failed" @selected($employeeTraining?->status == 'failed')>{{ translate('Failed') }}</option>
            </select>
        </div>
    </div>


    <div class="col-md-6 mb-3">
        <label class="form-label" for="start_date">
            <i class="mdi mdi-calendar mr-1"></i>
            {{ translate('Assigned Date') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <input type="date" name="start_date" id="start_date" class="form-control" required>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label" for="end_date">
            <i class="mdi mdi-calendar-check mr-1"></i>
            {{ translate('Completion Date') }}
        </label>
        <div class="input-group">
            <input type="date" name="end_date" id="end_date" class="form-control">
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label for="certification_path">
            <i class="ti ti-paperclip mr-1"></i>
            {{ translate('Certification') }}
        </label>
        <div class="custom-file">
            <input type="file" name="certification_path" id="certification_path" class="custom-file-input"
                accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.webp">
            <label class="custom-file-label" for="certification_path">
                {{ translate('Select certification file...') }}
            </label>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="score"><i class="mdi mdi-account-group-outline mr-1"></i>
            {{ translate('Passing Score (%)') }}
        </label>
        <div class="input-group">
            <input type="number" name="score" id="score" class="form-control" min="0" max="100"
                value="{{ $employeeTraining?->score }}" step="1" placeholder="{{ translate('e.g. 70') }}">
        </div>
    </div>

    <div class="col-12 mb-3">
        <div class="custom-control custom-checkbox">
            <input type="checkbox" class="custom-control-input" id="is_passed" name="is_passed" value="1"
                @checked($employeeTraining?->is_passed)>

            <label class="custom-control-label" for="is_passed">
                <i class="mdi mdi-school text-success mr-1"></i>
                {{ translate('Employee Passed Training') }}
            </label>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="feedback">
            <i class="mdi mdi-text mr-1"></i>
            {{ translate('Feedback') }}
        </label>
        <div class="input-group">
            <textarea name="feedback" rows="2" class="form-control" id="feedback"
                placeholder="{{ translate('e.g. Employee showed great improvement throughout the training...') }}">{{ $employeeTraining?->feedback }}</textarea>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="notes">
            <i class="mdi mdi-text mr-1"></i>
            {{ translate('Notes') }}
        </label>
        <div class="input-group">
            <textarea name="notes" rows="2" class="form-control" id="notes"
                placeholder="{{ translate('e.g. Additional notes about this training assignment...') }}">{{ $employeeTraining?->notes }}</textarea>
        </div>
    </div>

</div>
