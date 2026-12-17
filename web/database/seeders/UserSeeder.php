<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Authority;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Demo accounts (password for all: "password").
     */
    public function run(): void
    {
        $jeddahMunicipality = Authority::where('name_en', 'Jeddah Municipality')->firstOrFail();

        // عمر: employee who receives reports at أمانة جدة
        User::factory()->create([
            'name' => 'عمر',
            'email' => 'omar@civix.test',
            'role' => UserRole::Employee,
            'authority_id' => $jeddahMunicipality->id,
        ]);

        // سعد: supervisor, picks any region and city, so no single authority
        User::factory()->create([
            'name' => 'سعد',
            'email' => 'saad@civix.test',
            'role' => UserRole::Supervisor,
        ]);

        // خالد: citizen who reports with his name shown
        User::factory()->create([
            'name' => 'خالد',
            'email' => 'khaled@civix.test',
            'role' => UserRole::Citizen,
        ]);
    }
}
