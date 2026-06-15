<?php

namespace Database\Seeders;

use App\Models\Note;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;

class NoteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tickets = Ticket::all();
        $users = User::where('is_active', true)->get();

        $sampleNotes = [
            'Sudah dihubungi customer, menunggu konfirmasi lebih lanjut',
            'Masalah sedang diinvestigasi oleh tim teknis',
            'Diteruskan ke tim settlement untuk pengecekan',
            'Customer merespon, masalah sudah jelas',
            'Menunggu update dari pihak bank',
            'Sudah dilakukan refund, menunggu konfirmasi customer',
            'Dokumentasi tambahan diminta dari customer',
            'Eskalasi ke level 2 support',
            'Solved dengan update konfigurasi webhook',
            'Perlu koordinasi dengan tim produk',
        ];

        // Add 2-5 notes to each ticket
        foreach ($tickets as $ticket) {
            $noteCount = rand(2, 5);

            for ($j = 0; $j < $noteCount; $j++) {
                Note::create([
                    'ticket_id' => $ticket->id,
                    'user_id' => $users->random()->id,
                    'note' => $sampleNotes[array_rand($sampleNotes)],
                    'is_internal' => rand(0, 1) === 1,
                    'created_at' => $ticket->created_at->addHours(rand(1, 50)),
                ]);
            }
        }
    }
}
