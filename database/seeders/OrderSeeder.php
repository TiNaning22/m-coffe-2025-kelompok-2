<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        // Cek ketersediaan data yang dibutuhkan
        $outletCount = DB::table('outlets')->count();
        $userCount = DB::table('users')->count();
        $shiftCount = DB::table('shifts')->count();
        $memberCount = DB::table('members')->count();
        $productCount = DB::table('products')->where('id', '<=', 10)->count();
        
        if ($outletCount == 0 || $userCount == 0 || $shiftCount == 0 || $productCount == 0) {
            $this->command->error('Data master belum lengkap!');
            $this->command->error("Outlets: $outletCount, Users: $userCount, Shifts: $shiftCount, Products (1-10): $productCount");
            $this->command->info('Pastikan tabel outlets, users, shifts, dan products sudah memiliki data.');
            return;
        }
        
        $this->command->info("Membuat 500 orders...");
        
        $orders = [];
        $orderItems = [];
        
        // Rentang waktu: 2025-04-01 sampai 2025-12-10
        $startDate = Carbon::create(2025, 4, 1);
        $endDate = Carbon::create(2026, 01, 04);
        $totalDays = $startDate->diffInDays($endDate);
        
        // Membuat 500 order sebagai contoh
        for ($i = 1; $i <= 500; $i++) {
            // Random tanggal dalam rentang
            $randomDays = rand(0, $totalDays);
            $orderDate = $startDate->copy()->addDays($randomDays);
            
            $orderNumber = 'ORD-' . $orderDate->format('Ymd') . '-' . str_pad($i, 4, '0', STR_PAD_LEFT);
            $subtotal = 0;
            $discount = rand(0, 50) * 1000; // Diskon 0 - 50rb
            
            // Data order
            $orderId = $i;
            $orders[] = [
                'id' => $orderId,
                'order_number' => $orderNumber,
                'outlet_id' => rand(1, $outletCount),
                'user_id' => rand(1, $userCount),
                'shift_id' => rand(1, $shiftCount),
                'member_id' => ($memberCount > 0 && rand(0, 1)) ? rand(1, $memberCount) : null,
                'subtotal' => 0, // Akan diupdate setelah item dihitung
                'tax' => 0, // Akan dihitung
                'discount' => $discount,
                'total' => 0, // Akan dihitung
                'total_paid' => 0, // Akan dihitung
                'change' => 0, // Akan dihitung
                'payment_method' => rand(0, 1) ? 'cash' : 'qris',
                'status' => 'completed',
                'notes' => rand(0, 1) ? 'Pesanan ' . $i : null,
                'created_at' => $orderDate,
                'updated_at' => $orderDate,
                'deleted_at' => null,
            ];
            
            // Membuat 1-5 item per order dengan product_id 1-10
            $itemCount = rand(1, 5);
            for ($j = 0; $j < $itemCount; $j++) {
                $quantity = rand(1, 5);
                $price = rand(10, 100) * 1000; // Harga 10rb - 100rb
                $itemDiscount = rand(0, 10) * 1000; // Diskon item 0 - 10rb
                $itemSubtotal = ($price * $quantity) - $itemDiscount;
                
                $orderItems[] = [
                    'order_id' => $orderId,
                    'product_id' => rand(1, 10), // Product ID 1-10 sesuai permintaan
                    'quantity' => $quantity,
                    'price' => $price,
                    'discount' => $itemDiscount,
                    'subtotal' => $itemSubtotal,
                    'created_at' => $orderDate,
                    'updated_at' => $orderDate,
                ];
                
                $subtotal += $itemSubtotal;
            }
            
            // Update total order
            $tax = $subtotal * 0.1; // PPN 10%
            $total = $subtotal + $tax - $discount;
            $totalPaid = ceil($total / 1000) * 1000; // Pembulatan ke ribuan
            $change = $totalPaid - $total;
            
            $orders[$i - 1]['subtotal'] = $subtotal;
            $orders[$i - 1]['tax'] = $tax;
            $orders[$i - 1]['total'] = $total;
            $orders[$i - 1]['total_paid'] = $totalPaid;
            $orders[$i - 1]['change'] = $change;
        }
        
        // Insert data dalam batch untuk performa lebih baik
        $this->command->info("Menyimpan orders...");
        foreach (array_chunk($orders, 100) as $chunk) {
            DB::table('orders')->insert($chunk);
        }
        
        $this->command->info("Menyimpan order items...");
        foreach (array_chunk($orderItems, 500) as $chunk) {
            DB::table('order_items')->insert($chunk);
        }

        // Orders dibuat dengan id eksplisit, jadi sequence Postgres perlu disamakan
        // manual agar insert berikutnya (mis. via API) tidak bentrok dengan id yang sudah dipakai.
        if (DB::connection()->getDriverName() === 'pgsql') {
            DB::statement("select setval('orders_id_seq', (select max(id) from orders))");
        }

        $this->command->info("Selesai! 500 orders dengan " . count($orderItems) . " items telah dibuat.");
    }
}