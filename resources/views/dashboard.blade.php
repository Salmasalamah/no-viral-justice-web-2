<x-app-layout>
    <div class="py-12 max-w-7xl mx-auto px-6">
        
        <!-- Header dengan Tombol Logout -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <p class="text-slate-500 font-medium">Selamat datang kembali,</p>
                <h2 class="text-3xl font-extrabold text-indigo-950 tracking-tight">{{ auth()->user()->name }}</h2>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-6 py-2 rounded-xl font-bold text-sm transition shadow-lg shadow-red-100">
                    Logout
                </button>
            </form>
        </div>

        <div class="mb-8">
            <h1 class="text-4xl font-black text-indigo-900">No Viral Justice</h1>
            <p class="text-indigo-600 font-semibold mt-1">Lapor Tanpa Viral. Aksi yang Dicari.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            
            <!-- Form Laporan -->
            <div class="bg-white rounded-3xl shadow-xl shadow-indigo-100 overflow-hidden border border-indigo-50">
                <div class="bg-[#0f172a] p-6">
                    <p class="text-indigo-400 text-[10px] font-bold tracking-[0.2em] uppercase">Pusat Aduan</p>
                    <h2 class="text-2xl font-bold text-white mt-1">Buat Laporan Baru</h2>
                </div>
                
                <div class="p-8">
                    <form action="{{ route('laporan.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-5">
                            <label class="block text-[11px] font-black text-slate-400 uppercase tracking-wider">Judul Laporan</label>
                            <input type="text" name="judul" class="w-full border-0 bg-slate-50 p-4 rounded-2xl mt-2 focus:ring-2 focus:ring-indigo-500 transition-all" placeholder="Contoh: Jalan berlubang di..." required>
                        </div>
                        <div class="mb-5">
                            <label class="block text-[11px] font-black text-slate-400 uppercase tracking-wider">Deskripsi Lengkap</label>
                            <textarea name="deskripsi" class="w-full border-0 bg-slate-50 p-4 rounded-2xl mt-2 focus:ring-2 focus:ring-indigo-500 transition-all" rows="4" placeholder="Jelaskan detail aduanmu..." required></textarea>
                        </div>
                        <div class="mb-6">
                            <label class="block text-[11px] font-black text-slate-400 uppercase tracking-wider">Unggah Bukti Foto</label>
                            <input type="file" name="foto" class="w-full mt-3 text-sm text-slate-500 file:mr-4 file:py-3 file:px-6 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
                        </div>
                        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-4 rounded-2xl font-bold text-sm tracking-wide transition-all shadow-lg shadow-indigo-200">
                            KIRIM LAPORAN SEKARANG
                        </button>
                    </form>
                </div>
            </div>

            <!-- Riwayat -->
            <div class="bg-white p-8 rounded-3xl shadow-xl shadow-indigo-100 border border-indigo-50">
                <h2 class="text-2xl font-bold text-indigo-950 mb-6">Riwayat Aduan Anda</h2>
                <div class="space-y-4">
                    @forelse($laporans as $laporan)
                    <div class="p-5 bg-slate-50 rounded-2xl border border-slate-100 space-y-3">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                @if($laporan->foto)
                                    <img src="{{ asset('storage/' . $laporan->foto) }}" class="w-12 h-12 object-cover rounded-lg">
                                @endif
                                <div>
                                    <p class="font-semibold text-slate-800">{{ $laporan->judul }}</p>
                                    <p class="text-[10px] text-slate-400 uppercase font-bold mt-1">{{ $laporan->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase 
                                {{ $laporan->status == 'pending' ? 'bg-amber-100 text-amber-700' : 
                                   ($laporan->status == 'proses' ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700') }}">
                                {{ $laporan->status }}
                            </span>
                        </div>
                        
                        <div class="border-t border-slate-200 pt-3">
                            <p class="text-[11px] font-black text-slate-400 uppercase tracking-wider mb-1">Tanggapan Petugas:</p>
                            <p class="text-sm text-slate-600 italic">
                                {{ $laporan->balasan ?? 'Menunggu tanggapan dari admin...' }}
                            </p>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-12 border-2 border-dashed border-slate-200 rounded-3xl">
                        <p class="text-slate-400 font-medium">Belum ada laporan yang dikirim.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>