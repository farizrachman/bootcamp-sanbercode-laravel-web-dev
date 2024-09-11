@extends('layouts.master')
@section('judul')
    Books
@endsection

@section('content')
    @auth
        <a class="btn btn-success btn-sm" href="/books/create">
            <i class="fas fa-plus">
            </i>
            Add Books
        </a><br><br>
    @endauth

    <div class="row">
        @forelse ($books as $item)
            <div class="col-4">
                <div class="card">
                    <img class="card-img-top" src="{{ asset('/uploads/' . $item->image) }}" width="100%" height="auto" alt="{{ $item->title }}">
                    <div class="card-body">
                        <h4 class="font-weight-bold">{{ $item->title }}</h4>
                        <span class="badge badge-success">{{ $item->category->name }}</span>
                        <p class="card-text">
                            {{ Str::limit($item->summary, 100) }}
                        </p>
                        <a href="/books/{{ $item->id }}" class="btn btn-primary btn-block">Read more</a>
                        @auth
                            <div class="row mt-2">
                                <div class="col">
                                    <a href="/books/{{ $item->id }}/edit" class="btn btn-warning btn-block">Edit</a>
                                </div>
                                <div class="col">
                                    <form action="/books/{{ $item->id }}" method="POST">
                                        @csrf
                                        @method('Delete')
                                        <input type="submit" value="Delete" name="delete" class="btn btn-danger btn-block">
                                    </form>
                                </div>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        @empty
            <h4>Belum ada buku</h4>
        @endforelse

    </div>
@endsection
