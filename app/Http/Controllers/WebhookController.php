<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Deposit;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->all();
        Log::info('TransactPay webhook received', $payload);

        $data = $payload['Data'] ?? null;

        if (!$data || !isset($data['PaymentReference'])) {
            Log::warning('Webhook missing Data.PaymentReference', $payload);
            return response()->json(['error' => 'No PaymentReference'], 400);
        }

        $reference = $data['PaymentReference'];

        $deposit = Deposit::where('reference', $reference)->first();

        if (!$deposit) {
            Log::warning("Webhook: unknown reference $reference");
            return response()->json(['error' => 'Unknown reference'], 404);
        }

        $statusId = intval($data['StatusId'] ?? 0);
        $statusTxt = strtolower($data['Status'] ?? '');

        if ($statusId === 5 || $statusTxt === 'successful') {
            $deposit->markSuccessful($payload); // uses full payload for meta
            return response()->json(['status' => 'success']);
        }

        return response()->json(['status' => 'ignored']);
    }
}
