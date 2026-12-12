<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Payment;
use App\Models\SmsMessage;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OverviewController extends Controller
{
    public function __invoke(Request $request): View
    {
        $merchant = $request->user()->merchant->load('plan');

        $paidToday = Payment::where('status', PaymentStatus::Paid)->where('paid_at', '>=', today());
        $paidThisMonth = Payment::where('status', PaymentStatus::Paid)->where('paid_at', '>=', now()->startOfMonth());

        return view('dashboard.overview', [
            'merchant' => $merchant,
            'todayCount' => (clone $paidToday)->count(),
            'todayAmount' => (clone $paidToday)->sum('amount'),
            'monthCount' => (clone $paidThisMonth)->count(),
            'monthAmount' => (clone $paidThisMonth)->sum('amount'),
            'pendingCount' => Payment::where('status', PaymentStatus::Pending)->where('expires_at', '>', now())->count(),
            'devices' => Device::whereNull('revoked_at')->latest('last_seen_at')->get(),
            'recentPayments' => Payment::latest()->limit(8)->get(),
            'unparsedSmsCount' => SmsMessage::where('parse_status', 'failed')->where('created_at', '>=', now()->subDays(7))->count(),
            'hasWallets' => $merchant->wallets()->exists(),
        ]);
    }
}
