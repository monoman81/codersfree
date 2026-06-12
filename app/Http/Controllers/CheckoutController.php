<?php

namespace App\Http\Controllers;

use App\Models\Course;
use CodersFree\Shoppingcart\Facades\Cart;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CheckoutController extends Controller
{

    public function index()
    {
        return view('checkout.index');
    }

    public function createPaypalOrder()
    {
        $paypal_url = config('services.paypal.url')."/v2/checkout/orders";
        $access_token = $this->generateAccessToken();

        try {
            return Http::withHeaders([
                'Content-Type' => 'application/json',
                'Authorization' => 'Bearer ' . $access_token,
            ])->post($paypal_url, $this->generatePayload())->json();
        } catch (ConnectionException $e) {
            return response()->json([
                'message' => 'Connection error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function capturePaypalOrder(Request $request)
    {
        $order_id = $request->get('order_id');
        $paypal_url = config('services.paypal.url')."/v2/checkout/orders/{$order_id}/capture";
        $access_token = $this->generateAccessToken();
        try {
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Authorization' => 'Bearer ' . $access_token,
            ])->post($paypal_url, [
                'intent' => 'CAPTURE',
            ])->json();

            if (!isset($response["status"]) || $response["status"] !== "COMPLETED") {
                throw new \Exception("Payment failed");
            }

            Cart::instance("shopping");
            foreach(Cart::content() as $item)
            {
                $course = Course::find($item->id);
                $course->students()->attach(auth()->id());
            }
            Cart::destroy();
            Cart::store(auth()->id());

            return redirect()->route("thank-you");
        } catch (ConnectionException $e) {
            return response()->json([
                'message' => 'Connection error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function generateAccessToken(): string
    {
        $client_id = config('services.paypal.client_id');
        $client_secret = config('services.paypal.client_secret');
        $paypal_url = config('services.paypal.url')."/v1/oauth2/token";

        $auth = base64_encode($client_id . ':' . $client_secret);

        $response = Http::withHeaders([
            'Authorization' => 'Basic ' . $auth,
        ])->asForm()->post($paypal_url, [
            'grant_type' => 'client_credentials',
        ])->json();

        return $response["access_token"];
    }

    public function generatePayload(): array
    {
        Cart::instance("shopping");
        return [
            'intent' => 'CAPTURE',
            'purchase_units' => [
                [
                    'amount' => [
                        'currency_code' => 'USD',
                        'value' => Cart::subtotal(),
                        'breakdown' => [
                            'item_total' => [
                                'currency_code' => 'USD',
                                'value' => Cart::subtotal(),
                            ],
                            [
                                'discounts' => [
                                    'currency_code' => 'USD',
                                    'value' => 0,
                                ]
                            ]
                        ],
                    ],
                    'items' => Cart::content()->map(function ($item) {
                        return [
                            'name' => $item->name,
                            'unit_amount' => [
                                'currency_code' => 'USD',
                                'value' => $item->price,
                            ],
                            'quantity' => $item->qty,
                            'sku' => $item->id
                        ];
                    })->values()->toArray()
                ]
            ]
        ];
    }

}
