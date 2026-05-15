@extends('layouts.admin')
@section('content')
    @if (session('success'))
        <div class="alert alert-primary" role="alert">
            {{ session('success') }}
        </div>
    @endif
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('exhibitors.create') }}">
                Add Exhibitor
            </a>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            Exhibitor List
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class=" table table-bordered table-striped table-hover datatable datatable-Exhibitor">
                    <thead>
                        <tr>
                            <th width="10">

                            </th>
                            <th>
                                Id
                            </th>
                            <th>
                                Category
                            </th>
                            <th>
                                Title
                            </th>
                            <th>
                                Sub Title
                            </th>
                            <th>
                                Image
                            </th>
                            <th>
                                Link
                            </th>
                            <th>
                                &nbsp;
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($exhibitor as $key => $exhibitor)
                            <tr data-entry-id="{{ $exhibitor->id }}">
                                <td>

                                </td>
                                <td>
                                    {{ $exhibitor->id ?? '' }}
                                </td>
                                <td>
                                    {{ App\Models\Exhibitor::CATEGORY_SELECT[$exhibitor->category] ?? '' }}
                                </td>
                                <td>
                                    {{ $exhibitor->title ?? '' }}
                                </td>
                                <td>
                                    {{ $exhibitor->sub_title ?? '' }}
                                </td>
                                <td>
                                    @if ($exhibitor->image)
                                        <a href="{{ $exhibitor->image->getUrl() }}" target="_blank"
                                            style="display: inline-block">
                                            <img src="{{ $exhibitor->image->getUrl('thumb') }}">
                                        </a>
                                    @endif
                                </td>
                                <td>
                                    {{ $exhibitor->link ?? '' }}
                                </td>
                                <td>
                                    <a class="btn btn-xs btn-primary"
                                        href="{{ route('exhibitors.show', $exhibitor->id) }}">
                                        View
                                    </a>

                                    <a class="btn btn-xs btn-info" href="{{ route('exhibitors.edit', $exhibitor->id) }}">
                                        Edit
                                    </a>

                                    <form action="{{ route('exhibitors.destroy', $exhibitor->id) }}" method="POST"
                                        onsubmit="return confirm('{{ trans('global.areYouSure') }}');"
                                        style="display: inline-block;">
                                        <input type="hidden" name="_method" value="DELETE">
                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                        <input type="submit" class="btn btn-xs btn-danger" value="Delete">
                                    </form>

                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    @parent
    <script>
        $(function() {
            let dtButtons = $.extend(true, [], $.fn.dataTable.defaults.buttons)

            let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
            let deleteButton = {
                text: deleteButtonTrans,
                url: "{{ route('exhibitors.massDestroy') }}",
                className: 'btn-danger',
                action: function(e, dt, node, config) {
                    var ids = $.map(dt.rows({
                        selected: true
                    }).nodes(), function(entry) {
                        return $(entry).data('entry-id')
                    });

                    if (ids.length === 0) {
                        alert('{{ trans('global.datatables.zero_selected') }}')

                        return
                    }

                    if (confirm('{{ trans('global.areYouSure') }}')) {
                        $.ajax({
                                headers: {
                                    'x-csrf-token': _token
                                },
                                method: 'POST',
                                url: config.url,
                                data: {
                                    ids: ids,
                                    _method: 'DELETE'
                                }
                            })
                            .done(function() {
                                location.reload()
                            })
                    }
                }
            }
            dtButtons.push(deleteButton)


            $.extend(true, $.fn.dataTable.defaults, {
                orderCellsTop: true,
                order: [
                    [1, 'desc']
                ],
                pageLength: 100,
            });
            let table = $('.datatable-Exhibitor:not(.ajaxTable)').DataTable({
                buttons: dtButtons
            })
            $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e) {
                $($.fn.dataTable.tables(true)).DataTable()
                    .columns.adjust();
            });

        })
    </script>
@endsection
