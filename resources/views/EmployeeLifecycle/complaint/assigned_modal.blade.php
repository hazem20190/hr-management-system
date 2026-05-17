<div class="modal fade" id="assignModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-10">
                        <h3>{{ translate('Assign Complaint') }}</h3>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="close" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="clearfix"></div>

                    <div class="col-md-12 mt-3">
                        <select id="assign_select" class="form-control">
                            <option value="">-- {{ translate('Select User') }} --</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-12 mt-3">
                        <label class="form-label">
                            {{ translate('Resolution Deadline') }}
                        </label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
                            </div>
                            <input type="date" id="resolution_deadline_date" class="form-control">
                        </div>
                    </div>

                    <div class="col-md-12 mt-3 text-right">
                        <button onclick="save_assign()" class="btn btn-success" type="button">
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
    let assignRoute = '';

    function assign_modal(el) {
        let $el = $(el);
        let id = $el.data('id');
        let currentAssigned = $el.data('assigned');
        let urlTemplate = $el.data('route');

        assignRoute = urlTemplate.replace(':id', id);
        $('#assign_select').val(currentAssigned);
        $('#assignModal').modal('show');
    }

    function save_assign() {
        $.ajax({
            url: assignRoute,
            type: 'POST',
            data: {
                assigned_to_id: $('#assign_select').val(),
                resolution_deadline_date: $('#resolution_deadline_date').val()
            },
            success: function(res) {
                $('#assignModal').modal('hide');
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
