 {{-- <div class=" mb-3">
     <label for="name">{{ translate('name') }}</label>
     <input type="text" name="name" id="name" class="form-control" required>
 </div>

 <div class="form-check form-switch">
     <input class="form-check-input" type="checkbox" name="status" id="is_active"
         @if (!isset($Employee) || (isset($Employee->status) && $Employee->status == 'active')) checked @endif>
     <label class="form-check-label" for="is_active">{{ translate('Is Active') }}</label>
 </div> --}}

 {{-- ===== PERSONAL INFO ===== --}}
 <div class="box">
     <div class="box-header">
         <h4>Personal Information</h4>
     </div>
     <div class="box-body">
         <div class="row">

             <div class="col-md-4 mb-3">
                 <label for="code">{{ translate('Employee Code') }} <span class="text-danger">*</span></label>
                 <input type="text" name="code" id="code" class="form-control" required>
             </div>

             <div class="col-md-4 mb-3">
                 <label for="name">{{ translate('Name') }} <span class="text-danger">*</span></label>
                 <input type="text" id="name" name="name" class="form-control" required>
             </div>

             <div class="col-md-4 mb-3">
                 <label>{{ translate('Gender') }} <span class="text-danger">*</span></label>
                 <select name="gender" class="form-control" required>
                     <option value="">-- Select --</option>
                     <option value="male">Male</option>
                     <option value="female">Female</option>
                 </select>
             </div>

             <div class="col-md-4 mb-3">
                 <label for="date_of_birth">{{ translate('Date of Birth') }}</label>
                 <input type="date" id="date_of_birth" name="date_of_birth" class="form-control">
             </div>

             <div class="col-md-4 mb-3">
                 <label for="phone">{{ translate('Phone') }}</label>
                 <input type="tel" id="phone" name="phone" class="form-control">
             </div>

             <div class="col-md-4 mb-3">
                 <label for="email">{{ translate('Email') }}</label>
                 <input type="email" id="email" name="email" class="form-control">
             </div>

             <div class="col-md-4 mb-3">
                 <label for="profile_image">{{ translate('Profile Image') }}</label>
                 <input type="file" id="profile_image" name="profile_image" class="form-control" accept="image/*">
             </div>

         </div>
     </div>
 </div>

 {{-- ===== EMPLOYMENT INFO ===== --}}
 <div class="box">
     <div class="box-header">
         <h4>Employment Information</h4>
     </div>
     <div class="box-body">
         <div class="row">

             <div class="col-md-4 mb-3">
                 <label for="branch_id">{{ translate('Branch') }}</label>
                 <select name="branch_id" id="branch_id" class="form-control">
                     <option value="">-- Select Branch --</option>
                     @foreach ($branches as $branch)
                         <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                     @endforeach
                 </select>
             </div>

             <div class="col-md-4 mb-3">
                 <label for="department_id">{{ translate('Department') }}</label>
                 <select name="department_id" id="department_id" class="form-control">
                     <option value="">-- Select Department --</option>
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
                     <option value="">-- Select Designation --</option>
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
                     <option value="">-- Select Shift --</option>
                     @foreach ($shifts as $shift)
                         <option value="{{ $shift->id }}">{{ $shift->name }}</option>
                     @endforeach
                 </select>
             </div>

             <div class="col-md-4 mb-3">
                 <label>{{ translate('Employment Type') }}</label>
                 <select name="employment_type" class="form-control">
                     <option value="">-- Select --</option>
                     <option value="full_time" @selected(isset($Employee) && $Employee->employment_type == 'full_time')>Full Time</option>
                     <option value="part_time" @selected(isset($Employee) && $Employee->employment_type == 'part_time')>Part Time</option>
                     <option value="contract" @selected(isset($Employee) && $Employee->employment_type == 'contract')>Contract</option>
                     <option value="intern" @selected(isset($Employee) && $Employee->employment_type == 'intern')>Intern</option>
                 </select>
             </div>

             <div class="col-md-4 mb-3">
                 <label for="date_of_joing">{{ translate('Date of Joining') }}</label>
                 <input type="date" id="date_of_joing" name="date_of_joing" class="form-control">
             </div>

             <div class="col-md-4 mb-3">
                 <label for="status">{{ translate('Status') }} <span class="text-danger">*</span></label>
                 <select name="status" id="status" class="form-control" required>
                     <option value="active" @selected(isset($Employee) && $Employee->status == 'active')>Active</option>
                     <option value="inactive" @selected(isset($Employee) && $Employee->status == 'inactive')>Inactive</option>
                     <option value="probation" @selected(isset($Employee) && $Employee->status == 'probation')>Probation</option>
                     <option value="terminated" @selected(isset($Employee) && $Employee->status == 'terminated')>Terminated</option>
                 </select>
             </div>

             <div class="col-md-4 mb-3">
                 <label for="salary">{{ translate('Salary') }}</label>
                 <input type="number" id="salary" name="salary" class="form-control" step="0.01">
             </div>

         </div>
     </div>
 </div>

 {{-- ===== ADDRESS ===== --}}
 <div class="box">
     <div class="box-header">
         <h4>Address</h4>
     </div>
     <div class="box-body">
         <div class="row">

             <div class="col-md-6 mb-3">
                 <label for="address_line_1">{{ translate('Address Line 1') }}</label>
                 <input type="text" id="address_line_1" name="address_line_1" class="form-control">
             </div>

             <div class="col-md-6 mb-3">
                 <label for="address_line_2">{{ translate('Address Line 2') }}</label>
                 <input type="text" id="address_line_2" name="address_line_2" class="form-control">
             </div>

             <div class="col-md-3 mb-3">
                 <label for="city">{{ translate('City') }}</label>
                 <input type="text" id="city" name="city" class="form-control">
             </div>

             <div class="col-md-3 mb-3">
                 <label for="state">{{ translate('State') }}</label>
                 <input type="text" id="state" name="state" class="form-control">
             </div>

             <div class="col-md-3 mb-3">
                 <label for="country">{{ translate('Country') }}</label>
                 <input type="text" id="country" name="country" class="form-control">
             </div>

             <div class="col-md-3 mb-3">
                 <label for="country">{{ translate('Zip Code') }}</label>
                 <input type="text" id="country" name="zip_code" class="form-control">
             </div>

         </div>
     </div>
 </div>

 {{-- ===== EMERGENCY CONTACT ===== --}}
 <div class="box">
     <div class="box-header">
         <h4>Emergency Contact</h4>
     </div>
     <div class="box-body">
         <div class="row">

             <div class="col-md-4 mb-3">
                 <label for="emergency_contact_name">{{ translate('Contact Name') }}</label>
                 <input type="text" id="emergency_contact_name" name="emergency_contact_name"
                     class="form-control">
             </div>

             <div class="col-md-4 mb-3">
                 <label for="emergency_contact_relation">{{ translate('Relation') }}</label>
                 <input type="text" id="emergency_contact_relation" name="emergency_contact_relation"
                     class="form-control">
             </div>

             <div class="col-md-4 mb-3">
                 <label for="emergency_contact_phone">{{ translate('Phone') }}</label>
                 <input type="text" id="emergency_contact_phone" name="emergency_contact_phone"
                     class="form-control">
             </div>

         </div>
     </div>
 </div>

 {{-- ===== BANK INFO ===== --}}
 <div class="box">
     <div class="box-header">
         <h4>Bank Information</h4>
     </div>
     <div class="box-body">
         <div class="row">

             <div class="col-md-4 mb-3">
                 <label for="bank_name">{{ translate('Bank Name') }}</label>
                 <input type="text" id="bank_name" name="bank_name" class="form-control">
             </div>

             <div class="col-md-4 mb-3">
                 <label for="account_holder_name">{{ translate('Account Holder Name') }}</label>
                 <input type="text" id="account_holder_name" name="account_holder_name" class="form-control">
             </div>

             <div class="col-md-4 mb-3">
                 <label for="account_number">{{ translate('Account Number') }}</label>
                 <input type="text" id="account_number" name="account_number" class="form-control">
             </div>

             <div class="col-md-4 mb-3">
                 <label for="swift_code">{{ translate('Swift Code') }}</label>
                 <input type="text" id="swift_code" name="swift_code" class="form-control">
             </div>

             <div class="col-md-4 mb-3">
                 <label for="bank_branch_name">{{ translate('Bank Branch Name') }}</label>
                 <input type="text" id="bank_branch_name" name="bank_branch_name" class="form-control">
             </div>

             <div class="col-md-4 mb-3">
                 <label for="tax_id">{{ translate('Tax ID') }}</label>
                 <input type="text" id="tax_id" name="tax_id" class="form-control">
             </div>

         </div>
     </div>
 </div>

 {{-- ===== ACCOUNT ===== --}}
 <div class="box">
     <div class="box-header">
         <h4>Account</h4>
     </div>
     <div class="box-body">
         <div class="row">

             <div class="col-md-4 mb-3">
                 <label for="username">{{ translate('Username') }}</label>
                 <input type="text" id="username" name="username" class="form-control">
             </div>

             <div class="col-md-4 mb-3">
                 <label for="password">{{ translate('Password') }}</label>
                 <input type="password" id="password" name="password" class="form-control">
             </div>

             <div class="col-md-4 mb-3">
                 <label>{{ translate('Login Status') }}</label>
                 <div class="form-check form-switch">
                     <input class="form-check-input" type="checkbox" name="login_status" value="1">
                     <label class="form-check-label">{{ translate('Allow Login') }}</label>
                 </div>
             </div>

         </div>
     </div>
 </div>

 {{-- ===== ATTACHMENTS ===== --}}
 <div class="box">
     <div class="box-header d-flex justify-content-between align-items-center">
         <h4>Attachments</h4>
         <button type="button" class="btn btn-sm btn-primary" id="add_attachment">
             <i class="mdi mdi-plus"></i> Add
         </button>
     </div>
     <div class="box-body">
         <div id="attachments_wrapper">

             {{-- النموذج الأول (مش قابل للحذف) --}}
             <div class="attachment-row border rounded p-3 mb-3">
                 <div class="row">
                     <div class="col-md-3 mb-3">
                         <label>{{ translate('File') }} <span class="text-danger">*</span></label>
                         <input type="file" name="attachments[0][path]" class="form-control"
                             accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                     </div>
                     <div class="col-md-3 mb-3">
                         <label>{{ translate('Type') }}</label>
                         <input type="text" name="attachments[0][type]" class="form-control"
                             placeholder="e.g. ID, Contract">
                     </div>
                     <div class="col-md-3 mb-3">
                         <label>{{ translate('Expiry Date') }}</label>
                         <input type="date" name="attachments[0][expired_date]" class="form-control">
                     </div>
                     <div class="col-md-2 mb-3">
                         <label>{{ translate('Status') }}</label>
                         <select name="attachments[0][status]" class="form-control">
                             <option value="active">Active</option>
                             <option value="inactive">Inactive</option>
                         </select>
                     </div>
                     <div class="col-md-2 mb-3">
                         <select name="attachments[0][approval_status]" class="form-control">
                             <option value="pending">Pending</option>
                             <option value="verified">Verified</option>
                             <option value="rejected">Rejected</option>
                         </select>
                     </div>
                     <div class="col-md-1 mb-3 d-flex align-items-end">
                         {{-- الصف الأول مفيش زرار حذف --}}
                     </div>
                 </div>
             </div>

         </div>
     </div>
 </div>

 {{-- Template مخفي للنسخ منه --}}
 <template id="attachment_template">
     <div class="attachment-row border rounded p-3 mb-3">
         <div class="row">
             <div class="col-md-3 mb-3">
                 <label>{{ translate('File') }} <span class="text-danger">*</span></label>
                 <input type="file" name="attachments[__INDEX__][path]" class="form-control"
                     accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
             </div>
             <div class="col-md-3 mb-3">
                 <label>{{ translate('Type') }}</label>
                 <input type="text" name="attachments[__INDEX__][type]" class="form-control"
                     placeholder="e.g. ID, Contract">
             </div>
             <div class="col-md-3 mb-3">
                 <label>{{ translate('Expiry Date') }}</label>
                 <input type="date" name="attachments[__INDEX__][expired_date]" class="form-control">
             </div>
             <div class="col-md-2 mb-3">
                 <label>{{ translate('Status') }}</label>
                 <select name="attachments[__INDEX__][status]" class="form-control">
                     <option value="active">Active</option>
                     <option value="inactive">Inactive</option>
                 </select>
             </div>
             <div class="col-md-1 mb-3 d-flex align-items-end">
                 <button type="button" class="btn btn-danger btn-sm remove_attachment">
                     <i class="mdi mdi-minus"></i>
                 </button>
             </div>
         </div>
     </div>
 </template>

 <script>
     let attachmentIndex = 1;

     document.getElementById('add_attachment').addEventListener('click', function() {
         const template = document.getElementById('attachment_template').innerHTML;
         const html = template.replaceAll('__INDEX__', attachmentIndex);

         const wrapper = document.getElementById('attachments_wrapper');
         wrapper.insertAdjacentHTML('beforeend', html);
         attachmentIndex++;
     });

     document.getElementById('attachments_wrapper').addEventListener('click', function(e) {
         if (e.target.closest('.remove_attachment')) {
             e.target.closest('.attachment-row').remove();
         }
     });
 </script>

 {{-- ===== JAVASCRIPT - Filter Department & Designation ===== --}}
 <script>
     const allDepartments = document.querySelectorAll('#department_id option[data-branch]');
     const allDesignations = document.querySelectorAll('#designation_id option[data-department]');

     document.getElementById('branch_id').addEventListener('change', function() {
         const branchId = this.value;

         // فلتر الـ departments
         allDepartments.forEach(opt => {
             opt.style.display = (!branchId || opt.dataset.branch === branchId) ? '' : 'none';
         });

         document.getElementById('department_id').value = '';
         document.getElementById('designation_id').value = '';

         // إخفاء كل الـ designations
         allDesignations.forEach(opt => opt.style.display = 'none');
     });

     document.getElementById('department_id').addEventListener('change', function() {
         const departmentId = this.value;

         // فلتر الـ designations
         allDesignations.forEach(opt => {
             opt.style.display = (!departmentId || opt.dataset.department === departmentId) ? '' :
                 'none';
         });

         document.getElementById('designation_id').value = '';
     });
 </script>
