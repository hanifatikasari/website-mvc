<?php
require_once 'app/models/Laporan.php';

class LaporanController {

    public function index()
    {
        $tgl_awal  = $_GET['tgl_awal']  ?? date('Y-m-01');
        $tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-d');

        $model = new Laporan();
        $data  = $model->getPenjualan($tgl_awal, $tgl_akhir);
        $total = $model->getTotal($tgl_awal, $tgl_akhir);

        require 'app/views/laporan/penjualan.php';
    }

    public function cetak()
{
    $tgl_awal  = $_GET['tgl_awal'] ?? date('Y-m-01');
    $tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-d');

    $model = new Laporan();
    $data  = $model->getPenjualan($tgl_awal, $tgl_akhir);
    $total = $model->getTotal($tgl_awal, $tgl_akhir);

    require 'app/views/laporan/penjualan_cetak.php';
}


    public function unduh()
    {
        require_once 'vendor/autoload.php';

        $tgl_awal  = $_GET['tgl_awal']  ?? date('Y-m-01');
        $tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-d');

        $model = new Laporan();
        $data  = $model->getPenjualan($tgl_awal, $tgl_akhir);
        $total = $model->getTotal($tgl_awal, $tgl_akhir);

        ob_start();
        require 'app/views/laporan/penjualan_cetak.php';
        $html = ob_get_clean();

        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("laporan-penjualan.pdf", ["Attachment" => true]);
    }
}
