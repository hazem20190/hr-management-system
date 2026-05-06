 <div class="box">
     <div class="box-header">
         <h4>{{ translate('Employment Information') }}</h4>
     </div>
     <div class="box-body">
         <div class="row">

             <div class="col-md-4 mb-3">
                 <label for="branch_id">{{ translate('Branch') }}</label>
                 <select name="branch_id" id="branch_id" class="form-control">
                     <option value="">{{ translate('-- Select Branch --') }}</option>
                     @foreach ($branches as $branch)
                         <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                     @endforeach
                 </select>
             </div>

             <div class="col-md-4 mb-3">
                 <label for="department_id">{{ translate('Department') }}</label>
                 <select name="department_id" id="department_id" class="form-control">
                     <option value="">{{ translate('-- Select Department --') }}</option>
                     @foreach ($departments as $department)
                         <option value="{{ $department->id }}" data-branch="{{ $department->branch_id }}">
                             {{ $department->name }}
                         </option>
                     @endforeach
                 </select>
             </div>

             <div class="col-md-4 mb-3">
                 <label for="designation_id">{{ translate('Designation') }}</label>
                 <select name="designation_id" id="designation_id" class="form-control">
                     <option value="">{{ translate('-- Select Designation --') }}</option>
                     @foreach ($designations as $designation)
                         <option value="{{ $designation->id }}" data-department="{{ $designation->department_id }}">
                             {{ $designation->name }}
                         </option>
                     @endforeach
                 </select>
             </div>

             <div class="col-md-4 mb-3">
                 <label>{{ translate('Shift') }}</label>
                 <select name="shift_id" class="form-control">
                     <option value="">{{ translate('-- Select Shift --') }}</option>
                     @foreach ($shifts as $shift)
                         <option value="{{ $shift->id }}">{{ $shift->name }}</option>
                     @endforeach
                 </select>
             </div>

             <div class="col-md-4 mb-3">
                 <label>{{ translate('Employment Type') }}</label>
                 <select name="employment_type" class="form-control">
                     <option value="">{{ translate('-- Select --') }}</option>
                     <option value="full_time" @selected(isset($Employee) && $Employee->employment_type == 'full_time')>{{ translate('Full Time') }}</option>
                     <option value="part_time" @selected(isset($Employee) && $Employee->employment_type == 'part_time')>{{ translate('Part Time') }}</option>
                     <option value="contract" @selected(isset($Employee) && $Employee->employment_type == 'contract')>{{ translate('Contract') }}</option>
                     <option value="intern" @selected(isset($Employee) && $Employee->employment_type == 'intern')>{{ translate('Intern') }}</option>
                 </select>
             </div>

             <div class="col-md-4 mb-3">
                 <label for="date_of_joing">{{ translate('Date of Joining') }}</label>
                 <input type="text" data-attr="date" id="date_of_joing" name="date_of_joing" class="form-control">
             </div>

             <div class="col-md-4 mb-3">
                 <label for="status">{{ translate('Status') }} <span class="text-danger">*</span></label>
                 <select name="status" id="status" class="form-control" required>
                     <option value="active" @selected(isset($Employee) && $Employee->status == 'active')>{{ translate('Active') }}</option>
                     <option value="inactive" @selected(isset($Employee) && $Employee->status == 'inactive')>{{ translate('Inactive') }}</option>
                     <option value="probation" @selected(isset($Employee) && $Employee->status == 'probation')>{{ translate('Probation') }}</option>
                     <option value="terminated" @selected(isset($Employee) && $Employee->status == 'terminated')>{{ translate('Terminated') }}</option>
                 </select>
             </div>

             <div class="col-md-4 mb-3">
                 <label for="salary">{{ translate('Salary') }}</label>
                 <input type="number" id="salary" name="salary" class="form-control" step="0.001"  min="0">
             </div>

         </div>
     </div>
 </div>