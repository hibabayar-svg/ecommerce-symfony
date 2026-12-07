<?php
// src/DataFixtures/AppFixtures.php

namespace App\DataFixtures;

use App\Entity\Product;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $products = [

            // ===== BEST SELLER =====
            ['name' => 'Sorali Therapy Liss',        'desc' => 'Soin lissant professionnel.',         'price' => 2900, 'image' => 'bs1.jpg', 'category' => 'best_seller',    'stock' => 15, 'slug' => 'sorali-therapy-liss'],
            ['name' => 'Sorali Moisturizing Shampoo', 'desc' => 'Shampoing hydratant 300ml.',          'price' => 1800, 'image' => 'bs2.jpg', 'category' => 'best_seller',    'stock' => 20, 'slug' => 'sorali-moisturizing-shampoo'],
            ['name' => 'Sorali Repairing Mask',       'desc' => 'Masque réparateur intensif 240g.',   'price' => 2200, 'image' => 'bs3.jpg', 'category' => 'best_seller',    'stock' => 0,  'slug' => 'sorali-repairing-mask'],

            // ===== NEW COLLECTION =====
            ['name' => 'Sorali Amino Conditioner',    'desc' => 'Après-shampoing acide aminé 300ml.', 'price' => 1900, 'image' => 'nc1.jpg', 'category' => 'new_collection', 'stock' => 10, 'slug' => 'sorali-amino-conditioner'],
            ['name' => 'Sorali No Frizz Serum',       'desc' => 'Sérum anti-frisottis lissant.',      'price' => 2500, 'image' => 'nc2.jpg', 'category' => 'new_collection', 'stock' => 8,  'slug' => 'sorali-no-frizz-serum'],
            ['name' => 'Sorali Daily Oil',             'desc' => 'Huile brillance et légèreté.',       'price' => 2100, 'image' => 'nc3.jpg', 'category' => 'new_collection', 'stock' => 12, 'slug' => 'sorali-daily-oil'],

            // ===== C1 =====
            ['name' => 'Sorali Deep Repair',          'desc' => 'Soin profond restructurant.',        'price' => 3200, 'image' => 'c1.jpg',  'category' => 'c1',             'stock' => 5,  'slug' => 'sorali-deep-repair'],
            ['name' => 'Sorali Keratin Booster',      'desc' => 'Booster kératine cheveux abîmés.',   'price' => 2800, 'image' => 'c2.jpg',  'category' => 'c1',             'stock' => 7,  'slug' => 'sorali-keratin-booster'],
            ['name' => 'Sorali Color Protect',        'desc' => 'Protection couleur longue durée.',   'price' => 2400, 'image' => 'c3.jpg',  'category' => 'c1',             'stock' => 9,  'slug' => 'sorali-color-protect'],

            // ===== C2 =====
            ['name' => 'Sorali Face Cream',           'desc' => 'Crème visage hydratante 50ml.',      'price' => 3500, 'image' => 'a1.jpg',  'category' => 'c2',             'stock' => 6,  'slug' => 'sorali-face-cream'],
            ['name' => 'Sorali Eye Serum',            'desc' => 'Sérum contour des yeux anti-âge.',   'price' => 4200, 'image' => 'a2.jpg',  'category' => 'c2',             'stock' => 0,  'slug' => 'sorali-eye-serum'],
            ['name' => 'Sorali Glow Toner',           'desc' => 'Tonique éclat pour teint unifié.',   'price' => 1600, 'image' => 'a3.jpg',  'category' => 'c2',             'stock' => 11, 'slug' => 'sorali-glow-toner'],

            // ===== C3 =====
            ['name' => 'Mini Hair Straightener',      'desc' => 'Lisseur compact voyage 180°C.',      'price' => 8900, 'image' => 'b1.jpg',  'category' => 'c3',             'stock' => 3,  'slug' => 'mini-hair-straightener'],
            ['name' => 'Facial Steamer',              'desc' => 'Vaporisateur visage hydratation.',   'price' => 6500, 'image' => 'b2.jpg',  'category' => 'c3',             'stock' => 0,  'slug' => 'facial-steamer'],
            ['name' => 'LED Face Mask',               'desc' => 'Masque LED thérapie anti-acné.',     'price' => 12000,'image' => 'b3.jpg',  'category' => 'c3',             'stock' => 2,  'slug' => 'led-face-mask'],
        ];

        foreach ($products as $data) {
            $p = new Product();
            $p->setName($data['name']);
            $p->setDescription($data['desc']);
            $p->setPrice($data['price']);
            $p->setImage($data['image']);
            $p->setCategory($data['category']);
            $p->setStock($data['stock']);
            $p->setSlug($data['slug']);
            $manager->persist($p);
        }

        $manager->flush();
    }
}