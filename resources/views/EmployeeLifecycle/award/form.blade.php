<div class="col-md-12 mb-3">
    <label class="form-label" for="employee">
        {{ translate('Employee') }} <span class="text-danger">*</span>
    </label>
    <select name="employee_id" class="form-control" id="employee" required>
        <option value="">-- {{ translate('Select employee') }} --</option>
        @foreach ($employees as $employee)
            <option value="{{ $employee->id }}"> {{ $employee->name }} </option>
        @endforeach
    </select>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="awardType">
        {{ translate('Award Type') }} <span class="text-danger">*</span>
    </label>
    <select name="award_type_id" class="form-control" id="awardType" required>
        <option value="">-- {{ translate('Select Award Type') }} --</option>
        @foreach ($awardTypes as $awardType)
            <option value="{{ $awardType->id }}"> {{ $awardType->name }} </option>
        @endforeach
    </select>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="award_date">
        {{ translate('Award Date') }} <span class="text-danger">*</span>
    </label>
    <div class="input-group">
        <div class="input-group-prepend">
            <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
        </div>
        <input type="date" name="award_date" id="award_date" class="form-control" required>
    </div>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="gift"> {{ translate('Gift') }} </label>
    <input type="text" name="gift" id="gift" class="form-control"
        placeholder="{{ translate('e.g. Laptop, Gift Card, Trophy') }} " required>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="description">
        {{ translate('Description') }}
    </label>
    <textarea name="description" rows="2" class="form-control" id="description"
        placeholder="{{ translate('e.g. Awarded for outstanding performance...') }}"></textarea>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="certificate_path">
        {{ translate('Certificate') }}
    </label>
    <div class="input-group mb-3">
        <div class="input-group-prepend">
            <span class="input-group-text bg-light"><i class="fas fa-file-pdf text-danger"></i></span>
        </div>
        <div class="custom-file">
            <input type="file" name="certificate_path" class="custom-file-input" id="certificate_path"
                aria-describedby="inputGroupFileAddon01" accept=".pdf,.doc,.docx">
            <label class="custom-file-label"
                for="certificate_path">{{ translate('Select certificate file...') }}</label>
        </div>
    </div>
    <div class="form-text text-muted">
        <i class="fas fa-info-circle me-1"></i> {{ translate('PDF or Word file, max 2MB') }}
    </div>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="photo_path">
        {{ translate('Photo') }}
    </label>
    <div class="input-group mb-3">
        <div class="input-group-prepend">
            <span class="input-group-text bg-light"><i class="fas fa-image text-danger"></i></span>
        </div>
        <div class="custom-file">
            <input type="file" name="photo_path" class="custom-file-input" id="photo_path"
                aria-describedby="inputGroupFileAddon01" accept=".jpg,.jpeg,.png,.webp">
            <label class="custom-file-label" for="photo_path">{{ translate('Select photo file...') }}</label>
        </div>
    </div>
    <div class="form-text text-muted">
        <i class="fas fa-info-circle me-1"></i> {{ translate('JPG, JPEG, PNG or WEBP, max 2MB') }}
    </div>
</div>
