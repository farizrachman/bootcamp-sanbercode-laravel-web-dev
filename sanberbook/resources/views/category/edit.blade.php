@extends('layouts.master')
@section('judul')
    Edit Category
@endsection

@section('content')
    <form action="/category/{{$categories->id}}" method="POST">
        @method("put")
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
            <label for="name">Category Name</label>
            <input type="text" name="name" class="form-control" value="{{$categories->name}}">
        </div>
        <div class="form-group">
            <button type="submit" name="submit" class="btn btn-primary">Submit</button>
        </div>
    </form>

    <a href="/category" class="btn btn-secondary btn-sm">Back</a>
@endsection
