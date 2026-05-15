@extends('layouts.admin')
@section('content')
@can('child_category_create')
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('admin.child-categories.create') }}">
                {{ trans('global.add') }} {{ trans('cruds.childCategory.title_singular') }}
            </a>
        </div>
    </div>
@endcan
<div class="card">
    <div class="card-header">
        {{ trans('cruds.childCategory.title_singular') }} {{ trans('global.list') }}
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class=" table table-bordered table-striped table-hover datatable datatable-ChildCategory">
                <thead>
                    <tr>
                        <th width="10">

                        </th>
                        <th>
                            {{ trans('cruds.childCategory.fields.id') }}
                        </th>
                        <th>
                            {{ trans('cruds.childCategory.fields.category') }}
                        </th>
                        <th>
                            {{ trans('cruds.childCategory.fields.sub_category') }}
                        </th>
                        <th>
                            {{ trans('cruds.childCategory.fields.title') }}
                        </th>
                        <th>
                            {{ trans('cruds.childCategory.fields.image') }}
                        </th>
                        <th>
                            {{ trans('cruds.childCategory.fields.mobile_image') }}
                        </th>
                        <th>
                            {{ trans('cruds.childCategory.fields.slider_images') }}
                        </th>
                        <th>
                            &nbsp;
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($childCategories as $key => $childCategory)
                        <tr data-entry-id="{{ $childCategory->id }}">
                            <td>

                            </td>
                            <td>
                                {{ $childCategory->id ?? '' }}
                            </td>
                            <td>
                                {{ $childCategory->category->title ?? '' }}
                            </td>
                            <td>
                                {{ $childCategory->sub_category->title ?? '' }}
                            </td>
                            <td>
                                {{ $childCategory->title ?? '' }}
                            </td>
                            <td>
                                @if($childCategory->image)
                                    <a href="{{ $childCategory->image->getUrl() }}" target="_blank" style="display: inline-block">
                                        <img src="{{ $childCategory->image->getUrl('thumb') }}">
                                    </a>
                                @endif
                            </td>
                            <td>
                                @if($childCategory->mobile_image)
                                    <a href="{{ $childCategory->mobile_image->getUrl() }}" target="_blank" style="display: inline-block">
                                        <img src="{{ $childCategory->mobile_image->getUrl('thumb') }}">
                                    </a>
                                @endif
                            </td>
                            <td>
                                @foreach($childCategory->slider_images as $key => $media)
                                    <a href="{{ $media->getUrl() }}" target="_blank" style="display: inline-block">
                                        <img src="{{ $media->getUrl('thumb') }}">
                                    </a>
                                @endforeach
                            </td>
                            <td>
                                @can('child_category_show')
                                    <a class="btn btn-xs btn-primary" href="{{ route('admin.child-categories.show', $childCategory->id) }}">
                                        {{ trans('global.view') }}
                                    </a>
                                @endcan

                                @can('child_category_edit')
                                    <a class="btn btn-xs btn-info" href="{{ route('admin.child-categories.edit', $childCategory->id) }}">
                                        {{ trans('global.edit') }}
                                    </a>
                                @endcan

                                @can('child_category_delete')
                                    <form action="{{ route('admin.child-categories.destroy', $childCategory->id) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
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
@can('child_category_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.child-categories.massDestroy') }}",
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
  let table = $('.datatable-ChildCategory:not(.ajaxTable)').DataTable({ buttons: dtButtons })
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
      $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
  });
  
})

</script>
@endsection