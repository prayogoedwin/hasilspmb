<x-layouts.app>
    <div class="mb-6 flex items-center text-sm">
        <a href="{{ route('dashboard') }}" class="text-blue-600 dark:text-blue-400 hover:underline">Dashboard</a>
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-2 text-gray-400" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <a href="{{ route('pelaksanaan-spmb.index') }}" class="text-blue-600 dark:text-blue-400 hover:underline">Pelaksanaan
            SPMB</a>
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-2 text-gray-400" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <span class="text-gray-500 dark:text-gray-400">Detail</span>
    </div>

    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ $pelaksanaanSpmb->judul_spmb }}</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-1">
                Tahun Ajaran {{ $pelaksanaanSpmb->tahun_ajaran }} - Tahun Data {{ $pelaksanaanSpmb->tahun_data }}
            </p>
        </div>
        <a href="{{ route('pelaksanaan-spmb.edit', $pelaksanaanSpmb) }}">
            <x-button type="primary">Edit</x-button>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-4">
            <p class="text-sm text-gray-500">Slug</p>
            <p class="font-medium">{{ $pelaksanaanSpmb->slug }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-4">
            <p class="text-sm text-gray-500">Status</p>
            <p class="font-medium">{{ $pelaksanaanSpmb->is_published ? 'Published' : 'Draft' }}</p>
        </div>
        <div class="md:col-span-2 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-4">
            <p class="text-sm text-gray-500 mb-1">Keterangan</p>
            <p>{{ $pelaksanaanSpmb->keterangan ?: '-' }}</p>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <h2 class="text-lg font-semibold">Detail Rekap</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-900">
                    <tr>
                        <th class="p-2 border">Urutan</th>
                        <th class="p-2 border">Jenis Data</th>
                        <th class="p-2 border">Judul Detail</th>
                        <th class="p-2 border">Item Key</th>
                        <th class="p-2 border">Group/Parent</th>
                        <th class="p-2 border">Tipe</th>
                        <th class="p-2 border">Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pelaksanaanSpmb->details as $detail)
                        <tr>
                            <td class="p-2 border">{{ $detail->urutan }}</td>
                            <td class="p-2 border">{{ $detail->jenis_data }}</td>
                            <td class="p-2 border">{{ $detail->judul_detail }}</td>
                            <td class="p-2 border">{{ $detail->item_key ?: '-' }}</td>
                            <td class="p-2 border">
                                group: {{ $detail->group_key ?: '-' }}<br>
                                parent: {{ $detail->parent_key ?: '-' }}
                            </td>
                            <td class="p-2 border">{{ $detail->tipe_nilai }}</td>
                            <td class="p-2 border">
                                @if ($detail->tipe_nilai === 'angka' || $detail->tipe_nilai === 'persen')
                                    {{ $detail->nilai_angka }}
                                @elseif ($detail->tipe_nilai === 'teks')
                                    {{ $detail->nilai_teks }}
                                @else
                                    <pre class="text-xs whitespace-pre-wrap">{{ json_encode($detail->nilai_json) }}</pre>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-6 text-center text-gray-500">Belum ada detail data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>
