<div class="modal fade" id="followUpModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-small" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-10">
                        <h3>{{ translate('Update Follow-up Information') }}</h3>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="close" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="clearfix"></div>

                    <div class="col-md-12 mt-3">
                        <label class="form-label">{{ translate('Follow Up Action') }}</label>
                        <textarea id="follow_up_action_fu" rows="3" class="form-control"
                            placeholder="{{ translate('e.g. Follow up steps...') }}"></textarea>
                    </div>

                    <div class="col-md-12 mt-3">
                        <label class="form-label">{{ translate('Follow Up Date') }}</label>
                        <input type="date" id="follow_up_date_fu" class="form-control">
                    </div>

                    <div class="col-md-12 mt-3">
                        <label class="form-label">{{ translate('Feedback') }}</label>
                        <textarea id="feedback_fu" rows="3" class="form-control" placeholder="{{ translate('e.g. Feedback...') }}"></textarea>
                    </div>

                    <div class="col-md-12 mt-3 text-right">
                        <button onclick="save_follow_up()" class="btn btn-success" type="button">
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
    let followUpRoute = '';

    function follow_up_modal(el) {
        let $el = $(el);
        let id = $el.data('id');
        let urlTemplate = $el.data('route');
        let editUrl = $el.data('route-edit').replace(':id', id);

        followUpRoute = urlTemplate.replace(':id', id);

        $('#follow_up_action_fu').val('');
        $('#follow_up_date_fu').val('');
        $('#feedback_fu').val('');

        $.get(editUrl, function(res) {
            $('#follow_up_action_fu').val(res.follow_up_action ?? '');
            $('#follow_up_date_fu').val(res.follow_up_date ?? '');
            $('#feedback_fu').val(res.feedback ?? '');

            $('#followUpModal').modal('show');
        });
    }

    function save_follow_up() {
        $.ajax({
            url: followUpRoute,
            type: 'POST',
            data: {
                follow_up_action: $('#follow_up_action_fu').val(),
                follow_up_date: $('#follow_up_date_fu').val(),
                feedback: $('#feedback_fu').val(),
            },
            success: function(res) {
                $('#followUpModal').modal('hide');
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
