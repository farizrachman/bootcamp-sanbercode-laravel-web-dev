@extends('layouts.master')
@section('judul')
    Detail Category
@endsection

@section('content')
    {{-- {{dd($categories)}} --}}
    {{-- <h5 class="card-title">Card title</h5> --}}

    <p class="card-text">
      <label> Category Name :</label>
        {{ $categories->name }}
    </p>

    <a href="/category" class="btn btn-secondary btn-sm">Back</a>
@endsection
