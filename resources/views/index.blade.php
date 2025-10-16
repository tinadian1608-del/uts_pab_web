@extends('layouts.app')

@section('content')
<h2 class="mb-4">Flower Gallery</h2>

<a href="{{ route('flowers.create') }}" class="btn btn-success mb-3">+ Add Flower</a>

<div class="row">
    @foreach($flowers as $flower)
    <div class="col-md-4">
        <div class="card mb-4 shadow-sm">
            @if($flower->image)
                <img src="{{ asset('storage/'.$flower->image) }}" class="card-img-top" style="height:200px; object-fit:cover;">
            @endif
            <div class="card-body">
                <h5>{{ $flower->name }}</h5>
                <p>{{ $flower->description }}</p>
                <a href="{{ route('flowers.edit', $flower->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('flowers.destroy', $flower->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
