<?php

namespace App\Http\Controllers;

use App\Models\TblNama;
use Illuminate\Http\Request;

class TblNamaController extends Controller
{
    public function index(Request $request)
    {
        $query = TblNama::query();

        if ($request->has('search') && $request->filled('search')) {
            $query->where('nama', 'like', '%'.$request->query('search').'%');
        }

        if (! $request->has('page') && ! $request->has('size')) {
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
            ],
        ]);
    }

    public function groupingNama()
    {
        $data = TblNama::orderBy('nama')
            ->get()
            ->groupBy(function ($item) {
                return strtoupper(substr($item->nama, 0, 1));
            })
            ->map(function ($items, $letter) {
                return [
                    'group' => $letter,
                    'children' => $items->values(),
                ];
            })
            ->values();

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);

    }
}
