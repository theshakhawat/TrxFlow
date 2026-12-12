<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\ParseStatus;
use App\Http\Controllers\Controller;
use App\Models\SmsMessage;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SmsLogController extends Controller
{
    public function __invoke(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['nullable', Rule::enum(ParseStatus::class)],
            'search' => ['nullable', 'string', 'max:50'],
        ]);

        $smsMessages = SmsMessage::with(['device', 'payment'])
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('parse_status', $status))
            ->when($filters['search'] ?? null, fn ($query, $search) => $query->where(function ($query) use ($search): void {
                $query->where('trx_id', 'like', "%{$search}%")->orWhere('customer_number', 'like', "%{$search}%");
            }))
            ->latest('received_at')
            ->paginate(30)
            ->withQueryString();

        return view('dashboard.sms', ['smsMessages' => $smsMessages, 'filters' => $filters]);
    }
}
