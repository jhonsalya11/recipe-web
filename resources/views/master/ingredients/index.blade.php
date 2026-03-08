@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Ingredient Master Data</h1>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Add Ingredient Form --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Add New Ingredient</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('master.ingredients.store') }}" method="POST">
                @csrf
                <div class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label for="name" class="form-label">Ingredient Name</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                               id="name" name="name" value="{{ old('name') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="type" class="form-label">Type</label>
                        <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                            <option value="">-- Select Type --</option>
                            <option value="protein" {{ old('type') == 'protein' ? 'selected' : '' }}>Protein</option>
                            <option value="vegetable" {{ old('type') == 'vegetable' ? 'selected' : '' }}>Vegetable</option>
                            <option value="seasoning" {{ old('type') == 'seasoning' ? 'selected' : '' }}>Seasoning</option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">Add Ingredient</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Ingredient List --}}
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">All Ingredients</h5>
        </div>
        <div class="card-body">
            @if($ingredients->isEmpty())
                <p class="text-muted text-center py-3">No ingredients added yet.</p>
            @else
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Type</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ingredients as $index => $ingredient)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $ingredient->name }}</td>
                                <td>
                                    <span class="badge bg-{{ $ingredient->type === 'protein' ? 'danger' : ($ingredient->type === 'vegetable' ? 'success' : 'warning') }}">
                                        {{ ucfirst($ingredient->type) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>
@endsection
