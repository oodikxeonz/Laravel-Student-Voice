<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::paginate(5);
        return response()->json($posts, 200);
    }

   public function store(Request $request)
    {
        $request->validate([
            'caption' => 'required|string',
            'tagline' => 'required|in:Senang,Sedih,Marah,Biasa',
            'tag_kategori' => 'required|in:#Belajar,#Curhat,#Prestasi,#Lainnya',
            'tag_location' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120' // Maks 5MB
        ]);

        $data = $request->all();

        // Jika user mengunggah foto, simpan ke folder storage/app/public/posts
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('posts', 'public');
            $data['photo'] = $path;
        }

        $post = Post::create($data);

        return response()->json([
            'pesan' => 'Kiriman berhasil ditambahkan',
            'data' => $post
        ], 201);
    }


    public function show($id)
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json([
                "pesan" => "Kiriman tidak ditemukan"
            ], 404);
        }

        return response()->json($post, 200);
    }


    public function update(Request $request, $id)
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json(["pesan" => "Kiriman tidak ditemukan"], 404);
        }

        $post->update($request->all());

        return response()->json([
            'pesan' => 'Kiriman berhasil diperbarui',
            'data' => $post
        ], 200);
    }

    public function destroy($id)
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json(["pesan" => "Kiriman tidak ditemukan"], 404);
        }

        $post->delete();

        return response()->json([
            'pesan' => 'Kiriman berhasil dihapus'
        ], 200);
    }

    // Fitur Tambah Like
    public function like($id)
    {
        $post = Post::find($id);
        if (!$post) return response()->json(["pesan" => "Data tidak ditemukan"], 404);
        
        $post->increment('likes_count');
        return response()->json(['pesan' => 'Berhasil disukai', 'likes_count' => $post->likes_count], 200);
    }

    // Fitur Tambah Repost
    public function repost($id)
    {
        $post = Post::find($id);
        if (!$post) return response()->json(["pesan" => "Data tidak ditemukan"], 404);
        
        $post->increment('repost_count');
        return response()->json(['pesan' => 'Berhasil direpost', 'repost_count' => $post->repost_count], 200);
    }
}