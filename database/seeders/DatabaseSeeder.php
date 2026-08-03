<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Setting;
use App\Models\Service;
use App\Models\Testimonial;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@graftech.com',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        Setting::create([
            'company_name' => 'Graftech Telecom',
            'company_email' => 'contato@graftech.com',
            'company_phone' => '11999999999',
            'social_whatsapp' => '11999999999',
            'color_primary' => '#00a35c',
            'color_secondary' => '#005932',
        ]);

        Service::create([
            'name' => 'Câmeras de Segurança (CFTV)',
            'description' => 'Instalação e manutenção de sistemas de monitoramento.',
            'display_order' => 1
        ]);

        Service::create([
            'name' => 'Alarmes Residenciais e Comerciais',
            'description' => 'Proteção completa com alarmes de alta tecnologia.',
            'display_order' => 2
        ]);

        Service::create([
            'name' => 'Portões Automáticos',
            'description' => 'Automatização de portões para sua conveniência.',
            'display_order' => 3
        ]);

        Testimonial::create([
            'name' => 'João Silva',
            'text' => 'Excelente atendimento e serviço de primeira!',
            'rating' => 5
        ]);
    }
}
