<?php

namespace App\Http\Controllers;

use App\Models\TblTree;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TblTreeController extends Controller
{
    public function index(Request $request)
    {
        $query = TblTree::orderBy('full_path', 'asc');

        if ($request->has('search') && $request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $search = $request->query('search');
                $q->where('full_path', 'like', '%'.$search.'%');
            });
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

    public function searchFullPath(Request $request)
    {
        $search = $request->query('full_path') ?? $request->query('search');

        if (! $search) {
            return response()->json([
                'success' => false,
                'message' => 'Parameter full_path atau search wajib diisi',
            ], 400);
        }

        $data = TblTree::where('full_path', 'like', '%'.$search.'%')->get();

        return response()->json([
            'success' => true,
            'data' => $data,
            'total' => $data->count(),
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'child' => 'required|string|max:255',
            'parent_id' => 'nullable|integer|exists:tbl_tree,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $childInput = trim($request->child);
        $parentId = $request->parent_id;

        $fullPath = $childInput;

        if ($parentId) {
            $parent = TblTree::find($parentId);

            $fullPath = $parent->full_path.' / '.$childInput;
        }

        if (TblTree::where('full_path', $fullPath)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Node dengan path tersebut sudah ada',
            ], 422);
        }

        $tree = TblTree::create([
            'parent_id' => $parentId,
            'name' => $childInput,
            'full_path' => $fullPath,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Node tree berhasil dibuat',
            'data' => $tree,
        ], 201);
    }

    public function getAll()
    {
        $trees = TblTree::with('childrenRecursive')
            ->whereNull('parent_id')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Node tree sukses',
            'data' => $trees,
        ], 200);
    }
}
