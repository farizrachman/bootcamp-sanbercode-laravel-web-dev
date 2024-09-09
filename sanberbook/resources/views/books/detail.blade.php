@extends('layouts.master')
@section('judul')
    Detail Books
@endsection

@section('content')
    <img src="{{ asset('/uploads/' . $books->image) }}" class="img-fluid" alt="{{ $books->title }}">
    <h1 class="text-primary">{{ $books->title }}</h1>
    <p class="card-text">
        <label> Summary :</label>
        {{ $books->summary }} <br>
        {{-- <label> Image :</label>
        <img class="card-img-top" src="{{ asset('/uploads/' . $books->image) }}" alt="$item->title"> <br> --}}
        <label> Stock :</label>
        {{ $books->stock }} <br>
        <label> Category :</label>
        @forelse ($categories as $item)
            @if ($item->id === $books->category_id)
                {{ $item->name }} ({{ $books->category_id }})
            @endif

        @empty
            <h4>Kategori tidak ada</h4>
        @endforelse
        <br>
    </p>
    {{-- 'title', 'summary', 'image', 'stock', 'category_id' --}}
    <a href="/books" class="btn btn-secondary btn-sm">Back</a>
@endsection
