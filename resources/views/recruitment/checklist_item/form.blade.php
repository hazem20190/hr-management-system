<div class="row">

    <div class="col-md-12 mb-3">
        <label class="form-label" for="onboarding_checklist_id">
            <i class="mdi mdi-format-list-checks mr-1"></i>
            {{ translate('Checklist') }}
            <span class="text-danger">*</span>
        </label>

        <div class="input-group">
            <select name="onboarding_checklist_id" class="form-control" id="onboarding_checklist_id" required>
                <option value="">-- {{ translate('Select Checklist') }} --</option>

                @foreach ($onboardingChecklist as $checklist)
                    <option value="{{ $checklist->id }}">
                        {{ $checklist->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="name">
            <i class="mdi mdi-clipboard-text mr-1"></i>
            {{ translate('Task Name') }}
            <span class="text-danger">*</span>
        </label>

        <div class="input-group">
            <input type="text" name="name" id="name" class="form-control"
                placeholder="{{ translate('e.g. Submit signed employment contract') }}" required>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="description">
            <i class="mdi mdi-note-text mr-1"></i>
            {{ translate('Description') }}
        </label>

        <div class="input-group">
            <textarea name="description" rows="2" class="form-control" id="description"
                placeholder="{{ translate('e.g. Employee must sign and return the employment contract...') }}"></textarea>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="category">
            <i class="mdi mdi-shape mr-1"></i>
            {{ translate('Category') }}
            <span class="text-danger">*</span>
        </label>

        <div class="input-group">
            <select name="category" id="category" class="form-control" required>
                <option value="documentation" @selected($checklistItem?->category == 'documentation')>
                    {{ translate('Documentation') }}
                </option>

                <option value="it_setup" @selected($checklistItem?->category == 'it_setup')>
                    {{ translate('IT Setup') }}
                </option>

                <option value="training" @selected($checklistItem?->category == 'training')>
                    {{ translate('Training') }}
                </option>

                <option value="hr" @selected($checklistItem?->category == 'hr')>
                    {{ translate('HR') }}
                </option>

                <option value="facilities" @selected($checklistItem?->category == 'facilities')>
                    {{ translate('Facilities') }}
                </option>

                <option value="other" @selected($checklistItem?->category == 'other')>
                    {{ translate('Other') }}
                </option>
            </select>
        </div>
    </div>

    <div class="col-12 mt-2">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="required" id="required" value="1"
                @checked($checklistItem?->required)>

            <label class="form-check-label" for="required">
                {{ translate('Is Required Task') }}
            </label>
        </div>
    </div>

    <div class="col-12 mt-2">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="status" id="status" @checked(!isset($checklistItem) || (isset($checklistItem->status) && $checklistItem->status == 'active'))>

            <label class="form-check-label" for="status">
                {{ translate('Is Active') }}
            </label>
        </div>
    </div>

</div>
