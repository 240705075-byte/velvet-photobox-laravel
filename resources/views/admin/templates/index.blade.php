<x-app-layout>
    <div class="min-h-screen bg-[#FAF6F0] py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-6xl mx-auto">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="font-serif text-3xl font-bold text-[#3B0208]">Manajemen Template Frame</h1>
                    <p class="text-sm text-stone-600">Tambah atau ubah pilihan template 4, 6, dan 8 strip untuk pengguna studio.</p>
                </div>
                <a href="{{ route('templates.create') }}" class="px-5 py-2.5 rounded-xl font-bold text-sm bg-[#4A0404] text-[#F3E5AB] border border-[#D4AF37]">
                    + Tambah Template Baru
                </a>
            </div>

            @if(session('success'))
                <div class="mb-4 p-4 rounded-xl bg-emerald-50 border border-emerald-300 text-emerald-800 text-sm font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-2xl shadow border border-stone-200 overflow-hidden">
                <table class="min-w-full divide-y divide-stone-200 text-sm">
                    <thead class="bg-[#3B0208] text-[#F3E5AB]">
                        <tr>
                            <th class="px-4 py-3 text-left">Nama Template</th>
                            <th class="px-4 py-3 text-left">Strip & Layout</th>
                            <th class="px-4 py-3 text-left">Kategori</th>
                            <th class="px-4 py-3 text-left">Warna</th>
                            <th class="px-4 py-3 text-left">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach($templates as $tpl)
                            <tr>
                                <td class="px-4 py-3 font-bold text-stone-800">{{ $tpl->name }}</td>
                                <td class="px-4 py-3">{{ $tpl->strip_count }} Strip ({{ $tpl->layout_type }})</td>
                                <td class="px-4 py-3">{{ $tpl->category }}</td>
                                <td class="px-4 py-3 flex items-center gap-2">
                                    <span class="w-5 h-5 rounded-full border" style="background:{{ $tpl->bg_color }}"></span>
                                    <span class="w-5 h-5 rounded-full border" style="background:{{ $tpl->border_color }}"></span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $tpl->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-600' }}">
                                        {{ $tpl->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right space-x-2">
                                    <a href="{{ route('templates.edit', $tpl) }}" class="text-amber-700 font-bold hover:underline">Edit</a>
                                    <form action="{{ route('templates.destroy', $tpl) }}" method="POST" class="inline" onsubmit="return confirm('Hapus template ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-700 font-bold hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>