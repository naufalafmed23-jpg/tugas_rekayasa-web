<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk;

class produkseeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['EDC-001', 'PAX A920 Pro Smart POS', 'PAX Technology', '4G LTE, WiFi, Bluetooth, NFC', 3250000, 15, 'Layar sentuh 5.5 inci, Android 10, scanner QRIS & barcode, printer thermal.', 'images/edc/edc1.jpg'],
            ['EDC-002', 'Ingenico Move 2500', 'Ingenico', '4G, WiFi, NFC Contactless', 2400000, 20, 'Sertifikasi PCI PTS 5.x, mendukung kartu chip EMV, magnetic stripe, dan tap NFC.', 'images/edc/edc2.jpg'],
            ['EDC-003', 'Verifone V240m Wireless', 'Verifone', '4G LTE, WiFi, Bluetooth', 2650000, 12, 'Layar warna 3.5 inci, prosesor cepat, printer thermal 58mm.', 'images/edc/edc3.jpg'],
            ['EDC-004', 'Sunmi P2 Lite Smart EDC', 'Sunmi', '4G, Dual-Band WiFi, NFC', 2150000, 25, 'Desain tipis ergonomis, kamera auto-focus untuk scan QRIS.', 'images/edc/edc4.jpg'],
            ['EDC-005', 'Newland N910 Android POS', 'Newland', '4G, WiFi, Bluetooth, GPS', 2890000, 10, 'Layar 5 inci IPS, baterai tahan lama untuk operasional kasir.', 'images/edc/edc5.jpg'],
            ['EDC-006', 'Ingenico Desk 3500', 'Ingenico', 'Ethernet LAN, Dial-Up', 1950000, 18, 'Terminal meja kasir (countertop) stabil untuk ritel dan minimarket.', 'images/edc/edc6.jpg'],
            ['EDC-007', 'PAX S800 Countertop', 'PAX Technology', 'Ethernet LAN, RS232, Dial-Up', 1800000, 14, 'Keyboard ergonomis dengan pelindung PIN dan cetak struk cepat.', 'images/edc/edc7.jpg'],
            ['EDC-008', 'Nexgo N5 Smart Terminal', 'Nexgo', '4G, WiFi, Bluetooth, NFC', 2750000, 9, 'Mendukung pembayaran kartu debit, kredit, e-wallet, dan QRIS.', 'images/edc/edc8.jpg'],
            ['EDC-009', 'Verifone VX520 Color', 'Verifone', 'Ethernet LAN, Dial-Up', 1750000, 22, 'Mesin EDC meja kasir tahan banting untuk transaksi volume tinggi.', 'images/edc/edc9.jpg'],
            ['EDC-010', 'PAX D200 Mini mPOS', 'PAX Technology', 'Bluetooth 4.0, Micro USB', 950000, 30, 'Perangkat mPOS ringkas untuk transaksi chip & PIN dan NFC.', 'images/edc/edc10.jpg'],
        ];

        foreach ($data as $item) {
            Produk::create([
                'kode_edc' => $item[0],
                'nama_edc' => $item[1],
                'merk' => $item[2],
                'koneksi' => $item[3],
                'harga' => $item[4],
                'stok' => $item[5],
                'spesifikasi' => $item[6],
                'image' => $item[7],
            ]);
        }
    }
}