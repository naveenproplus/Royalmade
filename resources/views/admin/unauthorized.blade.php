@extends('admin.layout')
@section('title', 'Unauthorized')

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-5">
        <div class="card">
            <div class="card-body px-3 py-5">
                <div class="p-4">
                    <div class="mx-auto mb-4 text-center">
                        <h1 class="mb-3 fw-bold fs-60">403</h1>
                        <h2 class="fs-22 lh-base">Unauthorized</h2>
                        <p class="text-muted mt-1 mb-4">You do not have permission to access this page or perform this action.</p>
                        <div class="text-center">
                            <a href="{{ url()->previous() }}" class="btn btn-danger">Go Back</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
