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
                                <th>@lang('Name')</th>
                                <th>@lang('Image')</th>
                                <th>@lang('NID Image')</th>
                                <th>@lang('NID Number')</th>
                                <th>@lang('Advance Payment')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($clients as $item)
                            <tr>
                                <td>{{__($item->title) }}</td>

                                <td>
                                    <img src="{{ asset($item->image) }}" class="rounded" alt="client image" style="width:50px;">
                                </td>

                                <td>
                                    <img src="{{ asset($item->nid_image) }}" class="rounded" alt="client nid" style="width:50px;">
                                </td>

                                <td>{{__($item->nid_number) }}</td>

                                <td>{{__($item->amount) }}</td>

                                <td>
                                    @php
                                        echo $item->statusBadge($item->status);
                                    @endphp
                                </td>

                                <td>
                                    <button type="button" title="@lang('Edit')" class="btn btn-sm btn--info updateService" data-bs-toggle="modal"
                                    data-bs-target="#viewModal" onclick="viewBtn({{$item}})"><i class="las la-eye"></i></button>
                                    <a href="{{route('client.edit',$item->id)}}" title="@lang('Edit')" class="btn btn-sm btn--primary updateService"><i class="las la-edit"></i></a>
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
            @if ($clients->hasPages())
            <div class="card-footer py-4">
                {{ paginateLinks($clients) }}
            </div>
            @endif
        </div><!-- card end -->
    </div>
</div>


<!-- Modal -->
<div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="viewModalLabel">Client Information</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-lg-6">
                        <img src="" id="viewImage" class="rounded" alt="client image" style="max-width:100%;object-fit:contain">
                    </div>
                    <div class="col-lg-6">
                        <img src="" id="viewNID" class="rounded" alt="client nid" style="max-width:100%;object-fit:contain">
                    </div>
                    <div class="col-lg-12 mt-3">
                        <p><strong>Name : </strong><span id="viewName"></span></p>
                        <p><strong>Phone : </strong><span id="viewPhone"></span></p>
                        <p><strong>Advance Amount : </strong><span id="viewAmount"></span>/=</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


{{-- delete modal --}}
<div id="rejectModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Delete Client Confirmation')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="las la-times"></i>
                </button>
            </div>
            <form action="{{route('client.delete')}}" method="POST" onsubmit="this.querySelector('button[type=submit]').disabled = true;">
                @csrf
                <input type="hidden" name="id">
                <div class="modal-body">
                    <p>@lang('Are you sure to') <span class="fw-bold">@lang('delete')</span>
                        <span class="fw-bold withdraw-amount text-success"></span> @lang('this client')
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
<a href="{{route('client.create')}}" class="btn btn-sm btn--primary"> @lang('Add Client')</a>
@endpush

@push('script')
<script>
    function viewBtn(item){
        console.log(item);

        document.getElementById('viewImage').setAttribute('src',item.image);
        document.getElementById('viewNID').setAttribute('src',item.nid);
        document.getElementById('viewName').innerHTML = item.title;
        document.getElementById('viewPhone').innerHTML = item.phone;
        document.getElementById('viewAmount').innerHTML = item.amount;
    }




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

