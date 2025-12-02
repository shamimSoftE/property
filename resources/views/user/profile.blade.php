@extends('layouts.app')
@section('panel')

<div class="row mb-none-30">
    <div class="col-lg-12 mb-30">
        <div class="card">
            <div class="card-body">
                <h2 class="text-lg font-medium text-gray-900">
                    {{ __('Profile Information') }}
                </h2>

                <p class="mt-1 text-sm text-gray-600">
                    {{ __("Update your account's profile information and email address.") }}
                </p>
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('patch')
                    <div class="row my-3 mx-1 border p-3">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="name" class="font-weight-bold">@lang('Name')</label>
                                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="form-control">
                                @error('name')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="username" class="font-weight-bold">@lang('Username')</label>
                                <input type="text" name="username" id="username" value="{{ old('username', $user->username) }}" class="form-control">
                                @error('username')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="email" class="font-weight-bold">@lang('Email')</label>
                                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="form-control">
                                @error('email')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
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

                        <div class="col-lg-6 mb-3">
                            <label for="image" class="font-weight-bold d-block">@lang('Old Image')</label>
                            <img src="{{ asset($user->image) }}" class="img-thumbnail" alt="user" style="width:150px;">
                        </div>
                        <div class="col-lg-12 ">
                            <div class="form-group">
                                <button type="submit" class="btn btn--primary btn-block btn-lg"> @lang('Update')</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>



        <div class="card mt-5">
            <div class="card-body">
                <h2 class="text-lg font-medium text-gray-900">
                    {{ __('Update Password') }}
                </h2>

                <p class="mt-1 text-sm text-gray-600">
                    {{ __('Ensure your account is using a long, random password to stay secure.') }}
                </p>
                <form action="{{ route('password.update') }}" method="POST">
                    @csrf
                    @method('put')

                    <div class="row my-3 mx-1 border p-3">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="current_password" class="font-weight-bold">@lang('Current Password')</label>
                                <input type="password" name="current_password" id="current_password" value="" class="form-control" required>
                                @error('current_password')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="password" class="font-weight-bold">@lang('Password')</label>
                                <input type="password" name="password" id="password" value="" class="form-control" required>
                                @error('password')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="password_confirmation" class="font-weight-bold">@lang('Confirm Password')</label>
                                <input type="password" name="password_confirmation" id="password_confirmation" value="" class="form-control" required>
                                @error('password_confirmation')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-12 ">
                            <div class="form-group">
                                <button type="submit" class="btn btn--primary btn-block btn-lg"> @lang('Update')</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>



        <div class="card mt-5">
            <div class="card-body">
                <h2 class="text-lg font-medium text-gray-900">
                    {{ __('Delete Account') }}
                </h2>

                <p class="mt-1 text-sm text-gray-600">
                    {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
                </p>


                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                    Delete
                </button>

                <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <form action="{{ route('profile.destroy') }}" method="POST">
                        @csrf
                        @method('delete')
                            <div class="modal-content">
                                <div class="modal-body">
                                    <h2 class="text-lg font-medium text-gray-900">
                                        {{ __('Are you sure you want to delete your account?') }}
                                    </h2>

                                    <p class="mt-1 text-sm text-gray-600">
                                        {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
                                    </p>
                                    <div class="form-group">
                                        <label for="current_password" class="font-weight-bold">@lang('Current Password')</label>
                                        <input type="password" name="current_password" id="current_password" value="{{ old('current_password', $user->current_password) }}" class="form-control" required>
                                        @error('current_password')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-danger">Delete Account</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>



            </div>
        </div>
    </div>
</div>
@endsection