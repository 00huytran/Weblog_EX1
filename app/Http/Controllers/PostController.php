<?php

namespace App\Http\Controllers;

use App\Mail\WelcomeMail;
use App\Models\Post;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

use Illuminate\Support\Facades\Mail;
;

class PostController extends Controller implements HasMiddleware
{


    public static function middleware(): array
    {
        return [

            new Middleware('auth', except: ['index', 'show']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        // $posts = Post::orderBy('created_at','desc')->get();
        $posts = Post::latest()->paginate(6);
        //
        return view('posts.index', ['posts' => $posts]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        // validate
        $fields = $request->validate([
            'title' => ['required', 'max:225'],
            'body' => ['required'],
            'image' => ['nullable', 'file', 'mimes:jpeg,png,jpg,gif', 'max:3000'],
        ]);
        //store img if exited
        $path = null;
        if ($request->hasFile('image')) {
            $path = Storage::disk('public')->put('posts_image', $request->image);
        }
        //create a Post
        // Post::create(['user_id'=>Auth::id(),...$fields]);
        $post=Auth::user()->posts()->create([
            'title' => $fields['title'],
            'body' => $fields['body'],
            'image' => $path,
        ]);

        //send email
        Mail::to(Auth::user())->send(new WelcomeMail(Auth::user(),$post));
        //redirect to dashboard
        return back()->with('success', 'Your Post was created');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return view('posts.show', ['post' => $post]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        Gate::authorize('modify', $post);
        return view('posts.edit', ['post' => $post]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)

    {
        Gate::authorize('modify', $post);

        //valiate the post
        $fields = $request->validate([
            'title' => ['required', 'max:225'],
            'body' => ['required'],
            'image' => ['nullable','file', 'mimes:jpeg,png,jpg,gif', 'max:3000'],
        ]);
        //store img if exited
        $path = $post->image ?? null;
        if ($request->hasFile('image')) {

            if($post->image){
                Storage::disk('public')->delete($post->image);
            }
            $path = Storage::disk('public')->put('posts_image', $request->image);
        }
        //change the post
        $post->update([
            'title' => $request->title,
            'body' => $request->body,
            'image' => $path,
        ]);
        //redirect to dashboard
        return redirect()->route('dashboard')->with('success', 'Your Post was updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        //authorize the post
        Gate::authorize('modify', $post);
        //
        if($post->image){
            Storage::disk('public')->delete($post->image);
        }
        $post->delete();


        return back()->with('delete', 'Your post is deleted!');
    }
}