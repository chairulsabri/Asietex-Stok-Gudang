<?php

namespace App\Http\Controllers;

use App\Services\StockReport;
use Illuminate\Http\Request;

class RecapController extends Controller
{
    public function index(Request $request, StockReport $report)
    {
        $month = StockReport::parseMonth($request->query('bulan'));

        return view('recap.index', [
            'month' => $month,
            'months' => $report->months(),
            'rows' => $report->monthly($month),
        ]);
    }

    /** CSV dengan pemisah titik koma supaya langsung rapi saat dibuka di Excel berbahasa Indonesia. */
    public function export(Request $request, StockReport $report)
    {
        $month = StockReport::parseMonth($request->query('bulan'));
        $rows = $report->monthly($month);
        $filename = 'rekap-stok-'.$month->format('Y-m').'.csv';

        return response()->streamDownload(function () use ($rows, $month) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Rekap Stok '.$month->translatedFormat('F Y')], ';');
            fputcsv($out, ['Kode', 'Nama Barang', 'Satuan', 'Saldo Awal', 'Masuk', 'Keluar', 'Penyesuaian Opname', 'Saldo Akhir', 'Stok Minimum'], ';');

            foreach ($rows as $row) {
                fputcsv($out, [
                    $row->item->code, $row->item->name, $row->item->unit,
                    $row->opening, $row->in, $row->out, $row->adjustment, $row->closing, $row->item->min_stock,
                ], ';');
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
