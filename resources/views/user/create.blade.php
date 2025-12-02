@extends('layouts.app')
@section('panel')

<div class="row mb-none-30">
    <div class="col-lg-12 mb-30">
        <div class="card">
            <div class="card-body">
                <form action="{{route('user.store')}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="name" class="font-weight-bold">@lang('Name')</label>
                                <input type="text" name="name" id="name" value="{{old('name')}}" class="form-control" placeholder="@lang('Name')" >
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="username" class="font-weight-bold">@lang('Username')</label>
                                <input type="text" name="username" id="username" value="{{old('username')}}" class="form-control" placeholder="@lang('Username')" >
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="email" class="font-weight-bold">@lang('Email')</label>
                                <input type="email" name="email" id="email" value="{{old('email')}}" class="form-control" placeholder="@lang('Email')" >
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="phone" class="font-weight-bold">@lang('Phone')</label>
                                <input type="text" name="phone" id="phone" value="{{old('phone')}}" class="form-control" placeholder="@lang('Phone')" >
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="image" class="font-weight-bold">@lang('Image') <span class="text-danger">(390x160)</span></label>
                                <div class="file-upload-wrapper" data-text="Select your image!">
                                    <input type="file" name="image" id="image" class="file-upload-field">
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="house_id" class="font-weight-bold">@lang('House Access')</label>
                                <select id="house_id" class="form-control" name="house_id">
                                   <option value="null">@lang('---Choose---')</option>
                                   @if(isset($houses))
                                    @foreach($houses as $item)
                                    <option value="{{$item->id}}">@lang($item->title)</option>
                                    @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="password" class="font-weight-bold">@lang('Password')</label>
                                <input type="password" name="password" id="password" value="{{old('password')}}" class="form-control" placeholder="@lang('password')">
                            </div>
                        </div>
                        
                        <div class="col-lg-12 ">
                            <div class="form-group float-end">
                                <button type="submit" class="btn btn--primary btn-block btn-lg"> @lang('Create')</button>
                            </div>
                        </div>
                 </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('breadcrumb-plugins')
<a href="{{route('user.index')}}" class="btn btn-sm btn--primary box--shadow1 text--small"><i class="las la-angle-double-left"></i>@lang('Go Back')</a>
@endpush


@push('style')
<style>
    .ck-placeholder{
        height: 190px !important;
    }
</style>
@endpush




