@extends('admin.layouts.app')

@section('content')
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Trend Post Table</h3>

                <div class="card-tools">
                    <div class="input-group input-group-sm" style="width: 150px;">
                        <input type="text" name="table_search" class="form-control float-right" placeholder="Search">

                        <div class="input-group-append">
                            <button type="submit" class="btn btn-default">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap text-center">
                    <thead>
                        <tr>
                            <th>Post Id</th>
                            <th>Title</th>
                            <th>Image</th>
                            <th>View count</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>


                        @foreach ($post as $item)
                            <tr>
                                <td>{{ $item->post_id }}</td>
                                <td>{{ $item->title }}</td>
                                <td><img src="{{ asset($item->image === 'imgDef.avif' ? 'defaultImage/' . $item->image : 'postImage/' . $item->image) }}"
                                        alt="Post Image" class="img-fluid rounded"
                                        style="width:100px; height:100px; object-fit:cover;"></td>
                                <td><i class="fas fa-eye mr-1"></i>{{ $item->post_count }}</td>
                                <td>
                                    <a href="{{ route('admin#TrendPostDetails', $item->post_id) }}"
                                        class="btn btn-sm bg-dark text-white"><i class="fa-solid fa-file-lines"></i></a>

                                </td>
                            </tr>
                        @endforeach


                    </tbody>

                </table>
                {{-- <div class="d-flex justify-content-center"> {{ $post->links() }}</div> --}}
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
@endsection
