@extends('layouts.app')
@section('panel')

<div class="row gy-4">
    @if(isset($floors) && $floors != null)
    @foreach($floors as $item)
    <div class="col-sm-4">
        <a href="">
            <div class="card prod-p-card background-pattern-white bg--primary">
                <div class="card-body">
                    <div class="row align-items-center m-b-0">
                        <div class="col">
                            <a href="{{ route('floor.info',$item->id) }}">
                                <h6 class="m-b-5 text-white">@lang('Floor')</h6>
                                <h3 class="m-b-0 text-white">{{ $item->title }}</h3>
                            </a>
                        </div>
                        <div class="col-auto">
                            <!-- <a href="{{ route('client.info',$item->id) }}" class="text-white">Client</a> -->
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    @endforeach
    @endif

</div>

@endsection