<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\TblTransaksi;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;

class TblTransaksiController extends Controller
{
    public function index(Request $request)
    {
        $query = TblTransaksi::query();

        if ($request->has('search') && $request->filled('search')) {
            $query->where('no_transaksi', 'like', '%' . $request->query('search') . '%');
        }

        if (!$request->has('page') && !$request->has('size')) {
            $data = $query->get();
            return response()->json([
                'success' => true,
                'data' => $data,
                'total' => $data->count(),
            ]);
        }

        $size = (int) $request->query('size', 10);
        if ($size <= 0) {
            $size = 10;
        }

        $paginated = $query->paginate($size);

        return response()->json([
            'success' => true,
            'data' => $paginated->items(),
            'meta' => [
                'current_page' => $paginated->currentPage(),
                'last_page' => $paginated->lastPage(),
                'per_page' => $paginated->perPage(),
                'total' => $paginated->total(),
            ]
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tanggal' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $date = Carbon::parse($request->input('tanggal'));
        $yymm = $date->format('ym'); // 2 digit tahun, 2 digit bulan

        // Cari transaksi terakhir dengan prefix MSK/YYMM/
        $latest = TblTransaksi::where('no_transaksi', 'like', "MSK/{$yymm}/%")
            ->orderBy('no_transaksi', 'desc')
            ->first();

        if ($latest) {
            $parts = explode('/', $latest->no_transaksi);
            $lastSeq = intval(end($parts));
            $nextSeq = $lastSeq + 1;
        } else {
            $nextSeq = 1;
        }

        $noTransaksi = sprintf("MSK/%s/%04d", $yymm, $nextSeq);

        $transaksi = TblTransaksi::create([
            'tanggal' => $date,
            'no_transaksi' => $noTransaksi,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Transaksi berhasil dibuat',
            'data' => $transaksi
        ], 201);
    }
}
