<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cartService) {}

    public function index()
    {
        $totals = $this->cartService->calculateTotals();
        return view('public.order.cart', compact('totals'));
    }

    public function add(Request $request): JsonResponse
    {
        $request->validate([
            'menu_item_id' => 'required|integer|exists:menu_items,id',
            'quantity'     => 'sometimes|integer|min:1|max:20',
            'variant_id'   => 'nullable|integer|exists:menu_item_variants,id',
            'addons'       => 'nullable|array',
            'addons.*'     => 'integer|exists:menu_item_addons,id',
            'notes'        => 'nullable|string|max:200',
        ]);

        try {
            $cart = $this->cartService->addItem(
                $request->menu_item_id,
                $request->quantity ?? 1,
                $request->variant_id,
                $request->addons ?? [],
                $request->notes ?? ''
            );

            return response()->json([
                'success'    => true,
                'message'    => 'Item added to cart',
                'cart_count' => $this->cartService->getItemCount(),
                'cart'       => $cart,
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function update(Request $request): JsonResponse
    {
        $request->validate([
            'cart_key' => 'required|string',
            'quantity' => 'required|integer|min:0|max:20',
        ]);

        $cart   = $this->cartService->updateQuantity($request->cart_key, $request->quantity);
        $totals = $this->cartService->calculateTotals();

        return response()->json([
            'success'    => true,
            'cart_count' => $this->cartService->getItemCount(),
            'totals'     => $totals,
        ]);
    }

    public function remove(Request $request): JsonResponse
    {
        $request->validate(['cart_key' => 'required|string']);

        $this->cartService->removeItem($request->cart_key);
        $totals = $this->cartService->calculateTotals();

        return response()->json([
            'success'    => true,
            'cart_count' => $this->cartService->getItemCount(),
            'totals'     => $totals,
        ]);
    }

    public function applyCoupon(Request $request): JsonResponse
    {
        $request->validate(['code' => 'required|string|max:50']);

        $totals = $this->cartService->calculateTotals($request->code);

        if ($totals['coupon']) {
            return response()->json(['success' => true, 'message' => 'Coupon applied!', 'totals' => $totals]);
        }

        return response()->json(['success' => false, 'message' => 'Invalid or expired coupon code.'], 422);
    }

    public function count(): JsonResponse
    {
        return response()->json(['count' => $this->cartService->getItemCount()]);
    }

    public function data(): JsonResponse
    {
        $totals = $this->cartService->calculateTotals();
        return response()->json([
            'cart'       => array_values($totals['cart']),
            'subtotal'   => $totals['subtotal'],
            'tax'        => $totals['tax'],
            'delivery_fee' => $totals['delivery_fee'],
            'discount'   => $totals['discount'],
            'total'      => $totals['total'],
            'item_count' => $totals['item_count'],
        ]);
    }
}
