<div class="col-md-12 mb-3">
    <label class="form-label" for="name">
        {{ translate('Review Cycle Name') }} <span class="text-danger">*</span>
    </label>

    <input type="text" name="name" id="name" class="form-control"
        placeholder="{{ translate('e.g., Annual Review 2026') }}" required>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="frequency">
        {{ translate('Review Cycle frequency') }} <span class="text-danger">*</span>
    </label>

    <select name="frequency" id="frequency" class="form-control" required>
        <option value="">--Select Frequency--</option>
        <option value="monthly">Monthly</option>
        <option value="quarterly">Quarterly</option>
        <option value="semi-annual">Semi-Annual</option>
        <option value="annual">Annual</option>
        <option value="one-time">One-Time</option>
    </select>
</div>

<div class="col-md-12 mb-3">
    <label class="form-label" for="description">
        {{ translate('Description') }}
    </label>

    <textarea name="description" rows="4" class="form-control" id="description" required
        placeholder="{{ translate('Brief description of the review cycle') }}"></textarea>
</div>

<div class="col-12 mt-1">
    <div class="border rounded p-3">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="status" id="status" @checked(!isset($reviewCycle) || (isset($reviewCycle->status) && $reviewCycle->status == 'active'))>
            <label class="form-check-label" for="status">{{ translate('Is Active') }}</label>
        </div>
    </div>

</div>
