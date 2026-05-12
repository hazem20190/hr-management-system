<div class="row">

    <div class="col-md-12 mb-3">
        <label class="form-label" for="name">
            {{ translate('Award Type Name') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <input type="text" name="name" id="name" class="form-control"
                placeholder="{{ translate('e.g., Employee of the Month, Best Performer') }}" required>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="description">
            {{ translate('Description') }}
        </label>
        <textarea name="description" rows="2" class="form-control" id="description" required
            placeholder="{{ translate('Brief description of the award type') }}"></textarea>
    </div>

    <div class="col-12 mt-1">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="status" id="status" @checked(!isset($awardType) || (isset($awardType->status) && $awardType->status == 'active'))>
            <label class="form-check-label" for="status">{{ translate('Is Active') }}</label>
        </div>

    </div>
</div>

</div>
