let index = 0;
const daftarPesanan = document.getElementById('daftar-pesanan');
const tabelPesanan = document.getElementById('tabel-pesanan');

// Daftar harga per bagian ayam
const hargaPerKg = {
    "Dada": 40000,
    "Paha": 38000,
    "Sayap": 36000,
    "Kepala": 15000,
    "Kaki": 12000
};

function tambahPesanan() {
    const bagianId = `bagian_${index}`;
    const beratId = `berat_${index}`;
    const subtotalId = `subtotal_${index}`;

    // Tambah input ke form
    const row = document.createElement('div');
    row.classList.add('flex', 'gap-4', 'items-end');

    row.innerHTML = `
        <div class="flex-1">
            <label class="text-gray-600 text-sm">Bagian:</label>
            <select name="bagian[]" id="${bagianId}" class="w-full border rounded px-2 py-1" onchange="hitungSubtotal(${index})">
                ${Object.keys(hargaPerKg).map(b => `<option value="${b}">${b}</option>`).join('')}
            </select>
        </div>
        <div class="flex-1">
            <label class="text-gray-600 text-sm">Berat (kg):</label>
            <input type="number" name="berat[]" id="${beratId}" step="0.1" min="0.1" required
                class="w-full border rounded px-2 py-1" oninput="hitungSubtotal(${index})">
        </div>
        <div class="flex-1">
            <label class="text-gray-600 text-sm">Subtotal:</label>
            <input type="text" name="subtotal[]" id="${subtotalId}" readonly
                class="w-full border rounded px-2 py-1 bg-gray-100 text-gray-700">
        </div>
    `;
    daftarPesanan.appendChild(row);

    // Tambah baris di tabel ringkasan
    const rowTable = document.createElement('tr');
    rowTable.innerHTML = `
        <td class="px-4 py-2" id="rekap_${bagianId}"></td>
        <td class="px-4 py-2" id="rekap_${beratId}"></td>
        <td class="px-4 py-2" id="rekap_${subtotalId}"></td>
    `;
    tabelPesanan.appendChild(rowTable);

    index++;
}

function hitungSubtotal(i) {
    const bagian = document.getElementById(`bagian_${i}`).value;
    const berat = parseFloat(document.getElementById(`berat_${i}`).value) || 0;
    const harga = hargaPerKg[bagian];
    const subtotal = berat * harga;

    document.getElementById(`subtotal_${i}`).value = subtotal.toLocaleString('id-ID');

    // Update tabel rekap
    document.getElementById(`rekap_bagian_${i}`)?.remove();
    document.getElementById(`rekap_berat_${i}`)?.remove();
    document.getElementById(`rekap_subtotal_${i}`)?.remove();

    document.getElementById(`rekap_bagian_${i}`)?.remove;
    document.getElementById(`rekap_bagian_${i}`)?.remove;
    document.getElementById(`rekap_subtotal_${i}`)?.remove;

    document.getElementById(`rekap_bagian_${i}`)?.remove;

    document.getElementById(`rekap_bagian_${i}`)?.remove;
    document.getElementById(`rekap_bagian_${i}`)?.remove;

    document.getElementById(`rekap_bagian_${i}`)?.remove;

    document.getElementById(`rekap_bagian_${i}`)?.remove;
    document.getElementById(`rekap_bagian_${i}`)?.remove;

    document.getElementById(`rekap_bagian_${i}`)?.remove;
    document.getElementById(`rekap_bagian_${i}`)?.remove;

    // Tambah/update isi tabel ringkasan
    document.getElementById(`rekap_bagian_${i}`)?.remove;
    document.getElementById(`rekap_${'bagian_' + i}`).textContent = bagian;
    document.getElementById(`rekap_${'berat_' + i}`).textContent = berat + ' kg';
    document.getElementById(`rekap_${'subtotal_' + i}`).textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
}
