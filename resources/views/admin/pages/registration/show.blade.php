@extends('layouts.admin')
@section('content')
    <div class="card">
        <div class="card-header">
            Show Registration
        </div>

        <div class="card-body">
            <div class="form-group">
                <div class="form-group">
                    <a class="btn btn-default" href="{{ route('registration.index') }}">
                        {{ trans('global.back_to_list') }}
                    </a>
                </div>
                <table class="table table-bordered table-striped">
                    <tbody>
                        <tr>
                            <th>
                                {{ trans('cruds.contact.fields.id') }}
                            </th>
                            <td>
                                {{ $registration->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contact.fields.name') }}
                            </th>
                            <td>
                                {{ $registration->name }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                Interest Area
                            </th>
                            <td>
                                {{ $registration->interest_area }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contact.fields.email') }}
                            </th>
                            <td>
                                {{ $registration->email }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                Country
                            </th>
                            <td>
                                {{ $registration->country }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                Phone
                            </th>
                            <td>
                                {{ $registration->phone }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                Profession
                            </th>
                            <td>
                                {{ $registration->profession }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                Company
                            </th>
                            <td>
                                {{ $registration->company }}
                            </td>
                        </tr>


                        <tr>
                            <th>
                                Address
                            </th>
                            <td>
                                {{ $registration->address }}
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="form-group">
                    <a class="btn btn-default" href="{{ route('registration.index') }}">
                        {{ trans('global.back_to_list') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
