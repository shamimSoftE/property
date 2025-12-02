@extends('layouts.app')
@section('panel')

<div class="row gy-4">
    @if(isset($houses) && $houses != null)
    @foreach($houses as $item)
    <div class="col-sm-4">
        <a href="{{ route('flatinfo',$item->id) }}">
            <div class="card prod-p-card background-pattern-white bg--primary house-card" style="background-image: url('{{ asset($item->image) }}')">
                <div class="card-body w-100 d-flex align-items-end">
                    <div class="row m-b-0">
                        <div class="col">
                            <h6 class="m-b-5">@lang('House')</h6>
                            <h3 class="m-b-0">{{ $item->title }}</h3>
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