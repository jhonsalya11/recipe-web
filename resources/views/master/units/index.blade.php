@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Unit Master Data</h1>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Add Unit Form --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Add New Unit</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('master.units.store') }}" method="POST">
                @csrf
                <div class="row g-3 align-items-end">
                    <div class="col-md-8">
                        <label for="name" class="form-label">Unit Name</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                               id="name" name="name" value="{{ old('name') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary w-100">Add Unit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Unit List --}}
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">All Units</h5>
        </div>
        <div class="card-body">
            @if($units->isEmpty())
                <p class="text-muted text-center py-3">No units added yet.</p>
            @else
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($units as $index => $unit)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $unit->name }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>
@endsection
