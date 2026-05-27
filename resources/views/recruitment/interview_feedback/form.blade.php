<style>
    .star-rating {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
    }

    .star-rating input {
        display: none;
    }

    .star-rating label {
        margin: 0;
        padding: 0 2px;
        cursor: pointer;
    }

    .star-rating label i {
        font-size: 24px;
        color: #d1d5db;
        transition: .2s;
    }

    .star-rating input:checked~label i,
    .star-rating label:hover i,
    .star-rating label:hover~label i {
        color: #fbbf24;
    }
</style>


<div class="row">

    <div class="col-md-12 mb-3">
        <label class="form-label" for="interview_id">
            <i class="ti ti-user mr-1"></i>
            {{ translate('interview') }} <span class="text-danger">*</span>
        </label>
        <select name="interview_id" class="form-control" id="interview_id" required>
            <option value="">-- {{ translate('Select interview') }} --</option>
            @foreach ($interviews as $interview)
                <option value="{{ $interview->id }}">
                    {{ $interview->candidate->name .
                        ' - ' .
                        $interview->interviewType->name .
                        '(' .
                        $interview->interviewRound->name .
                        ') - Interviewer : ' .
                        $interview->user->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="d-flex flex-column">

        <div class="form-group mb-3">

            <label class="font-weight-bold mb-1 d-block">{{ translate('Technical Rating') }}<span class="text-danger">
                    *</span></label>
            <div class="star-rating">
                @for ($i = 5; $i >= 1; $i--)
                    <input type="radio" name="technical_rating" id="technical_{{ $i }}"
                        value="{{ $i }}" required>

                    <label for="technical_{{ $i }}">
                        <i class="mdi mdi-star"></i>
                    </label>
                @endfor
            </div>
        </div>

        <div class="form-group mb-3">
            <label class="font-weight-bold mb-1 d-block">{{ translate('Communication Rating') }}<span
                    class="text-danger"> *</span></label>

            <div class="star-rating">
                @for ($i = 5; $i >= 1; $i--)
                    <input type="radio" name="communication_rating" id="communication_{{ $i }}"
                        value="{{ $i }}" required>

                    <label for="communication_{{ $i }}">
                        <i class="mdi mdi-star"></i>
                    </label>
                @endfor
            </div>
        </div>

        <div class="form-group mb-2">
            <label class="font-weight-bold mb-1 d-block">{{ translate('Cultural Fit Rating') }}<span
                    class="text-danger"> *</span></label>

            <div class="star-rating">
                @for ($i = 5; $i >= 1; $i--)
                    <input type="radio" name="cultural_fit_rating" id="cultural_{{ $i }}"
                        value="{{ $i }}" required>

                    <label for="cultural_{{ $i }}">
                        <i class="mdi mdi-star"></i>
                    </label>
                @endfor
            </div>
        </div>

    </div>


    <div class="col-md-12 mb-3">
        <label class="form-label" for="recommendation">{{ translate('Recommendation') }} <span
                class="text-danger">*</span></label>
        <select name="recommendation" class="form-control" required>
            <option value="strong_hire" @selected(optional($interviewFeedback)->recommendation == 'strong_hire')>{{ translate('Strong Hire') }}</option>
            <option value="hire" @selected(optional($interviewFeedback)->recommendation == 'hire')>{{ translate('Hire') }}</option>
            <option value="maybe" @selected(optional($interviewFeedback)->recommendation == 'maybe')>{{ translate('Maybe') }}</option>
            <option value="reject" @selected(optional($interviewFeedback)->recommendation == 'reject')>{{ translate('Reject') }}</option>
            <option value="strong_reject" @selected(optional($interviewFeedback)->recommendation == 'strong_reject')>{{ translate('Strong Reject') }}</option>
        </select>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="strengths">
            <i class="mdi mdi-comment-text mr-1"></i>
            {{ translate('Strengths') }}<span class="text-danger">*</span>
        </label>
        <textarea name="strengths" rows="2" class="form-control" id="strengths" required
            placeholder="{{ translate('e.g. Strong problem-solving skills, excellent communication...') }}"></textarea>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="weaknesses">
            <i class="mdi mdi-comment-text mr-1"></i>
            {{ translate('Weaknesses') }}
        </label>
        <textarea name="weaknesses" rows="2" class="form-control" id="weaknesses"
            placeholder="{{ translate('e.g. Needs improvement in time management...') }}"></textarea>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="comments">
            <i class="mdi mdi-comment-text mr-1"></i>
            {{ translate('Comments') }}
        </label>
        <textarea name="comments" rows="2" class="form-control" id="comments"
            placeholder="{{ translate('e.g. Overall a strong candidate, recommend for next round...') }}"></textarea>
    </div>

</div>
