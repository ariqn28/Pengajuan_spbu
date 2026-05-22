<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the user dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function userHome()
    {
        $user = auth()->user();
        $pengajuans = $user->pengajuan()->latest()->limit(5)->get();
        $stats = [
            'total' => $user->pengajuan()->count(),
            'pending' => $user->pengajuan()->where('status', 'pending')->count(),
            'approved' => $user->pengajuan()->where('status', 'approved')->count(),
            'rejected' => $user->pengajuan()->where('status', 'rejected')->count(),
        ];

        return view('user.home', compact('pengajuans', 'stats'));
    }


    /**
     * Show the editor dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function editorHome()
    {
        return view('editor.home');
    }
}