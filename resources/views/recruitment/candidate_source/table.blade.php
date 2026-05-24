@if ($candidateSource->count())
    <table class="table table-bordered center" id="candidateSource_table"
        data-route="{{ route('recruitment.candidate_source.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Candidate Source Name') }}</th>
                <th>{{ translate('Description') }}</th>
                <th>{{ translate('Status') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($candidateSource as $item)
                <tr>
                    @if (method_exists($candidateSource, 'currentPage'))
                        <td>{{ ($candidateSource->currentPage() - 1) * $candidateSource->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>{{ $item->name }}</td>
                    <td>
                        @if ($item->description)
                            <span
                                style="display:inline-block; max-width:300px; white-space:nowrap; overflow:hidden;
                                text-overflow:ellipsis; vertical-align:middle;">
                                {{ $item->description }}
                            </span>
                            <i class="icon-info" data-toggle="tooltip" data-placement="top"
                                title="{{ $item->description }}"
                                style="cursor:pointer; margin-left:4px; color:#6c757d;">
                            </i>
                        @else
                            —
                        @endif
                    </td>
                    <td>
                        @if ($item->status == 'active')
                            <span class="badge badge-success mr-1">{{ translate('Active') }}</span>
                        @else
                            <span class="badge badge-danger mr-1">{{ translate('Inactive') }}</span>
                        @endif
                    </td>
                    <td class="right">
                        <div class="dropdown notification-list dropdown">
                            <a class="btaction" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="false" aria-expanded="false">{{ translate('Action') }} <i
                                    class="icon-arrow-down-circle"></i></a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown">
                                <a href="#" class="dropdown-item notify-item" data-module="candidateSource"
                                    data-id="{{ $item->id }}"
                                    data-route-store="{{ route('recruitment.candidate_source.store') }}"
                                    data-route-form="{{ route('recruitment.candidate_source.form') }}"
                                    data-route-edit="{{ route('recruitment.candidate_source.edit', ':id') }}"
                                    data-route-update="{{ route('recruitment.candidate_source.update', ':id') }}"
                                    onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                <a href="#" class="dropdown-item notify-item" data-module="candidateSource"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('recruitment.candidate_source.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($candidateSource, 'links'))
        <div class="pagination-wrapper">
            {{ $candidateSource->appends(['wrapper' => 'candidateSource_table_wrapper'])->links() }}
        </div>
    @endif
@else
    <div class="col-md-12 col-md-12-padding">
        <div class="box ">
            <div class="box-body">

                <div class="intro text-center">
                    <div class="videoimg"> </div>
                    <h3>{{ translate('Empty List') }}</h3>
                    <p class="text-muted">{{ translate('No Data Found') }}</p>

                </div>
            </div>

            <div class="box-footer clearfix">

            </div>
        </div>
    </div>


@endif
