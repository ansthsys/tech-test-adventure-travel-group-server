<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::insert([
            [
                "category_id" => 1,
                "name" => "Nasi Goreng Biasa",
                "stock" => 100,
                "price" => 15000.00,
                "description" => "Nasi goreng biasa",
                "image_url" => "https://cdn1-production-images-kly.akamaized.net/x4YmHR0hfWubyDSMyYVr3t6PNp0=/2560x1440/smart/filters:quality(75):strip_icc()/kly-media-production/medias/2397491/original/005398500_1541045846-HL.jpg",
            ],
            [
                "category_id" => 1,
                "name" => "Nasi Goreng Telur",
                "stock" => 100,
                "price" => 18000.00,
                "description" => "Nasi goreng dengan tambahan telur goreng",
                "image_url" => "https://static.vecteezy.com/system/resources/previews/005/192/720/non_2x/nasi-goreng-fried-rice-chicken-with-egg-tomato-cucumber-on-white-plate-and-sauce-nasi-goreng-ayam-indonesian-food-asian-free-photo.JPG",
            ],
            [
                "category_id" => 1,
                "name" => "Nasi Goreng Special",
                "stock" => 100,
                "price" => 21000.00,
                "description" => "Nasi goreng dengan tambahan telur goreng dan potongan ayam goreng",
                "image_url" => "https://tse2.mm.bing.net/th/id/OIP.0DOC8Xipa2CsyXFHwDXbNgHaHa?r=0&rs=1&pid=ImgDetMain&o=7&rm=3",
            ],
            [
                "category_id" => 1,
                "name" => "Kwetiaw Biasa",
                "stock" => 100,
                "price" => 15000.00,
                "description" => "Kwetiaw varian normal tanpa toping special",
                "image_url" => "https://sultantv.co/wp-content/uploads/2025/01/d.jpg",
            ],
            [
                "category_id" => 2,
                "name" => "Air Putih",
                "stock" => 100,
                "price" => 5000.00,
                "description" => "Air mineral",
                "image_url" => "https://tse2.mm.bing.net/th/id/OIP.IGUdBnov1d6xieQlDpejogHaEP?r=0&rs=1&pid=ImgDetMain&o=7&rm=3",
            ],
            [
                "category_id" => 2,
                "name" => "Es Teh Manis",
                "stock" => 100,
                "price" => 8000.00,
                "description" => "Air es teh manis menyegarkan",
                "image_url" => "https://tse4.mm.bing.net/th/id/OIP.ztuEi2rAcRoTuKFdchYfJwHaHa?r=0&rs=1&pid=ImgDetMain&o=7&rm=3",
            ],
            [
                "category_id" => 2,
                "name" => "Chocolate",
                "stock" => 100,
                "price" => 15000.00,
                "description" => "Minuman yang terbuat dari cokelat dengan toping karamel",
                "image_url" => "https://tse3.mm.bing.net/th/id/OIP.pV0nQGSkWbzDRZF4xAGOmwHaGL?r=0&rs=1&pid=ImgDetMain&o=7&rm=3",
            ],
            [
                "category_id" => 2,
                "name" => "Strawberry",
                "stock" => 100,
                "price" => 15000.00,
                "description" => "Minuman yang terbuat dari strawberry dengan campuran susu",
                "image_url" => "https://th.bing.com/th/id/OIP.kQyb1iLhMTN2ma1RkskWQQHaE8?r=0&o=7rm=3&rs=1&pid=ImgDetMain&o=7&rm=3",
            ],
            [
                "category_id" => 3,
                "name" => "Roti Tawar",
                "stock" => 100,
                "price" => 10000.00,
                "description" => "Roti tawar terbuat dari gandum",
                "image_url" => "https://www.astronauts.id/blog/wp-content/uploads/2023/01/Daftar-Manfaat-Dari-Roti-Tawar-yang-Tidak-Banyak-Diketahui-.jpg",
            ],
            [
                "category_id" => 3,
                "name" => "Sourdough",
                "stock" => 100,
                "price" => 15000.00,
                "description" => "Fermentasi alami, rasa asam khas, kulit renyah",
                "image_url" => "https://th.bing.com/th/id/OIP.YXUz1h5SaxrfL336OmhtIQHaHa?r=0&o=7rm=3&rs=1&pid=ImgDetMain&o=7&rm=3",
            ],
        ]);
    }
}
