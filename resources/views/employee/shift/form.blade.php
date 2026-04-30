 <div class=" mb-3">
     <label for="name">{{ translate('name') }}</label>
     <input type="text" name="name" id="name" class="form-control" required>
 </div>

 <div class=" mb-3">
     <label for="from">{{ translate('From') }}</label>
     <input type="time" name="from" id="from" class="form-control" required>
 </div>

 <div class=" mb-3">
     <label for="to">{{ translate('To') }}</label>
     <input type="time" name="to" id="to" class="form-control" required>
 </div>

 <div class="form-check form-switch">
     <input class="form-check-input" type="checkbox" name="status" id="is_active"
         @if (!isset($Shift) || (isset($Shift->status) && $Shift->status == 'active')) checked @endif>
     <label class="form-check-label" for="is_active">{{ translate('Is Active') }}</label>
 </div>
