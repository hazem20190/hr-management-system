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

 <div class="col-md-12 mb-3">
     <label class="form-label" for="working_days">
         <i class="mdi mdi-calendar-week mr-1"></i>
         {{ translate('Working Days') }} <span class="text-danger">*</span>
     </label>
     <div class="input-group">
         <select name="working_days[]" id="working_days" class="form-control select2" multiple required>
             <option value="sunday" @selected(in_array('sunday', $Shift->working_days))>{{ translate('Sunday') }}</option>
             <option value="monday" @selected(in_array('monday', $Shift->working_days))>{{ translate('monday') }}</option>
             <option value="tuesday" @selected(in_array('monday', $Shift->working_days))>{{ translate('tuesday') }}</option>
             <option value="wednesday" @selected(in_array('wednesday', $Shift->working_days))>{{ translate('wednesday') }}</option>
             <option value="thursday" @selected(in_array('thursday', $Shift->working_days))>{{ translate('thursday') }}</option>
             <option value="friday" @selected(in_array('friday', $Shift->working_days))>{{ translate('friday') }}</option>
             <option value="saturday" @selected(in_array('saturday', $Shift->working_days))>{{ translate('saturday') }}</option>
         </select>
     </div>
 </div>

 <div class="form-check form-switch">
     <input class="form-check-input" type="checkbox" name="status" id="is_active"
         @if (!isset($Shift) || (isset($Shift->status) && $Shift->status == 'active')) checked @endif>
     <label class="form-check-label" for="is_active">{{ translate('Is Active') }}</label>
 </div>
