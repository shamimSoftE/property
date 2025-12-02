@extends('layouts.app')

@section('panel')

@section('title', 'Flat Booking')

<div class="container">
    <h1>Flat Booking</h1>

    <!-- Display success or error messages -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <!-- Form -->
    <form action="{{ route('flat.booking', request()->id) }}" method="POST" onsubmit="this.querySelector('button[type=submit]').disabled = true;">
        @csrf
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="house_id">House</label>
                    <select name="house_id" id="house_id" class="form-control">
                        <option value="">Select House</option>
                        @foreach($houses as $house)
                            <option value="{{ $house->id }}">{{ $house->title }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <label for="flat_id">Flat</label>
                    <select name="flat_id" id="flat_id" class="form-control" required>
                        <option value="">Select Flat</option>
                        <!-- Ajax diye flat list asbe -->
                    </select>
                </div>
            </div>

            <div class="col-md-3">
                <div class="form-group">
                    <label for="client_id">Client</label>
                    <select name="client_id" id="client_id" class="form-control" required>
                        <option value="">Select Client</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}">{{ $client->title }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-md-1">
                <div class="form-group mt-4">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </div>
        </div>
    </form>


</div>

@endsection

