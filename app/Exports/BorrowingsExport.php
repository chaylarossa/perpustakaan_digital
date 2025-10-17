<?php

namespace App\Exports;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Carbon\Carbon;

class BorrowingsExport
{
    protected $borrowings;
    protected $month;
    protected $year;

    public function __construct($borrowings, $month, $year)
    {
        $this->borrowings = $borrowings;
        $this->month = $month;
        $this->year = $year;
    }

    /**
     * Generate and download the Excel file
     */
    public function download()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Month names
        $monthNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        $monthName = $monthNames[$this->month] ?? 'Unknown';

        // Set sheet title
        $sheet->setTitle('Laporan Peminjaman');

        // Header rows
        $sheet->setCellValue('A1', 'Laporan Peminjaman Buku – Pustaloka');
        $sheet->setCellValue('A2', 'Periode: ' . $monthName . ' ' . $this->year);
        $sheet->setCellValue('A3', 'Dicetak: ' . Carbon::now()->format('d F Y, H:i:s'));

        // Table headers (row 5)
        $sheet->setCellValue('A5', 'No');
        $sheet->setCellValue('B5', 'Nama Anggota');
        $sheet->setCellValue('C5', 'Judul Buku');
        $sheet->setCellValue('D5', 'Tanggal Pinjam');
        $sheet->setCellValue('E5', 'Tanggal Kembali');
        $sheet->setCellValue('F5', 'Status');

        // Fill data rows
        $row = 6;
        $no = 1;
        foreach ($this->borrowings as $borrowing) {
            // Format status
            $status = '';
            switch ($borrowing->status) {
                case 'pending':
                    $status = 'Pending';
                    break;
                case 'approved':
                    $status = 'Disetujui';
                    break;
                case 'borrowed':
                    $status = 'Dipinjam';
                    break;
                case 'returned':
                    $status = 'Dikembalikan';
                    break;
                case 'overdue':
                    $status = 'Terlambat';
                    break;
                case 'rejected':
                    $status = 'Ditolak';
                    break;
                default:
                    $status = ucfirst($borrowing->status);
            }

            // Format dates
            $borrowDate = $borrowing->borrow_date 
                ? Carbon::parse($borrowing->borrow_date)->format('d/m/Y') 
                : '-';

            $returnDate = $borrowing->return_date 
                ? Carbon::parse($borrowing->return_date)->format('d/m/Y') 
                : '-';

            $sheet->setCellValue('A' . $row, $no);
            $sheet->setCellValue('B' . $row, $borrowing->user->name ?? '-');
            $sheet->setCellValue('C' . $row, $borrowing->book->title ?? '-');
            $sheet->setCellValue('D' . $row, $borrowDate);
            $sheet->setCellValue('E' . $row, $returnDate);
            $sheet->setCellValue('F' . $row, $status);

            $row++;
            $no++;
        }

        $lastRow = $row - 1;

        // Apply styles
        $this->applyStyles($sheet, $lastRow);

        // Generate filename
        $filename = 'Laporan_Peminjaman_Bulan_' . $monthName . '_' . $this->year . '.xlsx';

        // Create writer and download
        $writer = new Xlsx($spreadsheet);
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
        exit;
    }

    /**
     * Apply styles to the worksheet
     */
    protected function applyStyles($sheet, $lastRow)
    {
        // Auto-size columns
        foreach (range('A', 'F') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Merge header cells
        $sheet->mergeCells('A1:F1');
        $sheet->mergeCells('A2:F2');
        $sheet->mergeCells('A3:F3');

        // Style for main header (row 1)
        $sheet->getStyle('A1:F1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 16,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4F46E5'], // Indigo color
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Style for period header (row 2)
        $sheet->getStyle('A2:F2')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 12,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'E0E7FF'], // Light indigo
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Style for printed date (row 3)
        $sheet->getStyle('A3:F3')->applyFromArray([
            'font' => [
                'italic' => true,
                'size' => 10,
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Style for table header (row 5)
        $sheet->getStyle('A5:F5')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '6366F1'], // Indigo-500
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ]);

        // Set row heights
        $sheet->getRowDimension(1)->setRowHeight(30);
        $sheet->getRowDimension(2)->setRowHeight(20);
        $sheet->getRowDimension(5)->setRowHeight(25);

        // Style for data rows
        if ($lastRow >= 6) {
            $sheet->getStyle('A6:F' . $lastRow)->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => 'CCCCCC'],
                    ],
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ]);

            // Center align No and Status columns
            $sheet->getStyle('A6:A' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('F6:F' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            // Zebra striping for data rows
            for ($row = 6; $row <= $lastRow; $row++) {
                if ($row % 2 == 0) {
                    $sheet->getStyle('A' . $row . ':F' . $row)->applyFromArray([
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => ['rgb' => 'F9FAFB'], // Light gray
                        ],
                    ]);
                }
            }
        }
    }
}
