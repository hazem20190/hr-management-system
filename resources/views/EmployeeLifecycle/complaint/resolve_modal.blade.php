<div class="modal fade" id="resolveModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-small" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-10">
                        <h3>{{ translate('Resolve Complaint') }}</h3>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="close" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="clearfix"></div>

                    <div class="col-md-12 mt-3">
                        <label class="form-label">{{ translate('Resolution Type') }} <span
                                class="text-danger">*</span></label>
                        <select id="resolution_type" class="form-control">
                            <option value="">-- {{ translate('Select') }} --</option>
                            <option value="resolved">{{ translate('Resolved') }}</option>
                            <option value="dismissed">{{ translate('Dismissed') }}</option>
                        </select>
                    </div>

                    <div class="col-md-12 mt-3">
                        <label class="form-label">{{ translate('Resolution Date') }}</label>
                        <input type="date" id="resolution_date" class="form-control"
                            value="{{ optional($complaint)->resolution_date ?? '' }}">
                    </div>

                    <div class="col-md-12 mt-3">
                        <label class="form-label">{{ translate('Investigation Notes') }}</label>
                        <textarea id="investigation_notes" rows="3" class="form-control"
                            placeholder="{{ translate('e.g. Investigation findings...') }}"></textarea>
                    </div>

                    <div class="col-md-12 mt-3">
                        <label class="form-label">{{ translate('Resolution Action') }}</label>
                        <textarea id="resolution_action" rows="3" class="form-control"
                            placeholder="{{ translate('e.g. Action taken...') }}"></textarea>
                    </div>

                    <div class="col-md-12 mt-3">
                        <label class="form-label">{{ translate('Follow Up Action') }}</label>
                        <textarea id="follow_up_action" rows="2" class="form-control"
                            placeholder="{{ translate('e.g. Follow up steps...') }}"></textarea>
                    </div>

                    <div class="col-md-12 mt-3">
                        <label class="form-label">{{ translate('Follow Up Date') }}</label>
                        <input type="date" id="follow_up_date" class="form-control">
                    </div>

                    <div class="col-md-12 mt-3 text-right">
                        <button onclick="save_resolve()" class="btn btn-success" type="button">
                            <i class="fa fa-check"></i> {{ translate('Save') }}
                        </button>
                        <button class="btn btn-danger" type="button" data-dismiss="modal">
                            <i class="fa fa-ban"></i> {{ translate('Close') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
    let resolveRoute = '';

    function resolve_modal(el) {
        let $el = $(el);
        let id = $el.data('id');
        let urlTemplate = $el.data('route');
        let editUrl = $el.data('route-edit').replace(':id', id);

        resolveRoute = urlTemplate.replace(':id', id);

        $('#resolution_type').val('');
        $('#resolution_date').val('');
        $('#investigation_notes').val('');
        $('#resolution_action').val('');
        $('#follow_up_action').val('');
        $('#follow_up_date').val('');

        $.get(editUrl, function(res) {
            $('#resolution_type').val(res.resolution_type ?? '');
            $('#resolution_date').val(res.resolution_date ?? '');
            $('#investigation_notes').val(res.investigation_notes ?? '');
            $('#resolution_action').val(res.resolution_action ?? '');
            $('#follow_up_action').val(res.follow_up_action ?? '');
            $('#follow_up_date').val(res.follow_up_date ?? '');

            $('#resolveModal').modal('show');
        });
    }

    function save_resolve() {
        $.ajax({
            url: resolveRoute,
            type: 'POST',
            data: {
                resolution_type: $('#resolution_type').val(),
                investigation_notes: $('#investigation_notes').val(),
                resolution_action: $('#resolution_action').val(),
                resolution_date: $('#resolution_date').val(),
                follow_up_action: $('#follow_up_action').val(),
                follow_up_date: $('#follow_up_date').val(),
            },
            success: function(res) {
                $('#resolveModal').modal('hide');
                if (res.status == 200) {
                    let wrapper = $(".ajax-wrapper");
                    let route = wrapper.data('route');
                    $.get(route, function(html) {
                        wrapper.html(html);
                    });
                    erp_msg_show(res.msg, 'success');
                } else {
                    erp_msg_show(res.msg ?? 'Something went wrong', 'error');
                }
            },
            error: function() {
                erp_msg_show('Something went wrong', 'error');
            }
        });
    }
</script>
