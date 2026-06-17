<div class="row">

    <div class="col-md-6 mb-3">
        <label class="form-label" for="name">
            <i class="mdi mdi-label-outline mr-1"></i>
            {{ translate('Name') }}
            <span class="text-danger">*</span>
        </label>
        <input type="text" name="name" id="name" class="form-control" required
            placeholder="{{ translate('e.g. MacBook Pro 14"') }}">
    </div>


    <div class="col-md-6 mb-3">
        <label class="form-label" for="asset_type_id">
            <i class="mdi mdi-shape-outline mr-1"></i>
            {{ translate('Asset Type') }} <span class="text-danger">*</span>
        </label>
        <select name="asset_type_id" class="form-control" id="asset_type_id" required>
            <option value="">-- {{ translate('Select Asset Type') }} --</option>
            @foreach ($assetTypes as $type)
                <option value="{{ $type->id }}">{{ $type->name }}</option>
            @endforeach
        </select>
    </div>


    <div class="col-md-6 mb-3">
        <label class="form-label" for="serial_number">
            <i class="mdi mdi-barcode mr-1"></i>
            {{ translate('Serial Number') }}
            <span class="text-danger">*</span>
        </label>
        <input type="text" name="serial_number" id="serial_number" class="form-control" required
            placeholder="{{ translate('e.g. SN-2024-001234') }}">
    </div>


    <div class="col-md-6 mb-3">
        <label class="form-label" for="code">
            <i class="mdi mdi-qrcode mr-1"></i>
            {{ translate('Asset Code') }}
            <span class="text-danger">*</span>
        </label>
        <input type="text" name="code" id="code" class="form-control" required
            placeholder="{{ translate('e.g. AST-001') }}">
    </div>


    <div class="col-md-6 mb-3">
        <label class="form-label" for="purchase_date">
            <i class="mdi mdi-calendar mr-1"></i>
            {{ translate('Purchase Date') }}
            <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <input type="date" name="purchase_date" id="purchase_date" class="form-control" required>
        </div>
    </div>


    <div class="col-md-6 mb-3">
        <label class="form-label" for="purchase_cost">
            <i class="mdi mdi-currency-usd mr-1"></i>
            {{ translate('Purchase Cost') }}
            <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <input type="number" name="purchase_cost" id="purchase_cost" class="form-control" min="0"
                step="0.01" placeholder="{{ translate('e.g. 1500.00') }}" required>
        </div>
    </div>


    <div class="col-md-6 mb-3">
        <label class="form-label" for="status">
            <i class="mdi mdi-toggle-switch-outline mr-1"></i>
            {{ translate('Status') }}
            <span class="text-danger">*</span>
        </label>
        <select name="status" class="form-control" required>
            <option value="">-- Select Status --</option>
            <option value="available" @selected($asset?->status == 'available')>{{ translate('Available') }}</option>
            <option value="assigned" @selected($asset?->status == 'assigned')>{{ translate('Assigned') }}</option>
            <option value="under_maintenance" @selected($asset?->status == 'under_maintenance')>{{ translate('Under Maintenance') }}
            </option>
            <option value="disposed" @selected($asset?->status == 'disposed')>{{ translate('Disposed') }}</option>
        </select>
    </div>


    <div class="col-md-6 mb-3">
        <label class="form-label" for="condition">
            <i class="mdi mdi-heart-outline mr-1"></i>
            {{ translate('condition') }}
            <span class="text-danger">*</span>
        </label>
        <select name="condition" class="form-control" required>
            <option value="">-- Select Condition --</option>
            <option value="new" @selected($asset?->condition == 'new')>{{ translate('New') }}</option>
            <option value="good" @selected($asset?->condition == 'good')>{{ translate('Good') }}</option>
            <option value="fair" @selected($asset?->condition == 'fair')>{{ translate('Fair') }}</option>
            <option value="poor" @selected($asset?->condition == 'poor')>{{ translate('Poor') }}</option>
        </select>
    </div>


    <div class="col-12 mb-3">
        <label class="form-label" for="description">
            <i class="mdi mdi-text mr-1"></i>
            {{ translate('Description') }}
        </label>
        <textarea name="description" rows="3" class="form-control" id="description"
            placeholder="{{ translate('e.g. Additional details about the asset...') }}"></textarea>
    </div>


    <div class="col-md-6 mb-3">
        <label class="form-label" for="location">
            <i class="mdi mdi-map-marker-outline mr-1"></i>
            {{ translate('Location') }}
            <span class="text-danger">*</span>
        </label>
        <input type="text" name="location" id="location" class="form-control" required
            placeholder="{{ translate('e.g. Head Office - Floor 2') }}">
    </div>


    <div class="col-md-6 mb-3">
        <label class="form-label" for="supplier">
            <i class="ti ti-truck mr-1"></i>
            {{ translate('Supplier') }}
        </label>
        <input type="text" name="supplier" id="supplier" class="form-control"
            placeholder="{{ translate('e.g. Dell Technologies') }}">
    </div>


    <div class="col-md-6 mb-3">
        <label class="form-label" for="warranty_information">
            <i class="mdi mdi-shield-outline mr-1"></i>
            {{ translate('Warranty Information') }}
        </label>
        <input type="text" name="warranty_information" id="warranty_information" class="form-control"
            placeholder="{{ translate('e.g. 2 Year On-site Warranty') }}">
    </div>


    <div class="col-md-6 mb-3">
        <label class="form-label" for="warranty_exp_date">
            <i class="mdi mdi-calendar-remove-outline mr-1"></i>
            {{ translate('Warranty Expiry Date') }}
        </label>
        <div class="input-group">
            <input type="date" name="warranty_exp_date" id="warranty_exp_date" class="form-control">
        </div>
    </div>


    <div class="col-md-6 mb-3">
        <label class="form-label" for="image">
            <i class="mdi mdi-image-outline mr-1"></i>
            {{ translate('Image') }}
        </label>
        <div class="input-group mb-3">
            <div class="custom-file">
                <input type="file" name="image" class="custom-file-input" id="image"
                    aria-describedby="inputGroupFileAddon01" accept=".jpg,.jpeg,.png,.webp">
                <label class="custom-file-label" for="image">{{ translate('Select image file...') }}</label>
            </div>
        </div>
    </div>


    <div class="col-md-6 mb-3">
        <label class="form-label" for="document">
            <i class="mdi mdi-file-outline mr-1"></i>
            {{ translate('Document') }}
        </label>
        <div class="input-group mb-3">
            <div class="custom-file">
                <input type="file" name="document" class="custom-file-input" id="document"
                    aria-describedby="inputGroupFileAddon01" accept=".pdf,.doc,.docx">
                <label class="custom-file-label" for="document">{{ translate('Select document file...') }}</label>
            </div>
        </div>
    </div>


    <div class="col-md-6 mb-3">
        <label class="form-label" for="depreciation">
            <i class="mdi mdi-trending-down mr-1"></i>
            {{ translate('depreciation') }}
        </label>
        <select name="depreciation" class="form-control">
            <option value="">-- Select Depreciation --</option>
            <option value="no_depreciation" @selected($asset?->depreciation == 'no_depreciation')>{{ translate('No Depreciation') }}</option>
            <option value="straight_line" @selected($asset?->depreciation == 'straight_line')>{{ translate('Straight Line') }}</option>
            <option value="reducing_balance" @selected($asset?->depreciation == 'reducing_balance')>{{ translate('Reducing Balance') }}
            </option>
        </select>
    </div>


    <div class="col-md-3 mb-3">
        <label class="form-label" for="useful_life">
            <i class="mdi mdi-clock-outline mr-1"></i>
            {{ translate('Useful Life (Years)') }}
        </label>
        <div class="input-group">
            <input type="number" name="useful_life" id="useful_life" class="form-control" min="1"
                value="{{ $asset?->useful_life ?? '' }}" step="1" placeholder="{{ translate('e.g. 5') }}">
        </div>
    </div>


    <div class="col-md-3 mb-3">
        <label class="form-label" for="salvage_value">
            <i class="mdi mdi-cash mr-1"></i>
            {{ translate('Salvage Value') }}
        </label>
        <div class="input-group">
            <input type="number" name="salvage_value" id="salvage_value" class="form-control" min="0"
                value="{{ $asset?->salvage_value ?? '' }}" step="0.01"
                placeholder="{{ translate('e.g. 200.00') }}">
        </div>
    </div>

</div>
