<div class="modal fade" id="statusModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-10">
                        <h3>{{ translate('Assign Departments') }}</h3>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="close" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="clearfix"></div>

                    <form method="post" id="departments_form" action="">
                        <div class="col-md-12 mt-3" id="departments_container">
                            {{-- بيتملى بـ AJAX --}}
                        </div>
                        <div class="col-md-12 mt-3 text-right">
                            <div id="ajax_error"></div>
                            <button onclick="save_modal_data(this)" class="btn btn-success" type="button">
                                <i class="fa fa-check"></i> {{ translate('Save') }}
                            </button>
                            <button class="btn btn-danger" type="button" data-dismiss="modal">
                                <i class="fa fa-ban"></i> {{ translate('Close') }}
                            </button>
                        </div>
                    </form>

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
        let branchId = $el.data('branch_id');
        let assigned = $el.data('assigned') || [];
        let urlTemplate = $el.data('route');

        statusRoute = urlTemplate.replace(':id', id);

        $.get("{{ route('training.training_type.departments_by_branch') }}", {
            branch_id: branchId
        }, function(departments) {
            let html = '';
            departments.forEach(function(dept) {
                let checked = assigned.includes(dept.id) ? 'checked' : '';
                html += `
                <div class="form-check">
                    <input type="checkbox" class="form-check-input"
                           name="departments[]"
                           id="dept_${dept.id}"
                           value="${dept.id}" ${checked}>
                    <label class="form-check-label" for="dept_${dept.id}">
                        ${dept.name}
                    </label>
                </div>`;
            });

            $('#departments_container').html(html);
            $('#departments_form').attr('action', statusRoute);
            $('#statusModal').modal('show');
        });
    }
</script>
