<div class=" mb-3">
    <label for="branch_id">{{ translate('Branch') }}</label>
    <select name="branch_id" id="branch_id" class="form-control">
        <option value="">-- Select Branch --</option>
        @foreach ($branches as $branch)
            <option value="{{ $branch->id }}">{{ $branch->name }}</option>
        @endforeach
    </select>
</div>

<div class=" mb-3">
    <label for="name">{{ translate('name') }}</label>
    <input type="text" name="name" id="name" class="form-control" required>
</div>

<div class="form-check form-switch">
    <input class="form-check-input" type="checkbox" name="status" id="is_active"
        @if (!isset($Department) || (isset($Department->status) && $Department->status == 'active')) checked @endif>
    <label class="form-check-label" for="is_active">{{ translate('Is Active') }}</label>
</div>
