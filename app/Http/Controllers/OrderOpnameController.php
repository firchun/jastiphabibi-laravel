<?php

namespace App\Http\Controllers;

use App\Models\OrderOpname;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderOpnameController extends Controller
{
    public function index()
    {
        return view('pages.opname.index');
    }
    public function store(Request $request)
    {
        // Validasi data
        $validatedData = $request->validate([
            'no_resi' => 'nullable|string',
            'user_id' => 'nullable|integer',
            'order_id' => 'nullable|string',
            'customer_id' => 'nullable|string',
            'price' => 'nullable|numeric',
            'weight_item' => 'nullable|numeric',
            'weight_volume_length' => 'nullable|numeric',
            'month' => 'nullable',
            'year' => 'nullable',
            'transportation_type' => 'numeric',
        ]);
        $validatedData['user_id'] = $request->user_id ?? Auth::id();
        $validatedData['month'] = $request->month ?? date('m');
        $validatedData['year'] = $request->year ?? date('Y');

        $data = OrderOpname::create($validatedData);

        return response()->json([
            'message' => 'Data berhasil disimpan!',
            'data' => $data
        ], 201);
    }
    public function data(Request $request)
    {
        $month = $request->get('month');
        $year = $request->get('year');
        $type = $request->get('type');

        // Mulai query untuk mengambil data OrderOpname beserta relasi yang diperlukan
        $query = OrderOpname::with(['order', 'user', 'customer']);
        if ($type && $type != 0) {
            $query->where('transportation_type', $type);
        }

        if ($month && $year) {
            $query->where('month', $month)
                ->where('year', $year);
        } else {
            $query->where('month', date('m'))
                ->where('year', date('Y'));
        }

        $data = $query->get();

        return response()->json($data);
    }
}