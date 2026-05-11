<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;
use App\Models\QrHistory;

class PaymentController extends Controller
{
    public function pay(Request $request)
    {
        Config::$serverKey = config('midtrans.serverKey');
        Config::$isProduction = false;
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $qr = QrHistory::find(session('qr_id'));

        if (!$qr) {
            return response()->json(['error' => 'QR tidak ditemukan']);
        }

        $orderId = 'QR-' . $qr->id . '-' . time();

        $qr->update([
            'order_id' => $orderId
        ]);

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => 10000,
            ],
            'customer_details' => [
                'email' => $request->email
            ]
        ];

        return response()->json([
            'token' => Snap::getSnapToken($params)
        ]);
    }

    public function callback(Request $request)
    {
        $qr = QrHistory::where('order_id', $request->order_id)->first();

        if ($qr) {
            $qr->update([
                'is_paid' => 1
            ]);
        }

        return response()->json(['status' => 'ok']);
    }
}