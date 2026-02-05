<?php
include(app_path().'\FPDF\fpdf.php');
include(app_path().'\FPDF\exfpdf.php');
include(app_path().'\FPDF\easyTable.php');
use Carbon\Carbon;

$tanggalSurat = Carbon::parse($sppd->tgl_surat)
    ->locale('id')
    ->translatedFormat('d F Y');


// On Off Border
$border = 0;
// Path Gambar Logp
$path = public_path() . '/img/logo.png';
//PDF
$pdf = new exFPDF('P', 'mm', array(297,210));
// Set Judul
$pdf->SetTitle('SPPD - '.$sppd->no_surat."/".$sppd->tahun_surat." - ".$sppd->acara." - ".strtotime(now()));
//  Tambah Halaman
$pdf->AddPage();
// Font
$pdf->SetFont('Arial','B',12);
$pdf->image($path,15,12,16);
$pdf->Cell(0,2,'',$border,1);
$pdf->Cell(0,6,'PEMERINTAH KOTA PROBOLINGGO',$border,1,'C');
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,6,'SEKRETARIAT',$border,1,'C');
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,6,'DEWAN PERWAKILAN RAKYAT DAERAH',$border,1,'C');
$pdf->SetFont('Arial','B',8);
$pdf->Cell(0,4,'Jl. Suroyo No.27, Kota Probolinggo, Jawa Timur 67211',$border,1,'C');
$pdf->Cell(0,4,'Telepon (0335) 433326, Faksimile (0335) 433368',$border,1,'C');
$pdf->SetFont('Arial','B',7);
$pdf->Cell(0,4,'Laman setwan.probolinggokota.go.id, Pos-el sekretariatdprd@probolinggokota.go.id',$border,1,'C');
$pdf->SetFont('Arial','B',11);
$pdf->Cell(0,6,'_________________________________________________________________________________',$border,1,'C');


$pdf->Cell(0,6,'',$border,1,'C');
$pdf->SetFont('Arial','BU',15);
$pdf->Cell(0,6,'SURAT TUGAS',$border,1,'C');
$pdf->SetFont('Arial','',10);
$pdf->Cell(0,10,'Nomor : '.'000.1.2.2/ '.$sppd->no_surat.' /425.050/'.$sppd->tahun_surat,$border,1,'C');
$pdf->Cell(0,3,'',$border,1,'C');
$a = 1;
foreach ($sppd->dasar_surat as $sppd_data) {
    if ($a == 1) {
        $pdf->Cell(25,5,'Dasar     :',$border,0,'L');
        $pdf->Cell(5,5,$a++.'. ',$border,0,'R');
        $pdf->Multicell(155,5, 'Surat dari Ketua Komisi III DPRD Kota Probolinggo ke Pimpinan DPRD Kota Probolinggo  tanggal 18 Desember 2025  nomor : 132/Komisi III/XII/2025 Perihal : Pemberitahuan Pelaksanaan Studi Referensi Komisi III DPRD Kota Probolinggo;',$border,'J');
        $pdf->Cell(25,5,'',$border,0,'L');
        $pdf->Cell(5,5,$a++.'. ',$border,0,'R');
        $pdf->Multicell(155,5, 'Surat dari Pimpinan DPRD Kota Probolinggo kepada Ketua DPRD Kabupaten Malang tanggal 18 Desember 2025  nomor : 000.1.2/      /425.050/2025 Perihal : Pelaksanaan Studi Referensi Komisi III DPRD Kota Probolinggo;',$border,'J');
        $pdf->Cell(25,5,'',$border,0,'L');
        $pdf->Cell(5,5,$a++.'. ',$border,0,'R');
        $pdf->Multicell(155,5, 'Surat dari Pimpinan DPRD Kota Probolinggo kepada Ketua DPRD Kota Malang tanggal 18 Desember 2025  nomor : 000.1.2/      /425.050/2025 Perihal : Pelaksanaan Studi Referensi Komisi III DPRD Kota Probolinggo, dengan ini :',$border,'J');
        
    }else {
        $pdf->Cell(30,5,$a++.'. ',$border,0,'R');
        $pdf->Multicell(160,5, $sppd_data->dasar_surat ?? '',$border,'J');
    }
    $pdf->Cell(0,2,'',$border,1,'C');
}
$pdf->Cell(0,2,'',$border,1,'C');
$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,6,'MEMERINTAHKAN',$border,1,'C');
$pdf->Cell(0,4,'',$border,1,'C');
$pdf->SetFont('Arial','',10);

// $pdf->Cell(25,5,'Kepada  :',$border,0,'L');
// $pdf->Cell(5,5,': ',$border,0,'R');
// $pdf->Multicell(155,5, 'Nama-Nama ( Sebagaimana Terlampir',$border,'J');
        

$pdf->Cell(25,5,'Kepada  :',$border,0,'L');
$pdf->Cell(165,5,'Nama-Nama ( Sebagaimana Terlampir )',$border,1,'L');
$pdf->Cell(0,3,'',$border,1,'C');

// $a = 1;
// foreach ($sppd->acara as $sppd_data1) {
//     if ($a == 1) {
//         $pdf->Cell(25,5,'Dasar     :',$border,0,'L');
//         $pdf->Cell(5,5,$a++.'. ',$border,0,'R');
//         $pdf->Multicell(155,5,$sppd->acara,$border,'J');
//         $pdf->Cell(25,5,'',$border,0,'L');
//         $pdf->Cell(5,5,$a++.'. ',$border,0,'R');
//         $pdf->Multicell(155,5, 'Surat dari Pimpinan DPRD Kota Probolinggo kepada Ketua DPRD Kabupaten Malang tanggal 18 Desember 2025  nomor : 000.1.2/      /425.050/2025 Perihal : Pelaksanaan Studi Referensi Komisi III DPRD Kota Probolinggo;',$border,'J');
//         $pdf->Cell(25,5,'',$border,0,'L');
//         $pdf->Cell(5,5,$a++.'. ',$border,0,'R');
//         $pdf->Multicell(155,5, 'Surat dari Pimpinan DPRD Kota Probolinggo kepada Ketua DPRD Kota Malang tanggal 18 Desember 2025  nomor : 000.1.2/      /425.050/2025 Perihal : Pelaksanaan Studi Referensi Komisi III DPRD Kota Probolinggo, dengan ini :',$border,'J');
        
//     }else {
//         $pdf->Cell(30,5,$a++.'. ',$border,0,'R');
//         $pdf->Multicell(160,5, $sppd_data1->acara ?? '',$border,'J');
//     }
//     $pdf->Cell(0,2,'',$border,1,'C');
// }

$pdf->Cell(25,5,'Untuk     :',$border,0,'L');
$pdf->Cell(165,5,$sppd->acara,$border,1,'L');


$pdf->Cell(0,10,'',$border,1,'C');
$pdf->Cell(100,5,'',$border,0,'L');
$pdf->Cell(30,5,'Ditetapkan di',$border,0,'L');
$pdf->Cell(50,5,$sppd->tempat->tempat_berangkat,$border,1,'L');
$pdf->Cell(100,5,'',$border,0,'L');
$pdf->Cell(30,5,'Pada Tanggal',$border,0,'L');
$pdf->Cell(50,5,$tanggalSurat,$border,1,'L');
//$pdf->Cell(50,5, date('d-m-Y',strtotime($sppd->tgl_surat)),$border,1,'L');
$pdf->Cell(0,2,'',$border,1,'C');
$pdf->Cell(100,5,'',$border,0,'L');
$pdf->SetFont('Arial','B',12);
$pdf->Cell(105,5,'DEWAN PERWAKILAN RAKYAT DAERAH ',$border,1,'L');
$pdf->Cell(100,5,'',$border,0,'L');
$pdf->SetFont('Arial','B',12);
$pdf->Cell(105,5,'KOTA PROBOLINGGO',$border,1,'L');
$pdf->Cell(100,5,'',$border,0,'L');
$pdf->SetFont('Arial','',12);
$pdf->Cell(30,5,'Ketua,',$border,0,'L');
$pdf->Cell(0,35,'',$border,1,'C');
$pdf->Cell(100,5,'',$border,0,'L');
$pdf->SetFont('Arial','BU',12);
$pdf->Multicell(105,5,$sppd->kabid->nama_kabid,$border,'L');


$pdf->AddPage();

/* =========================
   JUDUL LAMPIRAN
========================= */
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,8,'Lampiran : Surat Perintah Tugas',$border,1,'L');
$pdf->Cell(0,3,'',$border,1,'C');

/* =========================
   TABEL PEGAWAI
========================= */
//$table = new easyTable($pdf, '{10,60,35,40,35}', 'border:1; font-size:10');
$table = new easyTable(
    $pdf,
    '{20,110,60}',
    'border:1; font-size:10; paddingY:5;'
);

// HEADER
$table->easyCell('NO','align:C; valign:M; line-height:2');
$table->easyCell('NAMA','align:C; valign:M; line-height:2');
$table->easyCell('JABATAN','align:C; valign:M; line-height:2');
$table->printRow(true);

// ISI
$no = 1;
foreach ($sppduser as $sppd_data2) {
    foreach ($sppduserpegawai as $pegawai) {
        if ($pegawai->id == $sppd_data2->users_id) {

            $table->easyCell($no++,'align:C; valign:M; line-height:1');
            $table->easyCell($pegawai->nama,'valign:M; line-height:1');
            $table->easyCell($pegawai->jabatan->jabatan ?? '-','valign:M; line-height:1');

            $table->printRow();
        }
    }
}

$table->endTable();

$Y=$pdf->GetY();


$pdf->Cell(0,10,'',$border,1,'C');
$pdf->Cell(100,5,'',$border,0,'L');
$pdf->Cell(30,5,'Ditetapkan di',$border,0,'L');
$pdf->Cell(50,5,$sppd->tempat->tempat_berangkat,$border,1,'L');
$pdf->Cell(100,5,'',$border,0,'L');
$pdf->Cell(30,5,'Pada Tanggal',$border,0,'L');
$pdf->Cell(50,5,$tanggalSurat,$border,1,'L');
//$pdf->Cell(50,5, date('d-m-Y',strtotime($sppd->tgl_surat)),$border,1,'L');
$pdf->Cell(0,2,'',$border,1,'C');
$pdf->Cell(100,5,'',$border,0,'L');
$pdf->SetFont('Arial','B',12);
$pdf->Cell(105,5,'DEWAN PERWAKILAN RAKYAT DAERAH ',$border,1,'L');
$pdf->Cell(100,5,'',$border,0,'L');
$pdf->SetFont('Arial','B',12);
$pdf->Cell(105,5,'KOTA PROBOLINGGO',$border,1,'L');
$pdf->Cell(100,5,'',$border,0,'L');
$pdf->SetFont('Arial','',12);
$pdf->Cell(30,5,'Ketua,',$border,0,'L');
$pdf->Cell(0,35,'',$border,1,'C');
$pdf->Cell(100,5,'',$border,0,'L');
$pdf->SetFont('Arial','BU',12);
$pdf->Multicell(105,5,$sppd->kabid->nama_kabid,$border,'L');


$pdf->Output('I','SPT - '.$sppd->no_surat."/".$sppd->tahun_surat." - ".$sppd->acara." - ".strtotime(now()));
exit;
?>

