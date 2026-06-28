<?php

namespace App\Http\Controllers;

use App\Models\GrupTabungan;
use App\Models\GrupAnggota;
use App\Models\GrupSetoran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GrupController extends Controller
{
    // ── Daftar grup milik user ─────────────────────────────────
    public function index()
    {
        $username = session('username');

        // Grup yang dibuat user atau user adalah anggota
        $grupSaya = GrupTabungan::where('dibuat_oleh', $username)
            ->with(['anggota', 'setoran'])
            ->latest()->get();

        $grupDiikuti = GrupTabungan::whereHas('anggota', fn($q) =>
            $q->where('username', $username)
        )->where('dibuat_oleh', '!=', $username)
            ->with(['anggota', 'setoran'])
            ->latest()->get();

        return view('grup.index', compact('grupSaya', 'grupDiikuti', 'username'));
    }

    // ── Form buat grup baru ────────────────────────────────────
    public function create()
    {
        return view('grup.create');
    }

    // ── Simpan grup baru ───────────────────────────────────────
    public function store(Request $request)
    {
        $username = session('username');

        $request->validate([
            'nama_grup'      => 'required|string|max:150',
            'deskripsi'      => 'nullable|string|max:500',
            'target_nominal' => 'required|numeric|min:1000',
            'tanggal_target' => 'nullable|date|after:today',
            'nama_tampilan'  => 'required|string|max:100',
        ], [
            'nama_grup.required'      => 'Nama grup wajib diisi.',
            'target_nominal.required' => 'Target nominal wajib diisi.',
            'target_nominal.min'      => 'Target minimal Rp 1.000.',
            'tanggal_target.after'    => 'Tanggal target harus setelah hari ini.',
            'nama_tampilan.required'  => 'Nama tampilan kamu di grup wajib diisi.',
        ]);

        DB::transaction(function () use ($request, $username) {
            $grup = GrupTabungan::create([
                'kode_grup'      => GrupTabungan::generateKode(),
                'nama_grup'      => $request->nama_grup,
                'deskripsi'      => $request->deskripsi,
                'target_nominal' => $request->target_nominal,
                'tanggal_target' => $request->tanggal_target,
                'dibuat_oleh'    => $username,
                'status'         => 'aktif',
            ]);

            // Pembuat otomatis jadi ketua & anggota pertama
            GrupAnggota::create([
                'grup_id'       => $grup->id,
                'username'      => $username,
                'nama_tampilan' => $request->nama_tampilan,
                'peran'         => 'ketua',
            ]);
        });

        return redirect()->route('grup.index')->with('success', 'Grup berhasil dibuat! Bagikan kode grup ke teman-temanmu.');
    }

    // ── Detail grup ────────────────────────────────────────────
    public function show(int $id)
    {
        $username = session('username');

        $grup = GrupTabungan::with(['anggota', 'setoran' => fn($q) => $q->orderByDesc('tanggal')->orderByDesc('id')])
            ->findOrFail($id);

        // Cek akses: harus anggota atau pembuat
        $saya = $grup->anggota->firstWhere('username', $username);
        if (!$saya && $grup->dibuat_oleh !== $username) {
            return redirect()->route('grup.index')->with('error', 'Kamu bukan anggota grup ini.');
        }

        $totalTerkumpul  = $grup->totalTerkumpul();
        $persen          = $grup->persenCapaian();
        $setoranPerAnggota = $grup->anggota->map(fn($a) => [
            'anggota'  => $a,
            'total'    => $a->totalSetoran(),
            'persen'   => $totalTerkumpul > 0 ? round(($a->totalSetoran() / $totalTerkumpul) * 100, 1) : 0,
        ])->sortByDesc('total')->values();

        return view('grup.show', compact(
            'grup', 'saya', 'username',
            'totalTerkumpul', 'persen', 'setoranPerAnggota'
        ));
    }

    // ── Form join grup ─────────────────────────────────────────
    public function joinForm()
    {
        return view('grup.join');
    }

    // ── Proses join dengan kode ────────────────────────────────
    public function join(Request $request)
    {
        $username = session('username');

        $request->validate([
            'kode_grup'     => 'required|string|size:8',
            'nama_tampilan' => 'required|string|max:100',
        ], [
            'kode_grup.required'     => 'Kode grup wajib diisi.',
            'kode_grup.size'         => 'Kode grup harus 8 karakter.',
            'nama_tampilan.required' => 'Nama tampilan wajib diisi.',
        ]);

        $kode = strtoupper(trim($request->kode_grup));
        $grup = GrupTabungan::where('kode_grup', $kode)->first();

        if (!$grup) {
            return back()->withErrors(['kode_grup' => 'Kode grup tidak ditemukan.'])->withInput();
        }

        if ($grup->status !== 'aktif') {
            return back()->withErrors(['kode_grup' => 'Grup ini sudah tidak aktif.'])->withInput();
        }

        // Cek sudah jadi anggota
        $sudahAnggota = GrupAnggota::where('grup_id', $grup->id)->where('username', $username)->exists();
        if ($sudahAnggota) {
            return redirect()->route('grup.show', $grup->id)->with('error', 'Kamu sudah menjadi anggota grup ini.');
        }

        // Validasi nama: cek kesamaan fuzzy
        $namaBaru      = trim($request->nama_tampilan);
        $namaMirip     = $this->cariNamaMirip($namaBaru, $grup->id);

        if ($namaMirip) {
            return back()->with('nama_mirip', $namaMirip)
                         ->with('nama_input', $namaBaru)
                         ->with('kode_input', $kode)
                         ->withInput();
        }

        GrupAnggota::create([
            'grup_id'       => $grup->id,
            'username'      => $username,
            'nama_tampilan' => $namaBaru,
            'peran'         => 'anggota',
        ]);

        return redirect()->route('grup.show', $grup->id)->with('success', "Berhasil join grup \"{$grup->nama_grup}\"!");
    }

    // ── Konfirmasi pakai nama yang sudah ada ───────────────────
    public function joinPakaiNama(Request $request)
    {
        $username = session('username');

        $request->validate([
            'grup_id'       => 'required|integer|exists:grup_tabungan,id',
            'nama_tampilan' => 'required|string|max:100',
        ]);

        $grup = GrupTabungan::findOrFail($request->grup_id);

        $sudah = GrupAnggota::where('grup_id', $grup->id)->where('username', $username)->exists();
        if ($sudah) {
            return redirect()->route('grup.show', $grup->id);
        }

        GrupAnggota::create([
            'grup_id'       => $grup->id,
            'username'      => $username,
            'nama_tampilan' => $request->nama_tampilan,
            'peran'         => 'anggota',
        ]);

        return redirect()->route('grup.show', $grup->id)->with('success', "Berhasil join grup \"{$grup->nama_grup}\"!");
    }

    // ── Setor ke grup ──────────────────────────────────────────
    public function setor(Request $request, int $id)
    {
        $username = session('username');

        $grup  = GrupTabungan::findOrFail($id);
        $saya  = GrupAnggota::where('grup_id', $id)->where('username', $username)->first();

        if (!$saya) {
            return back()->with('error', 'Kamu bukan anggota grup ini.');
        }

        if ($grup->status !== 'aktif') {
            return back()->with('error', 'Grup sudah tidak aktif.');
        }

        $request->validate([
            'anggota_id' => 'required|integer|exists:grup_anggota,id',
            'jumlah'     => 'required|numeric|min:100',
            'keterangan' => 'nullable|string|max:200',
            'tanggal'    => 'required|date',
        ], [
            'anggota_id.required' => 'Pilih atas nama siapa setoran ini.',
            'jumlah.required'     => 'Jumlah setoran wajib diisi.',
            'jumlah.min'          => 'Setoran minimal Rp 100.',
            'tanggal.required'    => 'Tanggal setoran wajib diisi.',
        ]);

        // Pastikan anggota_id milik grup ini
        $anggota = GrupAnggota::where('id', $request->anggota_id)
                               ->where('grup_id', $id)->firstOrFail();

        GrupSetoran::create([
            'grup_id'      => $id,
            'anggota_id'   => $anggota->id,
            'nama_anggota' => $anggota->nama_tampilan,
            'jumlah'       => $request->jumlah,
            'keterangan'   => $request->keterangan,
            'tanggal'      => $request->tanggal,
        ]);

        // Cek apakah target tercapai
        $totalBaru = $grup->totalTerkumpul();
        if ($grup->target_nominal > 0 && $totalBaru >= $grup->target_nominal) {
            $grup->update(['status' => 'selesai']);
            return redirect()->route('grup.show', $id)->with('success', '🎉 Target grup tercapai! Selamat!');
        }

        return redirect()->route('grup.show', $id)->with('success', 'Setoran berhasil dicatat!');
    }

    // ── Hapus setoran (hanya ketua atau pemilik setoran) ───────
    public function hapusSetoran(Request $request, int $grupId, int $setoranId)
    {
        $username = session('username');
        $grup     = GrupTabungan::findOrFail($grupId);
        $setoran  = GrupSetoran::where('grup_id', $grupId)->findOrFail($setoranId);
        $saya     = GrupAnggota::where('grup_id', $grupId)->where('username', $username)->first();

        // Boleh hapus jika ketua atau anggota pemilik setoran
        $boleh = $saya && ($saya->peran === 'ketua' || $setoran->anggota_id === $saya->id);
        if (!$boleh) {
            return back()->with('error', 'Tidak punya izin menghapus setoran ini.');
        }

        $setoran->delete();

        // Jika grup selesai karena target tercapai, kembalikan ke aktif jika sudah di bawah target
        if ($grup->status === 'selesai' && $grup->totalTerkumpul() < $grup->target_nominal) {
            $grup->update(['status' => 'aktif']);
        }

        return back()->with('success', 'Setoran berhasil dihapus.');
    }

    // ── Edit grup (hanya ketua) ────────────────────────────────
    public function edit(int $id)
    {
        $username = session('username');
        $grup     = GrupTabungan::with('anggota')->findOrFail($id);

        if ($grup->dibuat_oleh !== $username) {
            return redirect()->route('grup.index')->with('error', 'Hanya ketua yang bisa mengedit grup.');
        }

        return view('grup.edit', compact('grup'));
    }

    public function update(Request $request, int $id)
    {
        $username = session('username');
        $grup     = GrupTabungan::findOrFail($id);

        if ($grup->dibuat_oleh !== $username) {
            return redirect()->route('grup.index')->with('error', 'Hanya ketua yang bisa mengedit grup.');
        }

        $request->validate([
            'nama_grup'      => 'required|string|max:150',
            'deskripsi'      => 'nullable|string|max:500',
            'target_nominal' => 'required|numeric|min:1000',
            'tanggal_target' => 'nullable|date',
            'status'         => 'required|in:aktif,selesai,ditutup',
        ]);

        $grup->update($request->only(['nama_grup', 'deskripsi', 'target_nominal', 'tanggal_target', 'status']));

        return redirect()->route('grup.show', $id)->with('success', 'Grup berhasil diperbarui.');
    }

    // ── Keluar grup ────────────────────────────────────────────
    public function keluar(int $id)
    {
        $username = session('username');
        $anggota  = GrupAnggota::where('grup_id', $id)->where('username', $username)->firstOrFail();

        if ($anggota->peran === 'ketua') {
            return back()->with('error', 'Ketua tidak bisa keluar dari grup. Tutup grup jika ingin mengakhiri.');
        }

        $anggota->delete();
        return redirect()->route('grup.index')->with('success', 'Kamu telah keluar dari grup.');
    }

    // ── API: cari nama anggota (autocomplete) ──────────────────
    public function cariAnggota(Request $request, int $id)
    {
        $query   = $request->get('q', '');
        $anggota = GrupAnggota::where('grup_id', $id)
            ->where('nama_tampilan', 'LIKE', "%{$query}%")
            ->select('id', 'nama_tampilan', 'peran')
            ->get();

        return response()->json($anggota);
    }

    // ── Helper: cari nama mirip (fuzzy match) ─────────────────
    private function cariNamaMirip(string $namaBaru, int $grupId): ?string
    {
        $namaBaru  = mb_strtolower(trim($namaBaru));
        $daftarNama = GrupAnggota::where('grup_id', $grupId)->pluck('nama_tampilan');

        foreach ($daftarNama as $nama) {
            $namaLower = mb_strtolower(trim($nama));
            // Exact match case-insensitive
            if ($namaLower === $namaBaru) return $nama;
            // Similar text: levenshtein distance <= 2 atau soundex sama
            if (levenshtein($namaLower, $namaBaru) <= 2) return $nama;
            if (strlen($namaBaru) >= 4 && soundex($namaLower) === soundex($namaBaru)) return $nama;
        }
        return null;
    }
}