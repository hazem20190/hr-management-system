<div class="row">

    <div class="col-md-12 mb-3">
        <label class="form-label" for="candidate_id">
            <i class="ti ti-user mr-1"></i>
            {{ translate('Candidate') }} <span class="text-danger">*</span>
        </label>
        <select name="candidate_id" class="form-control" id="candidate_id" required>
            <option value="">-- {{ translate('Select Candidate') }} --</option>
            @foreach ($candidates as $candidate)
                <option value="{{ $candidate->id }}" data-job-posting="{{ $candidate->job_posting_id }}">
                    {{ $candidate->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="interview_round_id">
            <i class="ti ti-user mr-1"></i>
            {{ translate('Interview Round') }} <span class="text-danger">*</span>
        </label>
        <select name="interview_round_id" class="form-control" id="interview_round_id" required>
            <option value="">-- {{ translate('Select interview Round') }} --</option>
            @foreach ($interviewRounds as $round)
                <option value="{{ $round->id }}" data-job-posting="{{ $round->job_posting_id }}">{{ $round->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="interview_type_id">
            <i class="ti ti-user mr-1"></i>
            {{ translate('Interview Type') }} <span class="text-danger">*</span>
        </label>
        <select name="interview_type_id" class="form-control" id="interview_type_id" required>
            <option value="">-- {{ translate('Select interview Type') }} --</option>
            @foreach ($interviewTypes as $type)
                <option value="{{ $type->id }}">{{ $type->name }}
                </option>
            @endforeach
        </select>
    </div>


    <div class="col-md-12 mb-3">
        <label class="form-label" for="interview_date">
            <i class="mdi mdi-calendar mr-1"></i>
            {{ translate('Interview Date') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
            </div>
            <input type="date" name="interview_date" id="interview_date" class="form-control" required>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="interview_time">
            <i class="mdi mdi-clock-outline mr-1"></i>
            {{ translate('Interview time') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="mdi mdi-clock-outline"></i></span>
            </div>
            <input type="time" name="interview_time" id="interview_time" class="form-control" required>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="interview_duration">
            <i class="mdi mdi-clock-time-four-outline mr-1"></i>
            {{ translate('Duration(minutes)') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="mdi mdi-clock-time-four-outline"></i></span>
            </div>
            <input type="number" name="interview_duration" id="interview_duration" class="form-control" min="0"
                step="1" placeholder="{{ translate('e.g. 60') }}" required>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="location">
            <i class="ti ti-map mr-1"></i>
            {{ translate('Location') }}
        </label>
        <input type="text" name="location" id="location" class="form-control"
            placeholder="{{ translate('e.g. Conference Room A, Floor 2') }}">
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="meeting_link">
            {{ translate('Meeting Link') }}
        </label>
        <input type="text" name="meeting_link" id="meeting_link" class="form-control"
            placeholder="{{ translate('//meet.google.com/xxx-xxxx-xxx') }}">
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="user_id">
            <i class="ti ti-user mr-1"></i>
            {{ translate('Interviewers') }} <span class="text-danger">*</span>
        </label>
        <select name="user_id" class="form-control" id="user_id" required>
            <option value="">-- {{ translate('Select interviewers') }} --</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}">{{ $user->name }}
                </option>
            @endforeach
        </select>
    </div>

</div>



<script>
    const allRounds = document.querySelectorAll(
        '#interview_round_id option[data-job-posting]'
    );

    document.getElementById('candidate_id')
        .addEventListener('change', function() {

            const selectedOption =
                this.options[this.selectedIndex];

            const jobPostingId =
                selectedOption.dataset.jobPosting;

            allRounds.forEach(option => {

                option.style.display =
                    option.dataset.jobPosting === jobPostingId ?
                    '' :
                    'none';
            });

            document.getElementById(
                'interview_round_id'
            ).value = '';
        });
</script>
