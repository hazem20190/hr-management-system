<div class="row">

    <div class="col-md-12 mb-3">
        <label class="form-label" for="job_posting_id">
            {{ translate('Job Posting') }} <span class="text-danger">*</span>
        </label>
        <select name="job_posting_id" class="form-control" id="job_posting_id" required>
            <option value="">-- {{ translate('Select Job Posting') }} --</option>
            @foreach ($jobPostings as $jobPosting)
                <option value="{{ $jobPosting->id }}">{{ $jobPosting->code }} - {{ $jobPosting->name }} </option>
            @endforeach
        </select>
    </div>


    <div class="col-md-12 mb-3">
        <label class="form-label" for="name">
            {{ translate('Name') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <input type="text" name="name" id="name" class="form-control"
                placeholder="{{ translate('e.g. Technical Interview') }}" required>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <label for="sequence_number">{{ translate('Sequence Number') }} <span class="text-danger">*</span></label>
        <input type="number" id="sequence_number" name="sequence_number" min="0" class="form-control"
            step="0.01" placeholder="e.g. 1" required>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="description">
            {{ translate('Description') }}
        </label>
        <textarea name="description" rows="2" class="form-control" id="description"
            placeholder="{{ translate('e.g. Technical assessment to evaluate coding skills...') }}"></textarea>
    </div>

    <div class="col-12 mt-1">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="status" id="status" @checked(!isset($interviewRound) || (isset($interviewRound->status) && $interviewRound->status == 'active'))>
            <label class="form-check-label" for="status">{{ translate('Is Active') }}</label>
        </div>

    </div>
</div>

</div>
