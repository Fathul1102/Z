<?php

namespace App\Http\Controllers;

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Shared\Converter;
use Carbon\Carbon;

class SptController extends Controller
{
    public function cetakSpt($id)
    {
        // Ambil data (Sesuaikan dengan query Model Anda)
        // $sppd = Sppd::with(['dasar_surat', 'tempat', 'kabid', 'user'])->find($id);

        $phpWord = new PhpWord();
        $phpWord->setDefaultFontName('Arial');
        $phpWord->setDefaultFontSize(10);

        // --- HALAMAN 1: SURAT PERINTAH TUGAS ---
        $section = $phpWord->addSection([
            'marginTop' => Converter::cmToTwip(1),
            'marginLeft' => Converter::cmToTwip(2.5),
            'marginRight' => Converter::cmToTwip(2),
        ]);

        // KOP SURAT
        $headerTable = $section->addTable();
        $headerTable->addRow();
        $headerTable->addCell(Converter::cmToTwip(2))->addImage(public_path('img/logo.png'), ['width' => 50]);
        $textCell = $headerTable->addCell(Converter::cmToTwip(15));
        $textCell->addText('DEWAN PERWAKILAN RAKYAT DAERAH', ['bold' => true, 'size' => 16], ['alignment' => 'center']);
        $textCell->addText('KOTA PROBOLINGGO', ['bold' => true, 'size' => 16], ['alignment' => 'center']);
        $textCell->addText('Jl. Suroyo No.27, Kota Probolinggo | Telp (0335) 433326', ['size' => 8], ['alignment' => 'center']);
        $section->addText('________________________________________________________________', ['bold' => true]);

        // JUDUL SURAT
        $section->addTextBreak(1);
        $section->addText('SURAT PERINTAH TUGAS', ['bold' => true, 'underline' => 'single', 'size' => 14], ['alignment' => 'center']);
        $section->addText('Nomor : 000.1.2.2/ ' . $sppd->no_surat . ' /425.050/' . $sppd->tahun_surat, [], ['alignment' => 'center']);
        $section->addTextBreak(1);

        // BAGIAN DASAR
        $table = $section->addTable(['cellMargin' => 50]);
        $table->addRow();
        $table->addCell(Converter::cmToTwip(2.5))->addText('Dasar');
        $table->addCell(Converter::cmToTwip(0.5))->addText(':');
        $cellIsi = $table->addCell(Converter::cmToTwip(13));

        $no = 1;
        foreach ($sppd->dasar_surat as $ds) {
            $cellIsi->addText($no++ . '. ' . $ds->dasar_surat, [], ['alignment' => 'both']);
        }

        $section->addTextBreak(1);
        $section->addText('MEMERINTAHKAN', ['bold' => true], ['alignment' => 'center']);
        $section->addTextBreak(1);

        // KEPADA & UNTUK
        $table2 = $section->addTable();
        $table2->addRow();
        $table2->addCell(Converter::cmToTwip(2.5))->addText('Kepada');
        $table2->addCell(Converter::cmToTwip(0.5))->addText(':');
        $table2->addCell(Converter::cmToTwip(13))->addText('Nama-Nama (Sebagaimana Terlampir)');

        $table2->addRow();
        $table2->addCell(Converter::cmToTwip(2.5))->addText('Untuk');
        $table2->addCell(Converter::cmToTwip(0.5))->addText(':');
        $table2->addCell(Converter::cmToTwip(13))->addText($sppd->acara);

        // TANDA TANGAN HALAMAN 1
        $this->insertSignature($section, $sppd);

        // --- HALAMAN 2: LAMPIRAN DAFTAR NAMA ---
        $section2 = $phpWord->addSection();
        $section2->addText('Lampiran : Surat Perintah Tugas', ['italic' => true]);
        $section2->addTextBreak(1);

        $styleTablePegawai = ['borderSize' => 6, 'borderColor' => '000000', 'cellMargin' => 80];
        $tablePegawai = $section2->addTable($styleTablePegawai);

        // Header Tabel
        $tablePegawai->addRow();
        $tablePegawai->addCell(Converter::cmToTwip(1), ['bgColor' => 'F2F2F2'])->addText('NO', ['bold' => true], ['alignment' => 'center']);
        $tablePegawai->addCell(Converter::cmToTwip(10), ['bgColor' => 'F2F2F2'])->addText('NAMA', ['bold' => true], ['alignment' => 'center']);
        $tablePegawai->addCell(Converter::cmToTwip(5), ['bgColor' => 'F2F2F2'])->addText('JABATAN', ['bold' => true], ['alignment' => 'center']);

        // Looping Nama Pegawai
        $noP = 1;
        foreach ($sppd->user as $user) {
            $tablePegawai->addRow();
            $tablePegawai->addCell()->addText($noP++, [], ['alignment' => 'center']);
            $tablePegawai->addCell()->addText($user->nama);
            $tablePegawai->addCell()->addText($user->jabatan->jabatan ?? '-');
        }

        // TANDA TANGAN HALAMAN 2
        $section2->addTextBreak(1);
        $this->insertSignature($section2, $sppd);

        // EXPORT
        $fileName = "SPT_" . $sppd->no_surat . ".docx";
        header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
        header('Content-Disposition: attachment;filename="' . $fileName . '"');
        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $objWriter->save('php://output');
        exit;
    }

    // Fungsi Reusable Tanda Tangan
    private function insertSignature($section, $sppd) {
        $section->addTextBreak(1);
        $ttdTable = $section->addTable();
        $ttdTable->addRow();
        $ttdTable->addCell(Converter::cmToTwip(10));
        $cell = $ttdTable->addCell(Converter::cmToTwip(7));
        $cell->addText('Ditetapkan di ' . $sppd->tempat->tempat_berangkat);
        $cell->addText('Pada Tanggal ' . Carbon::parse($sppd->tgl_surat)->translatedFormat('d F Y'));
        $cell->addText('Ketua DPRD Kota Probolinggo,', ['bold' => true]);
        $cell->addTextBreak(3);
        $cell->addText($sppd->kabid->nama_kabid, ['bold' => true, 'underline' => 'single']);
    }
}
