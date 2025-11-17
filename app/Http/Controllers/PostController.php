<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Cache;

class PostController extends Controller
{

    public function index()
    {
        $posts = Cache::remember('posts_all', 60, function () {
            return Post::all();
        });
        return view('home', compact('posts'));
        // $posts = Post::all();
        // return view('home', compact('posts'));
    }

    public function indexProfile()
    {
        $user = Auth::user();
        $posts = Post::where('user_id', $user->id)->get();
        return view('dashboard', compact('posts'));
    }

    public function searchByName(Request $request) {
        $search = $request->input('search');
        $posts = Post::where('title', 'LIKE', "%{$search}%")->get();
        return view('home', compact('posts'));
    }

    public function filterParDate(Request $request) {
        $dateFilter = $request->input('date_filter');

        if ($dateFilter === 'last') {
            $posts = Post::orderBy('created_at', 'desc')->get();
        } elseif ($dateFilter === 'new') {
            $posts = Post::orderBy('created_at', 'asc')->get();
        } else {
            $posts = Post::all();
        }

        return view('home', compact('posts'));
    }

    public function show($id)
    {
        $post = Post::findOrFail($id);
        return view('poste-detaille', compact('post'));
    }

    public function adminPage()
    {
        $user = Auth::user();
        $countPosts = Post::count();

        $userActiveCount = User::where('active', 1)->count();

        if ($user->role == 'user') {
            abort(403, 'Unauthorized action.');
        } else {
            return view('admin-page', compact('countPosts', 'userActiveCount'));
        }
        
    }

    public function store(Request $request)
    {

        $user_id = auth()->id();

        $user = User::find($user_id);
        $user->active = 1;
        $user->save();

        $image = $request->file('image');
        $imageName = time() . '.' . $image->extension();
        $image->move(public_path('images'), $imageName);

        $post = new Post();
        $post->title = $request->input('title');
        $post->content = $request->input('content');
        $post->description = $request->input('description');
        $post->conseils = $request->input('conseil');
        $post->image = $imageName;
        $post->user_id = $user_id;
        $post->save();
        return redirect()->back()->with('success', 'Post created successfully!');
    }

      public function generatePdf($id)
    {
        // $data = ['title' => 'My PDF Document', 'content' => 'This is the content of my PDF.'];

        $post = Post::findOrFail($id);

        $pdf = Pdf::loadView('pdf-document', compact('post'))
                  ->setPaper('a4', 'portrait'); // Set paper size and orientation

        return $pdf->stream('my-document.pdf'); // Stream to browser
        // Or to download: return $pdf->download('my-document.pdf');
    }
}
