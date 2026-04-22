@php
    $isEdit = isset($pelaksanaanSpmb);
    $detailsFromOld = old('details');
    $detailsFromModel = $isEdit
        ? $pelaksanaanSpmb->details->map(function ($detail) {
            return [
                'jenis_data' => $detail->jenis_data,
                'judul_detail' => $detail->judul_detail,
                'item_key' => $detail->item_key,
                'parent_key' => $detail->parent_key,
                'group_key' => $detail->group_key,
                'tipe_nilai' => $detail->tipe_nilai,
                'nilai_angka' => $detail->nilai_angka,
                'nilai_teks' => $detail->nilai_teks,
                'nilai_json' => $detail->nilai_json ? json_encode($detail->nilai_json) : null,
                'urutan' => $detail->urutan,
                'metadata' => $detail->metadata ? json_encode($detail->metadata) : null,
            ];
        })->toArray()
        : [];
    $details = is_array($detailsFromOld) ? $detailsFromOld : $detailsFromModel;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <x-forms.input label="Judul SPMB" name="judul_spmb" type="text"
            value="{{ old('judul_spmb', $pelaksanaanSpmb->judul_spmb ?? '') }}" required />
    </div>
    <div>
        <x-forms.input label="Tahun Ajaran" name="tahun_ajaran" type="text"
            value="{{ old('tahun_ajaran', $pelaksanaanSpmb->tahun_ajaran ?? '') }}" required />
    </div>
    <div>
        <x-forms.input label="Tahun Data" name="tahun_data" type="number"
            value="{{ old('tahun_data', $pelaksanaanSpmb->tahun_data ?? date('Y')) }}" required />
    </div>
    <div class="flex items-end pb-2">
        <label class="inline-flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
            <input type="hidden" name="is_published" value="0">
            <input type="checkbox" name="is_published" value="1"
                {{ old('is_published', $pelaksanaanSpmb->is_published ?? false) ? 'checked' : '' }}
                class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
            Publikasikan data
        </label>
    </div>
    <div class="md:col-span-2">
        <label for="keterangan" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Keterangan</label>
        <textarea id="keterangan" name="keterangan" rows="3"
            class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100">{{ old('keterangan', $pelaksanaanSpmb->keterangan ?? '') }}</textarea>
    </div>
</div>

<div class="mt-8">
    <div class="flex justify-between items-center mb-3">
        <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Detail Pelaksanaan SPMB</h2>
        <button type="button" id="add-detail-row" class="px-3 py-2 rounded bg-blue-600 hover:bg-blue-700 text-white text-sm">
            Tambah Blok
        </button>
    </div>
    <p class="text-xs text-gray-500 dark:text-gray-400 mb-3">
        Rekomendasi: 1 baris untuk 1 blok data (contoh: SMA, SMK, Kemitraan). Isi nilai pada JSON sebagai array baris rekap.
    </p>

    <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-200 dark:border-gray-700 text-sm" id="details-table">
            <thead class="bg-gray-50 dark:bg-gray-900">
                <tr>
                    <th class="p-2 border">Jenis Data</th>
                    <th class="p-2 border">Judul Blok</th>
                    <th class="p-2 border">Group Key</th>
                    <th class="p-2 border">Nilai JSON (Array Baris)</th>
                    <th class="p-2 border">Urutan</th>
                    <th class="p-2 border">Metadata JSON</th>
                    <th class="p-2 border">Aksi</th>
                </tr>
            </thead>
            <tbody id="details-body"></tbody>
        </table>
    </div>
</div>

<div class="mt-6 flex gap-3">
    <x-button type="primary">{{ $submitLabel }}</x-button>
    <a href="{{ route('pelaksanaan-spmb.index') }}">
        <x-button type="secondary">Batal</x-button>
    </a>
</div>

<script>
    const detailsBody = document.getElementById('details-body');
    const addDetailRowButton = document.getElementById('add-detail-row');
    const initialDetails = @json(array_values($details));
    let currentIndex = 0;

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.innerText = text ?? '';
        return div.innerHTML;
    }

    function detailRowTemplate(index, detail = {}) {
        let nilaiJsonValue = detail.nilai_json ?? '';
        if (typeof nilaiJsonValue !== 'string' && nilaiJsonValue !== null && nilaiJsonValue !== undefined) {
            nilaiJsonValue = JSON.stringify(nilaiJsonValue);
        }

        let metadataValue = detail.metadata ?? '';
        if (typeof metadataValue !== 'string' && metadataValue !== null && metadataValue !== undefined) {
            metadataValue = JSON.stringify(metadataValue);
        }

        return `
            <tr>
                <td class="border p-1"><input class="w-40 rounded border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 text-sm" name="details[${index}][jenis_data]" value="${escapeHtml(detail.jenis_data ?? '')}" /></td>
                <td class="border p-1"><input class="w-32 rounded border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 text-sm" name="details[${index}][group_key]" value="${escapeHtml(detail.group_key ?? '')}" /></td>
                <td class="border p-1">
                    <input class="w-52 rounded border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 text-sm"
                        name="details[${index}][judul_detail]" value="${escapeHtml(detail.judul_detail ?? '')}" />
                </td>
                <td class="border p-1">
                    <textarea class="w-[30rem] rounded border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 text-sm"
                        rows="4" name="details[${index}][nilai_json]"
                        placeholder='[{"no":1,"jalur":"Domisili","daya_tampung":39170}]'>${escapeHtml(nilaiJsonValue)}</textarea>
                    <input type="hidden" name="details[${index}][tipe_nilai]" value="json" />
                    <input type="hidden" name="details[${index}][item_key]" value="" />
                    <input type="hidden" name="details[${index}][parent_key]" value="" />
                    <input type="hidden" name="details[${index}][nilai_angka]" value="" />
                    <input type="hidden" name="details[${index}][nilai_teks]" value="" />
                </td>
                <td class="border p-1"><input class="w-20 rounded border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 text-sm" name="details[${index}][urutan]" value="${escapeHtml(detail.urutan ?? index)}" /></td>
                <td class="border p-1"><textarea class="w-56 rounded border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 text-sm" rows="3" name="details[${index}][metadata]" placeholder='{"warna_total":"#7bb661"}'>${escapeHtml(metadataValue)}</textarea></td>
                <td class="border p-1 text-center">
                    <button type="button" class="px-2 py-1 rounded bg-red-600 text-white text-xs remove-detail-row">Hapus</button>
                </td>
            </tr>
        `;
    }

    function addDetailRow(detail = {}) {
        detailsBody.insertAdjacentHTML('beforeend', detailRowTemplate(currentIndex, detail));
        currentIndex++;
    }

    addDetailRowButton.addEventListener('click', () => addDetailRow({}));

    detailsBody.addEventListener('click', (event) => {
        if (event.target.classList.contains('remove-detail-row')) {
            event.target.closest('tr').remove();
        }
    });

    if (initialDetails.length > 0) {
        initialDetails.forEach((detail) => addDetailRow(detail));
    } else {
        addDetailRow({});
    }
</script>
