<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index() {

        $postsFromDB = Post::all(); // collection object

        return view('posts.index', ['posts' => $postsFromDB]);
    }

    public function show(Post $post)
    {
        //select * from posts where id = $postId
        //$singlePostFromDB = Post::where('id', $postId);

        //$singlePostFromDB = Post::findOrFail($postId); // Hada kaybian lik single model object

        //if(is_null($singlePostFromDB)){
        //    return to_route('posts.index');
        //}



        return view('posts.show', ['post' => $post]);
    }

    public function create()
    {

        $users = User::all();

        return view('posts.create', ['users' => $users]);
    }

    public function store()
    {

    // $request = request();
    //dd($request->title, $request->all());
        //- Hna fin khas t9ad Validation.........
        request()->validate([
            'title' => ['required', 'min:3'],
            'description' => ['required', 'min:5'],
            'post_creator' => ['required', 'exists:users, id']
        ]);



        //1- get the user data.

        $data = request()->all();
        $title = request()->title;
        $description = request()->description;
        $postCreator = request()->posts_creator;

    //   dd($data, $title, $description, $postCreator);


        //2- store the subbmited data in database.

        //-first syntax...
    //    $post = new Post();
    //    $post->title = $title;
    //    $post->description = $description;
    //    $post->save();// insert into posts (title, desc)

        //-second syntax...
        Post::create([
            'title' => $title,
            'description' => $description,
            'user_id' => $postCreator,
        ]);

        //3- rediretion to posts.index
        return to_route('posts.index');
    }

    public function edit(Post $post) {

        $users = User::all();

        return view('posts.edit', ['users' => $users, 'post' => $post]);
    }

    public function update($postId) {


        $title = request()->title;
        $description = request()->description;
        $postCreator = request()->posts_creator;

       //dd($title, $description, $postCreator);
        $singlePostFromDB = Post::find($postId);
        $singlePostFromDB->update([
            'title' => $title,
            'description' => $description,
            'user_id' => $postCreator,
        ]);

        //2- store the user data in database.

        //3- rediretion to posts.index
        return to_route('posts.show', $postId);
    }

    public function destroy($postId)
    {
        //1- delete the post from database.
        //2- select or find the post.
        $post = Post::find($postId);
        $post->delete();


        //2- rediretion to posts.index.
        return to_route('posts.index');
    }
}
