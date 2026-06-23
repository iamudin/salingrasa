<?php

namespace Database\Seeders;

use App\Models\Emotion;
use App\Models\EmotionReaction;
use App\Models\Reaction;
use App\Models\Story;
use App\Models\Support;
use App\Models\User;
use Illuminate\Database\Seeder;

class StorySeeder extends Seeder
{
    public function run(): void
    {
        $users = User::factory(8)->create();
        $emotions = Emotion::all();

        $stories = [
            ['emotion' => 'senang', 'content' => 'Hari ini akhirnya aku diterima kerja setelah 6 bulan mencari! Rasanya semua usaha tidak sia-sia. Terima kasih untuk semua yang pernah mendukung dan mendoakan. 🎉', 'anonymous' => false],
            ['emotion' => 'sedih', 'content' => 'Baru saja putus dari pacar yang sudah 3 tahun bersama. Rasanya dunia seperti runtuh. Aku tahu ini bukan akhir, tapi perasaan ini begitu berat.', 'anonymous' => true],
            ['emotion' => 'cemas', 'content' => 'Besok aku ada presentasi besar di depan klien penting. Sudah latihan berkali-kali tapi tetap saja keringat dingin. Semoga lancar 🙏', 'anonymous' => false],
            ['emotion' => 'bersyukur', 'content' => 'Pagi ini ibu menelepon, hanya untuk bilang "Ibu kangen". Hal sesederhana itu bisa membuat mataku berkaca-kaca. Bersyukur masih bisa mendengar suaranya.', 'anonymous' => false],
            ['emotion' => 'lelah', 'content' => 'Sudah 3 bulan kerja tanpa libur. Tubuh ini minta istirahat tapi tagihan terus datang. Semoga ada jalan keluar yang lebih baik.', 'anonymous' => true],
            ['emotion' => 'tenang', 'content' => 'Pagi ini aku bangun lebih awal, duduk di teras sambil minum kopi dan mendengarkan suara burung. Tidak ada notifikasi, tidak ada tuntutan. Hanya ketenangan.', 'anonymous' => false],
            ['emotion' => 'kesepian', 'content' => 'Di kota ini aku tidak punya siapa-siapa. Teman-teman sekolah sudah menjauh, keluarga jauh. Kadang rasanya aku cuma butuh seseorang untuk diajak bicara.', 'anonymous' => true],
            ['emotion' => 'bangga', 'content' => 'Adikku akhirnya lulus kuliah! Dia yang pertama di keluarga kami yang punya gelar sarjana. Aku sangat bangga padanya! 🎓👏', 'anonymous' => false],
            ['emotion' => 'jatuh-cinta', 'content' => 'Hari ini dia tersenyum padaku di coffee shop. Hanya senyuman biasa tapi rasanya dunia berhenti berputar sebentar. Apakah ini yang disebut jatuh cinta pada pandangan pertama?', 'anonymous' => true],
            ['emotion' => 'kecewa', 'content' => 'Sudah bekerja keras selama setahun tapi promosinya diberikan ke orang lain. Aku mencoba untuk ikhlas tapi jujur, ini sangat menyakitkan.', 'anonymous' => false],
            ['emotion' => 'marah', 'content' => 'Teman yang aku percaya ternyata membicarakanku di belakang. Setelah semua yang aku lakukan untuknya. Aku butuh waktu untuk menenangkan diri.', 'anonymous' => true],
            ['emotion' => 'biasa-saja', 'content' => 'Hari ini tidak terjadi apa-apa yang spesial. Bangun, bekerja, makan, tidur. Tapi mungkin memang tidak setiap hari harus luar biasa.', 'anonymous' => false],
            ['emotion' => 'putus-asa', 'content' => 'Rasanya sudah mencoba segalanya. Sudah bertahan selama ini tapi beban ini terasa semakin berat. Terima kasih untuk siapa pun yang membaca ini. Aku hanya ingin didengar.', 'anonymous' => true],
            ['emotion' => 'bingung', 'content' => 'Aku harus memilih antara ikut suami pindah ke kota lain atau tetap di sini demi karir. Dua-duanya penting, tapi aku tidak bisa punya keduanya.', 'anonymous' => false],
            ['emotion' => 'takut', 'content' => 'Besok aku harus operasi. Operasi kecil kata dokter, tapi tetap saja... aku belum pernah berbaring di meja operasi sebelumnya. Mohon doanya. 🙏', 'anonymous' => false],
        ];

        foreach ($stories as $index => $storyData) {
            $emotion = $emotions->where('slug', $storyData['emotion'])->first();
            $user = $users->random();

            $story = Story::create([
                'user_id' => $user->id,
                'emotion_id' => $emotion->id,
                'content' => $storyData['content'],
                'is_anonymous' => $storyData['anonymous'],
                'anonymous_id' => $storyData['anonymous'] ? str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT) : null,
                'created_at' => now()->subHours(rand(1, 48))->subMinutes(rand(0, 59)),
            ]);

            // Add some reactions
            $emotionReactions = EmotionReaction::where('emotion_id', $emotion->id)->get();
            $reactingUsers = $users->random(rand(1, 5));

            foreach ($reactingUsers as $reactUser) {
                $er = $emotionReactions->random();
                Reaction::create([
                    'story_id' => $story->id,
                    'user_id' => $reactUser->id,
                    'emoji' => $er->emoji,
                    'label' => $er->label,
                ]);
            }

            // Add some supports to some stories
            if ($index % 3 === 0) {
                $supportTexts = [
                    'Semangat ya! Kamu pasti bisa melewati ini. 💪',
                    'Aku ada di sini untukmu. Kamu tidak sendirian. 🤗',
                    'Terima kasih sudah berbagi. Aku turut merasakan. ❤️',
                    'Semoga hari-harimu selalu dipenuhi kebaikan. 🌷',
                ];

                $supportUsers = $users->random(rand(1, 3));
                foreach ($supportUsers as $supportUser) {
                    Support::create([
                        'story_id' => $story->id,
                        'user_id' => $supportUser->id,
                        'content' => $supportTexts[array_rand($supportTexts)],
                        'is_anonymous' => (bool) rand(0, 1),
                        'anonymous_id' => rand(0, 1) ? str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT) : null,
                    ]);
                }

                $story->update(['support_count' => $supportUsers->count()]);
            }
        }
    }
}
