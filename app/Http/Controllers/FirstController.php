<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class FirstController extends Controller
{
    public function album()
    {
        $albums = Album::where('user_id', Auth::id())->with('photos')->get();
        $sansAlbum = Photo::whereNull('album_id')->get();
        return view('album', compact('albums', 'sansAlbum'));
    }

    public function formulairealbum()
    {
        return view('albumadd');
    }

    public function albumadd(Request $request)
    {
        $request->validate([
            'titre' => 'required|min:2|max:100',
        ]);

        $album = new Album;
        $album->titre    = $request->input('titre');
        $album->user_id  = Auth::id();
        $album->creation = now()->toDateString();
        $album->save();

        return redirect()->route('album');
    }
    

    public function formulairephoto()
    {
        $albums = Album::where('user_id', Auth::id())->get();
        return view('photoadd', compact('albums'));
    }

    public function photoadd(Request $request)
    {
        $request->validate([
            'titre'    => 'required|min:2',
            'image'    => 'required|image|max:5120',
            'note'     => 'required|integer|between:0,5',
            'album_id' => ['nullable', Rule::exists('albums', 'id')->where('user_id', Auth::id())],
        ]);

        $path = $request->file('image')->store('images/' . Auth::id(), 'public');

        $photo = new Photo;
        $photo->titre    = $request->input('titre');
        $photo->note     = $request->input('note');
        $photo->url      = "/storage/$path";

        $albumId = $request->input('album_id');
        if (!$albumId) {
            $albumId = Album::firstOrCreate(
                ['user_id' => Auth::id()],
                ['titre' => 'Mon album']
            )->id;
        } //complétement claudé, j'avais trop de probleme

        $photo->album_id = $albumId;
        $photo->save();

        return redirect()->route('photoadd');
    }
}