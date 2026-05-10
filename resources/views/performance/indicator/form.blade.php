<div class="col-md-12 mb-3">
    <label class="form-label" for="name">
        {{ translate('Indicator Name') }} <span class="text-danger">*</span>
    </label>

    <input type="text" name="name" id="name" class="form-control"
        placeholder="{{ translate('e.g. Communication Skills') }}" required>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label">
        {{ translate('Category') }} <span class="text-danger">*</span>
    </label>
    <select name="category_id" class="form-control" required>
        <option value="">-- {{ translate('Select category') }} --</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}"> {{ $category->name }} </option>
        @endforeach
    </select>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="description">
        {{ translate('Description') }}
    </label>

    <textarea name="description" rows="2" class="form-control" id="description" required
        placeholder="{{ translate('e.g. Measures the ability to communicate effectively...') }}"></textarea>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="measure_unit">
        {{ translate('Measurement Unit') }} <span class="text-danger">*</span>
    </label>

    <input type="text" name="measure_unit" id="measure_unit" class="form-control"
        placeholder="{{ translate('e.g. Rating 1-5, Percentage, etc.') }}" required>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="target_value">
        {{ translate('Target Value') }} <span class="text-danger">*</span>
    </label>

    <input type="text" name="target_value" id="target_value" class="form-control"
        placeholder="{{ translate('e.g. Communication Skills') }}" required>
</div>

<div class="col-12 mt-1">
    <div class="border rounded p-3">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="status" id="status" @checked(!isset($Indicators) || (isset($Indicators->status) && $Indicators->status == 'active'))>
            <label class="form-check-label" for="status">{{ translate('Is Active') }}</label>
        </div>
    </div>

</div>
