@extends('layouts.admin')
@section('content')
    @if (session('success'))
        <div class="alert alert-primary" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            Subscribe List
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class=" table table-bordered table-striped table-hover datatable datatable-Blog">
                    <thead>
                        <tr>
                            <th width="10">
                                Id
                            </th>
                            <th>
                                Email
                            </th>
                            <th>
                                Date
                            </th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($emails as $key => $email)
                            <tr data-entry-id="{{ $email->id }}">
                                <td>

                                </td>
                                <td>
                                    {{ $email->email }}
                                </td>
                                <td>
                                    {{ $email->created_at }}
                                </td>
                                <td>

                                    <form action="{{ route('pages.subscribe.delete', $email->id) }}" method="POST"
                                        onsubmit="return confirm('Are you sure? you want to do this.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-xs btn-danger">Delete</button>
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

@push('scripts')
    <script>
        $(function() {
            let dtButtons = $.extend(true, [], $.fn.dataTable.defaults.buttons)
            $.extend(true, $.fn.dataTable.defaults, {
                orderCellsTop: true,
                order: [
                    [1, 'desc']
                ],
                pageLength: 100,
            });

            // Remove select all and deselect all buttons from the dtButtons array
            dtButtons = dtButtons.filter(function(button) {
                return button.extend !== 'selectAll' && button.extend !== 'selectNone';
            });

            let table = $('.datatable-Blog:not(.ajaxTable)').DataTable({
                buttons: dtButtons
            })
            $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e) {
                $($.fn.dataTable.tables(true)).DataTable()
                    .columns.adjust();
            });
        });
    </script>
@endpush
