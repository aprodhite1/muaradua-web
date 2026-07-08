<?php
/**
 * config/kuesioner_soal.php
 * Definisi pertanyaan kuesioner desa &#8212; struktur 7 Blok.
 *
 * Key khusus per item:
 *   'sub'      => string  : sub-section header (garis pembagi dalam blok)
 *   'readonly' => true    : field hanya tampil sebagai teks, tidak bisa diedit
 *   'default'  => string  : nilai default yang diisi otomatis (untuk field readonly)
 *   'tipe'     : text | number | select | textarea | date | phone
 *   'opsi'     : array opsi untuk tipe 'select'
 */

return [

  // &#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;
  'BLOK I &#8212; KETERANGAN TEMPAT' => [
    ['kode'=>'b1_provinsi',   'label'=>'Provinsi',   'tipe'=>'text', 'readonly'=>true, 'default'=>'Sumatera Selatan'],
    ['kode'=>'b1_kabupaten',  'label'=>'Kabupaten',  'tipe'=>'text', 'readonly'=>true, 'default'=>'Ogan Komering Ulu Selatan'],
    ['kode'=>'b1_kecamatan',  'label'=>'Kecamatan',  'tipe'=>'text', 'readonly'=>true, 'default'=>'Muaradua'],
    ['kode'=>'b1_kelurahan',  'label'=>'Kelurahan / Desa', 'tipe'=>'text'],
  ],

  // &#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;
  'BLOK II &#8212; KETERANGAN PETUGAS' => [
    ['kode'=>'b2_nama_agen',   'label'=>'Nama Agen Statistik',      'tipe'=>'text'],
    ['kode'=>'b2_kode_agen',   'label'=>'Kode Agen Statistik',      'tipe'=>'text'],
    ['kode'=>'b2_tanggal',     'label'=>'Tanggal / Bulan / Tahun',  'tipe'=>'date'],
    ['kode'=>'b2_no_hp',       'label'=>'No. Handphone',            'tipe'=>'phone'],
  ],

  // &#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;
  'BLOK III &#8212; GEOGRAFI' => [
    ['kode'=>'b3_luas_wilayah', 'label'=>'Luas Wilayah (km&#178;)',  'tipe'=>'number'],
    // Letak geografis / batas wilayah
    ['kode'=>'b3_batas_utara',   'label'=>'Batas Utara',   'tipe'=>'text', 'sub'=>'Letak Geografis / Batas Wilayah'],
    ['kode'=>'b3_batas_selatan', 'label'=>'Batas Selatan', 'tipe'=>'text'],
    ['kode'=>'b3_batas_barat',   'label'=>'Batas Barat',   'tipe'=>'text'],
    ['kode'=>'b3_batas_timur',   'label'=>'Batas Timur',   'tipe'=>'text'],
  ],

  // &#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;
  'BLOK IV &#8212; PENDIDIKAN' => [
    ['kode'=>'b4_paud_tk',      'label'=>'PAUD / TK / RA / BA',          'tipe'=>'number', 'sub'=>'Jumlah Sarana Pendidikan'],
    ['kode'=>'b4_sd_mi',        'label'=>'SD / MI',                       'tipe'=>'number'],
    ['kode'=>'b4_smp_mts',      'label'=>'SMP / MTs',                     'tipe'=>'number'],
    ['kode'=>'b4_sma_smk',      'label'=>'SMA / MA / SMK',                'tipe'=>'number'],
    ['kode'=>'b4_akademi',      'label'=>'Akademi / Perguruan Tinggi',    'tipe'=>'number'],
    ['kode'=>'b4_slb',          'label'=>'SLDB / SMPLB / SMALB',          'tipe'=>'number'],
    ['kode'=>'b4_pesantren',    'label'=>'Pondok Pesantren',              'tipe'=>'number'],
    ['kode'=>'b4_madrasah',     'label'=>'Madrasah Diniyah',              'tipe'=>'number'],
  ],

  // &#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;
  'BLOK V &#8212; KESEHATAN' => [
    // Sarana kesehatan
    ['kode'=>'b5_rumah_sakit',    'label'=>'Rumah Sakit',                     'tipe'=>'number', 'sub'=>'Jumlah Sarana Kesehatan di Kelurahan'],
    ['kode'=>'b5_puskesmas',      'label'=>'Puskesmas',                        'tipe'=>'number'],
    ['kode'=>'b5_poliklinik',     'label'=>'Poliklinik / Balai Pengobatan',    'tipe'=>'number'],
    ['kode'=>'b5_praktek_dokter', 'label'=>'Tempat Praktik Dokter',            'tipe'=>'number'],
    ['kode'=>'b5_apotek',         'label'=>'Apotek',                           'tipe'=>'number'],
    ['kode'=>'b5_rumah_bersalin', 'label'=>'Rumah Bersalin',                   'tipe'=>'number'],
    ['kode'=>'b5_praktek_bidan',  'label'=>'Tempat Praktik Bidan',             'tipe'=>'number'],
    ['kode'=>'b5_poskesdes',      'label'=>'Poskesdes',                        'tipe'=>'number'],
    ['kode'=>'b5_pustu',          'label'=>'Puskesmas Pembantu',               'tipe'=>'number'],
    ['kode'=>'b5_toko_obat',      'label'=>'Toko Khusus Obat / Jamu',          'tipe'=>'number'],
    // Data kesehatan
    ['kode'=>'b5_gizi_buruk',     'label'=>'Jumlah Balita Penderita Gizi Buruk',              'tipe'=>'number', 'sub'=>'Data Kesehatan'],
    ['kode'=>'b5_jaminan_kes',    'label'=>'Jumlah Penduduk yang Memiliki Jaminan Kesehatan', 'tipe'=>'number'],
  ],

  // &#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;
  'BLOK VI &#8212; PEMERINTAHAN' => [
    // Perangkat kelurahan
    ['kode'=>'b6_sekretaris',  'label'=>'Sekretaris',          'tipe'=>'number', 'sub'=>'Jumlah Perangkat Kelurahan'],
    ['kode'=>'b6_kaur',        'label'=>'Kaur',                'tipe'=>'number'],
    ['kode'=>'b6_kasi',        'label'=>'Kasi',                'tipe'=>'number'],
    ['kode'=>'b6_kaling',      'label'=>'Kaling',              'tipe'=>'number'],
    ['kode'=>'b6_rt',          'label'=>'RT',                  'tipe'=>'number'],
    // Lingkungan
    ['kode'=>'b6_jml_dusun',   'label'=>'Jumlah Dusun / Lingkungan', 'tipe'=>'number', 'sub'=>'Lingkungan'],
  ],

  // &#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;&#9472;
  'BLOK VII &#8212; EKONOMI' => [
    ['kode'=>'b7_transportasi_umum', 'label'=>'Apakah ada transportasi umum di desa (ojek/taksi/dll)?',
      'tipe'=>'select', 'opsi'=>['Ya', 'Tidak']],
    ['kode'=>'b7_aset_produksi', 'label'=>'Jumlah Penduduk yang Memiliki Aset Sarana Produksi (pabrik, traktor, mesin pengolahan, dll)',
      'tipe'=>'number'],
  ],

];
