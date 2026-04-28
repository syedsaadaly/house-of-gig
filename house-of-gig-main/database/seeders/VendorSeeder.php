<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class VendorSeeder extends Seeder
{
    public function run()
    {
        $vendor = User::create([
            'name' => 'Vendor One',
            'email' => 'vendor@vendor.com',
            'password' => Hash::make('vendor!@#'),
        ]);

        $vendor->assignRole('vendor');
    }
    
}
