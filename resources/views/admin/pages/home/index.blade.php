@extends('layouts.admin')
@section('content')
    @if (session('success'))
        <div class="alert alert-success mb-20">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            Home Manage
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('pages.save') }}">
                @method('POST')
                @csrf

                <div class="form-group">
                    <label class="required" for="introduction">Introduction</label>
                    <textarea class="form-control ckeditor {{ $errors->has('introduction') ? 'is-invalid' : '' }}" name="introduction"
                        id="introduction">{{ old('introduction', $content['introduction'] ?? '') }}</textarea>
                    @if ($errors->has('introduction'))
                        <div class="invalid-feedback">
                            {{ $errors->first('introduction') }}
                        </div>
                    @endif
                </div>
                <div class="mt-4"></div>
                <h6>EXPO Countdown</h6>
                <div class="form-group">
                    <label class="required" for="countdownTitle">Countdown Title</label>
                    <input class="form-control {{ $errors->has('countdownTitle') ? 'is-invalid' : '' }}" type="text"
                        name="countdownTitle" id="countdownTitle"
                        value="{{ old('countdownTitle', $content['countdownTitle'] ?? '') }}" required>
                    @if ($errors->has('countdownTitle'))
                        <div class="invalid-feedback">
                            {{ $errors->first('countdownTitle') }}
                        </div>
                    @endif
                </div>

                <div class="form-group">
                    <label class="required" for="address">Address</label>
                    <input class="form-control {{ $errors->has('address') ? 'is-invalid' : '' }}" type="text"
                        name="address" id="address" value="{{ old('address', $content['address'] ?? '') }}" required>
                    @if ($errors->has('address'))
                        <div class="invalid-feedback">
                            {{ $errors->first('address') }}
                        </div>
                    @endif
                </div>
                <div class="row">
                    <div class="form-group col-6">
                        <label class="required" for="startDate">Start Date</label>
                        <input class="form-control {{ $errors->has('startDate') ? 'is-invalid' : '' }}" type="date"
                            name="startDate" id="startDate" value="{{ old('startDate', $content['startDate'] ?? '') }}"
                            required>
                        @if ($errors->has('startDate'))
                            <div class="invalid-feedback">
                                {{ $errors->first('startDate') }}
                            </div>
                        @endif
                    </div>

                    <div class="form-group col-6">
                        <label class="required" for="endDate">End Date</label>
                        <input class="form-control {{ $errors->has('endDate') ? 'is-invalid' : '' }}" type="date"
                            name="endDate" id="endDate" value="{{ old('endDate', $content['endDate'] ?? '') }}" required>
                        @if ($errors->has('endDate'))
                            <div class="invalid-feedback">
                                {{ $errors->first('endDate') }}
                            </div>
                        @endif
                    </div>
                </div>
                <div class="form-group">
                    <label class="required" for="videoLink">Video Link</label>
                    <input class="form-control {{ $errors->has('videoLink') ? 'is-invalid' : '' }}" type="text"
                        name="videoLink" id="videoLink" value="{{ old('videoLink', $content['videoLink'] ?? '') }}"
                        required>
                    @if ($errors->has('videoLink'))
                        <div class="invalid-feedback">
                            {{ $errors->first('videoLink') }}
                        </div>
                    @endif
                </div>

                <div class="mt-4"></div>
                <h6>Expected Key Figures</h6>
                <div class="row">
                    <div class="form-group col-4">
                        <label class="required" for="exhibitors">Exhibitors</label>
                        <input class="form-control {{ $errors->has('exhibitors') ? 'is-invalid' : '' }}" type="text"
                            name="exhibitors" id="exhibitors" value="{{ old('exhibitors', $content['exhibitors'] ?? '') }}"
                            required>
                        @if ($errors->has('exhibitors'))
                            <div class="invalid-feedback">
                                {{ $errors->first('exhibitors') }}
                            </div>
                        @endif
                    </div>
                    <div class="form-group col-4">
                        <label class="required" for="visitors">Visitors</label>
                        <input class="form-control {{ $errors->has('visitors') ? 'is-invalid' : '' }}" type="text"
                            name="visitors" id="visitors" value="{{ old('visitors', $content['visitors'] ?? '') }}"
                            required>
                        @if ($errors->has('visitors'))
                            <div class="invalid-feedback">
                                {{ $errors->first('visitors') }}
                            </div>
                        @endif
                    </div>
                    <div class="form-group col-4">
                        <label class="required" for="delegates">Delegates</label>
                        <input class="form-control {{ $errors->has('delegates') ? 'is-invalid' : '' }}" type="text"
                            name="delegates" id="delegates" value="{{ old('delegates', $content['delegates'] ?? '') }}"
                            required>
                        @if ($errors->has('delegates'))
                            <div class="invalid-feedback">
                                {{ $errors->first('delegates') }}
                            </div>
                        @endif
                    </div>
                    <div class="form-group col-4">
                        <label class="required" for="exhibitArea">Exhibit Area</label>
                        <input class="form-control {{ $errors->has('exhibitArea') ? 'is-invalid' : '' }}" type="text"
                            name="exhibitArea" id="exhibitArea"
                            value="{{ old('exhibitArea', $content['exhibitArea'] ?? '') }}" required>
                        @if ($errors->has('exhibitArea'))
                            <div class="invalid-feedback">
                                {{ $errors->first('exhibitArea') }}
                            </div>
                        @endif
                    </div>
                    <div class="form-group col-4">
                        <label class="required" for="brands">Brands</label>
                        <input class="form-control {{ $errors->has('brands') ? 'is-invalid' : '' }}" type="text"
                            name="brands" id="brands" value="{{ old('brands', $content['brands'] ?? '') }}"
                            required>
                        @if ($errors->has('brands'))
                            <div class="invalid-feedback">
                                {{ $errors->first('brands') }}
                            </div>
                        @endif
                    </div>
                    <div class="form-group col-4">
                        <label class="required" for="countries">Countries</label>
                        <input class="form-control {{ $errors->has('countries') ? 'is-invalid' : '' }}" type="text"
                            name="countries" id="countries" value="{{ old('countries', $content['countries'] ?? '') }}"
                            required>
                        @if ($errors->has('countries'))
                            <div class="invalid-feedback">
                                {{ $errors->first('countries') }}
                            </div>
                        @endif
                    </div>
                </div>

                <div class="mt-4"></div>
                <div class="form-group">
                    <button class="btn btn-danger" type="submit">
                        {{ trans('global.save') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            var allEditors = document.querySelectorAll('.ckeditor');
            for (var i = 0; i < allEditors.length; ++i) {
                ClassicEditor.create(
                    allEditors[i]
                );
            }
        });
    </script>
@endpush
