@extends('layouts.app')
@section('panel')

<div class="row mb-none-30">
    <div class="col-lg-12 mb-30">
        <div class="card">
            <div class="card-body">
                <form action="{{route('setting.update')}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row my-3 mx-1 p-3">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="property_name" class="font-weight-bold">@lang('Property Name')</label>
                                <input type="text" name="property_name" id="property_name" value="{{ old('property_name',$setting?->property_name) }}" class="form-control">
                            </div>
                        </div>
                        <div class="col-4 d-flex flex-column justify-content-center">
                            <label>@lang('Favicon')</label>
                            <div class="file-upload-wrapper" data-text="@lang('Select your file!')">
                                <input type="file" accept=".png, .jpg, .jpeg" name="favicon"
                                    class="file-upload-field" />
                            </div>
                        </div>
                        <div class="col-8 d-flex align-items-center justify-content-center">
                            <img src="{{ asset($setting?->favicon) }}" style="height:70px">
                        </div>
                    </div>

                    <div class="row my-3 mx-1 p-3">
                        <div class="col-md-4 d-flex flex-column justify-content-center">
                            <label>@lang('Logo')</label>
                            <div class="file-upload-wrapper" data-text="@lang('Select your file!')">
                                <input type="file" accept=".png, .jpg, .jpeg" name="logo" class="file-upload-field" />
                            </div>
                        </div>
                        <div class="col-md-8 d-flex align-items-center justify-content-center">
                            <img src="{{ asset($setting?->logo) }}" style="height:70px">
                        </div>
                    </div>

                        <div class="col-lg-12 ">
                            <div class="form-group float-end">
                                <button type="submit" class="btn btn--primary btn-block btn-lg"> @lang('Update')</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @endsection



    @push('style')
    <style>
        .ck-placeholder {
            height: 190px !important;
        }
    </style>
    @endpush