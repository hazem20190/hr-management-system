 <div class="box">
     <div class="box-header">
         <h4>{{ translate('Personal Information') }}</h4>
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
                     <option value="">{{ translate('-- Select --') }}</option>
                     <option value="male">{{ translate('Male') }}</option>
                     <option value="female">{{ translate('Female') }}</option>
                 </select>
             </div>

             <div class="col-md-4 mb-3">
                 <label for="date_of_birth">{{ translate('Date of Birth') }}</label>
                 <input type="text" id="date_of_birth" data-attr="date"  name="date_of_birth" class="form-control">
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