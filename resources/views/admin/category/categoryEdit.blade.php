@extends('admin.layouts.app')

@section('content')
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="col-md-6 col-lg-5">
        <form action="{{ route('admin#CategoryUpdate',$category->category_id ) }}" method="POST" class="shadow p-4 rounded bg-white">
            @csrf
            <h4 class="mb-4 text-center">Edit Category</h4>

            <div class="mb-3">
                <label for="categoryName" class="form-label">Category Name:</label>
                <input type="text" name="categoryName" class="form-control" id="categoryName"
                    value="{{ old('categoryName', $category->title) }}">
                @error('categoryName')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="categoryDescription" class="form-label">Description:</label>
                <textarea name="categoryDescription" class="form-control" id="categoryDescription" cols="30" rows="5">{{ old('categoryDescription', $category->description) }}</textarea>
                @error('categoryDescription')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('admin#Category') }}" class="btn btn-primary"> Back</a>
                <a href=""> <button type="submit" class="btn btn-dark">Update</button></a>
            </div>
        </form>
    </div>
</div>

@endsection
