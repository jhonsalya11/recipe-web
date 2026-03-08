@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>My Recipes</h1>
        <a href="{{ route('recipes.create') }}" class="btn btn-primary">
            + Create Recipe
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($recipes->isEmpty())
        <div class="text-center py-5">
            <h4 class="text-muted">No recipes yet!</h4>
            <p class="text-muted">Start building your recipe collection by creating your first recipe.</p>
            <a href="{{ route('recipes.create') }}" class="btn btn-outline-primary mt-2">Create Your First Recipe</a>
        </div>
    @else
        <div class="row">
            @foreach($recipes as $recipe)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">{{ $recipe->title }}</h5>
                            <p class="card-text text-muted">
                                {{ Str::limit($recipe->description, 100) ?: 'No description provided.' }}
                            </p>
                        </div>
                        <div class="card-footer bg-transparent border-0">
                            <a href="{{ route('recipes.show', $recipe) }}" class="btn btn-sm btn-outline-primary">
                                View Recipe →
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
