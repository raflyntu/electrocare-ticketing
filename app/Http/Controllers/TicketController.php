<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class TicketController extends Controller
{
    private function getMultiplier(string $priority): float
    {
        return match ($priority) {
            'Low'    => 1.00,
            'Medium' => 1.50,
            'High'   => 1.70,
            'Urgent' => 2.00,
            default  => 1.00,
        };
    }

    // =========================================================
    // 1. PORTAL CUSTOMER
    // =========================================================
    public function customerMyTickets()
    {
        $myTickets = Ticket::with(['technician', 'service'])
            ->where('customer_id', Auth::id())
            ->latest()
            ->get();

        if ($myTickets->isEmpty()) {
            return redirect()->route('customer.create');
        }

        return view('customer.index', compact('myTickets'));
    }

    public function customerCreate()
    {
        $services = Service::orderBy('device_type')
            ->orderBy('damage_category')
            ->orderBy('service_name')
            ->get();

        $hasTickets = Ticket::where('customer_id', Auth::id())->exists();

        return view('customer.create', compact('services', 'hasTickets'));
    }

    public function storeTicket(Request $request)
    {
        $request->validate([
            'device_type' => 'required|in:Laptop,Smartphone,PC Desktop,Tablet',
            'brand_model' => 'required|string|max:100',
            'serial_number' => 'nullable|string|max:100',
            'service_id' => 'required|exists:services,id',
            'priority' => 'required|in:Low,Medium,High,Urgent',
            'problem_description' => 'required|string',
        ]);

        $service = Service::findOrFail($request->service_id);
        $multiplier = $this->getMultiplier($request->priority);
        $calculatedServiceFee = $service->base_price * $multiplier;
        $uniqueCode = 'SRV-' . date('Ym') . '-' . rand(1000, 9999);

        Ticket::create([
            'ticket_code' => $uniqueCode,
            'customer_id' => Auth::id(),
            'service_id' => $service->id,
            'device_type' => $request->device_type,
            'brand_model' => $request->brand_model,
            'serial_number' => $request->serial_number,
            'damage_category' => $service->damage_category,
            'problem_description' => $request->problem_description,
            'priority' => $request->priority,
            'status' => 'Submitted',
            'base_service_price' => $service->base_price,
            'priority_multiplier' => $multiplier,
            'service_fee' => $calculatedServiceFee,
            'parts_list' => [],
            'parts_cost' => 0,
            'total_cost' => $calculatedServiceFee,
        ]);

        return redirect()->route('customer.tickets')
            ->with('success', 'Booking berhasil dibuat dengan kode ' . $uniqueCode . '!');
    }

    public function customerTrack(Request $request, $ticket_code = null)
    {
        $code = $ticket_code ?? $request->get('ticket_code');
        $searchedTicket = null;

        if ($code) {
            $searchedTicket = Ticket::with(['customer', 'technician', 'service'])
                ->where('customer_id', Auth::id())
                ->where('ticket_code', $code)
                ->first();
        }

        $userTickets = Ticket::where('customer_id', Auth::id())->latest()->get();

        return view('customer.track', compact('searchedTicket', 'userTickets', 'code'));
    }

    public function customerDecision(Request $request, $id)
    {
        $ticket = Ticket::where('customer_id', Auth::id())->findOrFail($id);

        if ($request->decision === 'approve') {
            $ticket->status = 'In Repair';
            $msg = 'Biaya disetujui! Teknisi kami segera memulai perbaikan perangkat Anda.';
        } else {
            $ticket->status = 'Cancelled';
            $msg = 'Permintaan perbaikan telah dibatalkan.';
        }

        $ticket->save();
        return redirect()->route('customer.track', $ticket->ticket_code)->with('success', $msg);
    }

    public function printReceipt($ticket_code)
    {
        $ticket = Ticket::with(['customer', 'technician', 'service'])
            ->where('ticket_code', $ticket_code)
            ->firstOrFail();

        return view('customer.receipt', compact('ticket'));
    }

    // =========================================================
    // 2. PORTAL TEKNISI (DENGAN LIST SPAREPART & GARANSI)
    // =========================================================
    public function technicianQueue()
    {
        $tickets = Ticket::with(['customer', 'service'])
            ->where('technician_id', Auth::id())
            ->orderByRaw("FIELD(priority, 'Urgent', 'High', 'Medium', 'Low')")
            ->latest()
            ->get();

        return view('technician.index', compact('tickets'));
    }

    public function technicianShow($id)
    {
        $ticket = Ticket::with(['customer', 'service', 'technician'])
            ->where('technician_id', Auth::id())
            ->findOrFail($id);

        return view('technician.show', compact('ticket'));
    }

    public function updateByTechnician(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string',
            'internal_notes' => 'nullable|string',
            'customer_notes' => 'nullable|string',
            'warranty_period' => 'nullable|string|max:100',
            'warranty_terms' => 'nullable|string',
            'part_names' => 'nullable|array',
            'part_qtys' => 'nullable|array',
            'part_prices' => 'nullable|array',
        ]);

        $ticket = Ticket::where('technician_id', Auth::id())->findOrFail($id);

        // Proses List Sparepart Dinamis
        $partsList = [];
        $summaryStrings = [];
        $totalPartsCost = 0;

        $names = $request->input('part_names', []);
        $qtys = $request->input('part_qtys', []);
        $prices = $request->input('part_prices', []);

        foreach ($names as $index => $name) {
            $cleanName = trim($name ?? '');
            if ($cleanName !== '') {
                $qty = max(1, (int) ($qtys[$index] ?? 1));
                $price = max(0, (float) ($prices[$index] ?? 0));
                $subtotal = $qty * $price;

                $partsList[] = [
                    'name' => $cleanName,
                    'qty' => $qty,
                    'price' => $price,
                    'subtotal' => $subtotal,
                ];

                $summaryStrings[] = "{$cleanName} ({$qty}x)";
                $totalPartsCost += $subtotal;
            }
        }

        $ticket->status = $request->status;
        $ticket->internal_notes = $request->internal_notes;
        $ticket->customer_notes = $request->customer_notes;
        $ticket->parts_list = $partsList;
        $ticket->parts_detail = count($summaryStrings) > 0 ? implode(', ', $summaryStrings) : 'Tidak ada part tambahan';
        $ticket->parts_cost = $totalPartsCost;
        $ticket->total_cost = $ticket->service_fee + $totalPartsCost;
        $ticket->warranty_period = $request->warranty_period;
        $ticket->warranty_terms = $request->warranty_terms;

        if ($request->status === 'Completed' && !$ticket->completed_at) {
            $ticket->completed_at = Carbon::now();
        }

        $ticket->save();

        return redirect()->route('technician.show', $ticket->id)
            ->with('success', 'Progres, daftar sparepart, dan informasi garansi tiket ' . $ticket->ticket_code . ' berhasil disimpan!');
    }

    // =========================================================
    // 3. PORTAL ADMIN (MONITOR, TRIAGE, CRUD TEKNISI & LAYANAN)
    // =========================================================
    public function adminDashboard()
    {
        $activeRepairs = Ticket::whereNotIn('status', ['Completed', 'Cancelled'])->count();
        $unassignedCount = Ticket::whereNull('technician_id')->where('status', 'Submitted')->count();

        $monthlyRevenue = Ticket::where('status', 'Completed')
            ->whereMonth('completed_at', Carbon::now()->month)
            ->whereYear('completed_at', Carbon::now()->year)
            ->sum('total_cost');

        $completedTickets = Ticket::where('status', 'Completed')->whereNotNull('completed_at')->get();
        $avgTurnaroundDays = 0;
        if ($completedTickets->count() > 0) {
            $totalDays = $completedTickets->sum(fn($t) => max(1, $t->created_at->diffInDays($t->completed_at)));
            $avgTurnaroundDays = round($totalDays / $completedTickets->count(), 1);
        }

        $velocityData = Ticket::select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"),
                DB::raw("COUNT(*) as incoming"),
                DB::raw("SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) as resolved")
            )
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get();

        $months = $velocityData->pluck('month');
        $incomingCounts = $velocityData->pluck('incoming');
        $resolvedCounts = $velocityData->pluck('resolved');

        $categoryData = Ticket::select('damage_category', DB::raw('COUNT(*) as total'))
            ->groupBy('damage_category')
            ->get();

        $categories = $categoryData->pluck('damage_category');
        $categoryTotals = $categoryData->pluck('total');

        $technicianStats = User::where('role', 'technician')->get()->map(function ($tech) {
            $tech->active_count = Ticket::where('technician_id', $tech->id)
                ->whereNotIn('status', ['Completed', 'Cancelled'])->count();
            $tech->completed_count = Ticket::where('technician_id', $tech->id)
                ->where('status', 'Completed')->count();
            return $tech;
        });

        return view('admin.dashboard', compact(
            'activeRepairs', 'unassignedCount', 'monthlyRevenue', 'avgTurnaroundDays',
            'months', 'incomingCounts', 'resolvedCounts', 'categories', 'categoryTotals', 'technicianStats'
        ));
    }

    public function adminTriage(Request $request)
    {
        $filter = $request->get('filter', 'all');
        $query = Ticket::with(['customer', 'technician', 'service'])->latest();

        if ($filter === 'unassigned') {
            $query->whereNull('technician_id');
        } elseif ($filter === 'assigned') {
            $query->whereNotNull('technician_id');
        }

        $tickets = $query->get();
        $technicians = User::where('role', 'technician')->get();

        return view('admin.triage', compact('tickets', 'technicians', 'filter'));
    }

    public function assignTicket(Request $request, $id)
    {
        $request->validate([
            'technician_id' => 'required|exists:users,id',
        ]);

        $ticket = Ticket::findOrFail($id);
        $ticket->technician_id = $request->technician_id;

        if ($ticket->status === 'Submitted') {
            $ticket->status = 'In Diagnosis';
        }

        $ticket->save();
        return back()->with('success', 'Booking tiket ' . $ticket->ticket_code . ' diterima dan ditugaskan ke ' . $ticket->technician->name . '.');
    }

    // ---------------------------------------------------------
    // CRUD KARYAWAN / TEKNISI (ADMIN)
    // ---------------------------------------------------------
    public function adminTechnicians()
    {
        $technicians = User::where('role', 'technician')->latest()->get()->map(function ($tech) {
            $tech->active_count = Ticket::where('technician_id', $tech->id)
                ->whereNotIn('status', ['Completed', 'Cancelled'])->count();
            $tech->completed_count = Ticket::where('technician_id', $tech->id)
                ->where('status', 'Completed')->count();
            return $tech;
        });

        return view('admin.technicians', compact('technicians'));
    }

    public function storeTechnician(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'specialist' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:6',
        ]);

        $fullName = trim($request->name) . ' (' . trim($request->specialist) . ')';

        User::create([
            'name' => $fullName,
            'email' => $request->email,
            'phone' => $request->phone,
            'role' => 'technician',
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Karyawan teknisi baru (' . $fullName . ') berhasil ditambahkan!');
    }

    public function updateTechnician(Request $request, $id)
    {
        $tech = User::where('role', 'technician')->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|unique:users,email,' . $tech->id,
            'phone' => 'required|string|max:20',
            'password' => 'nullable|string|min:6',
        ]);

        $tech->name = $request->name;
        $tech->email = $request->email;
        $tech->phone = $request->phone;

        if ($request->filled('password')) {
            $tech->password = Hash::make($request->password);
        }

        $tech->save();
        return back()->with('success', 'Data karyawan teknisi berhasil diperbarui.');
    }

    public function destroyTechnician($id)
    {
        $tech = User::where('role', 'technician')->findOrFail($id);
        $name = $tech->name;
        $tech->delete();

        return back()->with('success', 'Karyawan teknisi ' . $name . ' berhasil dihapus dari sistem.');
    }

    // ---------------------------------------------------------
    // CRUD KATALOG LAYANAN SERVICE (ADMIN)
    // ---------------------------------------------------------
    public function adminServices(Request $request)
    {
        $deviceFilter = $request->get('device_type', 'ALL');
        $query = Service::orderBy('device_type')->orderBy('damage_category')->orderBy('service_name');

        if ($deviceFilter !== 'ALL') {
            $query->where('device_type', $deviceFilter);
        }

        $services = $query->get();
        return view('admin.services', compact('services', 'deviceFilter'));
    }

    public function storeService(Request $request)
    {
        $request->validate([
            'service_name' => 'required|string|max:150',
            'device_type' => 'required|in:Laptop,Smartphone,PC Desktop,Tablet',
            'damage_category' => 'required|in:Hardware - Screen,Hardware - Battery/Power,Software/OS,Networking,Physical Damage',
            'base_price' => 'required|numeric|min:0',
            'estimated_duration' => 'required|string|max:50',
        ]);

        Service::create($request->only([
            'service_name', 'device_type', 'damage_category', 'base_price', 'estimated_duration'
        ]));

        return back()->with('success', 'Layanan "' . $request->service_name . '" berhasil ditambahkan ke katalog!');
    }

    public function updateService(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $request->validate([
            'service_name' => 'required|string|max:150',
            'device_type' => 'required|in:Laptop,Smartphone,PC Desktop,Tablet',
            'damage_category' => 'required|in:Hardware - Screen,Hardware - Battery/Power,Software/OS,Networking,Physical Damage',
            'base_price' => 'required|numeric|min:0',
            'estimated_duration' => 'required|string|max:50',
        ]);

        $service->update($request->only([
            'service_name', 'device_type', 'damage_category', 'base_price', 'estimated_duration'
        ]));

        return back()->with('success', 'Layanan "' . $service->service_name . '" berhasil diperbarui.');
    }

    public function destroyService($id)
    {
        $service = Service::findOrFail($id);
        $name = $service->service_name;
        $service->delete();

        return back()->with('success', 'Layanan "' . $name . '" telah dihapus dari katalog.');
    }
}