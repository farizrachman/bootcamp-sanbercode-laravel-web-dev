@extends('layouts.master')
@section('judul')
    Edit Books
@endsection

@section('content')
    <form action="/books/{{ $books->id }}" method="POST" enctype="multipart/form-data">
        @method('put')
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @csrf
        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" name="title" class="form-control" value="{{ $books->title }}">
        </div>
        <div class="form-group">
            <label for="summary">Summary</label>
            <textarea name="summary" rows="5" class="form-control">{{ $books->summary }}</textarea>
        </div>
        <div class="form-group">
            <label for="image">Image</label><br>
            <img class="img-fluid" src="{{ asset('/uploads/' . $books->image) }}" alt="{{$books->title}}" width="30%"> <br>
            <input type="file" name="image" class="form-control">
        </div>
        <div class="form-group">
            <label for="stock">Stock</label>
            <input type="number" name="stock" class="form-control" value="{{ $books->stock }}">
        </div>
        <div class="form-group">
            <label for="category_id">Category</label>
            <select name="category_id" class="form-control">
                <option value="">--Select Category--</option>
                @forelse ($categories as $item)
                    @if ($item->id === $books->category_id)
                        <option value="{{ $item->id }}" selected>{{ $item->name }}</option>
                    @else
                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                    @endif

                @empty
                    <option value="">no Category yet</option>
                @endforelse
            </select>
        </div>
        <div class="form-group">
            <button type="submit" name="submit" class="btn btn-primary">Submit</button>
        </div>
    </form>

    <a href="/books" class="btn btn-secondary btn-sm">Back</a>
@endsection
