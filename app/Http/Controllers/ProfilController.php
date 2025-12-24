<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class ProfilController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Get friends list (accepted friends)
        $friends = $user->friends()
            ->wherePivot('status', 'accepted')
            ->orderBy('friends.updated_at', 'desc')
            ->get();

        return view('profil', compact('user', 'friends'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users,username,' . $user->id,
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
            'bio' => 'nullable|string|max:500',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user->name = $request->name;
        $user->username = $request->username;
        $user->email = $request->email;
        $user->bio = $request->bio;

        // Update password if provided
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // Handle foto profil upload (pertahankan foto lama jika tidak ada upload baru)
        if ($request->hasFile('foto_profil')) {
            // Store new foto first
            $fotoPath = $request->file('foto_profil')->store('foto_profil', 'public');

            // Delete old foto after new one saved
            if ($fotoPath && $user->foto_profil && Storage::disk('public')->exists($user->foto_profil)) {
                Storage::disk('public')->delete($user->foto_profil);
            }

            if ($fotoPath) {
                $user->foto_profil = $fotoPath;
            }
        } elseif ($request->filled('keep_foto')) {
            // Jika tidak upload baru, gunakan nilai lama yang dikirim dari form
            $user->foto_profil = $request->keep_foto;
        }

        $user->save();

        return back()->with('success', 'Profil berhasil diupdate!');
    }

    public function addFriend(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = Auth::user();
        $friend = User::where('email', $request->email)->first();

        if (!$friend) {
            return back()->withErrors(['email' => 'User dengan email tersebut tidak ditemukan.']);
        }

        if ($friend->id === $user->id) {
            return back()->withErrors(['email' => 'Anda tidak bisa menambahkan diri sendiri sebagai teman.']);
        }

        // Check if already friends
        if ($user->friends()->where('friend_id', $friend->id)->exists() ||
            $friend->friends()->where('friend_id', $user->id)->exists()) {
            return back()->withErrors(['email' => 'User ini sudah ada di friendlist Anda.']);
        }

        // Add friend (bidirectional)
        $user->friends()->attach($friend->id, ['status' => 'accepted']);
        $friend->friends()->attach($user->id, ['status' => 'accepted']);

        return back()->with('success', 'Teman berhasil ditambahkan!');
    }

    public function removeFriend($friendId)
    {
        $user = Auth::user();
        $friend = User::findOrFail($friendId);

        // Remove friend (bidirectional)
        $user->friends()->detach($friend->id);
        $friend->friends()->detach($user->id);

        return back()->with('success', 'Teman berhasil dihapus!');
    }
}
