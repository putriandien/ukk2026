<?php

use App\Models\LogAktivitasModel;

function logAktivitas($aktivitas, $keterangan = null)
{
    // Pastikan user login
    if (!session()->get('id_user')) {
        return;
    }

    try {
        $logModel = new LogAktivitasModel();

        $result = $logModel->insert([
            'id_user'    => session()->get('id_user'),
            'aktivitas'  => $aktivitas,
            'keterangan' => $keterangan,
        ]);

        // Jika insert gagal, log error (opsional)
        if (!$result) {
            log_message('error', 'Gagal menyimpan log aktivitas: ' . json_encode($logModel->errors()));
        }
    } catch (\Exception $e) {
        // Log error jika terjadi exception
        log_message('error', 'Error saat menyimpan log aktivitas: ' . $e->getMessage());
    }
}
