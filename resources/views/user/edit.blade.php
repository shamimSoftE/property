@extends('layouts.app')
@section('panel')

<div class="row mb-none-30">
    <div class="col-lg-12 mb-30">
        <div class="card">
            <div class="card-body">
                <form action="{{route('user.update',$user->id)}}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row mb-3">
                        <div class="col-lg-2 mb-4">
                            <label class="fw-bold">@lang('Status')</label>
                            <label class="switch m-0">
                                <input type="checkbox" class="toggle-switch" name="status" {{ $user->status ?
                                'checked' : null }}>
                                <span class="slider round"></span>
                            </label>
                        </div>

                    </div>

                    <div class="row">

                    <div class="col-lg-6">
                            <div class="form-group">
                                <label for="name" class="font-weight-bold">@lang('Name')</label>
                                <input type="text" name="name" id="name" value="{{old('name',$user->name)}}" class="form-control" placeholder="@lang('Name')" required>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="email" class="font-weight-bold">@lang('Email')</label>
                                <input type="email" name="email" id="email" value="{{old('email',$user->email)}}" class="form-control" placeholder="@lang('Email')" required>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="phone" class="font-weight-bold">@lang('Phone')</label>
                                <input type="text" name="phone" id="phone" value="{{old('phone',$user->phone)}}" class="form-control" placeholder="@lang('Phone')" required>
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
                                    <option value="{{$item->id}}" {{ $user->house_id == $item->id ? 'selected' : '' }}>@lang($item->title)</option>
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


                        <div class="col-lg-12">
                            <h5 class="font-weight-bold mb-1">@lang('Old Image')</h5>
                            <img src="{{ asset($user->image) }}" class="img-thumbnail" alt="user" style="width:150px;">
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




