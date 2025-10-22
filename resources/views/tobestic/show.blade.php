@extends('components.layout')

@section('content')
    <h2>{{ $member->name }}</h2>

    <div class="bg-gray-200 p-4 rounded">
        <p><strong>About me:</strong></p>
        <p>{{ $member->bio }}</p>
        <p><strong>Skill Level:</strong> {{ $member->skill_level }}</p>
    </div>

    <div class="border border-dashed bg-gray-200 px-4 pb-4 my-4 rounded">
        <h3>Contact Information</h3>
         <p><strong>Dojo name:</strong> {{ $member->dojo->name }}</p>
        <p><strong>Location:</strong> {{ $member->dojo->location }}</p>
        <p><strong>Description:</strong></p> 
        <p>{{ $member->dojo->description }}</p>
    </div>

    <form action="{{route('tobestic.destroy', $member->id)}}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger my-4">Delete Staff</button>
    </form>
@endsection

