<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Tabungan;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Support\Str;
use Carbon\Carbon;

class TabunganController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Get tabungan yang dimiliki user dan yang di-share
        $tabungans = Tabungan::where(function($query) use ($user) {
                $query->where('user_id', $user->id)
                      ->orWhereHas('sharedUsers', function($q) use ($user) {
                          $q->where('user_id', $user->id);
                      });
            })
            ->with(['transaksis' => function($query) {
                $query->orderBy('tanggal', 'desc');
            }])
            ->get();

        $selectedTabungan = $tabungans->first();
        $transaksis = $selectedTabungan ? $selectedTabungan->transaksis()->orderBy('tanggal', 'desc')->get() : collect();

        return view('tabungan', compact('tabungans', 'selectedTabungan', 'transaksis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        $tabungan = Tabungan::create([
            'nama' => $request->nama,
            'jumlah' => 0,
            'user_id' => Auth::id(),
        ]);

        // Tambahkan owner ke pivot table
        $tabungan->sharedUsers()->attach(Auth::id(), ['role' => 'owner']);

        return redirect()->route('tabungan.index')->with('success', 'Tabungan berhasil ditambahkan!');
    }

    public function show($id)
    {
        $user = Auth::user();
        
        // Cek apakah user memiliki akses ke tabungan ini
        $selectedTabungan = Tabungan::where(function($query) use ($user, $id) {
                $query->where('id', $id)
                      ->where(function($q) use ($user) {
                          $q->where('user_id', $user->id)
                            ->orWhereHas('sharedUsers', function($sq) use ($user) {
                                $sq->where('user_id', $user->id);
                            });
                      });
            })
            ->firstOrFail();
        
        // Get semua tabungan yang bisa diakses user
        $tabungans = Tabungan::where(function($query) use ($user) {
                $query->where('user_id', $user->id)
                      ->orWhereHas('sharedUsers', function($q) use ($user) {
                          $q->where('user_id', $user->id);
                      });
            })
            ->get();

        $transaksis = $selectedTabungan->transaksis()->orderBy('tanggal', 'desc')->get();

        return view('tabungan', compact('tabungans', 'selectedTabungan', 'transaksis'));
    }

    public function share(Request $request, $id)
    {
        $request->validate([
            'email' => 'required|email',
            'role' => 'required|in:owner,editor,viewer',
        ]);

        $tabungan = Tabungan::findOrFail($id);
        
        // Cek apakah user adalah owner atau editor
        $userRole = $tabungan->sharedUsers()
            ->where('user_id', Auth::id())
            ->first();
        
        if (!$userRole || !in_array($userRole->pivot->role, ['owner', 'editor'])) {
            return back()->withErrors(['error' => 'Anda tidak memiliki izin untuk share tabungan ini.']);
        }

        $sharedUser = User::where('email', $request->email)->first();
        
        if (!$sharedUser) {
            return back()->withErrors(['email' => 'User dengan email tersebut tidak ditemukan.']);
        }

        // Cek apakah sudah di-share
        if ($tabungan->sharedUsers()->where('user_id', $sharedUser->id)->exists()) {
            return back()->withErrors(['email' => 'User ini sudah memiliki akses ke tabungan ini.']);
        }

        $tabungan->sharedUsers()->attach($sharedUser->id, ['role' => $request->role]);

        return back()->with('success', 'Tabungan berhasil di-share!');
    }

    public function storeTransaksi(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jumlah' => 'required|numeric',
            'tabungan_id' => 'required|exists:tabungans,id',
            'tipe' => 'required|in:income,expense',
            'tanggal' => 'required|date',
        ]);

        $tabungan = Tabungan::findOrFail($request->tabungan_id);

        // Cek role: hanya owner atau editor yang boleh menambah transaksi
        $userRole = $tabungan->sharedUsers()
            ->where('user_id', Auth::id())
            ->first();
        if (!$userRole || !in_array($userRole->pivot->role, ['owner', 'editor'])) {
            return back()->withErrors(['error' => 'Anda tidak memiliki izin untuk menambahkan transaksi pada tabungan ini.']);
        }

        // Generate transaction ID
        $transactionId = '#' . str_pad(rand(1, 99999999), 8, '0', STR_PAD_LEFT);

        $tanggal = $request->filled('tanggal')
            ? Carbon::parse($request->tanggal)
            : now();

        $transaksi = Transaksi::create([
            'nama' => $request->nama,
            'jumlah' => abs($request->jumlah),
            'tabungan_id' => $request->tabungan_id,
            'tipe' => $request->tipe,
            'transaction_id' => $transactionId,
            'card' => '***-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT),
            'tanggal' => $tanggal,
        ]);

        // Update jumlah tabungan
        if ($request->tipe === 'income') {
            $tabungan->jumlah += abs($request->jumlah);
        } else {
            $tabungan->jumlah -= abs($request->jumlah);
        }
        $tabungan->save();

        return redirect()->route('tabungan.show', $request->tabungan_id)
            ->with('success', 'Transaksi berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        $tabungan = Tabungan::findOrFail($id);
        
        // Cek apakah user adalah owner
        $userRole = $tabungan->sharedUsers()
            ->where('user_id', Auth::id())
            ->first();
        
        if (!$userRole || $userRole->pivot->role !== 'owner') {
            return back()->withErrors(['error' => 'Anda tidak memiliki izin untuk mengedit tabungan ini.']);
        }

        $tabungan->nama = $request->nama;
        $tabungan->save();

        return back()->with('success', 'Tabungan berhasil diupdate!');
    }

    public function destroy($id)
    {
        $tabungan = Tabungan::findOrFail($id);
        
        // Cek apakah user adalah owner
        $userRole = $tabungan->sharedUsers()
            ->where('user_id', Auth::id())
            ->first();
        
        if (!$userRole || $userRole->pivot->role !== 'owner') {
            return back()->withErrors(['error' => 'Anda tidak memiliki izin untuk menghapus tabungan ini.']);
        }

        $tabungan->delete();

        return redirect()->route('tabungan.index')->with('success', 'Tabungan berhasil dihapus!');
    }

    public function destroyTransaksi($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $tabungan = $transaksi->tabungan;
        
        // Cek apakah user memiliki akses ke tabungan ini
        $userRole = $tabungan->sharedUsers()
            ->where('user_id', Auth::id())
            ->first();
        
        if (!$userRole || !in_array($userRole->pivot->role, ['owner', 'editor'])) {
            return back()->withErrors(['error' => 'Anda tidak memiliki izin untuk menghapus transaksi ini.']);
        }

        // Update jumlah tabungan sebelum menghapus transaksi
        if ($transaksi->tipe === 'income') {
            $tabungan->jumlah -= $transaksi->jumlah;
        } else {
            $tabungan->jumlah += $transaksi->jumlah;
        }
        $tabungan->save();

        $tabunganId = $transaksi->tabungan_id;
        $transaksi->delete();

        return redirect()->route('tabungan.show', $tabunganId)
            ->with('success', 'Transaksi berhasil dihapus!');
    }
}
