<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Log;

class XenditWebhookController extends Controller
{
    public function handle(Request $request)
    {
        try {
            $data = $request->all();
            
            // Log incoming webhook for debugging
            Log::info('Xendit Webhook Received:', $data);

            // Verify Xendit Token (Optional but recommended)
            // You can verify the token here if you set callback verification token in Xendit Dashboard

            $external_id = $data['external_id'] ?? null;
            $status = $data['status'] ?? null;

            if (!$external_id) {
                return response()->json(['message' => 'Invalid data'], 400);
            }

            // Extract Order ID from external_id (format: order-{time}-{id})
            $parts = explode('-', $external_id);
            $order_id = end($parts); // The exact implementation depends on how we constructed external_id

            // Better way: Find order by external_id if we stored it, 
            // but we stored xendit_invoice_id. existing structure didn't store external_id.
            // Let's rely on xendit_invoice_id if passed, or parse external_id.
            // The Xendit invoice object usually has 'id' which matches xendit_invoice_id in our DB.
            
            $invoice_id = $data['id'] ?? null;

            $order = Order::where('xendit_invoice_id', $invoice_id)->first();

            if (!$order) {
                return response()->json(['message' => 'Order not found'], 404);
            }

            if ($status === 'PAID') {
                $order->update([
                    'status' => 'processing',
                    'payment_status' => 'paid'
                ]);
            } elseif ($status === 'EXPIRED') {
                $order->update([
                    'status' => 'cancelled',
                    'payment_status' => 'expired'
                ]);
            }

            return response()->json(['message' => 'Success']);

        } catch (\Exception $e) {
            Log::error('Xendit Webhook Error: ' . $e->getMessage());
            return response()->json(['message' => 'Internal Server Error'], 500);
        }
    }
}
