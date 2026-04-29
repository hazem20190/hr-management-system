 <div class=" mb-3">
     <label for="validationCustom01">{{ translate('name') }}</label>
     <input type="text" name="name" class="form-control" required>
 </div>
  
 <div class="form-check form-switch">
     <input class="form-check-input" type="checkbox" name="status" id="is_active"
         @if (!isset($branch) || (isset($branch->status) && $branch->status == 'active')) checked @endif>
     <label class="form-check-label" for="flexSwitchCheckChecked">{{ translate('Is Active') }}</label>
 </div>
