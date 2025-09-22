<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Validator;


class PostController extends Controller
{
    // new post
    public function index(){
        $category = Category::get();
        $post = Post::orderBy('created_at', 'desc')->paginate(3);
        return view('admin.post.index',compact('category','post'));
    }

    //create post
    public function createPost(Request $request){
       $validator = $this->postValidationCheck($request);

        if ($validator->fails()) {
                return back()
                            ->withErrors($validator)
                            ->withInput();
            }

        // $file = $request->file('postImage');
        // $fileName = uniqid().'_'.$file->getClientOriginalName();
        // $file->move(public_path().'/postImage',$fileName);

        if ($request->hasFile('postImage')) {

            $file = $request->file('postImage');
            $fileName = uniqid() . '_' . $file->getClientOriginalName();
            $file->move(public_path('postImage'), $fileName);
        } else {
           $fileName = 'imgDef.avif';
        }
        $data = $this->getPostData($request,$fileName);
        //dd($data);
        Post::create($data);
        return back();
    }

    // post create
    private function getPostData($request,$fileName){
        return [
           'title' => $request->postTitle,
           'description' => $request->postDescription,
           'image' => $fileName,
           'category_id' => $request->postCategory,
        ];
    }

    // delete post
    public function deletePost($id){
        $postData = Post::where('post_id',$id)->first();
        $dbImageName = $postData['image'];

        Post::where('post_id',$id)->delete();

        if(File::exists(public_path().'/postImage/'.$dbImageName)){
            File::delete(public_path().'/postImage/'.$dbImageName);
        }
        return back();
    }

    //post edit page
    public function postEditPage($id){
        $post = Post::where('post_id',$id)->first();
        $category = Category::get();
        return view('admin.post.postEdit',compact('post','category'));
    }


    // update post
    public function postUpdate($id, Request $request)
    {
    $validator = $this->postValidationCheck($request);

    if ($validator->fails()) {
        return back()
            ->withErrors($validator)
            ->withInput();
    }

    $data = $this->getUpdatePostData($request);

    $post = Post::where('post_id', $id)->first();

    if ($request->hasFile('postImage')) {
        $dbImageName = $post->image;

        // delete old image
        if ($dbImageName !== 'imgDef.avif') {
            if (file_exists(public_path('postImage/' . $dbImageName))) {
                 unlink(public_path('postImage/' . $dbImageName));
            }
        }

        // upload new image
        $file = $request->file('postImage');
        $fileName = uniqid() . '_' . $file->getClientOriginalName();
        $file->move(public_path('postImage'), $fileName);

        $data['image'] = $fileName;
    }

    Post::where('post_id', $id)->update($data);

    Alert::success('Success', 'Post updated successfully!');
    return to_route('admin#Post');
    }



    // getting updated post data
    private function getUpdatePostData($request){
        return [
           'title' => $request->postTitle,
           'description' => $request->postDescription,
           'category_id' => $request->postCategory,
        ];
    }

    // post validation check
     private function postValidationCheck($request){
    return Validator::make($request->all(), [
        'postTitle' => 'required',
        'postCategory' => 'required',
        'postDescription' => 'required',
    ]);
    }
}
