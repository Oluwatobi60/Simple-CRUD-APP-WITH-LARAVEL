@extends('components.layout')

@section('content')
    <h2>Create a New Tobestic Member</h2>

    <form action="{{ route('tobestic.store') }}" method="POST">
        <!-- CSRF Token -->
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
        </div>
        <div class="mb-3">
            <label for="position" class="form-label">Position</label>
            <input type="text" class="form-control" id="position" name="position" value="{{ old('position') }}" required>
        </div>
        <div class="mb-3">
            <label for="bio" class="form-label">Bio</label>
            <textarea class="form-control" id="bio" name="bio" rows="3" required>{{ old('bio') }}</textarea>
        </div>
        <div class="mb-3">
            <label for="skill_level" class="form-label">Skill Level</label>
            <select class="form-select" id="skill_level" name="skill_level" required>
                <option value="">Select Skill Level</option>
                <option value="Beginner">Beginner</option>
                <option value="Intermediate">Intermediate</option>
                <option value="Advanced">Advanced</option>
                <option value="Expert">Expert</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="dojo_id" class="form-label">Dojo</label>
            <select class="form-select" id="dojo_id" name="dojo_id" required>
                <option value="">Select Dojo</option>
                @foreach ($dojos as $dojo)
                    <option value="{{ $dojo->id }}" {{ $dojo->id == old('dojo_id') ? 'selected' : '' }}>{{ $dojo->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Create</button>

        <!-- Display Validation Errors -->
        @if ($errors->any())
            <div class="alert alert-danger mt-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </form>
@endsection
