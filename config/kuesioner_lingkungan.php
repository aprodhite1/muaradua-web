<?php
/**
 * config/kuesioner_lingkungan.php
 * Definisi pertanyaan kuesioner Pendataan Potensi Tingkat Lingkungan.
 *
 * Tipe field:
 *   text | number | phone | date | select | textarea | yesno | checkbox_group
 * Key khusus:
 *   'sub'         => header sub-seksi
 *   'readonly'    => tampil sebagai teks, tidak bisa diedit
 *   'default'     => nilai default (biasanya untuk readonly)
 *   'conditional' => 'kode_field:NilaiPemicu' &#8212; tampil hanya jika field tersebut = nilai
 *   'opsi'        => array opsi untuk select / checkbox_group
 */
return [

  // &#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;
  'BLOK I &#8212; KETERANGAN TEMPAT' => [
    ['kode'=>'bl1_provinsi',    'label'=>'Provinsi',           'tipe'=>'text', 'readonly'=>true, 'default'=>'Sumatera Selatan'],
    ['kode'=>'bl1_kabupaten',   'label'=>'Kabupaten',          'tipe'=>'text', 'readonly'=>true, 'default'=>'Ogan Komering Ulu Selatan'],
    ['kode'=>'bl1_kecamatan',   'label'=>'Kecamatan',          'tipe'=>'text', 'readonly'=>true, 'default'=>'Muaradua'],
    ['kode'=>'bl1_kelurahan',   'label'=>'Kelurahan / Desa',   'tipe'=>'text'],
    ['kode'=>'bl1_lingkungan',  'label'=>'Dusun / Lingkungan', 'tipe'=>'text'],
  ],

  // &#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;
  'BLOK II &#8212; KETERANGAN PETUGAS' => [
    ['kode'=>'bl2_nama_agen',  'label'=>'Nama Agen Statistik',      'tipe'=>'text'],
    ['kode'=>'bl2_kode_agen',  'label'=>'Kode Agen Statistik',      'tipe'=>'text'],
    ['kode'=>'bl2_tanggal',    'label'=>'Tanggal / Bulan / Tahun',  'tipe'=>'date'],
    ['kode'=>'bl2_no_hp',      'label'=>'No. Handphone',            'tipe'=>'phone'],
  ],

  // &#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;
  'BLOK III &#8212; KEPENDUDUKAN' => [
    // Jenis kelamin & keluarga
    ['kode'=>'bl3_laki',         'label'=>'Laki-laki',      'tipe'=>'number', 'sub'=>'Jumlah Penduduk Berdasarkan Jenis Kelamin dan Jumlah Keluarga'],
    ['kode'=>'bl3_perempuan',    'label'=>'Perempuan',      'tipe'=>'number'],
    ['kode'=>'bl3_keluarga',     'label'=>'Keluarga (KK)',  'tipe'=>'number'],
    // Pekerjaan 15+
    ['kode'=>'bl3_asn',          'label'=>'ASN (PNS / PPPK)',       'tipe'=>'number', 'sub'=>'Jumlah Penduduk 15 Tahun ke Atas Berdasarkan Pekerjaan'],
    ['kode'=>'bl3_tni_polri',    'label'=>'TNI / Polri',            'tipe'=>'number'],
    ['kode'=>'bl3_wiraswasta',   'label'=>'Wiraswasta',              'tipe'=>'number'],
    ['kode'=>'bl3_paramedis',    'label'=>'Paramedis',               'tipe'=>'number'],
    ['kode'=>'bl3_petani',       'label'=>'Petani / Peternak',       'tipe'=>'number'],
    ['kode'=>'bl3_pensiunan',    'label'=>'Pensiunan',               'tipe'=>'number'],
    ['kode'=>'bl3_pekerja_lepas','label'=>'Pekerja Lepas',           'tipe'=>'number'],
    ['kode'=>'bl3_nelayan',      'label'=>'Nelayan',                 'tipe'=>'number'],
    ['kode'=>'bl3_pedagang',     'label'=>'Pedagang',                'tipe'=>'number'],
    ['kode'=>'bl3_swasta',       'label'=>'Pegawai Swasta',          'tipe'=>'number'],
    ['kode'=>'bl3_guru_honor',   'label'=>'Guru Honor / PPPK PW',    'tipe'=>'number'],
    ['kode'=>'bl3_pppk_teknis',  'label'=>'PPPK PW Teknis',          'tipe'=>'number'],
    ['kode'=>'bl3_lainnya_kerja','label'=>'Lainnya (sebutkan)',       'tipe'=>'text'],
    // Agama
    ['kode'=>'bl3_islam',        'label'=>'Islam',   'tipe'=>'number', 'sub'=>'Jumlah Penduduk Berdasarkan Agama'],
    ['kode'=>'bl3_kristen',      'label'=>'Kristen', 'tipe'=>'number'],
    ['kode'=>'bl3_katolik',      'label'=>'Katolik', 'tipe'=>'number'],
    ['kode'=>'bl3_hindu',        'label'=>'Hindu',   'tipe'=>'number'],
    ['kode'=>'bl3_budha',        'label'=>'Buddha',  'tipe'=>'number'],
    ['kode'=>'bl3_agama_lain',   'label'=>'Lainnya', 'tipe'=>'number'],
    // Listrik
    ['kode'=>'bl3_listrik_pln',    'label'=>'Listrik PLN',           'tipe'=>'number', 'sub'=>'Jumlah Keluarga Menurut Penggunaan Listrik'],
    ['kode'=>'bl3_listrik_nonpln', 'label'=>'Listrik Non-PLN',       'tipe'=>'number'],
    ['kode'=>'bl3_non_listrik',    'label'=>'Bukan Pengguna Listrik', 'tipe'=>'number'],
  ],

  // &#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;
  'BLOK IV &#8212; TEMPAT IBADAH DAN PENYANDANG DISABILITAS' => [
    ['kode'=>'bl4_mesjid',      'label'=>'Masjid',                    'tipe'=>'number', 'sub'=>'Jumlah Tempat Ibadah'],
    ['kode'=>'bl4_mushola',     'label'=>'Mushola / Surau / Langgar', 'tipe'=>'number'],
    ['kode'=>'bl4_gereja_kris', 'label'=>'Gereja Kristen',            'tipe'=>'number'],
    ['kode'=>'bl4_gereja_kat',  'label'=>'Gereja Katolik',            'tipe'=>'number'],
    ['kode'=>'bl4_pura',        'label'=>'Pura',                      'tipe'=>'number'],
    ['kode'=>'bl4_wihara',      'label'=>'Wihara',                    'tipe'=>'number'],
    ['kode'=>'bl4_kelenteng',   'label'=>'Kelenteng',                 'tipe'=>'number'],
    ['kode'=>'bl4_ibadah_lain', 'label'=>'Lainnya',                   'tipe'=>'number'],
    ['kode'=>'bl4_disabilitas', 'label'=>'Jumlah Penyandang Disabilitas', 'tipe'=>'number', 'sub'=>'Penyandang Disabilitas'],
  ],

  // &#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;
  'BLOK V &#8212; OLAHRAGA DAN HIBURAN' => [
    ['kode'=>'bl5_sepakbola', 'label'=>'Sepak Bola',     'tipe'=>'number', 'sub'=>'Jumlah Fasilitas / Lapangan Olahraga'],
    ['kode'=>'bl5_voli',      'label'=>'Bola Voli',      'tipe'=>'number'],
    ['kode'=>'bl5_badminton', 'label'=>'Bulu Tangkis',   'tipe'=>'number'],
    ['kode'=>'bl5_basket',    'label'=>'Bola Basket',    'tipe'=>'number'],
    ['kode'=>'bl5_tenis_lap', 'label'=>'Tenis Lapangan', 'tipe'=>'number'],
    ['kode'=>'bl5_tenis_meja','label'=>'Tenis Meja',     'tipe'=>'number'],
    ['kode'=>'bl5_futsal',    'label'=>'Futsal',         'tipe'=>'number'],
    ['kode'=>'bl5_renang',    'label'=>'Renang',         'tipe'=>'number'],
    ['kode'=>'bl5_beladiri',  'label'=>'Beladiri',       'tipe'=>'number'],
    ['kode'=>'bl5_bilyard',   'label'=>'Biliar',         'tipe'=>'number'],
    ['kode'=>'bl5_or_lain',   'label'=>'Lainnya',        'tipe'=>'number'],
  ],

  // &#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;
  'BLOK VI &#8212; KONDISI JALAN DAN DRAINASE' => [
    // Permasalahan
    ['kode'=>'bl6_masalah',     'label'=>'Permasalahan Lingkungan yang Terjadi (centang yang sesuai)',
      'tipe'=>'checkbox_group', 'sub'=>'Permasalahan Lingkungan',
      'opsi'=>['Banjir','Jalan Rusak','Lainnya']],
    // Jalan
    ['kode'=>'bl6_jenis_jalan',   'label'=>'Jenis Jalan Terluas (pilih salah satu)',
      'tipe'=>'select', 'sub'=>'Kondisi Jalan', 'opsi'=>['Tanah','Kerikil','Aspal','Beton']],
    ['kode'=>'bl6_kondisi_jalan', 'label'=>'Kondisi Jalan (pilih salah satu)',
      'tipe'=>'select', 'opsi'=>['Baik','Rusak Ringan','Rusak Berat']],
    ['kode'=>'bl6_tergenang',     'label'=>'Apakah jalan sering tergenang air?', 'tipe'=>'yesno'],
    ['kode'=>'bl6_jalan_baru',    'label'=>'Apakah diperlukan pembangunan jalan baru?', 'tipe'=>'yesno'],
    ['kode'=>'bl6_jalan_baru_m',  'label'=>'&#8627; Jika iya &#8212; usulan panjang pembangunan jalan baru (meter)',
      'tipe'=>'number', 'conditional'=>'bl6_jalan_baru:Ya'],
    ['kode'=>'bl6_perbaikan_jalan',  'label'=>'Apakah diperlukan perbaikan jalan?', 'tipe'=>'yesno'],
    ['kode'=>'bl6_perbaikan_jalan_m','label'=>'&#8627; Jika iya &#8212; usulan panjang perbaikan jalan (meter)',
      'tipe'=>'number', 'conditional'=>'bl6_perbaikan_jalan:Ya'],
    // Drainase
    ['kode'=>'bl6_drainase',      'label'=>'Apakah terdapat drainase (got / siring)?',
      'tipe'=>'select', 'sub'=>'Drainase',
      'opsi'=>['Tidak Ada','Ada (Kondisi Baik)','Ada (Kondisi Rusak / Terlambat)']],
    ['kode'=>'bl6_drainase_baru',   'label'=>'Apakah diperlukan pembangunan drainase baru?', 'tipe'=>'yesno'],
    ['kode'=>'bl6_drainase_baru_m', 'label'=>'&#8627; Jika iya &#8212; usulan panjang pembangunan drainase baru (meter)',
      'tipe'=>'number', 'conditional'=>'bl6_drainase_baru:Ya'],
    ['kode'=>'bl6_perbaikan_drainase',  'label'=>'Apakah diperlukan perbaikan drainase?', 'tipe'=>'yesno'],
    ['kode'=>'bl6_perbaikan_drainase_m','label'=>'&#8627; Jika iya &#8212; usulan panjang perbaikan drainase (meter)',
      'tipe'=>'number', 'conditional'=>'bl6_perbaikan_drainase:Ya'],
  ],
];
