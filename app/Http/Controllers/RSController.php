<?php

namespace App\Http\Controllers;

use App\Models\BloodRequest;
use App\Models\Distribution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RSController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        $recentRequests = BloodRequest::where('hospital_id', $user->hospital_id)
            ->latest()
            ->limit(5)
            ->get();

        $pendingRequests = BloodRequest::where('hospital_id', $user->hospital_id)
            ->where('status', 'pending')
            ->count();

        $weeklyReceipts = Distribution::whereHas('bloodRequest', function ($q) use ($user) {
            $q->where('hospital_id', $user->hospital_id);
        })->count();

        return view('rs.dashboard', compact(
            'recentRequests',
            'pendingRequests',
            'weeklyReceipts'
        ));
    }

    public function createRequest()
    {
        return view('rs.create-request');
    }

    public function storeRequest(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'blood_type'   => 'required',
            'rhesus'       => 'required',
            'quantity'     => 'required|integer|min:1',
            'urgency'      => 'required',
            'patient_info' => 'nullable'
        ]);

        BloodRequest::create([
            ...$validated,
            'hospital_id'    => $user->hospital_id,
            'created_by'     => $user->id,
            'status'         => 'approved',
            'payment_status' => 'unpaid',
            'total_price'    => $validated['quantity'] * 350000,
        ]);

        return redirect()->route('rs.requests')
            ->with('success', 'Request berhasil dibuat');
    }

    public function requests()
    {
        $user = Auth::user();

        $requests = BloodRequest::where('hospital_id', $user->hospital_id)
            ->latest()
            ->paginate(10);

        return view('rs.requests', compact('requests'));
    }

    /*
    =====================================
    PAYMENT
    =====================================
    */

    public function payment($id)
    {
        $request = BloodRequest::findOrFail($id);

        // Config Midtrans
        \Midtrans\Config::$serverKey    = config('services.midtrans.serverKey');
        \Midtrans\Config::$isProduction = config('services.midtrans.isProduction');
        \Midtrans\Config::$isSanitized  = config('services.midtrans.isSanitized');
        \Midtrans\Config::$is3ds        = config('services.midtrans.is3ds');

        // Jika total price kosong / nol
        $grossAmount = ($request->total_price && $request->total_price > 0)
            ? $request->total_price
            : ($request->quantity * 350000);

        // Jika belum ada token baru generate
        if (!$request->payment_token) {

            $params = [
                'transaction_details' => [
                    'order_id' => 'ORDER-' . $request->id . '-' . time(),
                    'gross_amount' => $grossAmount,
                ],
                'customer_details' => [
                    'first_name' => auth()->user()->name,
                    'email'      => auth()->user()->email,
                ]
            ];

            $snapToken = \Midtrans\Snap::getSnapToken($params);

            $request->update([
                'payment_token' => $snapToken,
                'total_price'   => $grossAmount
            ]);
        }

        return view('rs.payment', compact('request'));
    }

    public function pay($id)
    {
        $request = BloodRequest::findOrFail($id);

        $request->update([
            'payment_status' => 'paid',
            'status' => 'processed'
        ]);

        return redirect()->route('rs.requests')
            ->with('success', 'Pembayaran berhasil');
    }

    /*
    =====================================
    BLOOD RECEIPT
    =====================================
    */

    public function bloodReceipt()
    {
        $distributions = Distribution::latest()->get();

        return view('rs.blood-receipt', compact('distributions'));
    }

    public function confirmReceipt(Request $request, $id)
    {
        return back()->with('success', 'Penerimaan dikonfirmasi');
    }

    /*
    =====================================
    HISTORY
    =====================================
    */

    public function history()
    {
        return view('rs.history');
    }

    /*
    =====================================
    PROFILE
    =====================================
    */

    public function profile()
    {
        return view('rs.profile');
    }

    public function updateProfile(Request $request)
    {
        return back()->with('success', 'Profil diperbarui');
    }

    /*
    =====================================
    STAFF
    =====================================
    */

    public function addStaff(Request $request)
    {
        return back()->with('success', 'Staff ditambahkan');
    }

    public function deleteStaff($id)
    {
        return response()->json([
            'success' => true
        ]);
    }
}