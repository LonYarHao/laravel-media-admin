@extends('admin.layouts.app')

@section('content')
    <div class="col">
        <div class="row">
            <div class="col-4">
                <form action="{{ route('admin#CategoryCreate') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="categoryName" class="form-label">Category Name:</label>
                        <input type="text" name="categoryName" class="form-control" id="categoryName"
                            value="{{ old('categoryName') }}">
                        @error('categoryName')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="categoryDescription" class="form-label">Description:</label>
                        <textarea name="categoryDescription" class="form-control" id="categoryDescription" cols="30" rows="5">{{ old('categoryDescription') }}</textarea>
                        @error('categoryDescription')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Create</button>
                </form>
            </div>

            <div class="col-lg-8 col-md-6 mt-2">
                {{-- alert start --}}
                <div class="col">
                    @if (Session::has('deleteSuccess'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ Session::get('deleteSuccess') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                </div>
                {{-- alert close --}}
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Category Table</h3>

                        <div class="card-tools">
                            <form action="{{ route('admin#CategorySearch') }}" method="post">
                                @csrf
                                <div class="input-group input-group-sm" style="width: 150px;">
                                    <input type="text" name="categorySearch" class="form-control float-right"
                                        placeholder="Search by Title">

                                    <div class="input-group-append">
                                        <button type="submit" class="btn btn-default">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body table-responsive p-0">
                        <table class="table table-hover text-nowrap text-center">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($category as $item)
                                    <tr>
                                        <td>{{ $item->category_id }}</td>
                                        <td>{{ $item->title }}</td>
                                        <td>{{ $item->description }}</td>
                                        <td>
                                            <a href="{{ route('admin#CategoryEditPage', $item->category_id) }}" class="btn btn-sm bg-dark text-white"><i
                                                    class="fas fa-edit"></i></a>
                                            <a href="{{ route('admin#DeleteCategory', $item->category_id) }}"
                                                class="btn btn-sm bg-danger text-white"><i class="fas fa-trash-alt"></i></a>
                                        </td>
                                    </tr>
                                @endforeach


                            </tbody>
                        </table>
                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
        </div>
    </div>
@endsection
