<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Notification;

class MidtransController extends Controller
{
    public function handleNotification(Request $request)
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production');

        try {
            $notification = new Notification();
            
            $order = Order::where('order_number', $notification->order_id)->firstOrFail();
            $transactionStatus = $notification->transaction_status;
            $type = $notification->payment_type;
            $orderId = $notification->order_id;
            $fraud = $notification->fraud_status;

            $vaNumber = null;
            $vendorName = null;
            if (!empty($notification->va_numbers[0])) {
                $vaNumber = $notification->va_numbers[0]->va_number;
                $vendorName = $notification->va_numbers[0]->bank;
            }

            $paymentStatus = null;
            if ($transactionStatus == 'capture') {
                // For credit card transaction, we need to check whether transaction is challenge by FDS or not
                if ($type == 'credit_card') {
                    if ($fraud == 'challenge') {
                        // TODO set payment status in merchant's database to 'Challenge by FDS'
                        // TODO merchant should decide whether this transaction is authorized or not in MAP
                        $paymentStatus = Order::PAYMENT_PENDING;
                    } else {
                        // TODO set payment status in merchant's database to 'Success'
                        $paymentStatus = Order::PAYMENT_PAID;
                    }
                }
            } else if ($transactionStatus == 'settlement') {
                // TODO set payment status in merchant's database to 'Settlement'
                $paymentStatus = Order::PAYMENT_PAID;
            } else if ($transactionStatus == 'pending') {
                // TODO set payment status in merchant's database to 'Pending'
                $paymentStatus = Order::PAYMENT_PENDING;
            } else if ($transactionStatus == 'deny') {
                // TODO set payment status in merchant's database to 'Denied'
                $paymentStatus = Order::PAYMENT_FAILED;
            } else if ($transactionStatus == 'expire') {
                // TODO set payment status in merchant's database to 'expire'
                $paymentStatus = Order::PAYMENT_FAILED;
            } else if ($transactionStatus == 'cancel') {
                // TODO set payment status in merchant's database to 'Denied'
                $paymentStatus = Order::PAYMENT_FAILED;
            }

            $order->payment_status = $paymentStatus;

            $order->midtrans_response = array_merge((array) $notification, [
                'va_number' => $vaNumber,
                'vendor_name' => $vendorName,
            ]);

            $order->save();

            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}