<?php

namespace Database\Seeders;

use App\Models\Food;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $adminData = [
            'name' => 'FoodieHub Admin',
            'password' => Hash::make('admin123'),
        ];

        if (Schema::hasColumn('users', 'mobile')) {
            $adminData['mobile'] = '9876543210';
        }
        if (Schema::hasColumn('users', 'is_admin')) {
            $adminData['is_admin'] = true;
        }

        User::updateOrCreate(['email' => 'admin@foodiehub.com'], $adminData);

        $hasCategory = Schema::hasColumn('foods', 'category');
        $statusCol = Schema::hasColumn('foods', 'available') ? 'available' : 'availability';

        $foods = [
            // South Indian
            ['name' => 'Idli', 'category' => 'South Indian', 'price' => 40, 'image' => 'images/foods/idli.jpg', 'description' => 'Steamed rice cakes served with sambar and coconut chutney.'],
            ['name' => 'Masala Dosa', 'category' => 'South Indian', 'price' => 75, 'image' => 'images/foods/dosa.jpg', 'description' => 'Crispy golden crepe stuffed with spiced potato masala.'],
            ['name' => 'Pongal', 'category' => 'South Indian', 'price' => 60, 'image' => 'images/foods/pongal.jpg', 'description' => 'Ghee-roasted rice and moong dal tempered with pepper and cashews.'],
            ['name' => 'Poori', 'category' => 'South Indian', 'price' => 65, 'image' => 'images/foods/poori.jpg', 'description' => 'Fluffy whole-wheat deep-fried bread with potato bhaji.'],
            ['name' => 'Parotta', 'category' => 'South Indian', 'price' => 50, 'image' => 'images/foods/parotta.jpg', 'description' => 'Flaky layered flatbread served with spicy salna.'],
            ['name' => 'Vada', 'category' => 'South Indian', 'price' => 35, 'image' => 'images/foods/vada.jpg', 'description' => 'Crispy savory urad dal fritters.'],
            ['name' => 'Uthappam', 'category' => 'South Indian', 'price' => 70, 'image' => 'images/foods/uthappam.jpg', 'description' => 'Thick savory pancake topped with onions and tomatoes.'],

            // Non-Veg
            ['name' => 'Chicken Biryani', 'category' => 'Non-Veg', 'price' => 180, 'image' => 'images/foods/biryani.jpg', 'description' => 'Aromatic basmati rice slow-cooked with tender spiced chicken.'],
            ['name' => 'Chicken Fried Rice', 'category' => 'Non-Veg', 'price' => 150, 'image' => 'images/foods/fried-rice.jpg', 'description' => 'Wok-tossed rice with shredded chicken, egg, and spring onions.'],
            ['name' => 'Chicken 65', 'category' => 'Non-Veg', 'price' => 140, 'image' => 'images/foods/chicken65.jpg', 'description' => 'Crispy spicy deep-fried chicken bites tossed with curry leaves.'],
            ['name' => 'Egg Fried Rice', 'category' => 'Non-Veg', 'price' => 120, 'image' => 'images/foods/egg-rice.jpg', 'description' => 'Classic Indo-Chinese scrambled egg fried rice.'],
            ['name' => 'Chicken Noodles', 'category' => 'Non-Veg', 'price' => 150, 'image' => 'images/foods/noodles.jpg', 'description' => 'Stir-fried noodles loaded with chicken strips and crunchy veggies.'],

            // Rice and Meals
            ['name' => 'Veg Meals', 'category' => 'Rice and Meals', 'price' => 110, 'image' => 'images/foods/meals.jpg', 'description' => 'Traditional full South Indian thali with rice, sambar, rasam, and sides.'],
            ['name' => 'Veg Fried Rice', 'category' => 'Rice and Meals', 'price' => 110, 'image' => 'images/foods/fried-rice.jpg', 'description' => 'Fragrant rice tossed with fresh garden vegetables and soy sauce.'],
            ['name' => 'Curd Rice', 'category' => 'Rice and Meals', 'price' => 60, 'image' => 'images/foods/curd-rice.jpg', 'description' => 'Creamy yogurt rice tempered with mustard seeds and pomegranate.'],
            ['name' => 'Lemon Rice', 'category' => 'Rice and Meals', 'price' => 65, 'image' => 'images/foods/lemon-rice.jpg', 'description' => 'Tangy turmeric rice seasoned with peanuts and curry leaves.'],
            ['name' => 'Tomato Rice', 'category' => 'Rice and Meals', 'price' => 70, 'image' => 'images/foods/tomato-rice.jpg', 'description' => 'Spiced South Indian tomato pulav served with raita.'],
        ];

        foreach ($foods as $food) {
            $payload = [
                'description' => $food['description'],
                'price' => $food['price'],
                'image' => $food['image'],
                $statusCol => true,
            ];

            if ($hasCategory) {
                $payload['category'] = $food['category'];
            }

            Food::updateOrCreate(['name' => $food['name']], $payload);
        }
    }
}