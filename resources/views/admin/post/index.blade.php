@extends('admin.layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <!-- Form Section -->
            <div class="col-lg-4 col-md-12 mb-3">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0">Create Post</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin#CreatePost') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <!-- Title -->
                            <div class="mb-3">
                                <label>Title</label>
                                <input type="text" name="postTitle" id="postTitle" value="{{ old('postTitle') }}"
                                    class="form-control @error('postTitle') is-invalid @enderror">
                                @error('postTitle')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Image -->
                            <div class="mb-3">
                                <label>Image</label>
                                <input type="file" name="postImage" id="postImage"
                                    class="form-control @error('postImage') is-invalid @enderror">
                                @error('postImage')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Category -->
                            <div class="mb-3">
                                <label>Category</label>
                                <select name="postCategory" id="postCategory"
                                    class="form-control @error('postCategory') is-invalid @enderror">
                                    <option value="">Choose Category</option>
                                    @foreach ($category as $item)
                                        <option value="{{ $item->category_id }}">{{ $item->title }}</option>
                                    @endforeach
                                </select>
                                @error('postCategory')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Description -->
                            <div class="mb-3">
                                <label>Description</label>
                                <textarea name="postDescription" id="postDescription" rows="4"
                                    class="form-control @error('postDescription') is-invalid @enderror">{{ old('postDescription') }}</textarea>
                                @error('postDescription')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Submit -->
                            <button type="submit" class="btn btn-primary w-100">Create Post</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Table Section -->
            <div class="col-lg-8 col-md-12">
                <div class="card shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Category Table</h5>
                        <form action="" method="GET" class="d-flex">
                            <input type="text" name="categorySearch" class="form-control form-control-sm me-2"
                                placeholder="Search by Title" value="">
                            <button type="submit" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </div>
                    <div class="card-body table-responsive p-0">
                        <table class="table table-hover text-center align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Image</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($post as $item)
                                    <tr>
                                        <td>{{ $item->post_id }}</td>
                                        <td>{{ $item->title }}</td>
                                        <td>{{ $item->description }}</td>
                                        <td>
                                            <img src="{{ asset($item->image === 'imgDef.avif' ? 'defaultImage/' . $item->image : 'postImage/' . $item->image) }}"
                                                alt="Post Image" class="img-fluid rounded"
                                                style="width:100px; height:100px; object-fit:cover;">

                                        </td>

                                        </td>

                                        </td>
                                        <td>
                                            <a href="{{ route('admin#postEditPage',$item->post_id) }}" class="btn btn-sm bg-dark text-white"><i
                                                    class="fas fa-edit"></i></a>
                                            <a href="{{ route('admin#DeletePost',$item->post_id ) }}" class="btn btn-sm bg-danger text-white"><i
                                                    class="fas fa-trash-alt"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                                     <div class="d-flex justify-content-center mt-3">
                            {{ $post->links() }}
                        </div>
            </div>
        </div>
    </div>
@endsection
