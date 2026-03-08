@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Create New Recipe</h1>
        <a href="{{ route('recipes.index') }}" class="btn btn-outline-secondary">← Back to Recipes</a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('recipes.store') }}" method="POST">
        @csrf

        {{-- Title --}}
        <div class="card mb-4">
            <div class="card-body">
                <div class="mb-3">
                    <label for="title" class="form-label fw-bold">Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror"
                           id="title" name="title" value="{{ old('title') }}" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-0">
                    <label for="description" class="form-label fw-bold">Description</label>
                    <textarea class="form-control @error('description') is-invalid @enderror"
                              id="description" name="description" rows="3">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Ingredients --}}
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Ingredients <span class="text-danger">*</span></h5>
                <button type="button" class="btn btn-sm btn-success" id="add-ingredient">+ Add Ingredient</button>
            </div>
            <div class="card-body" id="ingredients-container">
                @if(old('ingredients'))
                    @foreach(old('ingredients') as $i => $oldIngredient)
                        <div class="row mb-3 ingredient-row align-items-end">
                            <div class="col-md-4">
                                <label class="form-label">Ingredient</label>
                                <select class="form-select" name="ingredients[{{ $i }}][ingredient_master_id]" required>
                                    <option value="">-- Select Ingredient --</option>
                                    @foreach($ingredients as $ingredient)
                                        <option value="{{ $ingredient->id }}" {{ ($oldIngredient['ingredient_master_id'] ?? '') == $ingredient->id ? 'selected' : '' }}>
                                            {{ $ingredient->name }} ({{ ucfirst($ingredient->type) }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Quantity</label>
                                <input type="number" class="form-control" name="ingredients[{{ $i }}][quantity]"
                                       step="0.01" min="0.01" value="{{ $oldIngredient['quantity'] ?? '' }}" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Unit</label>
                                <select class="form-select" name="ingredients[{{ $i }}][unit_master_id]" required>
                                    <option value="">-- Select Unit --</option>
                                    @foreach($units as $unit)
                                        <option value="{{ $unit->id }}" {{ ($oldIngredient['unit_master_id'] ?? '') == $unit->id ? 'selected' : '' }}>
                                            {{ $unit->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-outline-danger btn-sm remove-ingredient">Remove</button>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="row mb-3 ingredient-row align-items-end">
                        <div class="col-md-4">
                            <label class="form-label">Ingredient</label>
                            <select class="form-select" name="ingredients[0][ingredient_master_id]" required>
                                <option value="">-- Select Ingredient --</option>
                                @foreach($ingredients as $ingredient)
                                    <option value="{{ $ingredient->id }}">{{ $ingredient->name }} ({{ ucfirst($ingredient->type) }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Quantity</label>
                            <input type="number" class="form-control" name="ingredients[0][quantity]" step="0.01" min="0.01" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Unit</label>
                            <select class="form-select" name="ingredients[0][unit_master_id]" required>
                                <option value="">-- Select Unit --</option>
                                @foreach($units as $unit)
                                    <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-outline-danger btn-sm remove-ingredient">Remove</button>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Cooking Steps --}}
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Cooking Steps <span class="text-danger">*</span></h5>
                <button type="button" class="btn btn-sm btn-success" id="add-step">+ Add Step</button>
            </div>
            <div class="card-body" id="steps-container">
                @if(old('steps'))
                    @foreach(old('steps') as $i => $oldStep)
                        <div class="row mb-3 step-row align-items-end">
                            <div class="col-md-1 text-center">
                                <span class="badge bg-primary rounded-pill step-number">{{ $i + 1 }}</span>
                            </div>
                            <div class="col-md-9">
                                <label class="form-label">Instruction</label>
                                <textarea class="form-control" name="steps[{{ $i }}][instruction]" rows="2" required>{{ $oldStep['instruction'] ?? '' }}</textarea>
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-outline-danger btn-sm remove-step">Remove</button>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="row mb-3 step-row align-items-end">
                        <div class="col-md-1 text-center">
                            <span class="badge bg-primary rounded-pill step-number">1</span>
                        </div>
                        <div class="col-md-9">
                            <label class="form-label">Instruction</label>
                            <textarea class="form-control" name="steps[0][instruction]" rows="2" required></textarea>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-outline-danger btn-sm remove-step">Remove</button>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
            <button type="submit" class="btn btn-primary btn-lg">Save Recipe</button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // --- Ingredients ---
    const ingredientsContainer = document.getElementById('ingredients-container');
    const addIngredientBtn = document.getElementById('add-ingredient');

    addIngredientBtn.addEventListener('click', function () {
        const rows = ingredientsContainer.querySelectorAll('.ingredient-row');
        const index = rows.length;
        const firstRow = rows[0];
        const newRow = firstRow.cloneNode(true);

        // Update names
        newRow.querySelectorAll('select, input').forEach(function (el) {
            el.name = el.name.replace(/\[\d+\]/, '[' + index + ']');
            if (el.tagName === 'SELECT') el.selectedIndex = 0;
            if (el.tagName === 'INPUT') el.value = '';
        });

        ingredientsContainer.appendChild(newRow);
    });

    ingredientsContainer.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-ingredient')) {
            const rows = ingredientsContainer.querySelectorAll('.ingredient-row');
            if (rows.length > 1) {
                e.target.closest('.ingredient-row').remove();
            }
        }
    });

    // --- Steps ---
    const stepsContainer = document.getElementById('steps-container');
    const addStepBtn = document.getElementById('add-step');

    function renumberSteps() {
        stepsContainer.querySelectorAll('.step-row').forEach(function (row, index) {
            row.querySelector('.step-number').textContent = index + 1;
            row.querySelectorAll('textarea').forEach(function (el) {
                el.name = 'steps[' + index + '][instruction]';
            });
        });
    }

    addStepBtn.addEventListener('click', function () {
        const rows = stepsContainer.querySelectorAll('.step-row');
        const index = rows.length;
        const firstRow = rows[0];
        const newRow = firstRow.cloneNode(true);

        newRow.querySelector('.step-number').textContent = index + 1;
        newRow.querySelectorAll('textarea').forEach(function (el) {
            el.name = 'steps[' + index + '][instruction]';
            el.value = '';
        });

        stepsContainer.appendChild(newRow);
    });

    stepsContainer.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-step')) {
            const rows = stepsContainer.querySelectorAll('.step-row');
            if (rows.length > 1) {
                e.target.closest('.step-row').remove();
                renumberSteps();
            }
        }
    });
});
</script>
@endsection
