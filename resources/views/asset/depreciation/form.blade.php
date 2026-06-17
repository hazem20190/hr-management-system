<div class="row">

    <div class="col-md-12 mb-3">
        <label class="form-label" for="name">
            {{ translate('Asset Type Name') }} <span class="text-danger">*</span>
        </label>

        <input type="text" name="name" id="name" class="form-control"
            placeholder="{{ translate('e.g., Laptop, Furniture, Vehicle') }}" required>
    </div>

    <div class="col-12 mb-3">
        <label class="form-label" for="description">
            {{ translate('Description') }}
        </label>

        <textarea name="description" rows="3" class="form-control" id="description"
            placeholder="{{ translate('Brief description of the asset type') }}"></textarea>
    </div>

</div>
