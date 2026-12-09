<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Service;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['name' => 'Cuci Kering', 'unit' => 'kg', 'price' => 7000, 'description' => 'Cuci + kering, lipat rapi'],
            ['name' => 'Cuci Setrika', 'unit' => 'kg', 'price' => 10000, 'description' => 'Cuci + kering + setrika'],
            ['name' => 'Setrika Saja', 'unit' => 'kg', 'price' => 5000, 'description' => 'Setrika pakaian pelanggan'],
            ['name' => 'Cuci Bed Cover', 'unit' => 'pcs', 'price' => 25000, 'description' => 'Bed cover single / double'],
            ['name' => 'Cuci Selimut', 'unit' => 'pcs', 'price' => 20000, 'description' => 'Selimut tebal / tipis'],
            ['name' => 'Cuci Sepatu', 'unit' => 'pcs', 'price' => 30000, 'description' => 'Sepatu sneakers / kulit'],
            ['name' => 'Express 1 Hari', 'unit' => 'kg', 'price' => 15000, 'description' => 'Cuci setrika selesai 1 hari'],
        ];
        foreach ($services as $service) {
            Service::firstOrCreate(['name' => $service['name']], $service);
        }

        $customers = [
            ['name' => 'Budi Santoso', 'phone' => '081234567890', 'address' => 'Jl. Merdeka No. 12'],
            ['name' => 'Siti Aminah', 'phone' => '082345678901', 'address' => 'Jl. Sudirman No. 45'],
            ['name' => 'Andi Wijaya', 'phone' => '083456789012', 'address' => 'Jl. Diponegoro No. 8'],
        ];
        foreach ($customers as $customer) {
            Customer::firstOrCreate(['name' => $customer['name']], $customer);
        }
    }
}
