<div class="row">

    <div class="col-md-12 mb-3">
        <label class="form-label" for="name">
            {{ translate('Location Name') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <input type="text" name="name" id="name" class="form-control"
                placeholder="{{ translate('e.g. New York Office') }}" required>
        </div>
    </div>


    <div class="col-12 mt-1">
        <div class="border rounded p-3">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="remote_work" id="remote_work" value="1"
                    @checked(optional($jobLocation)->remote_work)>
                <label class="form-check-label" for="remote_work">{{ translate('Remote Work') }}</label>
            </div>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="address">
            {{ translate('Address') }}
        </label>
        <textarea name="address" rows="2" class="form-control" id="address"
            placeholder="{{ translate('e.g. 123 Main Street, Suite 100') }}"></textarea>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="city">
            {{ translate('City') }}
        </label>
        <div class="input-group">
            <input type="text" name="city" id="city" class="form-control"
                placeholder="{{ translate('e.g. New York') }}">
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="state">
            {{ translate('State') }}
        </label>
        <div class="input-group">
            <input type="text" name="state" id="state" class="form-control"
                placeholder="{{ translate('e.g. California') }}">
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="country">
            {{ translate('Country') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <input type="text" name="country" id="country" class="form-control"
                placeholder="{{ translate('e.g. United States') }}" required>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="postal_code">
            {{ translate('Postal Code') }}
        </label>
        <div class="input-group">
            <input type="text" name="postal_code" id="postal_code" class="form-control"
                placeholder="{{ translate('e.g. 10001') }}">
        </div>
    </div>

    <div class="col-12 mt-1">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="status" id="status" @checked(!isset($jobLocation) || (isset($jobLocation->status) && $jobLocation->status == 'active'))>
            <label class="form-check-label" for="status">{{ translate('Is Active') }}</label>
        </div>
    </div>

</div>
