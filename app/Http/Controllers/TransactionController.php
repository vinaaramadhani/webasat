<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\VehicleType;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
     $locations = Location::all();
    $locationSlots = [];

    foreach ($locations as $loc) {
        $motorActive = Transaction::whereNull('keluar')
            ->where('id_lokasi', $loc->id)
            ->whereHas('vehicleType', function($q){ $q->where('jenis','motorcycle'); })
            ->count();

        $carActive = Transaction::whereNull('keluar')
            ->where('id_lokasi', $loc->id)
            ->whereHas('vehicleType', function($q){ $q->where('jenis','car'); })
            ->count();

        $otherActive = Transaction::whereNull('keluar')
            ->where('id_lokasi', $loc->id)
            ->whereHas('vehicleType', function($q){ $q->where('jenis','other'); })
            ->count();

        $locationSlots[$loc->id] = [
            'motorcycle' => max(0, $loc->max_motorcycle - $motorActive),
            'car' => max(0, $loc->max_car - $carActive),
            'other' => max(0, $loc->max_other - $otherActive),
        ];
    }

    return view('transaction.index',[
         'title' => 'Transaction',
         'vehicleTypes' => VehicleType::all(),
        'locations' => $locations,
        'tickets' => Transaction::latest()->get(),
        'locationSlots' => $locationSlots,
        'serverTime' => Carbon::now()->timestamp,
    ]);
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Not used for the transaction dashboard.
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'id_lokasi' => 'required|exists:locations,id',
            'id_jenis' => 'required|exists:vehicle_types,id',
            'no_polisi' => 'nullable|string|max:15',
        ]);

        $location = Location::findOrFail($data['id_lokasi']);
        $vehicleType = VehicleType::findOrFail($data['id_jenis']);

        $activeCount = Transaction::whereNull('keluar')
            ->where('id_lokasi', $location->id)
            ->where('id_jenis', $vehicleType->id)
            ->count();

        $capacityField = match ($vehicleType->jenis) {
            'motorcycle' => 'max_motorcycle',
            'car' => 'max_car',
            default => 'max_other',
        };

        if ($activeCount >= $location->{$capacityField}) {
            return redirect()->route('transaction.index')
                ->with('error', 'Kapasitas ' . ucfirst($vehicleType->jenis) . ' di lokasi ini sudah penuh.');
        }

        $noTiket = 'T' . Carbon::now()->format('YmdHis') . mt_rand(10, 99);

        $transaction = Transaction::create([
            'id_lokasi' => $location->id,
            'id_jenis' => $vehicleType->id,
            'no_tiket' => $noTiket,
            'no_polisi' => $data['no_polisi'] ?? '',
            'masuk' => Carbon::now(),
            'perjam_pertama' => $vehicleType->perjam_pertama,
            'perjam_berikutnya' => $vehicleType->perjam_berikutnya,
            'max_perhari' => $vehicleType->max_perhari,
        ]);

        // generate PDF ticket and store in storage/app/public/tickets
        try {
            $pdf = Pdf::loadView('transaction.ticket_pdf', [
                'ticket' => $transaction,
                'location' => $location,
                'vehicleType' => $vehicleType,
            ]);
            $filename = 'tickets/ticket_' . $transaction->no_tiket . '.pdf';
            Storage::disk('public')->put($filename, $pdf->output());
        } catch (\Exception $e) {
            // ignore PDF errors for now
        }

        return redirect()->route('transaction.index')
            ->with('success', 'Kendaraan berhasil masuk. Nomor tiket: ' . $noTiket)
            ->with('created_ticket', $transaction->id);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Not used.
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Not used.
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $transaction = Transaction::findOrFail($id);

        if ($transaction->keluar !== null) {
            return redirect()->route('transaction.index')
                ->with('error', 'Tiket ini sudah keluar.');
        }

        $data = $request->validate([
            'no_polisi' => 'required|string|max:15',
        ]);

        $exitTime = Carbon::now();
        $entryTime = Carbon::parse($transaction->masuk);

        // Billing scale: by default treat 1 minute as 1 billing unit (fast testing).
        // For alternate testing mode set env PARKING_BILLING_MODE=hours to treat 1 real hour as 1 billing unit.
        $billingMode = env('PARKING_BILLING_MODE', 'minutes');
        if ($billingMode === 'hours') {
            $durationUnits = max(1, $entryTime->diffInHours($exitTime));
        } else {
            // default: minutes -> each minute counts as one billing unit
            $durationUnits = max(1, $entryTime->diffInMinutes($exitTime));
        }

        // normalize rates to integers to avoid unexpected float behaviour
        $first = (int) $transaction->perjam_pertama;
        $next = (int) $transaction->perjam_berikutnya;
        $maxDay = (int) $transaction->max_perhari;

        if ($durationUnits <= 24) {
            // within same-day threshold: first unit = perjam_pertama, remaining units charged at perjam_berikutnya
            $total = $first;
            if ($durationUnits > 1) {
                $total += ($durationUnits - 1) * $next;
            }
            if ($total > $maxDay) {
                $total = $maxDay;
            }
        } else {
            // longer than 24 units -> compute days and charge 60% of max_perhari per day
            $days = (int) ceil($durationUnits / 24);
            $dailyRate = (int) round($maxDay * 0.6);
            $total = $days * $dailyRate;
        }

        $transaction->update([
            'no_polisi' => $data['no_polisi'],
            'keluar' => $exitTime,
            'total_jam' => $durationUnits,
            'total_bayar' => $total,
        ]);

        return redirect()->route('transaction.index')
            ->with('success', 'Kendaraan berhasil keluar. Total bayar: Rp ' . number_format($total, 0, ',', '.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Not used.
    }

    /**
     * Exit by ticket number (called from form)
     */
    public function exit(Request $request)
    {
        $data = $request->validate([
            'no_tiket' => 'required|string',
            'no_polisi' => 'required|string|max:15',
        ]);

        $transaction = Transaction::where('no_tiket', $data['no_tiket'])
            ->whereNull('keluar')
            ->first();

        if (! $transaction) {
            return redirect()->route('transaction.index')->with('error', 'Tiket tidak ditemukan atau sudah keluar.');
        }

        $exitTime = Carbon::now();
        $entryTime = Carbon::parse($transaction->masuk);

        // Billing mode (minutes / hours)
        $billingMode = env('PARKING_BILLING_MODE', 'minutes');
        if ($billingMode === 'hours') {
            $durationUnits = max(1, $entryTime->diffInHours($exitTime));
        } else {
            $durationUnits = max(1, $entryTime->diffInMinutes($exitTime));
        }

        $first = (int) $transaction->perjam_pertama;
        $next = (int) $transaction->perjam_berikutnya;
        $maxDay = (int) $transaction->max_perhari;

        if ($durationUnits <= 24) {
            $total = $first;
            if ($durationUnits > 1) {
                $total += ($durationUnits - 1) * $next;
            }
            if ($total > $maxDay) {
                $total = $maxDay;
            }
        } else {
            $days = (int) ceil($durationUnits / 24);
            $dailyRate = (int) round($maxDay * 0.6);
            $total = $days * $dailyRate;
        }

        $transaction->update([
            'no_polisi' => $data['no_polisi'],
            'keluar' => $exitTime,
            'total_jam' => $durationUnits,
            'total_bayar' => $total,
        ]);

        return redirect()->route('transaction.index')
            ->with('success', 'Kendaraan berhasil keluar. Total bayar: Rp ' . number_format($total, 0, ',', '.'))
            ->with('total_bayar', $total);
    }

    /**
     * Show all tickets (reuses index for now)
     */
    public function all()
    {
        return $this->index();
    }

    /**
     * Placeholder PDF generator for a ticket.
     */
    public function pdf($id)
    {
        $ticket = Transaction::find($id);
        if (! $ticket) {
            return redirect()->route('transaction.index')->with('error', 'Tiket tidak ditemukan.');
        }

        $filename = 'tickets/ticket_' . $ticket->no_tiket . '.pdf';
        if (Storage::disk('public')->exists($filename)) {
            $path = storage_path('app/public/' . $filename);
            return response()->file($path);
        }

        return redirect()->route('transaction.index')->with('error', 'File PDF untuk tiket ini tidak ditemukan.');
    }
}
