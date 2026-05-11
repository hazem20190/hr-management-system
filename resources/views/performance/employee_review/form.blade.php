<style>
    :root {
        --primary: #0ea66f;
        --dark: #1e2937;
        --gray: #64748b;
        --border: #c0d0e6;
    }

    body {
        background: #f1f5f9;
        font-family: 'Inter', system-ui, sans-serif;
    }

    .card-pro {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.09);
        background: white;
    }

    .card-header-pro {
        background: #f8fafc;
        padding: 18px 24px;
        border-bottom: 1px solid var(--border);
    }

    .indicator-row {
        padding: 16px 24px;
        border-bottom: 1px solid #f1f5f9;
        transition: background 0.2s;
    }

    .indicator-row:hover {
        background: #f8fafc;
    }

    .indicator-row:last-child {
        border-bottom: none;
    }

    .indicator-name {
        font-size: 15.5px;
        font-weight: 600;
        margin-bottom: 4px;
    }

    .indicator-desc {
        font-size: 13.5px;
        color: var(--gray);
        margin-bottom: 10px;
        line-height: 1.4;
    }

    .meta-info {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 12px;
    }

    .tags {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
        padding-left: 26px;
    }

    .tag {
        font-size: 11.5px;
        padding: 2px 9px;
        border-radius: 20px;
        border: 0.5px solid;
        font-weight: 500;
    }

    .tag-pct {
        background: #e6f1fb;
        color: #185fa5;
        border-color: #b5d4f4;
    }

    .tag-tgt {
        background: #e1f5ee;
        color: #0f6e56;
        border-color: #9fe1cb;
    }

    .tag-wt {
        background: #f1efe8;
        color: #5f5e5a;
        border-color: #d3d1c7;
    }

    .meta-info span {
        font-size: 12.5px;
        background: #f1f5f9;
        padding: 3px 10px;
        border-radius: 20px;
    }

    /* Compact Star Rating */
    .stars {
        display: flex;
        gap: 4px;
        font-size: 26px;
        color: #e2e8f0;
        flex-direction: row-reverse;
    }

    .stars label {
        cursor: pointer;
        transition: all 0.2s;
    }

    .stars label:hover,
    .stars label:hover~label,
    .stars input:checked~label {
        color: #f59e0b;
        transform: scale(1.15);
    }

    .form-control-pro {
        border-radius: 10px;
        border: 2px solid var(--border);
        font-size: 14px;
        padding: 5px 14px;
    }

    .form-control-pro:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(14, 166, 111, 0.15);
    }

    .section-title {
        font-size: 12.5px;
        font-weight: 700;
        text-transform: uppercase;
        color: var(--gray);
        margin-bottom: 5px;
    }
</style>
<div class="container-fluid py-0" style="max-width: 1250px;">

    <div class="card-pro mb-4">
        <div class="card-header-pro">
            <h6 class="mb-0">Review Details</h6>
        </div>
        <div class="card-body p-6">
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="section-title">{{ translate('Employee') }}</div>
                    <select class="form-control form-control-pro" name="employee_id" id="employee_id">
                        <option value="">--{{ translate('Select Employee') }}--</option>
                        @foreach ($employees as $employee)
                            <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="section-title">{{ translate('Reviewer') }}</div>
                    <select class="form-control form-control-pro" name="reviewer_id" id="reviewer_id">
                        <option value="">--{{ translate('Select Reviewer') }}--</option>
                        @foreach ($managers as $manager)
                            <option value="{{ $manager->id }}">{{ $manager->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="section-title">{{ translate('Review Cycle') }}</div>
                    <select class="form-control form-control-pro" name="review_cycle_id" id="review_cycle_id">
                        <option value="">--{{ translate('Select Review Cycle') }}--</option>
                        @foreach ($reviewCycles as $reviewCycle)
                            <option value="{{ $reviewCycle->id }}">{{ $reviewCycle->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="section-title">{{ translate('Review Date') }}</div>
                    <input type="text" data-attr="date" class="form-control form-control-pro" name="review_date" required>
                </div>
            </div>
        </div>
    </div>

    <h5 class="font-weight-bold mb-3">Performance Indicators</h5>

    @foreach ($indicatorCategories as $cat)
        <div class="card-pro">

            <div class="card-header-pro d-flex justify-content-between align-items-center">
                <h6 class="mb-0">{{ $cat->name }}</h6>
            </div>

            @foreach ($cat->indicators as $indicator)
                <div class="indicator-row">
                    <div class="row align-items-center">
                        <div class="col-lg-5 col-md-6">
                            <div class="indicator-name">{{ $indicator->name }}</div>
                            <div class="indicator-desc">{{ $indicator->description }}</div>
                            <div class="tags">
                                <span class="tag tag-pct">{{ $indicator->measure_unit }}</span>
                                <span class="tag tag-tgt">Target: {{ $indicator->target_value }}</span>
                                <span class="tag tag-wt">Weight: 1</span>
                            </div>
                        </div>
                        <div class="col-lg-7 col-md-6">
                            <div class="row">
                                <div class="col-sm-5 mb-3 mb-sm-0">
                                    <div class="section-title">Rating</div>
                                    <div class="stars">

                                        <input type="radio" name="ratings[{{ $indicator->id }}][rating]"
                                            id="s5-{{ $indicator->id }}" value="5"><label
                                            for="s5-{{ $indicator->id }}">★</label>
                                        <input type="radio" name="ratings[{{ $indicator->id }}][rating]"
                                            id="s4-{{ $indicator->id }}" value="4"><label
                                            for="s4-{{ $indicator->id }}">★</label>
                                        <input type="radio" name="ratings[{{ $indicator->id }}][rating]"
                                            id="s3-{{ $indicator->id }}" value="3"><label
                                            for="s3-{{ $indicator->id }}">★</label>
                                        <input type="radio" name="ratings[{{ $indicator->id }}][rating]"
                                            id="s2-{{ $indicator->id }}" value="2"><label
                                            for="s2-{{ $indicator->id }}">★</label>
                                        <input type="radio" name="ratings[{{ $indicator->id }}][rating]"
                                            id="s1-{{ $indicator->id }}" value="1"><label
                                            for="s1-{{ $indicator->id }}">★</label>

                                    </div>
                                </div>
                                <div class="col-sm-7">
                                    <div class="section-title">{{ translate('Comments') }}</div>
                                    <textarea class="form-control form-control-pro" rows="2" name="ratings[{{ $indicator->id }}][comment]"
                                        placeholder="Add your feedback here..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    @endforeach

    <div class="card-body p-6">
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="section-title">{{ translate('Status') }}</div>
                <select class="form-control form-control-pro" name="status" id="status">
                    <option value="scheduled">{{ translate('Scheduled') }}</option>
                    <option value="in_progress">{{ translate('In Progress') }}</option>
                    <option value="completed">{{ translate('Completed') }}</option>
                </select>
            </div>

            <div class="col-lg-3 col-md-6 mb-3">
                <div class="section-title">{{ translate('Completion Date') }}</div>
                <input type="text" data-attr="date" class="form-control form-control-pro" name="completion_date" required>
            </div>
        </div>
    </div>
</div>
