<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class HandleDokuOrderNotif extends Controller
{
    public function handleNotification(Request $request)
    {
        $data = json_decode($request->getContent(), true);
        // dd($data);




        $notificationHeader = getallheaders();
        $notificationBody = file_get_contents('php://input');
        $notificationPath = '/api/doku/notif-hook'; // Adjust according to your notification path
        $secretKey = env('DOKU_SECRET_KEY'); // Adjust according to your secret key

        $digest = base64_encode(hash('sha256', $notificationBody, true));
        $rawSignature = "Client-Id:" . $notificationHeader['Client-Id'] . "\n"
            . "Request-Id:" . $notificationHeader['Request-Id'] . "\n"
            . "Request-Timestamp:" . $notificationHeader['Request-Timestamp'] . "\n"
            . "Request-Target:" . $notificationPath . "\n"
            . "Digest:" . $digest;

        $signature = base64_encode(hash_hmac('sha256', $rawSignature, $secretKey, true));
        // dd($signature);
        $finalSignature = 'HMACSHA256=' . $signature;
        // dd($finalSignature);
        // dd($notificationHeader);

        $invoiceNumber = $data['order']['invoice_number'];
        $status = strtoupper($data['transaction']['status']);

        $transaction = Order::where('invoice_number', $invoiceNumber)->first();

        $statusMapping = [
            'SUCCESS' => 'success',
            'FAILED' => 'failed',
            'PENDING' => 'pending',
        ];
        $paymentStatusMapping = [
            'SUCCESS' => 'paid',
            'FAILED' => 'unpaid',
            'PENDING' => 'unpaid',
        ];

        if (!$transaction) {
            return response()->json(['message' => 'Transaction not found'], 404);
        }
        if ($finalSignature == $notificationHeader['Signature']) {
            // TODO: Process if Signature is Valid
            // dd('ok');
            $transaction->update(['status' => $statusMapping[$status]]);
            $transaction->update(['payment_status' => $paymentStatusMapping[$status]]);
            $transaction->update(['payment_method' => $data['acquirer']['id']]);
            return response()->json(['message' => 'Notification received successfully'], 200);

            // TODO: Do update the transaction status based on the `transaction.status`
        } else {

            // dd('tolol');
            // TODO: Response with 400 errors for Invalid Signature
            return response()->json(['message' => 'Unknown transaction status'], 400);
        }
    }
}
