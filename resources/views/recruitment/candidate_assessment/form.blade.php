<div class="row">

    <div class="col-md-12 mb-3">
        <label class="form-label" for="candidate_id">
            <i class="ti ti-user mr-1"></i>
            {{ translate('Candidate') }} <span class="text-danger">*</span>
        </label>
        <select name="candidate_id" class="form-control" id="candidate_id" required>
            <option value="">-- {{ translate('Select Candidate') }} --</option>
            @foreach ($candidates as $candidate)
                <option value="{{ $candidate->id }}">{{ $candidate->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="name">
            <i class="ti ti-clipboard-list mr-1"></i>
            {{ translate('Assessment Name') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="ti ti-clipboard-list"></i></span>
            </div>
            <input type="text" name="name" id="name" class="form-control"
                placeholder="{{ translate('e.g. Technical Skills Assessment') }}" required>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="score">
            <i class="mdi mdi-star mr-1"></i>
            {{ translate('Score') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="mdi mdi-star"></i></span>
            </div>
            <input type="number" name="score" id="score" class="form-control" min="0" step="1"
                placeholder="{{ translate('e.g. 85') }}" required>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="max_score">
            <i class="mdi mdi-chart-bar mr-1"></i>
            {{ translate('Max Score') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="mdi mdi-chart-bar"></i></span>
            </div>
            <input type="number" name="max_score" id="max_score" class="form-control" min="0" step="1"
                placeholder="{{ translate('e.g. 100') }}" required>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="status">
            <i class="mdi mdi-flag mr-1"></i>
            {{ translate('Status') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="mdi mdi-flag"></i></span>
            </div>
            <select name="status" id="status" class="form-control" required>
                <option value="pending" @selected(optional($candidateAssessment)->status == 'pending')>{{ translate('Pending') }}</option>
                <option value="pass" @selected(optional($candidateAssessment)->status == 'pass')>{{ translate('Pass') }}</option>
                <option value="fail" @selected(optional($candidateAssessment)->status == 'fail')>{{ translate('Fail') }}</option>
            </select>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="user_id">
            <i class="mdi mdi-account-check mr-1"></i>
            {{ translate('Conducted By') }} <span class="text-danger">*</span>
        </label>
        <select name="user_id" class="form-control" id="user_id" required>
            <option value="">-- {{ translate('Select Employee') }} --</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}">{{ $user->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="date">
            <i class="mdi mdi-calendar mr-1"></i>
            {{ translate('Assessment Date') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
            </div>
            <input type="date" name="date" id="date" class="form-control" required>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="comments">
            <i class="mdi mdi-comment-text mr-1"></i>
            {{ translate('Comments') }}
        </label>
        <textarea name="comments" rows="2" class="form-control" id="comments"
            placeholder="{{ translate('e.g. Candidate demonstrated strong analytical skills...') }}"></textarea>
    </div>

</div>
