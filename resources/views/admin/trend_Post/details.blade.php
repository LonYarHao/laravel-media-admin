@extends('admin.layouts.app')

@section('content')
    <div class="d-flex justify-content-center align-items-center min-vh-100 px-3">
        <div class="card shadow-lg" style="max-width: 700px; width: 100%;">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Trend Post Details</h3>
                <a href="{{ route('admin#TrendPost') }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-arrow-left mr-1"></i> Back
                </a>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <img src="{{ asset($post->image === 'imgDef.avif' ? 'defaultImage/' . $post->image : 'postImage/' . $post->image) }}"
                        alt="Post Image" class="img-fluid rounded"
                        style="max-width: 100%; height: 300px; object-fit: cover;">
                </div>

                <div class="form-group mb-3">
                    <label class="font-weight-bold">Post ID</label>
                    <input type="text" class="form-control text-center form-control-lg" disabled
                        value="{{ $post->post_id }}">
                </div>

                <div class="form-group mb-3">
                    <label class="font-weight-bold">Title</label>
                    <input type="text" class="form-control text-center form-control-lg" disabled
                        value="{{ $post->title }}">
                </div>
            </div>
        </div>
    </div>
@endsection
