<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ActivityController extends Controller
{
    /**
     * Menampilkan formulir tambah aktivitas.
     */
    public function create()
    {
        return view('dashboard.activities.create');
    }

    /**
     * Menyimpan aktivitas beserta foto dokumentasi.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'activity_date' => ['required', 'date'],

            'photos' => ['nullable', 'array', 'max:5'],
            'photos.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ], [
            'title.required' => 'Judul aktivitas wajib diisi.',
            'title.max' => 'Judul aktivitas maksimal 255 karakter.',
            'description.required' => 'Deskripsi aktivitas wajib diisi.',
            'activity_date.required' => 'Tanggal aktivitas wajib diisi.',
            'activity_date.date' => 'Format tanggal tidak valid.',
            'photos.max' => 'Maksimal 5 foto dokumentasi.',
            'photos.*.image' => 'File dokumentasi harus berupa gambar.',
            'photos.*.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photos.*.max' => 'Ukuran setiap foto maksimal 5 MB.',
        ]);

        $storedPaths = [];

        try {
            DB::transaction(function () use (
                $request,
                $validated,
                &$storedPaths
            ) {
                // Simpan aktivitas berdasarkan pengguna yang login.
                $activity = $request->user()->activities()->create([
                    'title' => $validated['title'],
                    'description' => $validated['description'],
                    'activity_date' => $validated['activity_date'],
                ]);

                // Simpan setiap foto dokumentasi.
                foreach ($request->file('photos', []) as $photo) {
                    $path = $photo->store('activity-photos', 'public');

                    $storedPaths[] = $path;

                    $activity->photos()->create([
                        'image_path' => $path,
                    ]);
                }
            });
        } catch (\Throwable $exception) {
            // Bersihkan foto jika penyimpanan database gagal.
            Storage::disk('public')->delete($storedPaths);

            throw $exception;
        }

        return redirect()
            ->route('activities.index')
            ->with('success', 'Aktivitas berhasil disimpan!');
    }

    /**
     * Menampilkan daftar aktivitas milik pengguna.
     */
    /**
 * Menampilkan daftar aktivitas milik pengguna.
 */
public function index(Request $request)
{
    $activities = $request->user()
        ->activities()
        ->with('photos')
        ->latest('activity_date')
        ->latest('id')
        ->paginate(10);

    return view('dashboard.activities.index', [
        'activities' => $activities,
    ]);
}

    /**
     * Menampilkan detail aktivitas milik pengguna.
     */
    public function show(Request $request, Activity $activity)
    {
        abort_unless(
            $activity->user_id === $request->user()->id,
            404
        );

        $activity->load('photos');

        return view('dashboard.activities.show', compact('activity'));
    }
}