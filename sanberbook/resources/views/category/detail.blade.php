@extends('layouts.master')
@section('judul')
    Detail Category
@endsection

@section('content')
    <p class="card-text">
        <label> Category Name :</label>
        <h3>{{ $categories->name }}</h3>
    </p>

    <h4>Books List</h4>
    <div class="row">
        @forelse ($categories->listBooks as $item)
            <div class="col-4">
                <div class="card">
                    <img class="card-img-top" src="{{ asset('/uploads/' . $item->image) }}" alt="{{ $item->title }}">
                    <div class="card-body">
                        <h4 class="font-weight-bold">{{ $item->title }}</h4>
                        <p class="card-text">
                            {{ Str::limit($item->summary, 100) }}
                        </p>
                        <a href="/books/{{ $item->id }}" class="btn btn-primary btn-block">Read more</a>
                    </div>
                </div>
            </div>
        @empty
            <h5>Tidak ada buku dikategori ini</h5>
        @endforelse
    </div>
    <a href="/category" class="btn btn-secondary btn-sm">Back</a>
@endsection
