<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\FrameTemplate;
use App\Models\Sticker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin & User
        User::create([
            'name' => 'Admin Studio',
            'email' => 'admin@photobox.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Guest User',
            'email' => 'user@photobox.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        // Koleksi Template (4, 6, 8 Strip - Polosan Mewah & Lucu)
        $templates = [
            // 4 STRIP
            ['name' => 'Royal Maroon Velvet (4 Strip)', 'strip_count' => '4', 'layout_type' => '1x4', 'category' => 'Luxury Maroon', 'bg_color' => '#4A0404', 'border_color' => '#D4AF37'],
            ['name' => 'Crimson Silk (4 Grid)', 'strip_count' => '4', 'layout_type' => '2x2', 'category' => 'Luxury Maroon', 'bg_color' => '#6B0F1A', 'border_color' => '#F3E5AB'],
            ['name' => 'Pure Ivory Polos (4 Strip)', 'strip_count' => '4', 'layout_type' => '1x4', 'category' => 'Polos Elegan', 'bg_color' => '#FAF6F0', 'border_color' => '#4A0404'],
            ['name' => 'Midnight Noir Polos (4 Grid)', 'strip_count' => '4', 'layout_type' => '2x2', 'category' => 'Polos Elegan', 'bg_color' => '#18181B', 'border_color' => '#E5E7EB'],
            ['name' => 'Coquette Ribbon Blush (4 Grid)', 'strip_count' => '4', 'layout_type' => '2x2', 'category' => 'Lucu & Cute', 'bg_color' => '#FCE7F3', 'border_color' => '#9D174D'],
            ['name' => 'Sweet Berry Cute (4 Strip)', 'strip_count' => '4', 'layout_type' => '1x4', 'category' => 'Lucu & Cute', 'bg_color' => '#FFE4E6', 'border_color' => '#881337'],

            // 6 STRIP
            ['name' => 'Crimson Gold Gala (6 Strip)', 'strip_count' => '6', 'layout_type' => '2x3', 'category' => 'Luxury Maroon', 'bg_color' => '#5C0A14', 'border_color' => '#D4AF37'],
            ['name' => 'Clean White Polos (6 Strip)', 'strip_count' => '6', 'layout_type' => '2x3', 'category' => 'Polos Elegan', 'bg_color' => '#FFFFFF', 'border_color' => '#1F2937'],
            ['name' => 'Champagne Cream Polos (6 Strip)', 'strip_count' => '6', 'layout_type' => '2x3', 'category' => 'Polos Elegan', 'bg_color' => '#F5EFE6', 'border_color' => '#6B0F1A'],
            ['name' => 'Cherry Blossom Cute (6 Strip)', 'strip_count' => '6', 'layout_type' => '2x3', 'category' => 'Lucu & Cute', 'bg_color' => '#FADADD', 'border_color' => '#9F1239'],

            // 8 STRIP
            ['name' => 'Grand Burgundy Edition (8 Strip)', 'strip_count' => '8', 'layout_type' => '2x4', 'category' => 'Luxury Maroon', 'bg_color' => '#3B0208', 'border_color' => '#D4AF37'],
            ['name' => 'Classic Stone Polos (8 Strip)', 'strip_count' => '8', 'layout_type' => '2x4', 'category' => 'Polos Elegan', 'bg_color' => '#F5F5F4', 'border_color' => '#44403C'],
            ['name' => 'Kawaii Pastel Pop (8 Strip)', 'strip_count' => '8', 'layout_type' => '2x4', 'category' => 'Lucu & Cute', 'bg_color' => '#FEF3C7', 'border_color' => '#B45309'],
        ];

        foreach ($templates as $tpl) {
            FrameTemplate::create($tpl);
        }

        // Koleksi Stiker
        $stickers = [
            ['name' => 'Tanpa Stiker', 'emoji_or_path' => '', 'category' => 'Luxury'],
            ['name' => 'Coquette Ribbon', 'emoji_or_path' => '🎀', 'category' => 'Cute'],
            ['name' => 'Royal Crown', 'emoji_or_path' => '👑', 'category' => 'Luxury'],
            ['name' => 'Sparkles', 'emoji_or_path' => '✨', 'category' => 'Luxury'],
            ['name' => 'Cherry Love', 'emoji_or_path' => '🍒', 'category' => 'Cute'],
            ['name' => 'Teddy Bear', 'emoji_or_path' => '🧸', 'category' => 'Cute'],
            ['name' => 'Champagne', 'emoji_or_path' => '🥂', 'category' => 'Props'],
        ];

        foreach ($stickers as $stk) {
            Sticker::create($stk);
        }
    }
}