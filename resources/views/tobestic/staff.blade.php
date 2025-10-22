@extends('components.layout')

@section('content')
    <h1 class="mb-4">Our Staff Members</h1>

    <div class="row">
        @foreach ($staff as $member)
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                            <x-card href="{{ route('show', $member->id) }}" :highlight="$member->is_featured">
                               <div>
                                 <h3>{{ $member->name }}</h3>
                                <strong><p>{{ $member->position }}</p></strong>
                                <p>{{ $member->dojo->name}}</p>
                               </div>
                            </x-card>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4">
        {{ $staff->links() }}
    </div>
@endsection