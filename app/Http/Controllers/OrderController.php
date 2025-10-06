<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Yajra\DataTables\Facades\DataTables;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.orders.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $cartItems = $request->input('cart_items', []);

        // Hitung total harga
        $totalAmount = 0;
        foreach ($cartItems as $item) {
            $product = Product::find($item['product_id']);
            if (!$product) {
                continue; // skip kalau produk tidak ditemukan
            }
            if ($product->stock < $item['quantity']) {
                return back()->with('error', 'Stok produk ' . $product->name . ' tidak mencukupi.');
            }
            $totalAmount += $product->price * $item['quantity'];
            $product->stock -= $item['quantity'];
            $product->save();
        }

        // dd($totalAmount);
        $invoiceNumber = 'INV-' . date('Ymd') . '-' . strtoupper(uniqid());

        // Simpan ke tabel orders
        $order = Order::create([
            'user_id'        => auth()->id(),
            'total'          => $totalAmount,
            'payment_status' => 'unpaid',
            'payment_method' => 'doku',
            'status'         => 'pending',
            'invoice_number' => $invoiceNumber
        ]);

        // Simpan order_items
        foreach ($cartItems as $item) {
            $product = Product::find($item['product_id']); // ambil ulang sesuai item
            if (!$product) {
                continue;
            }

            OrderItem::create([
                'order_id'   => $order->id, // pakai id order yang barusan dibuat
                'product_id' => $item['product_id'],
                'price'      => $product->price,
                'quantity'   => $item['quantity'],
                'sub_total'  => $product->price * $item['quantity']
            ]);
        }
        // dd($order);
        // Setelah itu, generate request ke DOKU
        return $this->createDokuTransaction($order);
    }



    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateOrderRequest $request, Order $order)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        //
    }

    public function data()
    {
        $query = Order::with('user'); // ambil user biar bisa tampilkan nama

        return DataTables::eloquent($query)
            ->addColumn('user', function ($row) {
                return $row->user ? $row->user->name : '-';
            })
            ->addColumn('aksi', function ($row) {
                if($row->status === 'pending') {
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

    private function createDokuTransaction($order)
    {
        $clientId     = ENV('DOKU_CLIENT_ID');
        $secretKey    = ENV('DOKU_SECRET_KEY');
        $sandboxUrl   = "https://api-sandbox.doku.com/checkout/v1/payment";

        $requestBody = [
            "order" => [
                "invoice_number" => $order->invoice_number,
                "amount" => (int) $order->total,
                "currency" => "IDR",
                "auto_redirect" => true,
                "callback_url" => route('payment.result', ['status' => 'success', 'order' => $order->id]),
                "callback_url_result" => route('payment.result', ['status' => 'success', 'order' => $order->id]),
                "callback_url_cancel" => route('payment.result', ['status' => 'failed', 'order' => $order->id]),
            ],
            "customer" => [
                "id"    => $order->user_id,
                "name"  => auth()->user()->name,
                "email" => auth()->user()->email,
            ],
            "payment" => [
                "payment_due_date" => 60,
                "type" => "SALE",
                "payment_method_types" => [
                    "VIRTUAL_ACCOUNT_BCA",
                    "VIRTUAL_ACCOUNT_BANK_MANDIRI",
                    "VIRTUAL_ACCOUNT_BANK_SYARIAH_MANDIRI",
                    "VIRTUAL_ACCOUNT_DOKU",
                    "VIRTUAL_ACCOUNT_BRI",
                    "VIRTUAL_ACCOUNT_BNI",
                    "VIRTUAL_ACCOUNT_BANK_PERMATA",
                    "VIRTUAL_ACCOUNT_BANK_CIMB",
                    "VIRTUAL_ACCOUNT_BANK_DANAMON",
                    "VIRTUAL_ACCOUNT_BNC",
                    "VIRTUAL_ACCOUNT_BTN",
                    "ONLINE_TO_OFFLINE_ALFA",
                    "CREDIT_CARD",
                    "DIRECT_DEBIT_BRI",
                    "EMONEY_SHOPEEPAY",
                    "EMONEY_OVO",
                    "EMONEY_DANA",
                    "QRIS",
                    "PEER_TO_PEER_AKULAKU",
                    "PEER_TO_PEER_KREDIVO",
                    "PEER_TO_PEER_INDODANA"
                ]
                ],

        ];

        // dd($requestBody);

        $body = json_encode($requestBody, JSON_UNESCAPED_SLASHES);

        // Generate Signature
        $digest = base64_encode(hash('sha256', $body, true));
        $requestId = $order->invoice_number;
        $date = Carbon::now()->format('Y-m-d\TH:i:s\Z');
        $signatureComponent = "Client-Id:$clientId\nRequest-Id:$requestId\nRequest-Timestamp:$date\nRequest-Target:/checkout/v1/payment\nDigest:$digest";
        $signature = base64_encode(hash_hmac('sha256', $signatureComponent, $secretKey, true));

        $response = Http::withHeaders([
            "Content-Type" => "application/json",
            "Client-Id"    => $clientId,
            "Request-Id"   => $requestId,
            "Request-Timestamp" => $date,
            "Signature"    => "HMACSHA256=$signature",
        ])->withBody($body, 'application/json')
        ->post($sandboxUrl);

        // dd($response);


        if ($response->successful()) {
            $data = $response->json();

            // Simpan payment url/reference
            $order->update([
                'payment_url'  => $data['response']['payment']['url'] ?? null,
            ]);

            $cart = Cart::where('user_id', auth()->user()->id)->get();
            foreach ($cart as $item) {
                $item->delete();
            }

            // Redirect user ke halaman pembayaran
            return redirect()->away($data['response']['payment']['url']);
        }

        return back()->with('error', 'Gagal membuat transaksi DOKU.');
    }

    public function result($status, Order $order)
    {
        // Pastikan status di DB sudah diupdate via callback dari DOKU
        return view('users.result', [
            'order' => $order,
            'status' => $status, // success / failed
        ]);
    }
}
