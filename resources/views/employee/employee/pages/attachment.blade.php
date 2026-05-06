 <div class="box">
     <div class="box-header d-flex justify-content-between align-items-center">
         <h4>{{ translate('Attachments') }}</h4>
         <button type="button" class="btn btn-sm btn-primary" id="add_attachment">
             <i class="mdi mdi-plus"></i> {{ translate('Add') }}
         </button>
     </div>
     <div class="box-body">
         <div id="attachments_wrapper">
 
             <div class="attachment-row border rounded p-3 mb-3">
                 <div class="row">
                     <div class="col-md-4 mb-3">
                         <label>{{ translate('File') }} <span class="text-danger">*</span></label>
                         <input type="file" name="attachments[0][path]" class="form-control"
                             accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                     </div>
                     <div class="col-md-4 mb-3">
                         <label>{{ translate('Type') }}</label>
                         <input type="text" name="attachments[0][type]" class="form-control"
                             placeholder="e.g. ID, Contract">
                     </div>
                     <div class="col-md-3 mb-3">
                         <label>{{ translate('Expiry Date') }}</label>
                         <input type="text" data-attr="date"  name="attachments[0][expired_date]" class="form-control">
                     </div>
                
                     <div class="col-md-1 mb-3 d-flex align-items-end"> 
                     </div>
                 </div>
             </div>

         </div>
     </div>
 </div>

  <template id="attachment_template">
     <div class="attachment-row border rounded p-3 mb-3">
         <div class="row">
             <div class="col-md-4 mb-3">
                 <label>{{ translate('File') }} <span class="text-danger">*</span></label>
                 <input type="file" name="attachments[__INDEX__][path]" class="form-control"
                     accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
             </div>
             <div class="col-md-4 mb-3">
                 <label>{{ translate('Type') }}</label>
                 <input type="text" name="attachments[__INDEX__][type]" class="form-control"
                     placeholder="e.g. ID, Contract">
             </div>
             <div class="col-md-3 mb-3">
                 <label>{{ translate('Expiry Date') }}</label>
                 <input type="date" data-attr="date" name="attachments[__INDEX__][expired_date]" class="form-control">
             </div>
             
             <div class="col-md-1 mb-3 d-flex align-items-end">
                 <button type="button" class="btn btn-danger btn-sm remove_attachment">
                     <i class="mdi mdi-minus"></i>
                 </button>
             </div>
         </div>
     </div>
 </template>