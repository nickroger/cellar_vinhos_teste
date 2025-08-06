<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ticket;
use App\Models\Category;

class TicketSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::firstOrCreate(['name' => 'Suporte Técnico', 'created_by' => 1]);

        Ticket::create([
            'title' => 'Problema com Login',
            'description' => 'Usuário não consegue acessar o sistema.',
            'status' => 'aberto',
            'category_id' => $category->id,
            'created_by' => 1,
        ]);

        Ticket::create([
            'title' => 'Erro no Pagamento',
            'description' => 'Erro ao processar pagamento no checkout.',
            'status' => 'em progresso',
            'category_id' => $category->id,
            'created_by' => 1,
        ]);
    }
}
