<?php

namespace App\Http\Controllers;

use App\Models\Bookmark;
use Illuminate\Http\Request;
use App\Models\Kost;
use App\Models\KostImage;
use Psy\Readline\Hoa\Console;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class InfoKosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
            $query = Kost::query();
        
            // filter berdasarkan harga minimum
            if ($request->filled('harga_min')) {
                $query->where('harga_min', '>=',$request->harga_min);
            }
            // filter berdasarkan harga minimum
            if ($request->filled('harga_max')) {
                $query->where('harga_max', '<=',$request->harga_min);
            }

            if ($request->filled('batasan_agama')) {
                $query->where('batasan_agama', '=',$request->batasan_agama);
            }
            if ($request->filled('batasan_mahasiswa')) {
                $query->where('batasan_mahasiswa', '=',$request->batasan_mahasiswa);
            }
            if ($request->filled('tipe_kos')) {
                $query->where('tipe_kos', '=',$request->tipe_kos);
            }
            if ($request->filled('s_listrik')) {
                $query->where('s_listrik', '=',$request->s_listrik);
            }

            $fasilitas = [
                's_wifi', 
                's_lemari', 
                's_dapur', 
                's_mejabelajar', 
                's_mesincuci', 
                's_kamar_mandi', 
                's_jemuran', 
                's_parkir',  
                's_rooftop', 
                's_kipas', 
                's_ac'
            ];
            
            foreach ($fasilitas as $f) {
                if ($request->filled($f)) {
                    $query->where($f, $request->$f);
                }
            }

        return view('/info-kos', [
            'title' => 'Tambah data kosan',
            'active' => 'tambah data kosan',
            'filters' => $request->all(),
            'kosts' => $query->latest()->get()
            ->map(function ($kost) {
                $foto = KostImage::where('kost_id', $kost->id)->first();
                $kost->foto = $foto ? $foto->foto : null;
                return $kost;
            })
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
        return view('create', [
            'nama' => 'Antonius Bagas',
            'title' => 'Tambahkan Data'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_kos' => 'required|max:50|',
            'pemilik' => 'required|max:50|',
            'telp_pemilik' => ['required', 'numeric'],
            'lokasi' => 'required|max:150|',
            'panjang' => 'required|numeric',
            'lebar' => 'required|numeric',
            'kamar_kosong' => 'required|numeric',
            'harga_min' => 'required|numeric|min:100000',
            'harga_max' => 'required|numeric|max:10000000',
            'batasan_agama' => 'required|',
            'batasan_mahasiswa' => 'required|',
            'tipe_kos' => 'required',
            'tipe_bayar' => 'required',
            'watt_listrik' => '',
            's_listrik' => '',
            'pinpoint' => '',
            'deskripsi' => '',
            's_kamar_mandi' => 'required',
            's_wifi' => '',
            's_ac' => '',
            's_kipasangin' => '',
            's_kasur' => '',
            's_mejabelajar' => '',
            's_parkir' => '',
            's_dapur' => '',
            's_lemari' => '',
            's_kulkas' => '',
            's_jemuran' => '',
            's_rooftop' => '',
            's_mesincuci' => '',
            's_ventilasi' => '',

        ]);

        $kost = Kost::create($validatedData);
        if($request->hasFile('foto')) {
            foreach($request->file('foto') as $file) {
                $path = $file->store('foto', 'public');
                KostImage::create([
                    'kost_id' => $kost->id,
                    'foto' => $path
                ]);
            }
        }

        return redirect()->route('info-kos.create')->with('success', 'Data kos berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        session(['is_edit' => true]);
        $kost = Kost::findOrFail($id);
        $kostImage = KostImage::where('kost_id', $kost->id)->get();
        return view('create', [
            'kost' => $kost,
            'title' => 'Edit Data Kos',
            'active' => 'edit data kosan',
            'kostImage' => $kostImage,
        ]);
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $kost = Kost::findOrFail($id);

        $validatedData = $request->validate([
            'nama_kos' => 'required|max:50|',
            'pemilik' => 'required|max:50|',
            'telp_pemilik' => ['required', 'numeric'],
            'lokasi' => 'required|max:150|',
            'panjang' => 'required|numeric',
            'lebar' => 'required|numeric',
            'kamar_kosong' => 'required|numeric',
            'harga_min' => 'required|numeric|min:100000',
            'harga_max' => 'required|numeric|max:10000000',
            'batasan_agama' => 'required|',
            'batasan_mahasiswa' => 'required|',
            'tipe_kos' => 'required',
            'tipe_bayar' => 'required',
            'watt_listrik' => '',
            's_listrik' => '',
            'pinpoint' => '',
            'deskripsi' => '',
            's_kamar_mandi' => 'required',
            's_wifi' => '',
            's_ac' => '',
            's_kipasangin' => '',
            's_kasur' => '',
            's_mejabelajar' => '',
            's_parkir' => '',
            's_dapur' => '',
            's_lemari' => '',
            's_kulkas' => '',
            's_jemuran' => '',
            's_rooftop' => '',
            's_mesincuci' => '',
            's_ventilasi' => '',

        ]);

        $kost->update($validatedData);

        if ($request->filled('hapus_foto')) {
            foreach ($request->hapus_foto as $idFoto) {
                $img = KostImage::find($idFoto);
                if ($img) {
                    Storage::delete('public/'.$img->foto);
                    $img->delete();
                }
            }
        }

        if($request->hasFile('foto')) {
            foreach($request->file('foto') as $file) {
                $path = $file->store('foto', 'public');
                KostImage::updateOrCreate([
                    'kost_id' => $kost->id,
                    'foto' => $path
                ]);
            }
        }

        return redirect()->route('info-kos.index');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kost $kost)
    {
        Kost::destroy($kost->id);
        return redirect('/info-kos');
    }
}
