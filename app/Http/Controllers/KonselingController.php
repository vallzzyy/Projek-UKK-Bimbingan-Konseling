<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Konseling;
use App\Models\User;
use App\Models\Message;
use App\Models\Tatatertib;
use App\Models\Jurusan; // Pastikan Model Jurusan sudah dibuat
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class KonselingController extends Controller
{
    /**
     * 1. Dashboard Redirect
     */
    public function index()
    {
        $role = Auth::user()->role;
        
        if ($role === 'murid') {
            return view('murid.dashboard');
        } elseif ($role === 'guru_bk') {
            return view('gurubk.dashboard');
        } else {
            return view('walikelas.dashboard');
        }
    }

    /**
     * 2. Daftar Pengajuan Jadwal (Sisi Guru)
     */
    public function pengajuan()
    {
        $user = Auth::user();
        
        if ($user->role === 'murid') {
            return view('murid.konseling');
        } else { 
            $keyword = ($user->role === 'guru_bk') ? 'BK' : 'Wali';

            $data_konseling = Konseling::with('user')
                                ->where('tujuan', 'LIKE', '%' . $keyword . '%')
                                ->orderBy('tanggal_pengajuan', 'desc')
                                ->orderBy('jam_konseling', 'asc')
                                ->get();

            return view('gurubk.konseling', compact('data_konseling'));
        }
    }

    /**
     * 3. FITUR CHAT - SISI MURID
     */
    public function chatRoom($role)
    {
        $guruName = ($role === 'guru_bk') ? 'Bu Prapti' : 'Pak Luthfi';
        $label = ($role === 'guru_bk') ? 'Konselor' : 'Wali Kelas';

        $isOnline = User::where('role', $role)
                    ->where('last_seen', '>=', now()->subMinutes(5))
                    ->exists();

        $messages = Message::where(function($q) use ($role) {
                        $q->where('sender_id', Auth::id())->where('receiver_role', $role);
                    })->orWhere(function($q) use ($role) {
                        $q->where('receiver_id', Auth::id())->where('receiver_role', null);
                    })->orderBy('created_at', 'asc')->get();

        return view('murid.chat_guru', compact('messages', 'guruName', 'role', 'isOnline', 'label'));
    }

    public function sendChat(Request $request)
    {
        $request->validate(['pesan' => 'required', 'role' => 'required']);

        Message::create([
            'sender_id' => Auth::id(),
            'receiver_role' => $request->role,
            'message' => $request->pesan,
        ]);

        return response()->json(['status' => 'success']);
    }

    /**
     * 4. FITUR CHAT - SISI GURU BK (WHATSAPP STYLE)
     */
    public function chatGuru()
    {
        $daftarChat = Message::where('receiver_role', 'guru_bk')
            ->orWhere('sender_id', Auth::id())
            ->with(['sender', 'receiver'])
            ->get()
            ->groupBy(function($msg) {
                return ($msg->sender_id == Auth::id()) ? $msg->receiver_id : $msg->sender_id;
            });

        return view('gurubk.chat_inbox', compact('daftarChat'));
    }

    public function chatDetail($id)
    {
        $murid = User::findOrFail($id);
        $isOnline = $murid->last_seen >= now()->subMinutes(5);
        
        $messages = Message::where(function($q) use ($id) {
            $q->where('sender_id', $id)->where('receiver_role', 'guru_bk');
        })->orWhere(function($q) use ($id) {
            $q->where('sender_id', Auth::id())->where('receiver_id', $id);
        })->orderBy('created_at', 'asc')->get();

        return view('gurubk.chat_detail', compact('messages', 'murid', 'isOnline'));
    }

    public function balasChat(Request $request)
    {
        $request->validate(['pesan' => 'required', 'murid_id' => 'required']);

        Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->murid_id,
            'message' => $request->pesan,
            'receiver_role' => null
        ]);

        return response()->json(['status' => 'success']);
    }

    /**
     * 5. EDIT & HAPUS PESAN
     */
    public function editMessage(Request $request, $id)
    {
        $message = Message::findOrFail($id);
        if ($message->sender_id !== Auth::id()) {
            return response()->json(['status' => 'error'], 403);
        }
        $message->update(['message' => $request->pesan_baru]);
        return response()->json(['status' => 'success']);
    }

    public function deleteMessage($id)
    {
        $message = Message::findOrFail($id);
        if ($message->sender_id !== Auth::id()) {
            return back()->with('error', 'Akses ditolak.');
        }
        $message->delete();
        return back()->with('success', 'Pesan ditarik.');
    }

    /**
     * 6. MANAJEMEN JADWAL (VALIDASI JAM OPERASIONAL)
     */
    public function jadwal()
    {
        $user = Auth::user();
        $riwayat = Konseling::where('user_id', $user->id)
                            ->orderBy('tanggal_pengajuan', 'desc')
                            ->orderBy('jam_konseling', 'desc')
                            ->get();

        return view('murid.jadwal', compact('riwayat'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tujuan' => 'required',
            'topik_masalah' => 'required|string|max:255',
            'tanggal_pengajuan' => 'required|date|after_or_equal:today', 
            'jam_konseling' => 'required',
        ]);

        $tanggal = Carbon::parse($request->tanggal_pengajuan);
        $jam = $request->jam_konseling;

        if ($tanggal->isWeekend()) {
            return back()->withErrors(['tanggal_pengajuan' => 'Sabtu & Minggu sekolah libur.'])->withInput();
        }

        if ($tanggal->isFriday()) {
            if ($jam < '07:00' || $jam > '11:30') {
                return back()->withErrors(['jam_konseling' => 'Jumat hanya sampai jam 11:30.'])->withInput();
            }
        } else {
            if ($jam < '07:00' || $jam > '15:00') {
                return back()->withErrors(['jam_konseling' => 'Bimbingan tersedia jam 07:00 - 15:00.'])->withInput();
            }
        }

        Konseling::create([
            'user_id' => Auth::id(),
            'tujuan' => $request->tujuan,
            'topik_masalah' => $request->topik_masalah,
            'tanggal_pengajuan' => $request->tanggal_pengajuan,
            'jam_konseling' => $request->jam_konseling,
            'status' => 'menunggu',
        ]);

        return back()->with('success', 'Pengajuan jadwal berhasil dikirim!');
    }

    /**
     * 7. CURHAT AI
     */
    public function curhatAi() { return view('murid.curhatai'); }

    public function chatAi(Request $request)
    {
        $pesanUser = $request->pesan;
        $apiKey = env('GROQ_API_KEY');

        try {
            $response = Http::withoutVerifying()->withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->post("https://api.groq.com/openai/v1/chat/completions", [
                'model' => 'llama-3.1-8b-instant', 
                'messages' => [
                    ['role' => 'system', 'content' => 'Kamu adalah Guru BK SMK Antartika 1 Sidoarjo.'],
                    ['role' => 'user', 'content' => $pesanUser],
                ],
                'temperature' => 0.7,
            ]);

            $hasil = $response->json();
            $jawabanAi = str_replace(['**', '*'], '', $hasil['choices'][0]['message']['content'] ?? 'AI Sibuk.');
            return response()->json(['jawaban' => $jawabanAi]);
        } catch (\Exception $e) {
            return response()->json(['jawaban' => 'Koneksi AI Gagal.']);
        }
    }

    /**
     * 8. UPDATE STATUS & HAPUS JADWAL
     */
    public function updateStatus($id, $status)
    {
        Konseling::findOrFail($id)->update(['status' => $status]);
        return back()->with('success', 'Status diperbarui!');
    }

    public function destroy($id)
    {
        Konseling::findOrFail($id)->delete();
        return back()->with('success', 'Jadwal dihapus!');
    }

    /**
     * 9. MANAJEMEN TATA TERTIB
     */
    public function tatatertib() { 
        $semua_aturan = Tatatertib::all();
        return (Auth::user()->role === 'murid') 
            ? view('murid.tatatertib', compact('semua_aturan')) 
            : view('gurubk.tatatertib', compact('semua_aturan'));
    }

    public function storeTatatertib(Request $request) {
        Tatatertib::create($request->all());
        return back()->with('success', 'Tata tertib ditambahkan!');
    }

    public function updateTatatertib(Request $request, $id) {
        Tatatertib::findOrFail($id)->update($request->all());
        return back()->with('success', 'Tata tertib diperbarui!');
    }

    public function destroyTatatertib($id) {
        Tatatertib::findOrFail($id)->delete();
        return back()->with('success', 'Tata tertib dihapus!');
    }

    /**
     * 10. MANAJEMEN POIN & SISWA
     */
    public function poin() {
        $semua_murid = User::where('role', 'murid')->orderBy('name', 'asc')->get();
        return (Auth::user()->role === 'murid') 
            ? view('murid.poin', compact('semua_murid')) 
            : view('gurubk.poin', compact('semua_murid'));
    }

    public function updatePoin(Request $request, $id) {
        $request->validate(['tambahan_poin' => 'required|integer|min:1']);
        $murid = User::findOrFail($id);
        $murid->point += $request->tambahan_poin;
        $murid->save();
        return back()->with('success', 'Poin ditambahkan!');
    }

    public function kurangiPoin(Request $request, $id) {
        $request->validate(['pengurangan_poin' => 'required|integer|min:1']);
        $murid = User::findOrFail($id);
        $murid->point = max(0, $murid->point - $request->pengurangan_poin);
        $murid->save();
        return back()->with('success', 'Poin dikurangi!');
    }

    public function storeMurid(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8'
        ]);
        User::create([
            'name' => $request->name, 'email' => $request->email,
            'password' => bcrypt($request->password), 'role' => 'murid', 'point' => 0
        ]);
        return back()->with('success', 'Siswa baru ditambahkan!');
    }

    /**
     * 11. MANAJEMEN JURUSAN (DENGAN PROTEKSI DEFAULT)
     */
    public function jurusan() { 
        $semua_jurusan = Jurusan::all();
        return (Auth::user()->role === 'murid') 
            ? view('murid.jurusan', compact('semua_jurusan')) 
            : view('gurubk.jurusan', compact('semua_jurusan'));
    }

    public function storeJurusan(Request $request) {
        Jurusan::create($request->except('_token'));
        return back()->with('success', 'Jurusan baru ditambahkan!');
    }

    public function updateJurusan(Request $request, $id) {
        Jurusan::findOrFail($id)->update($request->all());
        return back()->with('success', 'Data jurusan diperbarui!');
    }

    public function destroyJurusan($id) {
        $jurusan = Jurusan::findOrFail($id);
        
        // Proteksi agar jurusan utama tidak bisa dihapus
        if ($jurusan->is_default) {
            return back()->with('error', 'Jurusan default sekolah tidak boleh dihapus!');
        }

        $jurusan->delete();
        return back()->with('success', 'Jurusan berhasil dihapus!');
    }
}