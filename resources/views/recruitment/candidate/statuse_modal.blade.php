<div class="modal fade" id="statusModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-10">
                        <h3>{{ translate('Change Status') }}</h3>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="close" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="clearfix"></div>

                    <div class="col-md-12 mt-3">
                        <select id="status_select" class="form-control">
                            <option value="new">{{ translate('New') }}</option>
                            <option value="screening">{{ translate('Screening') }}</option>
                            <option value="interview">{{ translate('Interview') }}</option>
                            <option value="offer">{{ translate('Offer') }}</option>
                            <option value="hired">{{ translate('Hired') }}</option>
                            <option value="rejected">{{ translate('Rejected') }}</option>
                        </select>
                    </div>

                    <div class="col-md-12 mt-3 text-right">
                        <button onclick="save_status()" class="btn btn-success" type="button">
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
    let statusRoute = '';

    function status_modal(el) {
        let $el = $(el);
        let id = $el.data('id');
        let currentStatus = $el.data('status');
        let urlTemplate = $el.data('route');

        statusRoute = urlTemplate.replace(':id', id);
        $('#status_select').val(currentStatus);
        $('#statusModal').modal('show');
    }

    function save_status() {
        let status = $('#status_select').val();

        $.ajax({
            url: statusRoute,
            type: 'POST',
            data: {
                status: status
            },
            success: function(res) {
                $('#statusModal').modal('hide');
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
