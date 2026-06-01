<div class="row">

    <div class="col-md-12 mb-3">
        <label for="training_program_id">
            <i class="mdi mdi-clipboard-text-outline mr-1"></i>
            {{ translate('Training Program') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <select name="training_program_id" id="training_program_id" class="form-control" required>
                <option value="">-- {{ translate('Select Training Program') }} --</option>
                @foreach ($trainingPrograms as $program)
                    <option value="{{ $program->id }}">{{ $program->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="name">
            <i class="mdi mdi-text-short mr-1"></i>
            {{ translate('Session Name') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <input type="text" name="name" id="name" class="form-control"
                placeholder="{{ translate('e.g. Morning Batch - Week 1') }}" required>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label" for="start_date">
            <i class="mdi mdi-calendar mr-1"></i>
            {{ translate('Start Date') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <input type="date" name="start_date" id="start_date" class="form-control" required>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label" for="end_date">
            <i class="mdi mdi-calendar-check mr-1"></i>
            {{ translate('End Date') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <input type="date" name="end_date" id="end_date" class="form-control" required>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">
            <i class="mdi mdi-map-marker-outline mr-1"></i>
            {{ translate('Location Type') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <select name="location_type" class="form-control" required>
                <option value="physical" @selected($trainingSession?->location_type == 'physical')>{{ translate('Physical') }}</option>
                <option value="virtual" @selected($trainingSession?->location_type == 'virtual')>{{ translate('Virtual') }}</option>
            </select>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label" for="location">
            <i class="mdi mdi-map-marker mr-1"></i>
            {{ translate('Location') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <input type="text" name="location" id="location" class="form-control"
                placeholder="{{ translate('e.g. Conference Room A, Head Office') }}" required>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="meeting_link">
            <i class="mdi mdi-link-variant mr-1"></i>
            {{ translate('Meeting Link') }}
        </label>
        <div class="input-group">
            <input type="text" name="meeting_link" id="meeting_link" class="form-control"
                placeholder="{{ translate('e.g. https://meet.google.com/abc-xyz') }}">
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label">
            <i class="mdi mdi-toggle-switch-outline mr-1"></i>
            {{ translate('Status') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <select name="status" class="form-control" required>
                <option value="scheduled" @selected($trainingSession?->status == 'scheduled')>{{ translate('Scheduled') }}</option>
                <option value="in_progress" @selected($trainingSession?->status == 'in_progress')>{{ translate('In Progress') }}</option>
                <option value="completed" @selected($trainingSession?->status == 'completed')>{{ translate('Completed') }}</option>
                <option value="cancelled" @selected($trainingSession?->status == 'cancelled')>{{ translate('Cancelled') }}</option>
            </select>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="notes">
            <i class="mdi mdi-text mr-1"></i>
            {{ translate('Notes') }}
        </label>
        <div class="input-group">
            <textarea name="notes" rows="2" class="form-control" id="notes"
                placeholder="{{ translate('e.g. Bring your laptop and training materials...') }}"></textarea>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="trainer_ids">
            <i class="mdi mdi-account-tie-outline mr-1"></i>
            {{ translate('Trainers') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <select name="trainer_ids[]" id="trainer_ids" class="form-control select2" multiple required>
                @foreach ($trainers as $trainer)
                    <option value="{{ $trainer->id }}" @selected($trainingSession?->trainers->contains($trainer->id))>
                        {{ $trainer->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

</div>
