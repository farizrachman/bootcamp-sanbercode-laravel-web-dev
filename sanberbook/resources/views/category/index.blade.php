@extends('layouts.master')
@section('judul')
    Category
@endsection

@push('script')
    <script src="{{ asset('admin/plugins/datatables/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('admin/plugins/datatables-bs4/js/dataTables.bootstrap4.js') }}"></script>
    <script>
        $(function() {
            $("#category").DataTable();
        });
    </script>
@endpush

@push('style')
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4/dt-1.11.3/datatables.min.css" />
@endpush

@section('content')
    <a class="btn btn-success btn-sm" href="/category/create">
        <i class="fas fa-plus">
        </i>
        Add Category
    </a><br><br>
    {{-- {{dd($categories)}} --}}
    <table id="category" class="table table-bordered table-striped">
        <thead>
            <tr>
                <th style="width: 1%">
                    #
                </th>
                <th>Category Name</th>
                <th style="width: 20%">
                    Action
                </th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $key => $value)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $value->name }}</td>

                    <td class="project-actions text-right">
                        <form action="/category/{{ $value->id }}" method="post">
                            <a class="btn btn-primary btn-sm" href="/category/{{ $value->id }}">
                                <i class="fas fa-folder">
                                </i>
                                Detail
                            </a>
                            <a class="btn btn-info btn-sm" href="/category/{{ $value->id }}/edit">
                                <i class="fas fa-pencil-alt">
                                </i>
                                Edit
                            </a>

                            @csrf
                            @method("Delete")
                            <input type="submit" class="btn btn-danger btn-sm" value="Delete">
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td>Belom Ada Kategori</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
