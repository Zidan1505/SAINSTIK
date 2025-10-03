<?php

namespace App\Http\Controllers;

use App\Models\Kost;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Cviebrock\EloquentSluggable\Services\SlugService;

use function Laravel\Prompts\alert;

class CreateController extends Controller
{
    public function index()
    {
        return view('create', [
            'nama' => 'Antonius Bagas',
            'title' => 'Tambahkan Data'
        ]);
    }

    public function destroy(Kost $kost)
    {
        Kost::destroy($kost->id);
        return redirect('/info-kos');
    }

    public function checkSlug(Request $request)
    {
        $slug = SlugService::createSlug(Kost::class, 'slug', $request->nama_kos);
        return response()->json(['slug' => $slug]);
    }
}
