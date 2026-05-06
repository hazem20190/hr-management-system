 <div class="box">
     <div class="box-header">
         <h4>{{ translate('Account') }}</h4>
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
