-- Pembaruan data kelurahan dari PODES 2026 (BPS) dan
-- Kecamatan Muaradua Dalam Angka 2026 (jumlah penduduk, Tabel 3.1).
-- Hanya mengubah isian Profil Kelurahan tahun 2026 dan kolom desa
-- penduduk_total / jumlah_rt / jumlah_rw. Aman dijalankan ulang.
SET NAMES utf8mb4;
START TRANSACTION;

-- kisau
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'kisau' AND k.tahun = 2026 AND n.kode = 'b4_paud_tk';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '1' WHERE d.slug = 'kisau' AND k.tahun = 2026 AND n.kode = 'b4_sd_mi';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'kisau' AND k.tahun = 2026 AND n.kode = 'b4_smp_mts';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'kisau' AND k.tahun = 2026 AND n.kode = 'b4_sma_smk';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'kisau' AND k.tahun = 2026 AND n.kode = 'b4_akademi';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'kisau' AND k.tahun = 2026 AND n.kode = 'b5_rumah_sakit';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'kisau' AND k.tahun = 2026 AND n.kode = 'b5_puskesmas';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'kisau' AND k.tahun = 2026 AND n.kode = 'b5_poliklinik';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'kisau' AND k.tahun = 2026 AND n.kode = 'b5_praktek_dokter';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'kisau' AND k.tahun = 2026 AND n.kode = 'b5_apotek';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'kisau' AND k.tahun = 2026 AND n.kode = 'b5_rumah_bersalin';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '4' WHERE d.slug = 'kisau' AND k.tahun = 2026 AND n.kode = 'b5_praktek_bidan';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'kisau' AND k.tahun = 2026 AND n.kode = 'b5_poskesdes';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'kisau' AND k.tahun = 2026 AND n.kode = 'b5_pustu';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'kisau' AND k.tahun = 2026 AND n.kode = 'b5_toko_obat';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '13' WHERE d.slug = 'kisau' AND k.tahun = 2026 AND n.kode = 'b6_rt';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '8' WHERE d.slug = 'kisau' AND k.tahun = 2026 AND n.kode = 'b6_jml_dusun';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = 'Tidak' WHERE d.slug = 'kisau' AND k.tahun = 2026 AND n.kode = 'b7_transportasi_umum';
UPDATE desa SET penduduk_total = 3955, jumlah_rt = 13, jumlah_rw = 8 WHERE slug = 'kisau';

-- batu-belang-jaya
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '2' WHERE d.slug = 'batu-belang-jaya' AND k.tahun = 2026 AND n.kode = 'b4_paud_tk';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '2' WHERE d.slug = 'batu-belang-jaya' AND k.tahun = 2026 AND n.kode = 'b4_sd_mi';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '1' WHERE d.slug = 'batu-belang-jaya' AND k.tahun = 2026 AND n.kode = 'b4_smp_mts';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '4' WHERE d.slug = 'batu-belang-jaya' AND k.tahun = 2026 AND n.kode = 'b4_sma_smk';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'batu-belang-jaya' AND k.tahun = 2026 AND n.kode = 'b4_akademi';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'batu-belang-jaya' AND k.tahun = 2026 AND n.kode = 'b5_rumah_sakit';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'batu-belang-jaya' AND k.tahun = 2026 AND n.kode = 'b5_puskesmas';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'batu-belang-jaya' AND k.tahun = 2026 AND n.kode = 'b5_poliklinik';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '6' WHERE d.slug = 'batu-belang-jaya' AND k.tahun = 2026 AND n.kode = 'b5_praktek_dokter';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '4' WHERE d.slug = 'batu-belang-jaya' AND k.tahun = 2026 AND n.kode = 'b5_apotek';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'batu-belang-jaya' AND k.tahun = 2026 AND n.kode = 'b5_rumah_bersalin';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '8' WHERE d.slug = 'batu-belang-jaya' AND k.tahun = 2026 AND n.kode = 'b5_praktek_bidan';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'batu-belang-jaya' AND k.tahun = 2026 AND n.kode = 'b5_poskesdes';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'batu-belang-jaya' AND k.tahun = 2026 AND n.kode = 'b5_pustu';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '1' WHERE d.slug = 'batu-belang-jaya' AND k.tahun = 2026 AND n.kode = 'b5_toko_obat';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '27' WHERE d.slug = 'batu-belang-jaya' AND k.tahun = 2026 AND n.kode = 'b6_rt';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '11' WHERE d.slug = 'batu-belang-jaya' AND k.tahun = 2026 AND n.kode = 'b6_jml_dusun';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = 'Tidak' WHERE d.slug = 'batu-belang-jaya' AND k.tahun = 2026 AND n.kode = 'b7_transportasi_umum';
UPDATE desa SET penduduk_total = 8146, jumlah_rt = 27, jumlah_rw = 11 WHERE slug = 'batu-belang-jaya';

-- bumi-agung
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '1' WHERE d.slug = 'bumi-agung' AND k.tahun = 2026 AND n.kode = 'b4_paud_tk';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '5' WHERE d.slug = 'bumi-agung' AND k.tahun = 2026 AND n.kode = 'b4_sd_mi';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '2' WHERE d.slug = 'bumi-agung' AND k.tahun = 2026 AND n.kode = 'b4_smp_mts';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'bumi-agung' AND k.tahun = 2026 AND n.kode = 'b4_sma_smk';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'bumi-agung' AND k.tahun = 2026 AND n.kode = 'b4_akademi';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'bumi-agung' AND k.tahun = 2026 AND n.kode = 'b5_rumah_sakit';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'bumi-agung' AND k.tahun = 2026 AND n.kode = 'b5_puskesmas';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '4' WHERE d.slug = 'bumi-agung' AND k.tahun = 2026 AND n.kode = 'b5_poliklinik';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '1' WHERE d.slug = 'bumi-agung' AND k.tahun = 2026 AND n.kode = 'b5_praktek_dokter';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '1' WHERE d.slug = 'bumi-agung' AND k.tahun = 2026 AND n.kode = 'b5_apotek';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'bumi-agung' AND k.tahun = 2026 AND n.kode = 'b5_rumah_bersalin';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '4' WHERE d.slug = 'bumi-agung' AND k.tahun = 2026 AND n.kode = 'b5_praktek_bidan';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'bumi-agung' AND k.tahun = 2026 AND n.kode = 'b5_poskesdes';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'bumi-agung' AND k.tahun = 2026 AND n.kode = 'b5_pustu';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'bumi-agung' AND k.tahun = 2026 AND n.kode = 'b5_toko_obat';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '15' WHERE d.slug = 'bumi-agung' AND k.tahun = 2026 AND n.kode = 'b6_rt';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '10' WHERE d.slug = 'bumi-agung' AND k.tahun = 2026 AND n.kode = 'b6_jml_dusun';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = 'Ya' WHERE d.slug = 'bumi-agung' AND k.tahun = 2026 AND n.kode = 'b7_transportasi_umum';
UPDATE desa SET penduduk_total = 5919, jumlah_rt = 15, jumlah_rw = 10 WHERE slug = 'bumi-agung';

-- pancur-pungah
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'pancur-pungah' AND k.tahun = 2026 AND n.kode = 'b4_paud_tk';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '1' WHERE d.slug = 'pancur-pungah' AND k.tahun = 2026 AND n.kode = 'b4_sd_mi';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '1' WHERE d.slug = 'pancur-pungah' AND k.tahun = 2026 AND n.kode = 'b4_smp_mts';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '1' WHERE d.slug = 'pancur-pungah' AND k.tahun = 2026 AND n.kode = 'b4_sma_smk';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'pancur-pungah' AND k.tahun = 2026 AND n.kode = 'b4_akademi';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'pancur-pungah' AND k.tahun = 2026 AND n.kode = 'b5_rumah_sakit';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'pancur-pungah' AND k.tahun = 2026 AND n.kode = 'b5_puskesmas';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'pancur-pungah' AND k.tahun = 2026 AND n.kode = 'b5_poliklinik';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'pancur-pungah' AND k.tahun = 2026 AND n.kode = 'b5_praktek_dokter';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'pancur-pungah' AND k.tahun = 2026 AND n.kode = 'b5_apotek';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '1' WHERE d.slug = 'pancur-pungah' AND k.tahun = 2026 AND n.kode = 'b5_rumah_bersalin';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '3' WHERE d.slug = 'pancur-pungah' AND k.tahun = 2026 AND n.kode = 'b5_praktek_bidan';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'pancur-pungah' AND k.tahun = 2026 AND n.kode = 'b5_poskesdes';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'pancur-pungah' AND k.tahun = 2026 AND n.kode = 'b5_pustu';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'pancur-pungah' AND k.tahun = 2026 AND n.kode = 'b5_toko_obat';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '9' WHERE d.slug = 'pancur-pungah' AND k.tahun = 2026 AND n.kode = 'b6_rt';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '9' WHERE d.slug = 'pancur-pungah' AND k.tahun = 2026 AND n.kode = 'b6_jml_dusun';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = 'Ya' WHERE d.slug = 'pancur-pungah' AND k.tahun = 2026 AND n.kode = 'b7_transportasi_umum';
UPDATE desa SET penduduk_total = 4092, jumlah_rt = 9, jumlah_rw = 9 WHERE slug = 'pancur-pungah';

-- pasar-muaradua
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '5' WHERE d.slug = 'pasar-muaradua' AND k.tahun = 2026 AND n.kode = 'b4_paud_tk';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '6' WHERE d.slug = 'pasar-muaradua' AND k.tahun = 2026 AND n.kode = 'b4_sd_mi';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '1' WHERE d.slug = 'pasar-muaradua' AND k.tahun = 2026 AND n.kode = 'b4_smp_mts';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '1' WHERE d.slug = 'pasar-muaradua' AND k.tahun = 2026 AND n.kode = 'b4_sma_smk';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'pasar-muaradua' AND k.tahun = 2026 AND n.kode = 'b4_akademi';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'pasar-muaradua' AND k.tahun = 2026 AND n.kode = 'b5_rumah_sakit';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '1' WHERE d.slug = 'pasar-muaradua' AND k.tahun = 2026 AND n.kode = 'b5_puskesmas';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '1' WHERE d.slug = 'pasar-muaradua' AND k.tahun = 2026 AND n.kode = 'b5_poliklinik';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '1' WHERE d.slug = 'pasar-muaradua' AND k.tahun = 2026 AND n.kode = 'b5_praktek_dokter';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '4' WHERE d.slug = 'pasar-muaradua' AND k.tahun = 2026 AND n.kode = 'b5_apotek';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'pasar-muaradua' AND k.tahun = 2026 AND n.kode = 'b5_rumah_bersalin';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '8' WHERE d.slug = 'pasar-muaradua' AND k.tahun = 2026 AND n.kode = 'b5_praktek_bidan';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'pasar-muaradua' AND k.tahun = 2026 AND n.kode = 'b5_poskesdes';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '0' WHERE d.slug = 'pasar-muaradua' AND k.tahun = 2026 AND n.kode = 'b5_pustu';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '2' WHERE d.slug = 'pasar-muaradua' AND k.tahun = 2026 AND n.kode = 'b5_toko_obat';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '43' WHERE d.slug = 'pasar-muaradua' AND k.tahun = 2026 AND n.kode = 'b6_rt';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = '12' WHERE d.slug = 'pasar-muaradua' AND k.tahun = 2026 AND n.kode = 'b6_jml_dusun';
UPDATE kuesioner_nilai n JOIN kuesioner k ON k.id = n.kuesioner_id JOIN desa d ON d.id = k.desa_id SET n.nilai = 'Ya' WHERE d.slug = 'pasar-muaradua' AND k.tahun = 2026 AND n.kode = 'b7_transportasi_umum';
UPDATE desa SET penduduk_total = 12957, jumlah_rt = 43, jumlah_rw = 12 WHERE slug = 'pasar-muaradua';

COMMIT;
