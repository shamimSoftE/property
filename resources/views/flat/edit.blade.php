@extends('layouts.app')
@section('panel')

<div class="row mb-none-30">
    <div class="col-lg-12 mb-30">
        <div class="card">
            <div class="card-body">
                <form action="{{route('flat.update',$flat->id)}}" method="POST" enctype="multipart/form-data" onsubmit="this.querySelector('button[type=submit]').disabled = true;">
                    @csrf

                    <div class="row mb-3">
                        <div class="col-lg-2 mb-4">
                            <label class="fw-bold">@lang('Status')</label>
                            <label class="switch m-0">
                                <input type="checkbox" class="toggle-switch" name="status" {{ $flat->status ?
                                'checked' : null }}>
                                <span class="slider round"></span>
                            </label>
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="title" class="font-weight-bold">@lang('Title')</label>
                                <input type="text" name="title" id="title" value="{{old('title',$flat->title)}}" class="form-control" placeholder="@lang('Title')">
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="elc_metter_number" class="font-weight-bold">@lang('Elc Metter Number')</label>
                                <input type="text" name="elc_metter_number" id="elc_metter_number" value="{{old('elc_metter_number',$flat->elc_metter_number)}}" class="form-control" placeholder="@lang('')">
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="house_id" class="font-weight-bold">@lang('House')</label>
                                <select id="house_id" class="form-control" name="house_id">
                                    <option value="null">@lang('---Choose---')</option>
                                    @if(isset($houses))
                                    @foreach($houses as $item)
                                    <option value="{{$item->id}}" {{ $flat->house_id == $item->id ? 'selected' : '' }}>@lang($item->title)</option>
                                    @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>

                        <!-- <div class="col-lg-6">
                            <div class="form-group">
                                <label for="floor_id" class="font-weight-bold">@lang('Floor')</label>
                                <select id="floor_id" class="form-control" name="floor_id">
                                    <option value="null">@lang('---Choose---')</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="type" class="font-weight-bold">@lang('Category')</label>
                                <select id="type" class="form-control" name="category_id">
                                    <option value="null">@lang('---Choose---')</option>
                                    @if(isset($categories))
                                    @foreach($categories as $item)
                                    <option value="{{$item->id}}" {{ $flat->category_id == $item->id ? 'selected' : '' }}>@lang($item->title)</option>
                                    @endforeach
                                    @endif
                                </select>
                            </div>
                        </div> -->
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="gas_bill" class="font-weight-bold">@lang('Gas Bill')</label>
                                <input type="text" name="gas_bill" id="gas_bill" value="{{old('gas_bill', $flat->gas_bill)}}" class="form-control" placeholder="@lang('0.00')">
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="electricty_bill" class="font-weight-bold">@lang('Electricty Bill')</label>
                                <input type="text" name="electricty_bill" id="electricty_bill" value="{{old('electricty_bill', $flat->electricty_bill)}}" class="form-control" placeholder="@lang('0.00')">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="water_bill" class="font-weight-bold">@lang('Water Bill')</label>
                                <input type="text" name="water_bill" id="water_bill" value="{{old('water_bill', $flat->water_bill)}}" class="form-control" placeholder="@lang('0.00')">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="parking_bill" class="font-weight-bold">@lang('Parking Bill')</label>
                                <input type="text" name="parking_bill" id="parking_bill" value="{{old('parking_bill', $flat->parking_bill)}}" class="form-control" placeholder="@lang('0.00')">
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="amount" class="font-weight-bold">@lang('Rent Amount')</label>
                                <input type="text" name="amount" id="amount" value="{{old('amount',$flat->amount)}}" class="form-control" placeholder="@lang('0.00')">
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="service_charge" class="font-weight-bold">@lang('Service Charge')</label>
                                <input type="text" name="service_charge" id="service_charge" value="{{old('service_charge',$flat->service_charge)}}" class="form-control" placeholder="@lang('0.00')">
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="type" class="font-weight-bold">@lang('Description')</label>
                                <textarea class="trumEdit" name="description"
                                    placeholder="@lang('Description')" id="description" cols="40"
                                    rows="10">{{ $flat->description }}</textarea>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <h5 class="font-weight-bold mb-1">@lang('Old Image')</h5>
                            <img src="{{ asset($flat->image) }}" class="img-thumbnail" alt="flat" style="width:150px;">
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
    <a href="{{route('flat.index')}}" class="btn btn-sm btn--primary box--shadow1 text--small"><i class="las la-angle-double-left"></i>@lang('Go Back')</a>
    @endpush


    @push('style')
    <style>
        .ck-placeholder {
            height: 190px !important;
        }
    </style>
    @endpush
