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
        <span class="text-gray-500 dark:text-gray-400">Preview API</span>
    </div>

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Preview API - {{ $pelaksanaanSpmb->judul_spmb }}</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-1">Lihat URL endpoint dan contoh response JSON.</p>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
            <div>
                <label class="block text-sm font-medium mb-1">Jenis Data</label>
                <select name="jenis_data"
                    class="w-full rounded border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100">
                    @foreach ($jenisDataList as $jenisData)
                        <option value="{{ $jenisData }}" {{ $selectedJenisData === $jenisData ? 'selected' : '' }}>
                            {{ strtoupper($jenisData) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <x-button type="primary">Refresh Preview</x-button>
            </div>
        </form>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6 mb-6">
        <h2 class="text-lg font-semibold mb-2">URL API</h2>
        <div class="flex gap-2">
            <input id="api-url" type="text" readonly value="{{ $apiUrl }}"
                class="w-full rounded border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-gray-100 text-sm">
            <button type="button" id="copy-api-url" class="px-3 py-2 rounded bg-gray-600 hover:bg-gray-700 text-white text-sm">Copy</button>
        </div>
        <div class="mt-4">
            <h3 class="text-sm font-semibold mb-2">URL API By Judul (Semua Detail)</h3>
            @php($apiByJudulUrl = url('/api/spmb/by-judul') . '?' . http_build_query(['judul_spmb' => $pelaksanaanSpmb->judul_spmb]))
            <div class="flex gap-2">
                <input id="api-by-judul-url" type="text" readonly value="{{ $apiByJudulUrl }}"
                    class="w-full rounded border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-gray-100 text-sm">
                <a href="{{ $apiByJudulUrl }}" target="_blank"
                    class="px-3 py-2 rounded bg-cyan-600 hover:bg-cyan-700 text-white text-sm">Buka</a>
                <button type="button" id="copy-api-by-judul-url"
                    class="px-3 py-2 rounded bg-gray-600 hover:bg-gray-700 text-white text-sm">Copy</button>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <h2 class="text-lg font-semibold mb-2">Contoh Response JSON</h2>
        <pre class="text-xs bg-gray-50 dark:bg-gray-900 p-4 rounded overflow-x-auto text-gray-900 dark:text-gray-100">{{ $jsonResponse }}</pre>
    </div>

    <script>
        document.getElementById('copy-api-url').addEventListener('click', async () => {
            const input = document.getElementById('api-url');
            await navigator.clipboard.writeText(input.value);
        });

        document.getElementById('copy-api-by-judul-url').addEventListener('click', async () => {
            const input = document.getElementById('api-by-judul-url');
            await navigator.clipboard.writeText(input.value);
        });
    </script>
</x-layouts.app>
