@extends('admin.layouts.app')

@section('content')
    <div class="col">
        <div class="row">
            <!-- Form Section -->
            <div class="col-lg-4 col-md-12 mb-3">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0">Edit Post</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin#PostUpdate',$post->post_id) }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <!-- Title -->
                            <div class="mb-3">
                                <label for="title" class="form-label">Title</label>
                                <input type="text" name="postTitle" id="title"
                                    value="{{ old('postTitle', $post->title) }}"
                                    class="form-control @error('postTitle') is-invalid @enderror">
                                @error('postTitle')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Image -->
                            <div class="mb-3">
                                <label for="image" class="form-label">Image</label>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ asset($post->image === 'imgDef.avif' ? 'defaultImage/' . $post->image : 'postImage/' . $post->image) }}"
                                        alt="Post Image" class="rounded shadow-sm border"
                                        style="width: 150px; height: 150px; object-fit: cover;">
                                </div>
                                 <input type="file" name="postImage" id="image" class="form-control mt-2" onchange="loadFile(event)">
                                @error('postImage')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>


                            <!-- Category -->
                            <div class="mb-3">
                                <label for="categoryID" class="form-label">Category</label>
                                <select name="postCategory" id="categoryID"
                                    class="form-control @error('postCategory') is-invalid @enderror">
                                    <option value="">Choose Category</option>
                                    @foreach ($category as $item)
                                        <option value="{{ $item->category_id }}"
                                            {{ $item->category_id == $post->category_id ? 'selected' : '' }}>
                                            {{ $item->title }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('postCategory')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Description -->
                            <div class="mb-3">
                                <label for="postDescription" class="form-label">Description</label>
                                <textarea name="postDescription" id="description" rows="5"
                                    class="form-control @error('postDescription') is-invalid @enderror">{{ old('postDescription', $post->description) }}</textarea>
                                @error('postDescription')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Submit -->
                            <button type="submit" class="btn btn-primary w-100">Update Post</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
