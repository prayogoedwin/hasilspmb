<x-layouts.app>
    <div class="mb-6 flex items-center text-sm">
        <a href="{{ route('dashboard') }}" class="text-blue-600 dark:text-blue-400 hover:underline">Dashboard</a>
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-2 text-gray-400" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <span class="text-gray-500 dark:text-gray-400">Pelaksanaan SPMB</span>
    </div>

    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Pelaksanaan SPMB</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-1">Kelola header rekap dan detail dinamis per tahun.</p>
        </div>
        <a href="{{ route('pelaksanaan-spmb.create') }}">
            <x-button type="primary">Tambah Pelaksanaan</x-button>
        </a>
    </div>

    @if (session('status'))
        <div class="mb-4 rounded-md bg-green-100 dark:bg-green-900 text-green-700 dark:text-green-200 px-4 py-3">
            {{ session('status') }}
        </div>
    @endif

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="bg-gray-50 dark:bg-gray-900">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase">Judul</th>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase">Tahun Ajaran</th>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase">Tahun Data</th>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase">Detail</th>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase">Status</th>
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse ($items as $item)
                    <tr>
                        <td class="px-4 py-3">{{ $item->judul_spmb }}</td>
                        <td class="px-4 py-3">{{ $item->tahun_ajaran }}</td>
                        <td class="px-4 py-3">{{ $item->tahun_data }}</td>
                        <td class="px-4 py-3">{{ $item->details_count }}</td>
                        <td class="px-4 py-3">
                            @if ($item->is_published)
                                <span class="text-xs px-2 py-1 rounded bg-green-100 text-green-700">Published</span>
                            @else
                                <span class="text-xs px-2 py-1 rounded bg-gray-100 text-gray-700">Draft</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a class="text-teal-600 hover:underline mr-3" href="{{ route('pelaksanaan-spmb.api-preview', $item) }}">API</a>
                            <a class="text-cyan-600 hover:underline mr-3" target="_blank"
                                href="{{ url('/api/spmb/by-judul') . '?' . http_build_query(['judul_spmb' => $item->judul_spmb]) }}">
                                API By Judul
                            </a>
                            <a class="text-blue-600 hover:underline mr-3" href="{{ route('pelaksanaan-spmb.show', $item) }}">View</a>
                            <a class="text-indigo-600 hover:underline mr-3" href="{{ route('pelaksanaan-spmb.edit', $item) }}">Edit</a>
                            <form action="{{ route('pelaksanaan-spmb.destroy', $item) }}" method="POST" class="inline"
                                onsubmit="return confirm('Hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">Belum ada data pelaksanaan SPMB.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $items->links() }}
    </div>
</x-layouts.app>
