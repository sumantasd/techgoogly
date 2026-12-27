<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use App\Services\Payments\CentralPaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PaymentWebhookController extends Controller
{
    public function handle(Request $request, string $gateway, CentralPaymentService $paymentService): JsonResponse
    {
        try {
            $result = $paymentService->handleWebhook(
                $gateway,
                $request->getContent(),
                $request->headers->all()
            );

            return response()->json($result, 200);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => 'rejected',
                'message' => 'Invalid webhook signature.',
            ], 403);
        }
    }
}
