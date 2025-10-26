<?php

namespace App\Http\Controllers;

use Hash;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UserController
{
    public function index(Request $request){
        $users = User::where('role', '=', 'user')
                        ->withCount('posts')
                        ->latest('created_at')
                        ->filter($request)
                        ->paginate(10)->withQueryString();
        return view('dashboard.users.all-users',compact('users'));
    }

    public function create(){
        return view('dashboard.users.user-create', [
            'user' => null,
            'mode' => 'create'
        ]);
    }

    public function edit(User $user){
        return view('dashboard.users.user-create', [
            'user' => $user,
            'mode' => 'edit'
        ]);
    }

    public function store(Request $request){
        $userId = $request->input('id');
        $isUpdate = filled($userId);
        $user = $isUpdate ? User::findOrFail($userId) : new User();

        $data = $request->validate([
            'name'     => ['required','string','max:255'],
            'email'    => [
                'required','email','max:255',
                Rule::unique('users','email')->ignore($userId),
            ],
            // create required, update optional
            'password' => $isUpdate ? ['nullable','string','min:8'] : ['required','string','min:4'],
            'status'   => ['required'],
            'image'    => ['nullable','image','mimes:jpg,jpeg,png,webp,avif','max:8048'],
        ]);

        $oldImage = $isUpdate ? ($user->avatar ?? null) : null;
        $oldThumb = $isUpdate ? ($user->avatar ?? null) : null;


        if ($request->hasFile('image')) {
            $up = upload_image($request->file('image'), 'users', [
                'date_subfolders' => false,     // flat users/ folder
                'main'            => [800,800], // resize main
                'main_quality'    => 90,
                'thumb'           => [400,200],   // or null to skip
                'thumb_quality'   => 80,
                // 'ext' => 'webp',               // optional
            ]);

            $data['image'] = $up['image'];
            $data['thumb'] = $up['thumb'] ?? null;
        }

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->status = $data['status'];

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }
        // image fields set (If new image uploaded)
        if (isset($data['image'])) {
            $user->avatar = $data['image'];
        }

        $user->save();

        // If save success
        if (isset($data['image']) && $oldImage) {
            delete_image([
                'image'  => $oldImage,
                'thumb' => $oldThumb,
            ]);
        }
        return redirect()->route('admin.users')->with('success','Inserted Successfully');
    }

    public function destroy($id){
        $user = User::findOrFail($id);
        delete_image([
            'image'  => $user->avatar ?? null,
            'thumb' => $user->avatar ?? null,
        ]);
        $user->delete();
        return redirect()->route('admin.users')->with('success','Deleted Successfully');
    }

    public function profile(){
        $user = User::findOrFail(Auth::user()->id);
        return view('dashboard.users.profile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = User::findOrFail($request->user()->id);

        $data = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
            'bio'   => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:2048'],
        ]);

        $oldImage = $user->image ?? null;

        if ($request->hasFile('image')) {
            $up = upload_image($request->file('image'), 'users', [
                'date_subfolders' => false,
                'main'            => [800, 800],  // resize main
                'main_quality'    => 90,
                'thumb'           => null,        // no thumb for profile
            ]);
            $data['avatar'] = $up['image'];
        }
        $user->update($data);

        // delete old image only if a new one was saved
        if (isset($data['image']) && $oldImage) {
            delete_image($oldImage);
        }

        return back()->with('success', 'Profile updated successfully.');
    }

}
