@extends('layouts.app')
@section('panel')
    <div class="row mb-none-30">
        <div class="col-lg-12 mb-30">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('client.update', $client->id) }}" method="POST" enctype="multipart/form-data" onsubmit="this.querySelector('button[type=submit]').disabled = true;">
                        @csrf

                        <div class="row mb-3">
                            <div class="col-lg-2 mb-4">
                                <label class="fw-bold">@lang('Status')</label>
                                <label class="switch m-0">
                                    <input type="checkbox" class="toggle-switch" name="status"
                                        {{ $client->status ? 'checked' : null }}>
                                    <span class="slider round"></span>
                                </label>
                            </div>

                        </div>


                        <div class="row">

                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="title" class="font-weight-bold">@lang('Name')</label>
                                    <input type="text" name="title" id="title"
                                        value="{{ old('title', $client->title) }}" class="form-control"
                                        placeholder="@lang('Title')">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="bangla_name" class="font-weight-bold">@lang('Name')</label>
                                    <input type="text" name="bangla_name" id="bangla_name"
                                        value="{{ old('bangla_name', $client->bangla_name) }}" class="form-control"
                                        placeholder="@lang('Bangla Name')">
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="amount" class="font-weight-bold">@lang('Advance Payment')</label>
                                    <input type="text" name="amount" id="amount"
                                        value="{{ old('amount', $client->amount) }}" class="form-control"
                                        placeholder="@lang('0.00')">
                                </div>
                            </div>

                            <!-- <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="state" class="font-weight-bold">@lang('State')</label>
                                    <input type="text" name="state" id="state" value="{{ old('state') }}" class="form-control" placeholder="@lang('State')">
                                </div>
                            </div>

                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="city" class="font-weight-bold">@lang('City')</label>
                                    <input type="text" name="city" id="city" value="{{ old('city') }}" class="form-control" placeholder="@lang('City')">
                                </div>
                            </div>

                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="zip_code" class="font-weight-bold">@lang('Zip Code')</label>
                                    <input type="text" name="zip_code" id="zip_code" value="{{ old('zip_code') }}" class="form-control" placeholder="@lang('Zip Code')">
                                </div>
                            </div> -->

                            <!-- <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="nid" class="font-weight-bold">@lang('NID Number')</label>
                                    <input type="text" name="nid" id="nid" value="{{ old('nid') }}" class="form-control" placeholder="@lang('')">
                                </div>
                            </div> -->

                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="phone" class="font-weight-bold">@lang('Phone')</label>
                                    <input type="text" name="phone" id="phone"
                                        value="{{ old('phone', $client->phone) }}" class="form-control"
                                        placeholder="@lang('')">
                                </div>
                            </div>

                            <!-- <div class="col-lg-12">
                                <div class="form-group">
                                    <label for="address" class="font-weight-bold">@lang('Address')</label>
                                    <input type="text" name="address" id="address" value="{{ old('address') }}" class="form-control" placeholder="@lang('Address')">
                                </div>
                            </div> -->

                            <div class="col-lg-6">
                                <div class="form-group">
                                    {{-- <span class="text-danger">(390x160)</span> --}}
                                    <label for="nid_number" class="font-weight-bold">@lang('NID Number') </label>
                                    <input type="text" name="nid_number" id="nid_number"
                                        value="{{ old('nid_number', $client->nid_number) }}" class="form-control"
                                        placeholder="@lang('')">
                                </div>
                            </div>


                            <div class="col-lg-6">
                                <div class="form-group">
                                    {{-- <span class="text-danger">(390x160)</span> --}}
                                    <label for="image" class="font-weight-bold">@lang('Image') </label>
                                    <div class="file-upload-wrapper" data-text="Select your image!">
                                        <input type="file" accept="image/*" name="image" id="image" class="file-upload-field">
                                    </div>
                                </div>
                            </div>


                            <div class="col-lg-6">
                                <div class="form-group">
                                    {{-- <span class="text-danger">(390x160)</span> --}}
                                    <label for="nid_image" class="font-weight-bold">@lang('NID Image') </label>
                                    <div class="file-upload-wrapper" data-text="Select your image!">
                                        <input type="file" accept="image/*" name="nid_image" id="nid_image" class="file-upload-field">
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label for="type" class="font-weight-bold">@lang('Description')</label>
                                    <textarea class="trumEdit" name="description" placeholder="@lang('Description')" id="description" cols="40"
                                        rows="10">{{ $client->description }}</textarea>
                                </div>
                            </div>



                            <div class="col-lg-6">
                                <h5 class="font-weight-bold mb-1">@lang('Old Image')</h5>
                                <img src="{{ asset($client->image) }}" class="img-thumbnail" alt="client"
                                    style="width:150px;">
                            </div>

                            <div class="col-lg-6">
                                <h5 class="font-weight-bold mb-1">@lang('Old NID Image')</h5>
                                <img src="{{ asset($client->nid_image) }}" class="img-thumbnail" alt="NID Image"
                                    style="width:150px;">
                            </div>


                            <div class="col-lg-12 ">
                                <div class="form-group float-end">
                                    <button type="submit" class="btn btn--primary btn-block btn-lg">
                                        @lang('Update')</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endsection

    @push('breadcrumb-plugins')
        <a href="{{ route('client.index') }}" class="btn btn-sm btn--primary box--shadow1 text--small"><i
                class="las la-angle-double-left"></i>@lang('Go Back')</a>
    @endpush


    @push('style')
        <style>
            .ck-placeholder {
                height: 190px !important;
            }
        </style>
    @endpush
