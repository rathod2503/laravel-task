<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;

class CompanySeeder extends Seeder
{
    public function run()
    {
        Company::insert([
            [
                'name' => 'Google',
                'email' => 'contact@google.com',
                'website' => 'https://google.com',
                'status' => 1,
            ],
            [
                'name' => 'Apple',
                'email' => 'contact@apple.com',
                'website' => 'https://apple.com',
                'status' => 1,
            ],
            [
                'name' => 'Amazon',
                'email' => 'contact@amazon.com',
                'website' => 'https://amazon.com',
                'status' => 1,
            ],
            [
                'name' => 'Microsoft',
                'email' => 'contact@microsoft.com',
                'website' => 'https://microsoft.com',
                'status' => 1,
            ],
            [
                'name' => 'Facebook',
                'email' => 'contact@facebook.com',
                'website' => 'https://facebook.com',
                'status' => 1,
            ],
        ]);
    }
}
