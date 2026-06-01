<div class="row">


    <div class="col-md-12 mb-3">
        <label for="training_program_id"><i class="mdi mdi-format-list-bulleted-program"></i>
            {{ translate('Training program') }} <span class="text-danger">*</span></label>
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
        <label class="form-label" for="name"> <i class="mdi mdi-text-short"></i>
            {{ translate('Assessment Name') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <input type="text" name="name" id="name" class="form-control"
                placeholder="{{ translate('e.g. Coding Skills Assessment') }}" required>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="description"><i class="mdi mdi-text"></i>
            {{ translate('Description') }}
        </label>
        <div class="input-group">
            <textarea name="description" rows="2" class="form-control" id="description"
                placeholder="{{ translate('e.g. This assessment evaluates the employee\'s coding skills..') }}"></textarea>
        </div>
    </div>


    <div class="col-md-12 mb-3">
        <label class="form-label"><i class="mdi mdi-toggle-switch-outline"></i>
            {{ translate('assessment_type') }} <span class="text-danger">*</span></label>
        <div class="input-group">
            <select name="assessment_type" class="form-control" required>
                <option value="quiz" @selected($trainingAssessment?->assessment_type == 'quiz')>{{ translate('Quiz') }}</option>
                <option value="practical" @selected($trainingAssessment?->assessment_type == 'practical')>{{ translate('Practical') }}</option>
                <option value="presentation" @selected($trainingAssessment?->assessment_type == 'presentation')>{{ translate('Presentation') }}</option>
            </select>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="score"><i class="mdi mdi-account-group-outline"></i>
            {{ translate('Passing Score (%)') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <input type="number" name="score" id="score" class="form-control" min="0" step="1"
                placeholder="{{ translate('e.g. 70') }}" required>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="assessment_criteria"><i class="mdi mdi-clipboard-list-outline"></i>
            {{ translate('Assessment Criteria') }}
        </label>
        <div class="input-group">
            <textarea name="assessment_criteria" rows="2" class="form-control" id="assessment_criteria"
                placeholder="{{ translate('e.g. Employee must demonstrate proficiency in all core areas...') }}"></textarea>
        </div>
    </div>

</div>
