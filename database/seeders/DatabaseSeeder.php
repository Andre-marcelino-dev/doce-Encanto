<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin
        $admin = User::create([
            'name' => 'Administrador',
            'email' => env('ADMIN_EMAIL', 'admin@doceencanto.com.br'),
            'password' => Hash::make(env('ADMIN_PASSWORD', 'Admin@2024!')),
            'role' => 'admin',
            'active' => true,
            'email_verified_at' => now(),
        ]);

        // Create Departments
        $departments = [
            ['name' => 'Atendimento', 'slug' => 'atendimento', 'description' => 'Atendimento ao cliente e vendas'],
            ['name' => 'Produção', 'slug' => 'producao', 'description' => 'Fabricação dos produtos'],
            ['name' => 'Entrega', 'slug' => 'entrega', 'description' => 'Logística e entrega dos pedidos'],
            ['name' => 'Financeiro', 'slug' => 'financeiro', 'description' => 'Gestão financeira e pagamentos'],
        ];

        foreach ($departments as $dept) {
            Department::create($dept);
        }

        // Create Categories
        $categories = [
            ['name' => 'Bolos', 'slug' => 'bolos', 'description' => 'Bolos artesanais para todas as ocasiões', 'icon' => '🎂'],
            ['name' => 'Tortas', 'slug' => 'tortas', 'description' => 'Tortas doces e salgadas especiais', 'icon' => '🥧'],
            ['name' => 'Cupcakes', 'slug' => 'cupcakes', 'description' => 'Cupcakes decorados com muito amor', 'icon' => '🧁'],
            ['name' => 'Doces', 'slug' => 'doces', 'description' => 'Brigadeiros, trufas e muito mais', 'icon' => '🍫'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        $bolos = Category::where('slug', 'bolos')->first();
        $tortas = Category::where('slug', 'tortas')->first();
        $cupcakes = Category::where('slug', 'cupcakes')->first();
        $doces = Category::where('slug', 'doces')->first();

        // Create Products
        $products = [
            // Bolos
            [
                'category_id' => $bolos->id, 'name' => 'Bolo de Chocolate Belga',
                'slug' => 'bolo-chocolate-belga', 'price' => 189.90, 'featured' => true,
                'description' => 'Bolo de chocolate belga com ganache e frutas vermelhas. Uma explosão de sabor!',
                'min_advance_days' => 2, 'stock' => 50,
                'customizations' => json_encode(['sizes' => ['P (10cm)', 'M (15cm)', 'G (20cm)'], 'flavors' => ['Chocolate ao Leite', 'Meio Amargo', 'Branco']]),
            ],
            [
                'category_id' => $bolos->id, 'name' => 'Bolo Red Velvet',
                'slug' => 'bolo-red-velvet', 'price' => 165.00, 'featured' => true,
                'description' => 'Clássico Red Velvet com cream cheese e decoração de rosas em chantilly.',
                'min_advance_days' => 2, 'stock' => 50,
                'customizations' => json_encode(['sizes' => ['P (10cm)', 'M (15cm)', 'G (20cm)']]),
            ],
            [
                'category_id' => $bolos->id, 'name' => 'Bolo Naked Cake Floral',
                'slug' => 'bolo-naked-cake-floral', 'price' => 220.00, 'featured' => true,
                'description' => 'Naked cake delicado decorado com flores naturais e frutas silvestres.',
                'min_advance_days' => 3, 'stock' => 30,
                'customizations' => json_encode(['sizes' => ['M (15cm)', 'G (20cm)', 'GG (25cm)'], 'flavors' => ['Baunilha', 'Limão', 'Morango']]),
            ],
            [
                'category_id' => $bolos->id, 'name' => 'Bolo de Morango com Chantilly',
                'slug' => 'bolo-morango-chantilly', 'price' => 155.00,
                'description' => 'Pão de ló fofinho recheado com morangos frescos e chantilly artesanal.',
                'min_advance_days' => 2, 'stock' => 50,
                'customizations' => json_encode(['sizes' => ['P (10cm)', 'M (15cm)', 'G (20cm)']]),
            ],
            // Tortas
            [
                'category_id' => $tortas->id, 'name' => 'Torta de Limão Siciliano',
                'slug' => 'torta-limao-siciliano', 'price' => 89.90, 'featured' => true,
                'description' => 'Torta cremosa de limão siciliano com merengue italiano queimado na hora.',
                'min_advance_days' => 1, 'stock' => 20,
                'customizations' => json_encode(['sizes' => ['P (18cm)', 'G (24cm)']]),
            ],
            [
                'category_id' => $tortas->id, 'name' => 'Torta de Maçã Caramelizada',
                'slug' => 'torta-maca-caramelizada', 'price' => 95.00,
                'description' => 'Torta rústica de maçã com canela e caramelo, coberta com farofa amanteigada.',
                'min_advance_days' => 1, 'stock' => 20,
                'customizations' => json_encode(['sizes' => ['P (18cm)', 'G (24cm)']]),
            ],
            [
                'category_id' => $tortas->id, 'name' => 'Torta de Frutas Vermelhas',
                'slug' => 'torta-frutas-vermelhas', 'price' => 110.00,
                'description' => 'Torta com creme pâtissière e cobertura de framboesas, morangos e mirtilos frescos.',
                'min_advance_days' => 1, 'stock' => 15,
                'customizations' => json_encode(['sizes' => ['P (18cm)', 'G (24cm)']]),
            ],
            // Cupcakes
            [
                'category_id' => $cupcakes->id, 'name' => 'Caixa de Cupcakes Clássicos',
                'slug' => 'cupcakes-classicos', 'price' => 79.90, 'featured' => true,
                'description' => 'Caixa com 6 cupcakes decorados, sabores à escolha do cliente.',
                'min_advance_days' => 1, 'stock' => 100,
                'customizations' => json_encode(['quantities' => [6, 12, 24], 'flavors' => ['Chocolate', 'Baunilha', 'Red Velvet', 'Limão', 'Morango']]),
            ],
            [
                'category_id' => $cupcakes->id, 'name' => 'Cupcakes Temáticos',
                'slug' => 'cupcakes-tematicos', 'price' => 95.00,
                'description' => 'Cupcakes personalizados com decoração temática para festas e eventos.',
                'min_advance_days' => 3, 'stock' => 50,
                'customizations' => json_encode(['quantities' => [12, 24, 48]]),
            ],
            // Doces
            [
                'category_id' => $doces->id, 'name' => 'Caixa de Brigadeiros Gourmet',
                'slug' => 'brigadeiros-gourmet', 'price' => 65.00, 'featured' => true,
                'description' => 'Caixa com 20 brigadeiros gourmet em sabores variados. Tradição com sofisticação.',
                'min_advance_days' => 1, 'stock' => 100,
                'customizations' => json_encode(['quantities' => [20, 40, 60], 'flavors' => ['Chocolate Belga', 'Pistache', 'Maracujá', 'Morango', 'Limão']]),
            ],
            [
                'category_id' => $doces->id, 'name' => 'Caixa de Trufas Artesanais',
                'slug' => 'trufas-artesanais', 'price' => 85.00,
                'description' => 'Trufas feitas com chocolate belga premium em 5 sabores exclusivos.',
                'min_advance_days' => 1, 'stock' => 80,
                'customizations' => json_encode(['quantities' => [16, 32]]),
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        // Create Employee Users
        $employeeData = [
            ['name' => 'Ana Silva', 'email' => 'ana@doceencanto.com.br', 'department' => 'atendimento', 'position' => 'Atendente'],
            ['name' => 'Maria Santos', 'email' => 'maria@doceencanto.com.br', 'department' => 'producao', 'position' => 'Confeiteira'],
            ['name' => 'Carlos Oliveira', 'email' => 'carlos@doceencanto.com.br', 'department' => 'entrega', 'position' => 'Entregador'],
            ['name' => 'Fernanda Lima', 'email' => 'fernanda@doceencanto.com.br', 'department' => 'financeiro', 'position' => 'Analista Financeiro'],
        ];

        foreach ($employeeData as $emp) {
            $user = User::create([
                'name' => $emp['name'],
                'email' => $emp['email'],
                'password' => Hash::make('Employee@2024!'),
                'role' => 'employee',
                'active' => true,
                'email_verified_at' => now(),
            ]);

            $dept = Department::where('slug', $emp['department'])->first();

            Employee::create([
                'user_id' => $user->id,
                'department_id' => $dept->id,
                'position' => $emp['position'],
                'hire_date' => now(),
                'active' => true,
            ]);
        }

        // Create sample customer
        User::create([
            'name' => 'Cliente Teste',
            'email' => 'cliente@teste.com.br',
            'password' => Hash::make('Cliente@2024!'),
            'role' => 'customer',
            'phone' => '(11) 98765-4321',
            'active' => true,
            'email_verified_at' => now(),
        ]);
    }
}
