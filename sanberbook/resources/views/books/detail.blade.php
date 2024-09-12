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

    <hr>
    

    {{-- <h4 class="text-info">List Peminjaman Buku</h4> --}}
    <div class="row">
        <div class="col-12">
            <h4 class="text-info">List Peminjaman Buku</h4>
            @forelse ($books->listBarrows as $item)
                <div class="post">
                    <div class="user-block">
                        <img class="img-circle img-bordered-sm" src="{{ asset('admin/dist/img/user1-128x128.jpg') }}"
                            alt="user image">
                        <span class="username">
                            <a href="#">{{$item->createBy->name}}</a>
                        </span>
                        <span class="description">Tanggal pinjam - {{date('j F, Y', strtotime($item->tanggal_peminjaman))}}</span>
                    </div>
                    <p>
                        Melakukan peminjaman buku pada hari <span class="text-primary font-italic">{{date('l, d F Y H:i', strtotime($item->created_at))}}</span>
                    </p>

                </div>
            @empty
                <div class="post">
                    <h4>Belum ada Peminjam di Buku ini</h4>
                </div>
            @endforelse


        </div>
    </div>
    <hr>

    @auth
        <form action="/barrow/{{ $books->id }}" method="POST">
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
                <label>Tanggal Peminjaman</label>
                <input type="date" name="tanggal_peminjaman" class="form-control">
            </div>
            <div class="form-group">
                <label>Tanggal Pengembalian</label>
                <input type="date" name="tanggal_pengembalian" class="form-control">
            </div>
            <div class="form-group">
                <input type="submit" value="Send" name="send" class="btn btn-primary btn-sm btn-block">
            </div>
        </form>
    @endauth

    <a href="/books" class="btn btn-secondary btn-sm">Back</a>
@endsection
