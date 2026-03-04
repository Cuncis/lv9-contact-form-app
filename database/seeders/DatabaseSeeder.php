<?php

namespace Database\Seeders;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'is_admin' => true,
            ]
        );

        $this->command->info("✅ Admin: admin@example.com / password");

        // Seed fake contact messages
        $statuses = array_keys(ContactMessage::STATUSES);
        $subjects = [
            'Question about your services',
            'Partnership opportunity',
            'Bug report on your website',
            'General inquiry',
            'Feedback on your product',
            'Request for quote',
            'Job application',
            'Press inquiry',
        ];

        foreach (range(1, 30) as $i) {
            $read = fake()->boolean(70); // 70% chance of being read
            ContactMessage::create([
                'name'       => fake()->name(),
                'email'      => fake()->safeEmail(),
                'subject'    => fake()->randomElement($subjects),
                'body'       => fake()->paragraphs(rand(1, 3), true),
                'ip_address' => fake()->ipv4(),
                'user_agent' => fake()->userAgent(),
                'read'       => $read,
                'read_at'    => $read ? fake()->dateTimeBetween('-30 days', 'now') : null,
                'status'     => fake()->randomElement($statuses),
                'admin_note' => fake()->optional(0.3)->sentence(),
                'created_at' => fake()->dateTimeBetween('-60 days', 'now'),
            ]);
        }

        $this->command->info('✅ Seeded 30 contact messages');
        $this->command->info('📬 Unread: ' . ContactMessage::unread()->count());
    }
}
