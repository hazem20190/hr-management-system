<div class="row">

    <div class="col-md-12 mb-3">
        <label class="form-label" for="name">
            {{ translate('Checklist Name') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <input type="text" name="name" id="name" class="form-control"
                placeholder="{{ translate('e.g. Software Engineer Onboarding') }}" required>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="description">
            {{ translate('Description') }}
        </label>
        <textarea name="description" rows="2" class="form-control" id="description"
            placeholder="{{ translate('e.g. Standard onboarding checklist for new software engineers...') }}"></textarea>
    </div>

    <div class="col-12 mt-1">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="default" id="default" value="1"
                @checked($onboardingChecklist?->default)>
            <label class="form-check-label" for="default">{{ translate('Is Default') }}</label>
        </div>
    </div>

    <div class="col-12 mt-1">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="status" id="status" @checked(!isset($onboardingChecklist) || (isset($onboardingChecklist->status) && $onboardingChecklist->status == 'active'))>
            <label class="form-check-label" for="status">{{ translate('Is Active') }}</label>
        </div>
    </div>

</div>
