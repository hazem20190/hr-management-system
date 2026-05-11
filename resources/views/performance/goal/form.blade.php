<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label" for="employee">
            {{ translate('Employee') }} <span class="text-danger">*</span>
        </label>
        <select name="employee_id" class="form-control" id="employee" required>
            <option value="">-- {{ translate('Select employee') }} --</option>
            @foreach ($employees as $employee)
                <option value="{{ $employee->id }}"> {{ $employee->name }} </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label" for="goalType">
            {{ translate('Goal Type') }} <span class="text-danger">*</span>
        </label>
        <select name="goal_type_id" class="form-control" id="goalType" required>
            <option value="">-- {{ translate('Select Goal Type') }} --</option>
            @foreach ($goalTypes as $goalType)
                <option value="{{ $goalType->id }}"> {{ $goalType->name }} </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label" for="name">
            {{ translate('Goal Title') }} <span class="text-danger">*</span>
        </label>

        <input type="text" name="name" id="name" class="form-control"
            placeholder="{{ translate('e.g. Improve Customer Satisfaction') }}" required>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label" for="description">
            {{ translate('Description') }}
        </label>

        <textarea name="description" rows="2" class="form-control" id="description"
            placeholder="{{ translate('e.g. Achieve a customer satisfaction score of 90% or above...') }}"></textarea>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label" for="start_date">
            {{ translate('Start Date') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
            </div>
            <input type="text" data-attr="date" name="start_date" id="start_date" class="form-control" required>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label" for="end_date">
            {{ translate('End Date') }} <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"> <i class="mdi mdi-calendar"></i></span>
            </div>
            <input type="text" data-attr="date" name="end_date" id="end_date" class="form-control">
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label" for="target">
            {{ translate('Target') }} <span class="text-danger">*</span>
        </label>

        <input type="text" name="target" id="target" class="form-control"
            placeholder="{{ translate('e.g. Complete 5 projects, Achieve 95% accuracy, etc.') }}" required>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label" for="progress">
            {{ translate('Progress(%)') }} <span class="text-danger">*</span>
        </label>

        <input type="number" name="progress" id="progress" class="form-control"
            placeholder="{{ translate('e.g. 50') }}" required>
    </div>


    <div class="col-6 mb-3">
        <label class="form-label">{{ translate('Status') }} <span class="text-danger">*</span></label>
        <div class="border rounded p-2 d-flex gap-4">

            <div class="form-check ml-4">
                <input class="form-check-input" type="radio" name="status" id="status_not_started"
                    value="not started" @checked(!isset($goal) || $goal->status == 'not started')>
                <label class="form-check-label" for="status_not_started">
                    {{ translate('Not Started') }}
                </label>
            </div>

            <div class="form-check ml-5">
                <input class="form-check-input" type="radio" name="status" id="status_inprogress" value="inprogress"
                    @checked(isset($goal) && $goal->status == 'inprogress')>
                <label class="form-check-label" for="status_inprogress">
                    {{ translate('Inprogress') }}
                </label>
            </div>

            <div class="form-check ml-5">
                <input class="form-check-input" type="radio" name="status" id="status_completed"
                    value="completed" @checked(isset($goal) && $goal->status == 'completed')>
                <label class="form-check-label" for="status_completed">
                    {{ translate('Completed') }}
                </label>
            </div>

        </div>
    </div>
</div>
