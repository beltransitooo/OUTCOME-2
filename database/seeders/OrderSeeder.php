<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\User;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();

        Order::create([
            'invoice_number' => 'INV-001',
            'customer_number' => 'CUST-001',
            'customer_name' => 'Juan Pérez',
            'fiscal_data' => 'RFC: JUAP800101XXX',
            'delivery_address' => 'Av. Principal #123, Culiacán',
            'notes' => 'Entrega urgente',
            'status' => 'Ordered',
            'process_name' => null,
            'process_date' => null,
            'evidence_photo' => null,
            'user_id' => $user->id,
        ]);

        Order::create([
            'invoice_number' => 'INV-002',
            'customer_number' => 'CUST-002',
            'customer_name' => 'María López',
            'fiscal_data' => 'RFC: MALO850202XXX',
            'delivery_address' => 'Calle Secundaria #456, Culiacán',
            'notes' => 'Entregar en horario laboral',
            'status' => 'In process',
            'process_name' => 'Preparación en almacén',
            'process_date' => now(),
            'evidence_photo' => null,
            'user_id' => $user->id,
        ]);

        Order::create([
            'invoice_number' => 'INV-003',
            'customer_number' => 'CUST-003',
            'customer_name' => 'Carlos García',
            'fiscal_data' => 'RFC: CAGA900303XXX',
            'delivery_address' => 'Blvd. Central #789, Culiacán',
            'notes' => 'Cliente frecuente',
            'status' => 'Delivered',
            'process_name' => 'Entrega completada',
            'process_date' => now(),
            'evidence_photo' => 'evidences/sample.jpg',
            'user_id' => $user->id,
        ]);
    }
}