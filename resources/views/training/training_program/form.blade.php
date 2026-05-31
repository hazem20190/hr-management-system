<div class="row">

    <div class="col-md-12 mb-3">
        <label class="form-label" for="name"> <i class="mdi mdi-text-short"></i>
            {{ translate('Name') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <input type="text" name="name" id="name" class="form-control"
                placeholder="{{ translate('e.g. Advanced Leadership Program') }}" required>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label for="training_type_id"><i class="mdi mdi-format-list-bulleted-type"></i>
            {{ translate('Training Type') }} <span class="text-danger">*</span></label>
        <div class="input-group">
            <select name="training_type_id" id="training_type_id" class="form-control" required>
                <option value="">-- {{ translate('Select Training Type') }} --</option>
                @foreach ($trainingTypes as $type)
                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="description"><i class="mdi mdi-text"></i>
            {{ translate('Description') }}
        </label>
        <div class="input-group">
            <textarea name="description" rows="2" class="form-control" id="description"
                placeholder="{{ translate('e.g. A comprehensive program designed to develop leadership skills...') }}"></textarea>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="duration"><i class="mdi mdi-clock-outline"></i>
            {{ translate('Duration (hours)') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <input type="number" name="duration" id="duration" class="form-control" min="0" step="1"
                placeholder="{{ translate('e.g. 8') }}" required>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="cost"><i class="mdi mdi-currency-usd"></i>
            {{ translate('Cost') }}
        </label>
        <div class="input-group">
            <input type="number" name="cost" id="cost" class="form-control" min="0" step="0.01"
                value="{{ $trainingProgram?->getRawOriginal('cost') }}" placeholder="{{ translate('e.g. 500.00') }}">
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="capacity"><i class="mdi mdi-account-group-outline"></i>
            {{ translate('Capacity') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <input type="number" name="capacity" id="capacity" class="form-control" min="0" step="1"
                placeholder="{{ translate('e.g. 20') }}" required>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label"><i class="mdi mdi-toggle-switch-outline"></i>
            {{ translate('Status') }} <span class="text-danger">*</span></label>
        <div class="input-group">
            <select name="status" class="form-control" required>
                <option value="draft" @selected($trainingProgram?->status == 'draft')>{{ translate('Draft') }}</option>
                <option value="active" @selected($trainingProgram?->status == 'active')>{{ translate('Active') }}</option>
                <option value="completed" @selected($trainingProgram?->status == 'completed')>{{ translate('Completed') }}</option>
                <option value="cancelled" @selected($trainingProgram?->status == 'cancelled')>{{ translate('Cancelled') }}</option>
            </select>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="material_path"><i class="mdi mdi-paperclip"></i>
            {{ translate('Materials') }}
        </label>
        <div class="input-group">
            <div class="custom-file">
                <input type="file" name="material_path" class="custom-file-input" id="material_path"
                    accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.webp">
                <label class="custom-file-label" for="material_path">{{ translate('Select material file...') }}</label>
            </div>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="prerequisites"><i class="mdi mdi-clipboard-list-outline"></i>
            {{ translate('Prerequisites') }}
        </label>
        <div class="input-group">
            <textarea name="prerequisites" rows="2" class="form-control" id="prerequisites"
                placeholder="{{ translate('e.g. Basic computer skills, completion of onboarding training...') }}"></textarea>
        </div>
    </div>

    <div class="col-12 mb-3">
        <label class="form-label">{{ translate('Enrollment Type') }} <span class="text-danger">*</span></label>
        <div class="border rounded p-2 d-flex flex-column">

            <div class="form-check ml-2 mb-2">
                <input class="form-check-input" type="radio" name="enrollment_type" id="mandatory"
                    value="mandatory" @checked($trainingProgram?->enrollment_type == 'mandatory')>
                <label class="form-check-label d-flex align-items-center" for="mandatory">
                    <i class="mdi mdi-shield-check-outline mr-2 text-success"></i>
                    <div>
                        <div class="font-weight-bold">{{ translate('Mandatory') }}</div>
                        <small class="text-muted">{{ translate('Required for all assigned employees') }}</small>
                    </div>
                </label>
            </div>

            <div class="form-check ml-2">
                <input class="form-check-input" type="radio" name="enrollment_type" id="self_enrollment"
                    value="self_enrollment" @checked($trainingProgram?->enrollment_type == 'self_enrollment')>
                <label class="form-check-label d-flex align-items-center" for="self_enrollment">
                    <i class="mdi mdi-account-check-outline mr-2 text-primary"></i>
                    <div>
                        <div class="font-weight-bold">{{ translate('Self Enrollment') }}</div>
                        <small class="text-muted">{{ translate('Employee can enroll voluntarily') }}</small>
                    </div>
                </label>
            </div>

        </div>
    </div>

</div>
