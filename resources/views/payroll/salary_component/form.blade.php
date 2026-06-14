<div class="row">

    <div class="col-md-12 mb-3">
        <label class="form-label" for="name">
            <i class="mdi mdi-cash-multiple mr-1"></i>
            {{ translate('Component Name') }}
            <span class="text-danger">*</span>
        </label>
        <input type="text" name="name" id="name" class="form-control" value="{{ $salaryComponent?->name }}"
            placeholder="{{ translate('e.g., Basic Salary, HRA, Tax') }}" required>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label" for="description">
            <i class="mdi mdi-note-text mr-1"></i>
            {{ translate('Description') }}
        </label>
        <textarea name="description" rows="2" class="form-control" id="description"
            placeholder="{{ translate('Brief description of the component') }}">{{ $salaryComponent?->description }}</textarea>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label">
            <i class="mdi mdi-swap-horizontal mr-1"></i>
            {{ translate('Type') }}
            <span class="text-danger">*</span>
        </label>

        <select name="type" class="form-control" required>
            <option value="earning" @selected($salaryComponent?->type == 'earning')>
                {{ translate('Earning') }}
            </option>
            <option value="deduction" @selected($salaryComponent?->type == 'deduction')>
                {{ translate('Deduction') }}
            </option>
        </select>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label">
            <i class="mdi mdi-calculator mr-1"></i>
            {{ translate('Calculation Type') }}
            <span class="text-danger">*</span>
        </label>

        <select name="calculation_type" id="calculation_type" class="form-control" required>
            <option value="fixed" @selected($salaryComponent?->calculation_type == 'fixed')>
                {{ translate('Fixed') }}
            </option>

            <option value="percentage" @selected($salaryComponent?->calculation_type == 'percentage')>
                {{ translate('Percentage') }}
            </option>
        </select>
    </div>

    <div class="col-md-12 mb-3" id="fixed_amount_wrapper">

        <label class="form-label" for="fixed_amount">
            <i class="mdi mdi-currency-usd mr-1"></i>
            {{ translate('Fixed Amount') }}
            <span class="text-danger">*</span>
        </label>

        <input type="number" name="fixed_amount" id="fixed_amount" class="form-control" min="0" step="0.01"
            value="{{ $salaryComponent?->fixed_amount }}" placeholder="0.00">
    </div>

    <div class="col-md-12 mb-3" id="percentage_wrapper">

        <label class="form-label" for="percentage_of_basic">
            <i class="mdi mdi-percent mr-1"></i>
            {{ translate('Percentage Of Basic') }}
            <span class="text-danger">*</span>
        </label>

        <input type="number" name="percentage_of_basic" id="percentage_of_basic" class="form-control" min="0"
            step="0.01" value="{{ $salaryComponent?->percentage_of_basic }}" placeholder="0.00">
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label">
            <i class="mdi mdi-check-circle-outline mr-1"></i>
            {{ translate('Status') }}
            <span class="text-danger">*</span>
        </label>

        <select name="status" class="form-control" required>
            <option value="active" @selected($salaryComponent?->status == 'active')>
                {{ translate('Active') }}
            </option>

            <option value="inactive" @selected($salaryComponent?->status == 'inactive')>
                {{ translate('Inactive') }}
            </option>
        </select>
    </div>

</div>

<script>
    $(document).ready(function() {

        function toggleCalculationFields() {

            let type = $('#calculation_type').val();

            if (type === 'fixed') {

                $('#fixed_amount_wrapper').show();
                $('#percentage_wrapper').hide();

                $('#fixed_amount').prop('required', true);
                $('#percentage_of_basic').prop('required', false);

            } else {

                $('#fixed_amount_wrapper').hide();
                $('#percentage_wrapper').show();

                $('#fixed_amount').prop('required', false);
                $('#percentage_of_basic').prop('required', true);
            }
        }

        toggleCalculationFields();

        $('#calculation_type').on('change', function() {
            toggleCalculationFields();
        });

    });
</script>
