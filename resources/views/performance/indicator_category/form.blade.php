<div class="col-md-12 mb-3">
    <label class="form-label" for="name">
        {{ translate('Indicator Category') }} <span class="text-danger">*</span>
    </label>

    <input type="text" name="name" id="name" class="form-control"
        placeholder="{{ translate('e.g. Communication Skills') }}" required>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="description">
        {{ translate('Description') }}
    </label>

    <textarea name="description" rows="4" class="form-control" id="description" required
        placeholder="{{ translate('e.g. Indicators related to communication and interpersonal skills...') }}"></textarea>
</div>

<div class="col-12 mt-1">
    <div class="border rounded p-3">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="status" id="status" @checked(!isset($IndicatorCategoreis) || (isset($IndicatorCategoreis->status) && $IndicatorCategoreis->status == 'active'))>
            <label class="form-check-label" for="status">{{ translate('Is Active') }}</label>
        </div>
    </div>

</div>
