<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\QrHistory;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;

class QrController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function generate(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'subject' => 'required',
            'message' => 'required'
        ]);

        $qrData =
            "Email: {$request->email}\n" .
            "Subject: {$request->subject}\n" .
            "Message: {$request->message}";

        $qr = QrHistory::create([
            'email' => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
            'qr_data' => $qrData,
            'is_paid' => false
        ]);

        session(['qr_id' => $qr->id]);

        $result = Builder::create()
            ->writer(new PngWriter())
            ->data($qrData)
            ->size(300)
            ->build();

        return view('home', [
            'qrData' => $qrData,
            'qrImage' => base64_encode($result->getString())
        ]);
    }

    public function history()
    {
        $histories = QrHistory::latest()->get();
        return view('history', compact('histories'));
    }

    public function download(Request $request)
    {
        $result = Builder::create()
            ->writer(new PngWriter())
            ->data($request->qr_data)
            ->size(300)
            ->build();

        return response($result->getString())
            ->header('Content-Type', 'image/png')
            ->header('Content-Disposition', 'attachment; filename="qrcode.png"');
    }
}