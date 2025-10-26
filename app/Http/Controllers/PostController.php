<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PostController
{
    public function index(Request $request){
        $posts = Post::with(['category:id,name','user:id,name'])
            ->when(Auth::user()->role == 'user', function ($query) use ($request){
                $query->where('user_id', auth()->id());
            })
            ->latest('created_at')
            ->filter($request)
            ->paginate(10)->withQueryString();

        $categories = Category::whereNull("parent_id")->get();
        $users = User::whereHas('posts')->get();
        return view("dashboard.posts.all-posts", compact("posts", "categories", "users"));
    }

    public function create(){
        return view("dashboard.posts.create-post", [
            "categories" => Category::whereNull("parent_id")->orderBy("id", "DESC")->get(),
            "post" => null,
            "mode" => "create",
        ]);
    }

    public function store(Request $request)
    {
        $postId = $request->input('id');
        $isUpdate = filled($postId);
        $post = $isUpdate ? Post::findOrFail($postId) : new Post();

        $rules = [
            'category_id'  => ['required', Rule::exists('categories', 'id')],
            'title'        => ['required', 'string', 'max:255'],
            'description'  => ['required', 'string'],
            'status'       => ['required', Rule::in(['draft','published','scheduled', 'archived'])],
            'is_featured'  => ['nullable', 'boolean'],
            'image'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5096'],
        ];
        $data = $request->validate($rules);
        $data['is_featured'] = (int) $request->boolean('is_featured');

        if (!$isUpdate) {
            $data['slug'] = $this->makeUniqueSlug($data['title']);
        } else {
            if ($post->title !== $data['title']) {
                $data['slug'] = $this->makeUniqueSlug($data['title'], $post->id);
            }
        }

        $oldImage = $isUpdate ? ($post->image ?? null) : null;
        $oldThumb = $isUpdate ? ($post->thumb ?? null) : null;


        if ($request->hasFile('image')) {
            $up = upload_image($request->file('image'), 'posts', [
                'date_subfolders' => false,     // flat users/ folder
                'main'            => [1400,1200], // resize main
                'main_quality'    => 90,
                'thumb'           => [400,200],   // or null to skip
                'thumb_quality'   => 80,
            ]);

            $data['image'] = $up['image'];
            $data['thumb'] = $up['thumb'] ?? null;
        }



        $post->user_id     = Auth::user()->id;
        $post->category_id = $data['category_id'];
        $post->title       = $data['title'];
        $post->slug        = $data['slug'] ?? $post->slug; // keep old slug if not regenerated
        $post->description = $data['description'];
        $post->status      = $data['status'];
        if($data['status'] == 'published'){
            $post->published_at = now();
        }
        $post->is_featured = $data['is_featured'];
        if (isset($data['image'])) {
            $post->image       = $data['image'];
            $post->thumb       = $data['thumb'];
        }
        $post->save();

        // If success delete old images
        if (isset($data['image']) && $oldImage) {
            delete_image([
                'image'  => $oldImage,
                'thumb' => $oldThumb,
            ]);
        }
        return redirect()
            ->route(auth()->user()->role == 'admin' ? 'admin.posts':'user.posts')
            ->with('success', $isUpdate ? 'Updated Successfully' : 'Inserted Successfully');
    }

    public function edit(Post $post){
        return view("dashboard.posts.create-post", [
            "categories" => Category::whereNull("parent_id")->orderBy("id", "DESC")->get(),
            "post"=> $post,
            "mode"=> "edit",
        ]);
    }

    public function destroy($id){
        $post = Post::findOrFail($id);
        delete_image([
            'image'  => $post->image ?? null,
            'thumb' => $user->thumb ?? null,
        ]);
        $post->delete();
        return redirect()->back();
    }


    /**
     * Make a unique slug based on title.
     */
    private function makeUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'post';
        $slug = $base;
        $i = 2;

        $query = Post::query()->where('slug', $slug);
        if ($ignoreId) $query->where('id', '!=', $ignoreId);

        while ($query->exists()) {
            $slug = "{$base}-{$i}";
            $query = Post::query()->where('slug', $slug);
            if ($ignoreId) $query->where('id', '!=', $ignoreId);
            $i++;
        }
        return $slug;
    }


    /**
     * Store original image and create a thumbnail.
     * Returns [ $imagePath, $thumbPath ] relative to the "public" disk.
     */
    private function storePostImages(\Illuminate\Http\UploadedFile $file): array
    {
        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $uuid = (string) Str::uuid();
        $folder = 'posts/' . now()->format('Y/m');
        $thumbFolder = $folder . '/thumbs';

        // Ensure folders (Storage handles directories automatically on save)
        $imagePath = "{$folder}/{$uuid}.{$ext}";
        $thumbPath = "{$thumbFolder}/{$uuid}.{$ext}";

        // Save original
        Storage::disk('public')->putFileAs($folder, $file, "{$uuid}.{$ext}");

        // Try to create a real thumbnail if Intervention Image is available
        if (class_exists(\Intervention\Image\ImageManagerStatic::class)) {
            $img = \Intervention\Image\ImageManagerStatic::make($file->getRealPath());

            // Resize to fit inside 600x400, keep aspect ratio, prevent upsizing
            $img->resize(600, 400, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });

            // Encode & save to storage
            Storage::disk('public')->put($thumbPath, (string) $img->encode($ext, 80));
        } else {
            // Fallback: if Intervention is not installed, just copy original as "thumb"
            // (You can replace this with any other thumbnail logic later)
            Storage::disk('public')->copy($imagePath, $thumbPath);
        }

        // Return relative paths (usable with asset('storage/'.$path))
        return [$imagePath, $thumbPath];
    }

}
