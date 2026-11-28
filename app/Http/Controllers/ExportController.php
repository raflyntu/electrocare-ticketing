<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Ticket;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Csv;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function downloadReceiptPdf(string $ticket_code)
    {
        $ticket = Ticket::with(['customer', 'technician', 'service'])
            ->where('ticket_code', $ticket_code)
            ->firstOrFail();

        $user = Auth::user();
        if ($user->role === 'customer' && $ticket->customer_id !== $user->id) {
            abort(403);
        }

        $pdf = Pdf::loadView('customer.receipt', [
            'ticket' => $ticket,
            'isPdf' => true,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('Invoice-' . $ticket->ticket_code . '.pdf');
    }

    public function exportTickets(Request $request, string $format)
    {
        $user = Auth::user();
        $query = Ticket::with(['customer', 'technician', 'service'])->latest();

        if ($user->role === 'customer') {
            $query->where('customer_id', $user->id);
        } elseif ($user->role === 'technician') {
            $query->where('technician_id', $user->id);
        }

        $tickets = $query->get();

        $headers = [
            'Ticket Code',
            'Customer',
            'Device',
            'Service',
            'Priority',
            'Status',
            'Total Cost (Rp)',
            'Created At',
        ];

        $rows = $tickets->map(fn (Ticket $t) => [
            $t->ticket_code,
            $t->customer->name ?? '-',
            trim($t->device_type . ' - ' . $t->brand_model),
            $t->service->service_name ?? '-',
            $t->priority,
            $t->status,
            number_format((float) $t->total_cost, 0, ',', '.'),
            $t->created_at ? $t->created_at->format('d M Y H:i') : '-',
        ])->toArray();

        return $this->exportData('ElectroCare-Tickets', 'Laporan Data Tiket Servis', $headers, $rows, $format);
    }

    public function exportServices(string $format)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $services = Service::orderBy('device_type')->orderBy('service_name')->get();

        $headers = [
            'ID',
            'Service Name',
            'Device Type',
            'Damage Category',
            'Base Price (Rp)',
            'Estimated Duration',
        ];

        $rows = $services->map(fn (Service $s) => [
            $s->id,
            $s->service_name,
            $s->device_type,
            $s->damage_category,
            number_format((float) $s->base_price, 0, ',', '.'),
            $s->estimated_duration ?? '-',
        ])->toArray();

        return $this->exportData('ElectroCare-Services', 'Katalog Layanan Servis', $headers, $rows, $format);
    }

    public function exportTechnicians(string $format)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $technicians = User::where('role', 'technician')->orderBy('name')->get();

        $headers = [
            'ID',
            'Name',
            'Email',
            'Phone',
            'Registered At',
        ];

        $rows = $technicians->map(fn (User $u) => [
            $u->id,
            $u->name,
            $u->email,
            $u->phone ?? '-',
            $u->created_at ? $u->created_at->format('d M Y H:i') : '-',
        ])->toArray();

        return $this->exportData('ElectroCare-Technicians', 'Daftar Teknisi ElectroCare', $headers, $rows, $format);
    }

    private function exportData(string $filename, string $title, array $headers, array $rows, string $format)
    {
        $format = strtolower($format);

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('exports.table-pdf', compact('title', 'headers', 'rows'))
                ->setPaper('a4', 'landscape');

            return $pdf->download($filename . '.pdf');
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->fromArray($headers, null, 'A1');

        if (!empty($rows)) {
            $sheet->fromArray($rows, null, 'A2');
        }

        foreach (range('A', $sheet->getHighestColumn()) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return match ($format) {
            'xlsx' => $this->streamSpreadsheet(new Xlsx($spreadsheet), $filename . '.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'),
            'xls'  => $this->streamSpreadsheet(new Xls($spreadsheet), $filename . '.xls', 'application/vnd.ms-excel'),
            'csv'  => $this->streamSpreadsheet(new Csv($spreadsheet), $filename . '.csv', 'text/csv'),
            default => abort(404),
        };
    }

    private function streamSpreadsheet($writer, string $filename, string $contentType): StreamedResponse
    {
        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => $contentType,
            'Cache-Control' => 'max-age=0',
        ]);
    }
}
