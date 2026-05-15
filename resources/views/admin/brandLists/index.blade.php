@extends('layouts.admin')
@section('content')
@can('brand_list_create')
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('admin.brand-lists.create') }}">
                {{ trans('global.add') }} {{ trans('cruds.brandList.title_singular') }}
            </a>
        </div>
    </div>
@endcan
<div class="card">
    <div class="card-header">
        {{ trans('cruds.brandList.title_singular') }} {{ trans('global.list') }}
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class=" table table-bordered table-striped table-hover datatable datatable-BrandList">
                <thead>
                    <tr>
                        <th width="10">

                        </th>
                        <th>
                            {{ trans('cruds.brandList.fields.id') }}
                        </th>
                        <th>
                            {{ trans('cruds.brandList.fields.title') }}
                        </th>
                        <th>
                            {{ trans('cruds.brandList.fields.description') }}
                        </th>
                        <th>
                            {{ trans('cruds.brandList.fields.image') }}
                        </th>
                        <th>
                            &nbsp;
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($brandLists as $key => $brandList)
                        <tr data-entry-id="{{ $brandList->id }}">
                            <td>

                            </td>
                            <td>
                                {{ $brandList->id ?? '' }}
                            </td>
                            <td>
                                {{ $brandList->title ?? '' }}
                            </td>
                            <td>
                                {{ $brandList->description ?? '' }}
                            </td>
                            <td>
                                @if($brandList->image)
                                    <a href="{{ $brandList->image->getUrl() }}" target="_blank" style="display: inline-block">
                                        <img src="{{ $brandList->image->getUrl('thumb') }}">
                                    </a>
                                @endif
                            </td>
                            <td>
                                @can('brand_list_show')
                                    <a class="btn btn-xs btn-primary" href="{{ route('admin.brand-lists.show', $brandList->id) }}">
                                        {{ trans('global.view') }}
                                    </a>
                                @endcan

                                @can('brand_list_edit')
                                    <a class="btn btn-xs btn-info" href="{{ route('admin.brand-lists.edit', $brandList->id) }}">
                                        {{ trans('global.edit') }}
                                    </a>
                                @endcan

                                @can('brand_list_delete')
                                    <form action="{{ route('admin.brand-lists.destroy', $brandList->id) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
                                        <input type="hidden" name="_method" value="DELETE">
                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                        <input type="submit" class="btn btn-xs btn-danger" value="{{ trans('global.delete') }}">
                                    </form>
                                @endcan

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
    $(function () {
  let dtButtons = $.extend(true, [], $.fn.dataTable.defaults.buttons)
@can('brand_list_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.brand-lists.massDestroy') }}",
    className: 'btn-danger',
    action: function (e, dt, node, config) {
      var ids = $.map(dt.rows({ selected: true }).nodes(), function (entry) {
          return $(entry).data('entry-id')
      });

      if (ids.length === 0) {
        alert('{{ trans('global.datatables.zero_selected') }}')

        return
      }

      if (confirm('{{ trans('global.areYouSure') }}')) {
        $.ajax({
          headers: {'x-csrf-token': _token},
          method: 'POST',
          url: config.url,
          data: { ids: ids, _method: 'DELETE' }})
          .done(function () { location.reload() })
      }
    }
  }
  dtButtons.push(deleteButton)
@endcan

  $.extend(true, $.fn.dataTable.defaults, {
    orderCellsTop: true,
    order: [[ 1, 'desc' ]],
    pageLength: 100,
  });
  let table = $('.datatable-BrandList:not(.ajaxTable)').DataTable({ buttons: dtButtons })
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
      $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
  });
  
})

</script>
@endsection