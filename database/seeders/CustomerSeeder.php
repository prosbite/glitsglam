<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = [
            [
                'first_name' => 'Maria',
                'last_name' => 'Santos',
                'contact_number' => '+63 917 123 4567',
                'address' => '123 Rizal Street, Manila',
                'social_media_link' => 'https://facebook.com/maria.santos',
                'admin_notes' => 'Regular customer, prefers white gowns',
            ],
            [
                'first_name' => 'Ana',
                'last_name' => 'Cruz',
                'contact_number' => '+63 918 234 5678',
                'address' => '456 Bonifacio Avenue, Quezon City',
                'social_media_link' => 'https://instagram.com/ana.cruz',
                'admin_notes' => 'Bride-to-be, looking for Filipiniana',
            ],
            [
                'first_name' => 'Cristina',
                'last_name' => 'Reyes',
                'contact_number' => '+63 919 345 6789',
                'address' => '789 Mabini Street, Cebu City',
                'social_media_link' => null,
                'admin_notes' => 'Debutante, needs accessories',
            ],
            [
                'first_name' => 'Elena',
                'last_name' => 'Garcia',
                'contact_number' => '+63 920 456 7890',
                'address' => '321 Aguinaldo Boulevard, Davao',
                'social_media_link' => 'https://facebook.com/elena.garcia',
                'admin_notes' => 'Corporate event coordinator',
            ],
            [
                'first_name' => 'Isabella',
                'last_name' => 'Torres',
                'contact_number' => '+63 921 567 8901',
                'address' => '654 Roxas Avenue, Makati',
                'social_media_link' => 'https://instagram.com/isabella.torres',
                'admin_notes' => 'Frequent renter, VIP customer',
            ],
            [
                'first_name' => 'Sophia',
                'last_name' => 'Mendoza',
                'contact_number' => '+63 922 678 9012',
                'address' => '987 P. Burgos Street, Pasig',
                'social_media_link' => null,
                'admin_notes' => 'New customer, first time renter',
            ],
            [
                'first_name' => 'Gabriela',
                'last_name' => 'Flores',
                'contact_number' => '+63 923 789 0123',
                'address' => '147 Katipunan Avenue, Quezon City',
                'social_media_link' => 'https://facebook.com/gabriela.flores',
                'admin_notes' => 'Prefers modern designs',
            ],
            [
                'first_name' => 'Camila',
                'last_name' => 'Villanueva',
                'contact_number' => '+63 924 890 1234',
                'address' => '258 España Boulevard, Manila',
                'social_media_link' => 'https://instagram.com/camila.villanueva',
                'admin_notes' => 'Bridal consultant, bulk orders',
            ],
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }
    }
}
