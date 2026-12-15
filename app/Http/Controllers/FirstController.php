<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Photo;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FirstController extends Controller
{
    public function album(Request $request)
{
    $request->validate([
        'album' => 'nullable|integer',
        'tri'   => 'nullable|in:recent,ancien',
    ]);

    // Liste des titres pour le select (par ordre alphabétique)
    $choixAlbums = Album::where('user_id', Auth::id())->orderBy('titre')->get();

    $albums = Album::where('user_id', Auth::id())->with('photos.tags');

    // Un seul album choisi
    if ($request->filled('album')) {
        $albums->where('id', $request->input('album'));
    }

    // Tri par date de création (l'id départage deux albums créés le même jour)
    if ($request->input('tri') === 'ancien') {
        $albums->orderBy('creation')->orderBy('id');
    } else {
        $albums->orderByDesc('creation')->orderByDesc('id');
    }

    // Le bloc « Sans album » ne s'affiche que si aucun album précis n'est choisi
    $sansAlbum = $request->filled('album')
        ? collect()
        : Photo::whereNull('album_id')->with('tags')->get();

    return view('album', [
        'albums'      => $albums->get(),
        'sansAlbum'   => $sansAlbum,
        'choixAlbums' => $choixAlbums,
    ]);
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
        'tags'     => 'nullable|string|max:255',
    ]);

    $path = $request->file('image')->store('images/' . Auth::id(), 'public');

    // Album choisi, sinon le premier album de l'utilisateur (créé s'il n'en a aucun)
    $albumId = $request->input('album_id') ?: Album::firstOrCreate(
        ['user_id' => Auth::id()],
        ['titre' => 'Mon album', 'creation' => now()->toDateString()]
    )->id;

    $photo = new Photo;
    $photo->titre    = $request->input('titre');
    $photo->note     = $request->input('note');
    $photo->url      = "/storage/$path";
    $photo->album_id = $albumId;
    $photo->save();

    $ids = collect(explode(',', $request->input('tags', '')))
        ->map(fn ($nom) => mb_substr(mb_strtolower(trim($nom)), 0, 50))
        ->filter()
        ->unique()
        ->map(fn ($nom) => Tag::firstOrCreate(['nom' => $nom])->id)
        ->all();

    $photo->tags()->sync($ids);

    /* Claudé, j'étais bloqué */

    return redirect()->route('photoadd');
}

    public function photodelete(Photo $photo)
{
    // Seul le propriétaire de l'album peut supprimer la photo
    abort_unless($photo->album?->user_id == Auth::id(), 403);

    $photo->tags()->detach();   // retire les liens dans possede_tag
    $photo->delete();           // supprime la ligne dans photos

    // /storage/images/2/xxx.jpg -> images/2/xxx.jpg sur le disque public
    Storage::disk('public')->delete(Str::after($photo->url, '/storage/'));

    return redirect()->route('album');
}

public function recherche(Request $request)
{
    $request->validate([
        'q'   => 'nullable|string|max:100',
        'tag' => 'nullable|string|max:50',
        'tri' => 'nullable|in:note_desc,note_asc,album_recent,album_ancien',
    ]);

    // Seulement les photos des albums de l'utilisateur connecté
    $photos = Photo::query()
        ->select('photos.*')
        ->join('albums', 'albums.id', '=', 'photos.album_id')
        ->where('albums.user_id', Auth::id())
        ->with(['album', 'tags']);

    // Recherche dans le titre
    if ($request->filled('q')) {
        $photos->where('photos.titre', 'like', '%' . addcslashes($request->input('q'), '%_\\') . '%');
    }

    // Filtre par tag
    if ($request->filled('tag')) {
        $photos->whereHas('tags', fn ($q) => $q->where('nom', $request->input('tag')));
    }

    // Tri
    match ($request->input('tri')) {
        'note_desc'    => $photos->orderByDesc('photos.note'),
        'note_asc'     => $photos->orderBy('photos.note'),
        'album_recent' => $photos->orderByDesc('albums.creation'),
        'album_ancien' => $photos->orderBy('albums.creation'),
        default        => null,
    };
    $photos->orderByDesc('photos.id');   // départage les égalités (et tri par défaut : les plus récentes)

    // Tags proposés dans la liste : uniquement ceux de vos photos
    $tags = Tag::whereHas('photos.album', fn ($q) => $q->where('user_id', Auth::id()))
        ->orderBy('nom')
        ->get();

    return view('recherche', [
        'photos' => $photos->get(),
        'tags'   => $tags,
    ]);
}

    public function logout() {
        
    }
}