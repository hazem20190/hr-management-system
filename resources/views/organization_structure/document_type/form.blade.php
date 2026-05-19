<div class="row">

    <div class="col-md-12 mb-3">
        <label class="form-label" for="name">
            {{ translate('Document Type Name') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <input type="text" name="name" id="name" class="form-control"
                placeholder="{{ translate('e.g., Passport, National ID, Contract') }}" required>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="description">
            {{ translate('Description') }}
        </label>
        <textarea name="description" rows="2" class="form-control" id="description" required
            placeholder="{{ translate('Brief description of the document type') }}"></textarea>
    </div>


    <div class="col-md-12 mb-3">
        <label class="form-label" for="status">
            {{ translate('status') }} <span class="text-danger">*</span>
        </label>
        <select name="status" class="form-control" id="status" required>
            <option value="">-- {{ translate('Select status') }} --</option>
            <option value="required"> {{ translate('Required') }} </option>
            <option value="optional"> {{ translate('Optional') }} </option>
        </select>
    </div>

</div>
