<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SalesController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('name')->get();

        $productsJs = $products->map(function ($p) {
            return [
                'id'    => $p->id,
                'name'  => $p->name,
                'sku'   => $p->sku,
                'price' => (float) $p->price,
                'stock' => (int) $p->current_stock,
            ];
        })->values()->all();

        $customers = Customer::orderBy('name')->get(['id','name','phone','email','address']);

        return view('sales.create', compact('productsJs', 'customers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id'   => ['nullable','exists:customers,id'],

            'customer_name' => ['required_without:customer_id','string','max:120'],
            'customer_phone'=> ['required_without:customer_id','string','max:40'],

            // আপনি বলছেন customer_email না, শুধু email
            'email'         => ['nullable','email','max:150'],

            // customer_address না, শুধু address
            'address'       => ['nullable','string','max:255'],

            'sold_at'       => ['nullable','date'],
            'notes'         => ['nullable','string','max:255'],
            'discount'      => ['nullable','numeric','min:0'],
            'tax'           => ['nullable','numeric','min:0'],
            'paid'          => ['nullable','numeric','min:0'],

            'items'                 => ['required','array','min:1'],
            'items.*.product_id'    => ['required','exists:products,id'],
            'items.*.qty'           => ['required','integer','min:1'],
            'items.*.unit_price'    => ['required','numeric','min:0'],
        ]);

        $soldAt = $data['sold_at'] ?? now();
        $discount = (float)($data['discount'] ?? 0);
        $tax = (float)($data['tax'] ?? 0);
        $paid = (float)($data['paid'] ?? 0);

        return DB::transaction(function () use ($request, $data, $soldAt, $discount, $tax, $paid) {

            // -------------------------
            // 1) CUSTOMER RESOLVE
            // -------------------------
            if (!empty($data['customer_id'])) {
                // Existing customer selected
                $customer = Customer::findOrFail($data['customer_id']);

                $customerName = $customer->name;
                $customerPhone = $customer->phone;

            } else {
                $customer = Customer::firstOrCreate(
                    ['phone' => $data['customer_phone']],
                    [
                        'name'    => $data['customer_name'],
                        'email'   => $data['email'] ?? null,
                        'address' => $data['address'] ?? null,
                    ]
                );

                $dirty = false;

                if ($customer->name !== $data['customer_name']) {
                    $customer->name = $data['customer_name'];
                    $dirty = true;
                }

                if (!empty($data['email']) && $customer->email !== $data['email']) {
                    $customer->email = $data['email'];
                    $dirty = true;
                }

                if (!empty($data['address']) && $customer->address !== $data['address']) {
                    $customer->address = $data['address'];
                    $dirty = true;
                }

                if ($dirty) {
                    $customer->save();
                }

                $customerName = $data['customer_name'];
                $customerPhone = $data['customer_phone'];
            }

            // -------------------------
            // 2) CALCULATE TOTALS + LOCK STOCK
            // -------------------------
            $subtotal = 0.0;
            $normalizedItems = [];

            foreach ($data['items'] as $row) {
                $product = Product::lockForUpdate()->findOrFail($row['product_id']);
                $qty = (int)$row['qty'];
                $unit = (float)$row['unit_price'];

                if ($product->current_stock < $qty) {
                    return back()
                        ->withErrors(['items' => "{$product->name} stock not enough"])
                        ->withInput();
                }

                $line = round($qty * $unit, 2);
                $subtotal += $line;

                $normalizedItems[] = [$product, $qty, $unit, $line];
            }

            $total = max(0, $subtotal - $discount + $tax);
            $due = max(0, $total - $paid);

            // -------------------------
            // 3) INVOICE NO
            // -------------------------
            $invoiceNo = 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));

            // -------------------------
            // 4) CREATE SALE
            // -------------------------
            $sale = Sale::create([
                'invoice_no'     => $invoiceNo,

                'customer_id'    => $customer->id,

                // snapshot fields
                'customer_name'  => $customerName,
                'customer_phone' => $customerPhone,

                'subtotal'       => $subtotal,
                'discount'       => $discount,
                'tax'            => $tax,
                'total'          => $total,
                'paid'           => $paid,
                'due'            => $due,
                'notes'          => $data['notes'] ?? null,
                'sold_at'        => $soldAt,
                'user_id'        => $request->user()->id,
            ]);

            // -------------------------
            // 5) ITEMS + STOCK MOVEMENT
            // -------------------------
            foreach ($normalizedItems as [$product, $qty, $unit, $line]) {
                SaleItem::create([
                    'sale_id'       => $sale->id,
                    'product_id'    => $product->id,
                    'product_name'  => $product->name,
                    'sku'           => $product->sku,
                    'qty'           => $qty,
                    'unit_price'    => $unit,
                    'line_total'    => $line,
                ]);

                // decrease stock
                $product->current_stock -= $qty;
                $product->save();

                StockMovement::create([
                    'product_id' => $product->id,
                    'type'       => 'OUT',
                    'quantity'   => $qty,
                    'note'       => 'Sale ' . $invoiceNo,
                    'moved_at'   => $soldAt,
                    'ref_type'   => 'SALE',
                    'ref_id'     => $sale->id,
                    'user_id'    => $request->user()->id,
                ]);
            }

            return redirect()->route('sales.show', $sale)->with('success', 'Sale created');
        });
    }

    public function show(Sale $sale)
    {
        $sale->load(['items','customer','user']);
        return view('sales.show', compact('sale'));
    }

    public function print(Sale $sale)
    {
        $sale->load(['items','customer','user']);
        return view('sales.print', compact('sale'));
    }
}
