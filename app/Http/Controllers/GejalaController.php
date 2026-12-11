<?php

namespace App\Http\Controllers;

use App\Models\Gejala;
use App\Models\NilaiProbabilitas;
use App\Models\Penyakit;
use App\Services\CloudinaryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule as ValidationRule;
use Throwable;

class GejalaController extends Controller
{
    public function __construct(private readonly CloudinaryService $cloudinary)
    {
    }

    public function index()
    {
        $gejalas = Gejala::orderBy('kode_gejala')->paginate(10);

        return view('gejala.index', compact('gejalas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_gejala' => ['required', 'string', 'max:10', 'unique:data_gejala,kode_gejala'],
            'nama_gejala' => ['required', 'string', 'max:255'],
            'deskripsi'   => ['nullable', 'string'],
            'gambar'      => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'kode_gejala.required' => 'Kode gejala wajib diisi.',
            'kode_gejala.unique'   => 'Kode gejala sudah terdaftar.',
            'nama_gejala.required' => 'Nama gejala wajib diisi.',
            'gambar.image'         => 'File harus berupa gambar.',
            'gambar.max'           => 'Ukuran gambar maksimal 5 MB.',
        ]);

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            try {
                $gambarPath = $this->uploadImage($request->file('gambar'), $validated['kode_gejala']);
            } catch (Throwable $e) {
                return back()->withInput()->with('error', $e->getMessage());
            }
        }

        $gejala = Gejala::create([
            'kode_gejala' => $validated['kode_gejala'],
            'nama_gejala' => $validated['nama_gejala'],
            'deskripsi'   => $validated['deskripsi'] ?? null,
            'gambar'      => $gambarPath,
        ]);

        // Inisialisasi baris nilai_probabilitas = 0 untuk seluruh penyakit yang ada
        $penyakitIds = Penyakit::pluck('id_penyakit');
        $now = now();
        $rows = [];
        foreach ($penyakitIds as $idPenyakit) {
            $rows[] = [
                'id_gejala'          => $gejala->id_gejala,
                'id_penyakit'        => $idPenyakit,
                'nilai_probabilitas' => 0,
                'created_at'         => $now,
                'updated_at'         => $now,
            ];
        }
        if (!empty($rows)) {
            NilaiProbabilitas::insertOrIgnore($rows);
        }

        return redirect()->route('gejala.index')->with('success', 'Data gejala berhasil ditambahkan.');
    }

    public function update(Request $request, Gejala $gejala)
    {
        $validated = $request->validate([
            'kode_gejala' => [
                'required',
                'string',
                'max:10',
                ValidationRule::unique('data_gejala', 'kode_gejala')->ignore($gejala->id_gejala, 'id_gejala'),
            ],
            'nama_gejala' => ['required', 'string', 'max:255'],
            'deskripsi'   => ['nullable', 'string'],
            'gambar'      => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'kode_gejala.required' => 'Kode gejala wajib diisi.',
            'kode_gejala.unique'   => 'Kode gejala sudah digunakan.',
            'nama_gejala.required' => 'Nama gejala wajib diisi.',
            'gambar.image'         => 'File harus berupa gambar.',
            'gambar.max'           => 'Ukuran gambar maksimal 5 MB.',
        ]);

        $data = [
            'kode_gejala' => $validated['kode_gejala'],
            'nama_gejala' => $validated['nama_gejala'],
            'deskripsi'   => $validated['deskripsi'] ?? null,
        ];

        if ($request->hasFile('gambar')) {
            try {
                $newUrl = $this->uploadImage($request->file('gambar'), $validated['kode_gejala']);
                if ($gejala->gambar && $gejala->gambar !== $newUrl) {
                    $this->deleteOldImage($gejala->gambar);
                }
                $data['gambar'] = $newUrl;
            } catch (Throwable $e) {
                return back()->withInput()->with('error', $e->getMessage());
            }
        }

        $gejala->update($data);

        return redirect()->route('gejala.index')->with('success', 'Data gejala berhasil diperbarui.');
    }

    public function destroy(Gejala $gejala)
    {
        $this->deleteOldImage($gejala->gambar);
        $gejala->delete();

        return redirect()->route('gejala.index')->with('success', 'Data gejala berhasil dihapus.');
    }

    private function uploadImage($file, string $kodeGejala): string
    {
        $safeCode = preg_replace('/[^A-Za-z0-9_-]/', '', $kodeGejala) ?: 'gejala';
        $uniqueSuffix = time() . '_' . Str::lower(Str::random(6));

        // Prioritaskan Cloudinary apabila sudah terkonfigurasi
        if ($this->cloudinary->isConfigured()) {
            $result = $this->cloudinary->upload($file, $safeCode . '_' . $uniqueSuffix);
            return $result['url'];
        }

        // Fallback lokal apabila Cloudinary tidak dikonfigurasi (misal saat testing)
        $dir = public_path('images/gejala');
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = $safeCode . '_' . $uniqueSuffix . '.' . $ext;
        $file->move($dir, $filename);

        return 'images/gejala/' . $filename;
    }

    private function deleteOldImage(?string $gambar): void
    {
        if (!$gambar) {
            return;
        }

        if (str_contains($gambar, 'res.cloudinary.com')) {
            $this->cloudinary->destroyByUrl($gambar);
            return;
        }

        if (!str_starts_with($gambar, 'http') && File::exists(public_path($gambar))) {
            File::delete(public_path($gambar));
        }
    }
}
