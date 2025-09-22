<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ReportOrderController extends Controller
{
    public function index()
    {
        return view('admin.report.index');
    }

    public function data()
    {
        $query = Order::with('user')->where('status', 'success'); // ambil user biar bisa tampilkan nama

        return DataTables::eloquent($query)
            ->addColumn('user', function ($row) {
                return $row->user ? $row->user->name : '-';
            })
            ->addColumn('aksi', function ($row) {
                if ($row->status === 'pending') {
                    return '
                    <div class="flex items-center gap-2">
                        <a href=`' . $row->payment_url . '` target="_blank"
                            class="p-2 bg-blue-500 text-white rounded-lg hover:bg-green-600" 
                            title="Lihat Detail">
                            <i class="fas fa-pencil"></i>
                        </a>
                    </div>
                ';
                } else {
                    return '
                    <div class="flex items-center gap-2">
                        <a href="' . route('orders.show', $row->id) . '" 
                            class="p-2 bg-green-500 text-white rounded-lg hover:bg-green-600" 
                            title="Lihat Detail">
                            <i class="fas fa-eye"></i>
                        </a>
                        <button data-id="' . $row->id . '" 
                            class="deleteBtn p-2 bg-red-500 text-white rounded-lg hover:bg-red-600" 
                            title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                ';
                }
            })
            ->editColumn('total', function ($row) {
                return 'Rp ' . number_format($row->total, 0, ',', '.');
            })
            ->editColumn('payment_status', function ($row) {
                return ucfirst($row->payment_status);
            })
            ->editColumn('status', function ($row) {
                return ucfirst($row->status);
            })
            ->rawColumns(['aksi'])
            ->make(true);
    }
}
