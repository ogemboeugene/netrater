<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class VouchersController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $vouchers = Voucher::latest()->paginate(15);
        return view('admin.vouchers.index', compact('vouchers'));
    }

    public function create()
    {
        return view('admin.vouchers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'batch_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1|max:1000',
            'value' => 'required|numeric|min:0.01',
            'validity_hours' => 'required|integer|min:1|max:8760',
            'data_limit_mb' => 'nullable|integer|min:1',
            'speed_limit_kbps' => 'nullable|integer|min:1',
        ]);

        $vouchers = [];
        for ($i = 0; $i < $request->quantity; $i++) {
            $vouchers[] = [
                'code' => $this->generateVoucherCode(),
                'batch_name' => $request->batch_name,
                'value' => $request->value,
                'validity_hours' => $request->validity_hours,
                'data_limit_mb' => $request->data_limit_mb,
                'speed_limit_kbps' => $request->speed_limit_kbps,
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        Voucher::insert($vouchers);

        return redirect()->route('admin.vouchers.index')
                        ->with('success', "Successfully created {$request->quantity} vouchers for batch: {$request->batch_name}");
    }

    public function show(Voucher $voucher)
    {
        return view('admin.vouchers.show', compact('voucher'));
    }

    public function destroy(Voucher $voucher)
    {
        if ($voucher->status === 'used') {
            return back()->with('error', 'Cannot delete used vouchers.');
        }

        $voucher->delete();
        return back()->with('success', 'Voucher deleted successfully.');
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'voucher_ids' => 'required|array',
            'voucher_ids.*' => 'exists:vouchers,id'
        ]);

        $deleted = Voucher::whereIn('id', $request->voucher_ids)
                         ->where('status', '!=', 'used')
                         ->delete();

        return back()->with('success', "Successfully deleted {$deleted} vouchers.");
    }

    public function export(Request $request)
    {
        $vouchers = Voucher::when($request->batch_name, function($query, $batch) {
            return $query->where('batch_name', $batch);
        })->when($request->status, function($query, $status) {
            return $query->where('status', $status);
        })->get();

        $filename = 'vouchers_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($vouchers) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Code', 'Batch Name', 'Value', 'Validity (Hours)', 'Data Limit (MB)', 'Speed Limit (Kbps)', 'Status', 'Created At']);
            
            foreach ($vouchers as $voucher) {
                fputcsv($file, [
                    $voucher->code,
                    $voucher->batch_name,
                    $voucher->value,
                    $voucher->validity_hours,
                    $voucher->data_limit_mb,
                    $voucher->speed_limit_kbps,
                    $voucher->status,
                    $voucher->created_at->format('Y-m-d H:i:s'),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function generateVoucherCode()
    {
        do {
            $code = Str::upper(Str::random(8));
        } while (Voucher::where('code', $code)->exists());
        
        return $code;
    }
}
