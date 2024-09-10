@extends('layouts.master')
@section('judul')
    Detail Category
@endsection

@section('content')
    <p class="card-text">
      <label> Category Name :</label>
        {{ $categories->name }}
    </p>

    <a href="/category" class="btn btn-secondary btn-sm">Back</a>
@endsection
