<x-app-layout>
    <div class="py-12 max-w-7xl mx-auto px-6">
        <!-- Header Panel Admin dengan Tombol Logout -->
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-black text-indigo-900">Panel Admin</h1>
            <div class="flex items-center gap-4">
                <span class="text-sm text-indigo-600 font-bold">Login sebagai: {{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-red-600 transition">
                        Logout
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Tabel Data Laporan -->
        <div class="bg-white shadow-xl rounded-3xl p-6 border border-indigo-100 overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-indigo-400 border-b uppercase text-xs">
                        <th class="p-4">Foto</th>
                        <th class="p-4">Pelapor & Judul</th>
                        <th class="p-4">Deskripsi</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($laporans as $laporan)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="p-4">
                            @if($laporan->foto)
                                <a href="{{ asset('storage/' . $laporan->foto) }}" target="_blank" title="Klik untuk memperbesar">
                                    <img src="{{ asset('storage/' . $laporan->foto) }}" class="w-20 h-20 object-cover rounded-xl shadow-md cursor-pointer hover:scale-105 transition-transform duration-200">
                                </a>
                            @else
                                <div class="w-20 h-20 bg-gray-100 rounded-xl flex items-center justify-center text-[10px] text-gray-400">No Image</div>
                            @endif
                        </td>
                        <td class="p-4">
                            <div class="font-bold text-indigo-900">{{ $laporan->user->name }}</div>
                            <div class="text-sm text-gray-700">{{ $laporan->judul }}</div>
                        </td>
                        <td class="p-4 text-sm text-gray-600 max-w-xs">{{ $laporan->deskripsi }}</td>
                        <td class="p-4">
                            <form action="{{ route('laporan.updateStatus', $laporan->id) }}" method="POST" class="flex flex-col gap-2">
                                @csrf @method('PATCH')
                                
                                <select name="status" class="border-gray-300 rounded-lg p-2 text-sm w-full">
                                    <option value="pending" {{ $laporan->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="proses" {{ $laporan->status == 'proses' ? 'selected' : '' }}>Proses</option>
                                    <option value="selesai" {{ $laporan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                </select>
                                
                                <input type="text" name="balasan" value="{{ $laporan->balasan }}" 
                                    class="border-gray-300 rounded-lg p-2 text-sm w-full" 
                                    placeholder="Tulis balasan...">
                                
                                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-indigo-700 transition">
                                    Simpan
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>