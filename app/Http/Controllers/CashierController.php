<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CashierController extends Controller
{
    public function index()
    {
        return view('cashier.index');
    }

    public function showTransaction(Transaction $transaction)
    {
        // Ensure this transaction belongs to the current cashier
        if ($transaction->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $transaction->load('user', 'transactionItems.product');
        return view('cashier.transaction', compact('transaction'));
    }

    public function printInvoice(Transaction $transaction)
    {
        // Ensure this transaction belongs to the current cashier
        if ($transaction->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $transaction->load('user', 'transactionItems.product');
        $pdf = Pdf::loadView('cashier.invoice', compact('transaction'));

        return $pdf->download('invoice-' . $transaction->transaction_number . '.pdf');
    }

    public function getAllProducts()
    {
        $products = Product::with('category')
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        return response()->json($products);
    }

    public function searchProducts(Request $request)
    {
        $query = $request->get('q');
        $products = Product::where('name', 'like', "%{$query}%")
            ->orWhere('sku', 'like', "%{$query}%")
            ->where('stock', '>', 0)
            ->limit(10)
            ->get();

        return response()->json($products);
    }

    public function addToCart(Request $request)
    {
        $productId = $request->input('product_id');
        $product = Product::find($productId);

        if (!$product || $product->stock <= 0) {
            return response()->json(['success' => false, 'message' => 'Product not available or out of stock']);
        }

        $product->decrement('stock', 1);

        return response()->json(['success' => true]);
    }

    public function removeFromCart(Request $request)
    {
        $productId = $request->input('product_id');
        $quantity = $request->input('quantity', 1);
        $product = Product::find($productId);

        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Product not found']);
        }

        $product->increment('stock', $quantity);

        return response()->json(['success' => true]);
    }

    public function checkout(Request $request)
    {
        $cartJson = $request->input('cart', '[]');
        $cart = json_decode($cartJson, true);
        if (!is_array($cart)) {
            $cart = [];
        }
        $paidAmount = $request->input('paid_amount');
        $paymentMethod = $request->input('payment_method', 'cash');

        if (empty($cart)) {
            return redirect()->back()->with('error', 'Cart is empty');
        }

        DB::beginTransaction();
        try {
            $totalAmount = 0;
            $transactionNumber = 'TXN-' . time() . '-' . Auth::id();

            $transaction = Transaction::create([
                'transaction_number' => $transactionNumber,
                'user_id' => Auth::id(),
                'total_amount' => 0, // will update
                'paid_amount' => $paymentMethod === 'cash' ? $paidAmount : $totalAmount, // for digital payments, paid_amount equals total
                'change_amount' => $paymentMethod === 'cash' ? 0 : null, // will calculate for cash only
                'payment_method' => $paymentMethod,
                'status' => 'pending',
            ]);

            foreach ($cart as $item) {
                $product = Product::find($item['id']);
                // Stock already decreased on add to cart, so no need to check or decrement here

                $subtotal = $product->selling_price * $item['quantity'];
                $totalAmount += $subtotal;

                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->selling_price,
                    'subtotal' => $subtotal,
                ]);

                // Stock already decreased on add, no need to decrement again
            }

            // For cash payments, check if paid amount is sufficient
            if ($paymentMethod === 'cash') {
                $changeAmount = $paidAmount - $totalAmount;
                if ($changeAmount < 0) {
                    DB::rollBack();
                    return redirect()->back()->with('error', 'Insufficient payment amount');
                }
                $transaction->update([
                    'total_amount' => $totalAmount,
                    'paid_amount' => $paidAmount,
                    'change_amount' => $changeAmount,
                    'status' => 'completed',
                ]);
            } else {
                // For digital payments, payment is exact
                $transaction->update([
                    'total_amount' => $totalAmount,
                    'paid_amount' => $totalAmount,
                    'change_amount' => null,
                    'status' => 'completed',
                ]);
            }

            DB::commit();

            // Redirect to confirmation page instead of direct download
            return redirect()->route('cashier.transaction.show', $transaction)->with('success', 'Transaction completed successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Transaction failed: ' . $e->getMessage());
        }
    }
}
