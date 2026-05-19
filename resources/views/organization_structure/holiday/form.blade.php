<div class="row">

    <div class="col-md-12 mb-3">
        <label class="form-label" for="name">
            {{ translate('Holiday Name') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <input type="text" name="name" id="name" class="form-control"
                placeholder="{{ translate('e.g. Christmas Day') }}" required>
        </div>
    </div>


    <div class="col-md-12 mb-3">
        <label class="form-label" for="category">
            {{ translate('category') }} <span class="text-danger">*</span>
        </label>
        <select name="category" class="form-control" id="category" required>
            <option value="">-- {{ translate('Select Category') }} --</option>
            <option value="national"> {{ translate('National') }} </option>
            <option value="religious"> {{ translate('Religious') }} </option>
            <option value="company_specific"> {{ translate('Company Specific') }} </option>
            <option value="regional"> {{ translate('Regional') }} </option>
        </select>
    </div>


    <div class="col-md-12 mb-3">
        <label class="form-label" for="start_date">
            {{ translate('Start Date') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
            </div>
            <input type="date" name="start_date" id="start_date" class="form-control" required>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="end_date">
            {{ translate('End Date') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"> <i class="mdi mdi-calendar"></i></span>
            </div>
            <input type="date" name="end_date" id="end_date" class="form-control">
        </div>
    </div>


    <div class="col-md-12 mb-3">
        <label class="form-label" for="description">
            {{ translate('Description') }}
        </label>
        <textarea name="description" rows="2" class="form-control" id="description" required
            placeholder="{{ translate('Brief description of the document type') }}"></textarea>
    </div>

    <div class="col-12 mb-3">
        <label class="form-label">{{ translate('Select Branches') }} <span class="text-danger">*</span></label>
        <div class="border rounded p-2">
            @foreach ($branches as $branch)
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="branch_ids[]" id="branch_{{ $branch->id }}"
                        value="{{ $branch->id }}" @checked(in_array($branch->id, $holiday?->branches->pluck('id')->toArray() ?? []))>
                    <label class="form-check-label" for="branch_{{ $branch->id }}">
                        {{ translate($branch->name) }}
                    </label>
                </div>
            @endforeach
        </div>
    </div>
</div>
