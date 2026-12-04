<?php
namespace App\Services;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockService
{
    public function record(array $data): StockMovement
    {
        
        return DB::transaction(function () use ($data) {
            $p = Product::findOrFail($data['product_id']);

            if ($data['type'] === 'in') {
                $p->increment('quantity', $data['quantity']);
            } else {
               
                if ($p->quantity < $data['quantity']) {
                    throw ValidationException::withMessages([
                        'quantity' => 'Not enough stock! Available: '.$p->quantity.' only for '.$p->name
                    ]);
                }
                
                if ($data['quantity'] <= 0) {
                    throw ValidationException::withMessages([
                        'quantity' => 'Quantity must be at least 1.'
                    ]);
                }
                $p->decrement('quantity', $data['quantity']);
            }

            return StockMovement::create([
                'product_id' => $data['product_id'],
                'type' => $data['type'],
                'quantity' => $data['quantity'],
                'notes' => $data['notes'] ?? null,
            ]);
        });
    }
}