@extends('layouts.app')
@section('panel')
<div class="d-flex flex-wrap justify-content-end mb-3">
    <div class="d-inline">
        <div class="input-group justify-content-end">
            <input type="text" name="search_table" class="form-control bg--white"
                placeholder="@lang('Search Inquiry')...">
            <button class="btn btn--primary input-group-text"><i class="fa fa-search"></i></button>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10 ">
            <div class="card-body p-0">
                <div class="table-responsive--sm table-responsive custom-data-table">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Title')</th>
                                <th>@lang('House')</th>
                                <!-- <th>@lang('Floor')</th>
                                <th>@lang('Category')</th> -->
                                <th>@lang('Gas Bill')</th>
                                <th>@lang('Electricty Bill')</th>
                                <th>@lang('Water Bill')</th>
                                <th>@lang('Parking Bill')</th>
                                <th>@lang('Flat Rent')</th>
                                <th>@lang('Elc Metter Number')</th>
                                <th>@lang('Service Charge')</th>
                                <th>@lang('Description')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($flats as $item)
                            <tr>
                                <td>{{__($item->title) }}</td>

                                <td>{{__($item->house?->title) }}</td>

                                <!-- <td>{{__($item->floor?->title) }}</td>

                                <td>{{__($item->category?->title) }}</td> -->

                                <td>{{__($item->gas_bill) }}</td>
                                <td>{{__($item->electricty_bill) }}</td>
                                <td>{{__($item->water_bill) }}</td>
                                <td>{{__($item->parking_bill) }}</td>
                                <td>{{__($item->amount) }}</td>

                                <td>{{__($item->elc_metter_number) }}</td>

                                <td>{{__($item->service_charge) }}</td>

                                <td>{!! __(\Illuminate\Support\Str::limit($item->description, 30, '...')) !!}</td>

                                <td>
                                    @php
                                        echo $item->statusBadge($item->status);
                                    @endphp
                                </td>

                                <td>
                                    <a href="{{route('flat.edit',$item->id)}}" title="@lang('Edit')" class="btn btn-sm btn--primary updateService"><i class="las la-edit"></i></a>
                                    <button title="@lang('Remove')" data-id="{{$item->id}}" class="btn btn-sm btn--danger rejectBtn"> <i class="las la-trash"></i>
                                    </button>
                                </td>

                            </tr>
                            @empty
                            <tr>
                                <td class="text-muted text-center" colspan="100%">{{__($emptyMessage) }}</td>
                            </tr>
                            @endforelse

                        </tbody>
                    </table><!-- table end -->
                </div>
            </div>
            @if ($flats->hasPages())
            <div class="card-footer py-4">
                {{ paginateLinks($flats) }}
            </div>
            @endif
        </div><!-- card end -->
    </div>
</div>


{{-- delete modal --}}
<div id="rejectModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Delete Flat Confirmation')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="las la-times"></i>
                </button>
            </div>
            <form action="{{route('flat.delete')}}" method="POST" onsubmit="this.querySelector('button[type=submit]').disabled = true;">
                @csrf
                <input type="hidden" name="id">
                <div class="modal-body">
                    <p>@lang('Are you sure to') <span class="fw-bold">@lang('delete')</span>
                        <span class="fw-bold withdraw-amount text-success"></span> @lang('this flat')
                        <span class="fw-bold withdraw-user"></span>?</p>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn--danger btn-global">@lang('Delete')</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('breadcrumb-plugins')
<a href="{{route('flat.create')}}" class="btn btn-sm btn--primary"> @lang('Add Flat')</a>
@endpush

@push('script')
<script>
      (function($){
        "use strict";

        $('.rejectBtn').on('click', function () {
                var modal = $('#rejectModal');
                modal.find('input[name=id]').val($(this).data('id'));
                modal.modal('show');
        });

    })(jQuery);
</script>
@endpush

