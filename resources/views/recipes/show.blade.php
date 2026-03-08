@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>{{ $recipe->title }}</h1>
        <a href="{{ route('recipes.index') }}" class="btn btn-outline-secondary">← Back to Recipes</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Description --}}
    @if($recipe->description)
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Description</h5>
                <p class="card-text">{{ $recipe->description }}</p>
            </div>
        </div>
    @endif

    {{-- Ingredients --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Ingredients</h5>
        </div>
        <div class="card-body">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Ingredient</th>
                        <th>Type</th>
                        <th>Quantity</th>
                        <th>Unit</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recipe->ingredients as $recipeIngredient)
                        <tr>
                            <td>{{ $recipeIngredient->ingredientMaster->name }}</td>
                            <td>
                                <span class="badge bg-{{ $recipeIngredient->ingredientMaster->type === 'protein' ? 'danger' : ($recipeIngredient->ingredientMaster->type === 'vegetable' ? 'success' : 'warning') }}">
                                    {{ ucfirst($recipeIngredient->ingredientMaster->type) }}
                                </span>
                            </td>
                            <td>{{ rtrim(rtrim(number_format($recipeIngredient->quantity, 2), '0'), '.') }}</td>
                            <td>{{ $recipeIngredient->unitMaster->name }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Cooking Steps --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Cooking Steps</h5>
        </div>
        <ul class="list-group list-group-flush">
            @foreach($recipe->steps as $step)
                <li class="list-group-item">
                    <div class="d-flex align-items-start">
                        <span class="badge bg-primary rounded-pill me-3 mt-1">{{ $step->step_number }}</span>
                        <span>{{ $step->instruction }}</span>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</div>
@endsection
