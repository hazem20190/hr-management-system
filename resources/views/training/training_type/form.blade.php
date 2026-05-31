<div class="row">

    <div class="col-md-12 mb-3">
        <label class="form-label" for="name">
            {{ translate('Interview Type Name') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <input type="text" name="name" id="name" class="form-control"
                placeholder="{{ translate('e.g. Technical Skills Training') }}" required>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="description">
            {{ translate('Description') }}
        </label>
        <textarea name="description" rows="2" class="form-control" id="description"
            placeholder="{{ translate('e.g. Training focused on improving technical skills...') }}"></textarea>
    </div>

    <div class="col-md-12 mb-3">
        <label for="branch_id">{{ translate('Branch') }} <span class="text-danger">*</span> </label>
        <select name="branch_id" id="branch_id" class="form-control">
            <option value="">-- Select Branch --</option>
            @foreach ($branches as $branch)
                <option value="{{ $branch->id }}">{{ $branch->name }}</option>
            @endforeach
        </select>
    </div>

</div>
