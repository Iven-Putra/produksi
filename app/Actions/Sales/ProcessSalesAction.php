<?php

namespace App\Actions\Sales;

use App\Models\Sales;
use App\DTOs\SalesData;
use App\Services\InventoryService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Exception;

class ProcessSalesAction
{
    public function __construct(
        protected InventoryService $inventoryService
    ) {}

    /**
     * Create a sales transaction and deduct finished goods stock via FIFO.
     */
    public function execute(SalesData $data): Sales
    {
        return DB::transaction(function () use ($data) {
            if (empty($data->items)) {
                throw new Exception("Transaksi penjualan harus berisi minimal satu produk.");
            }

            // 1. Generate unique invoice number
            $dateStr = now()->format('Ymd');
            $randomStr = strtoupper(Str::random(4));
            $salesNumber = "SLS-{$dateStr}-{$randomStr}";

            // 2. Create parent Sales record
            $sales = Sales::create([
                'nomor_penjualan' => $salesNumber,
                'customer_id' => $data->customerId,
                'tanggal' => $data->tanggal,
                'total' => 0, // Will sum during items creation
                'created_by' => Auth::id() ?? 1,
            ]);

            $runningTotal = 0;

            // 3. Process each sales item with FIFO stock deduction
            foreach ($data->items as $item) {
                $productId = (int) $item['product_id'];
                $qty = (float) $item['qty'];
                $price = (float) $item['harga'];
                $subtotal = $qty * $price;

                // FIFO stock reduction - will throw Exception if stock is insufficient
                $this->inventoryService->reduceProductStockFIFO(
                    salesId: $sales->id,
                    productId: $productId,
                    qtyToReduce: $qty,
                    salePrice: $price
                );

                $runningTotal += $subtotal;
            }

            // 4. Update the final total in parent Sales record
            $sales->total = $runningTotal;
            $sales->save();

            return $sales;
        });
    }
}
