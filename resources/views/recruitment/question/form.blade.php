<div class="row">

    <div class="col-md-12 mb-3">
        <label class="form-label" for="question">
            {{ translate('Question') }} <span class="text-danger">*</span>
        </label>
        <textarea name="question" rows="2" class="form-control" id="question" required
            placeholder="{{ translate('e.g. What is your expected salary range?') }}"></textarea>
    </div>

    <div class="col-md-12 mb-3">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="required" id="required" value="1"
                @checked(isset($question->required))>
            <label class="form-check-label" for="required">{{ translate('Is Required') }}</label>
        </div>

    </div>
</div>

</div>
