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

 <div class=" mb-3">
     <label for="name">{{ translate('name') }}</label>
     <input type="text" name="name" id="name" class="form-control" required>
 </div>

 <div class="form-check form-switch">
     <input class="form-check-input" type="checkbox" name="status" id="is_active"
         @if (!isset($Designation) || (isset($Designation->status) && $Designation->status == 'active')) checked @endif>
     <label class="form-check-label" for="is_active">{{ translate('Is Active') }}</label>
 </div>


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
         //      allDesignations.forEach(opt => opt.style.display = 'none');
         //  });

         //  document.getElementById('department_id').addEventListener('change', function() {
         //      const departmentId = this.value;

         //      // فلتر الـ designations
         //      allDesignations.forEach(opt => {
         //          opt.style.display = (!departmentId || opt.dataset.department === departmentId) ? '' :
         //              'none';
         //      });

         //      document.getElementById('designation_id').value = '';
     });
 </script>
