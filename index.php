<?php
session_start();

// Tangkap parameter dari URL dengan sanitasi tambahan
$page = isset($_GET['page']) ? basename($_GET['page']) : null;

// Definisi folder yang diperbolehkan
$folders = ['views', 'report', 'cppt','myproject','awal_medis', 'awal_keperawatan_neonatus', 'resume', 'billing', 'bpjs', 'bridging','rl'];

// Daftar halaman yang diperbolehkan (Whitelist)
$allowed_pages = [
    'views' => ['home', 'about', 'sidebar'],
    'report' => ['contact', 'services', 'anak', 'ekg', 'igd', 'dewasa', 'cari_regis', 'cppt_ralan', 'periksa_ralan', 'igd_report'],
    'cppt' => ['cppt_ralan', 'pasien_ranap', 'perawatan_ranap', 'periksa_ralan', 'perawatan_ranap_single','pasien_ranap_single','cppt_null', 'cppt_salah_tanggal'],
    'awal_medis' => ['pasien_ranap_medis'],
    'myproject' => ['pdf', 'pdf_awal_medis'],
    'awal_keperawatan_neonatus' => ['awal_kep_neonatus'],
    'resume' => ['resume_ranap'],
    'billing' => [
        'bil_ralan','bil_ralan_umum','detail_obat_ralan','detail_obat_ralan_umum',
        'bil_ranap_umum', 'detail_bill_ranap_umum',
        'bil_ranap_bpjs', 'detail_bill_ranap_bpjs'
    ],
    'bpjs' => ['task', 'kirimTask', 'task_1', 'report'],
    'bridging' => [
        'post_obat', 'proses_post_obat', 'post_mcu', 'proses_post_mcu',
        'data_kunjungan', 'data_mcu', 'data_obat', 'proses_del_obat',
        'put_rujukan', 'proses_put_rujukan', 'get_obat_bynokunjungan',
        'data_obat_pcare_lokal', 'hapus_obat_lokal', 'proses_del_mcu',
        'proses_update_mcu'
    ],
    'rl'=> ['rl1', 'rl2', 'rl3', 'rl4'],
];

// Menentukan lokasi file yang valid
$file_found = false;
$file_path = '';
$current_folder = '';

// Cari file berdasarkan folder dan halaman yang diperbolehkan
foreach ($folders as $folder) {
    if (isset($allowed_pages[$folder]) && in_array($page, $allowed_pages[$folder])) {
        $file_path = "$folder/$page.php";
        if (is_readable($file_path)) {
            $file_found = true;
            $current_folder = $folder;
            break;
        }
    }
}

// Jika file ditemukan, tampilkan halaman
if ($file_found) {

    // Halaman tertentu yang tidak perlu menampilkan sidebar
    $no_sidebar_pages = [
        
        ['folder' => 'bridging', 'page' => 'hapus_obat_lokal'],
        ['folder' => 'bridging', 'page' => 'proses_del_obat'],
        ['folder' => 'bridging', 'page' => 'proses_del_mcu'],
        ['folder' => 'bridging', 'page' => 'proses_post_mcu'],
        ['folder' => 'bridging', 'page' => 'proses_update_mcu'],
    ];

    $show_sidebar = true;

    // Cek apakah halaman termasuk dalam pengecualian sidebar
    foreach ($no_sidebar_pages as $entry) {
        if ($entry['folder'] === $current_folder && $entry['page'] === $page) {
            $show_sidebar = false;
            break;
        }
    }

    // Tampilkan sesuai kondisi
    if ($show_sidebar) {
        include 'views/sidebar.php';
    }

    include $file_path;

} else {
    http_response_code(404);
    echo "<h2 style='text-align:center; color:red;'>404 - Page Not Found</h2>";
}
?>
