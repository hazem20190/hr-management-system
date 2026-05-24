@if ($question->count())
    <table class="table table-bordered center" id="question_table" data-route="{{ route('recruitment.question.table') }}">
        <thead>
            <tr>
                <th style="width:60px">{{ translate('SL.No.') }}</th>
                <th>{{ translate('Question') }}</th>
                <th>{{ translate('Required') }}</th>
                <th>{{ translate('Created At') }}</th>
                <th class="text-right action-col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($question as $item)
                <tr>
                    @if (method_exists($question, 'currentPage'))
                        <td>{{ ($question->currentPage() - 1) * $question->perPage() + $loop->iteration }}
                        </td>
                    @else
                        <td>{{ $loop->iteration }}</td>
                    @endif
                    <td>{{ $item->question }}</td>
                    <td>
                        @if ($item->required)
                            <span class="badge badge-success mr-1">{{ translate('Yes') }}</span>
                        @else
                            <span class="badge badge-secondary mr-1">{{ translate('No') }}</span>
                        @endif
                    </td>
                    <td>{{ $item->created_at }}</td>
                    <td class="right">
                        <div class="dropdown notification-list dropdown">
                            <a class="btaction" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="false" aria-expanded="false">{{ translate('Action') }} <i
                                    class="icon-arrow-down-circle"></i></a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown">
                                <a href="#" class="dropdown-item notify-item" data-module="question"
                                    data-id="{{ $item->id }}"
                                    data-route-store="{{ route('recruitment.question.store') }}"
                                    data-route-form="{{ route('recruitment.question.form') }}"
                                    data-route-edit="{{ route('recruitment.question.edit', ':id') }}"
                                    data-route-update="{{ route('recruitment.question.update', ':id') }}"
                                    onclick="form_modal(this)">{{ translate('Edit') }}</a>
                                <a href="#" class="dropdown-item notify-item" data-module="question"
                                    data-id="{{ $item->id }}"
                                    data-route="{{ route('recruitment.question.delete', ':id') }}"
                                    onclick="erp_delete(this)">{{ translate('Delete') }}</a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if (method_exists($question, 'links'))
        <div class="pagination-wrapper">
            {{ $question->appends(['wrapper' => 'question_table_wrapper'])->links() }}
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
