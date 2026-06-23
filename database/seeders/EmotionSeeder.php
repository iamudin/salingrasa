<?php

namespace Database\Seeders;

use App\Models\Emotion;
use App\Models\EmotionReaction;
use Illuminate\Database\Seeder;

class EmotionSeeder extends Seeder
{
    public function run(): void
    {
        $emotions = [
            [
                'slug' => 'senang',
                'emoji' => '😄',
                'label' => 'Senang',
                'color' => '#FFD93D',
                'prompt_intro' => 'Wah, ada banyak orang yang juga sedang merasa bahagia hari ini 🎉',
                'prompt_question' => 'Apa yang membuatmu merasa senang hari ini?',
                'sort_order' => 1,
                'reactions' => [
                    ['emoji' => '🎉', 'label' => 'Ikut Bahagia'],
                    ['emoji' => '❤️', 'label' => 'Turut Senang'],
                    ['emoji' => '👏', 'label' => 'Selamat'],
                    ['emoji' => '✨', 'label' => 'Keren'],
                    ['emoji' => '😊', 'label' => 'Senyummu Menular'],
                ],
            ],
            [
                'slug' => 'sedih',
                'emoji' => '😢',
                'label' => 'Sedih',
                'color' => '#74B9FF',
                'prompt_intro' => 'Ada orang lain yang juga sedang melalui hari yang berat.',
                'prompt_question' => 'Apa yang sedang membuatmu sedih hari ini?',
                'sort_order' => 2,
                'reactions' => [
                    ['emoji' => '🤗', 'label' => 'Peluk Virtual'],
                    ['emoji' => '💙', 'label' => 'Aku Mendengarkan'],
                    ['emoji' => '🙏', 'label' => 'Aku Mendoakan'],
                    ['emoji' => '🌷', 'label' => 'Semoga Membaik'],
                    ['emoji' => '🫂', 'label' => 'Kamu Tidak Sendirian'],
                ],
            ],
            [
                'slug' => 'cemas',
                'emoji' => '😨',
                'label' => 'Cemas',
                'color' => '#A29BFE',
                'prompt_intro' => 'Tidak apa-apa merasa cemas.',
                'prompt_question' => 'Apa yang sedang membuatmu khawatir?',
                'sort_order' => 3,
                'reactions' => [
                    ['emoji' => '💪', 'label' => 'Tetap Kuat'],
                    ['emoji' => '🙏', 'label' => 'Semoga Lancar'],
                    ['emoji' => '💙', 'label' => 'Aku Mendengarkan'],
                    ['emoji' => '🌷', 'label' => 'Semoga Tenang'],
                    ['emoji' => '🫂', 'label' => 'Kamu Tidak Sendirian'],
                ],
            ],
            [
                'slug' => 'marah',
                'emoji' => '😡',
                'label' => 'Marah',
                'color' => '#FF6B6B',
                'prompt_intro' => 'Tidak apa-apa untuk marah.',
                'prompt_question' => 'Apa yang membuatmu merasa kesal hari ini?',
                'sort_order' => 4,
                'reactions' => [
                    ['emoji' => '💙', 'label' => 'Aku Memahami'],
                    ['emoji' => '🤝', 'label' => 'Semoga Tenang'],
                    ['emoji' => '🌷', 'label' => 'Semoga Membaik'],
                    ['emoji' => '🫂', 'label' => 'Tarik Nafas Dulu'],
                    ['emoji' => '🙏', 'label' => 'Semoga Dipermudah'],
                ],
            ],
            [
                'slug' => 'kecewa',
                'emoji' => '😔',
                'label' => 'Kecewa',
                'color' => '#FDCB6E',
                'prompt_intro' => 'Terkadang hidup tidak berjalan sesuai harapan.',
                'prompt_question' => 'Apa yang membuatmu kecewa hari ini?',
                'sort_order' => 5,
                'reactions' => [
                    ['emoji' => '🤗', 'label' => 'Peluk Virtual'],
                    ['emoji' => '💪', 'label' => 'Jangan Menyerah'],
                    ['emoji' => '🌷', 'label' => 'Kesempatan Akan Datang'],
                    ['emoji' => '💙', 'label' => 'Aku Mendengarkan'],
                    ['emoji' => '🙏', 'label' => 'Semoga Ada Jalan Terbaik'],
                ],
            ],
            [
                'slug' => 'lelah',
                'emoji' => '😴',
                'label' => 'Lelah',
                'color' => '#81ECEC',
                'prompt_intro' => 'Kamu sudah berusaha sejauh ini.',
                'prompt_question' => 'Apa yang membuatmu merasa lelah hari ini?',
                'sort_order' => 6,
                'reactions' => [
                    ['emoji' => '☕', 'label' => 'Istirahat Dulu'],
                    ['emoji' => '🤗', 'label' => 'Peluk Virtual'],
                    ['emoji' => '🌙', 'label' => 'Semoga Bisa Beristirahat'],
                    ['emoji' => '💪', 'label' => 'Semangat'],
                    ['emoji' => '🫂', 'label' => 'Kamu Sudah Hebat'],
                ],
            ],
            [
                'slug' => 'takut',
                'emoji' => '😨',
                'label' => 'Takut',
                'color' => '#DFE6E9',
                'prompt_intro' => 'Tidak apa-apa merasa takut.',
                'prompt_question' => 'Apa yang sedang kamu hadapi saat ini?',
                'sort_order' => 7,
                'reactions' => [
                    ['emoji' => '🙏', 'label' => 'Semoga Lancar'],
                    ['emoji' => '💪', 'label' => 'Tetap Kuat'],
                    ['emoji' => '🌷', 'label' => 'Semoga Semua Baik-Baik Saja'],
                    ['emoji' => '💙', 'label' => 'Aku Mendengarkan'],
                    ['emoji' => '🫂', 'label' => 'Kamu Tidak Sendirian'],
                ],
            ],
            [
                'slug' => 'bersyukur',
                'emoji' => '🙏',
                'label' => 'Bersyukur',
                'color' => '#55EFC4',
                'prompt_intro' => 'Hal kecil pun pantas disyukuri.',
                'prompt_question' => 'Apa yang paling kamu syukuri hari ini?',
                'sort_order' => 8,
                'reactions' => [
                    ['emoji' => '🤲', 'label' => 'Aamiin'],
                    ['emoji' => '❤️', 'label' => 'Ikut Bersyukur'],
                    ['emoji' => '😊', 'label' => 'Ikut Bahagia'],
                    ['emoji' => '🌷', 'label' => 'Alhamdulillah'],
                    ['emoji' => '✨', 'label' => 'Indah Sekali'],
                ],
            ],
            [
                'slug' => 'tenang',
                'emoji' => '😌',
                'label' => 'Tenang',
                'color' => '#00CEC9',
                'prompt_intro' => null,
                'prompt_question' => 'Apa yang membuat hatimu tenang hari ini?',
                'sort_order' => 9,
                'reactions' => [
                    ['emoji' => '🍃', 'label' => 'Menenangkan'],
                    ['emoji' => '☕', 'label' => 'Nikmati Harimu'],
                    ['emoji' => '🌿', 'label' => 'Damai'],
                    ['emoji' => '😊', 'label' => 'Indah Sekali'],
                    ['emoji' => '❤️', 'label' => 'Senang Mendengarnya'],
                ],
            ],
            [
                'slug' => 'kesepian',
                'emoji' => '😞',
                'label' => 'Kesepian',
                'color' => '#636E72',
                'prompt_intro' => 'Kamu tidak sendiri.',
                'prompt_question' => 'Apa yang sedang kamu rasakan saat ini?',
                'sort_order' => 10,
                'reactions' => [
                    ['emoji' => '🤗', 'label' => 'Peluk Virtual'],
                    ['emoji' => '🫂', 'label' => 'Aku Ada Untukmu'],
                    ['emoji' => '💙', 'label' => 'Aku Mendengarkan'],
                    ['emoji' => '🌷', 'label' => 'Kamu Tidak Sendirian'],
                    ['emoji' => '🙏', 'label' => 'Semoga Hatimu Dikuatkan'],
                ],
            ],
            [
                'slug' => 'jatuh-cinta',
                'emoji' => '😍',
                'label' => 'Jatuh Cinta',
                'color' => '#FD79A8',
                'prompt_intro' => null,
                'prompt_question' => 'Ceritakan momen yang membuat hatimu berbunga hari ini.',
                'sort_order' => 11,
                'reactions' => [
                    ['emoji' => '❤️', 'label' => 'Ikut Bahagia'],
                    ['emoji' => '💐', 'label' => 'Selamat'],
                    ['emoji' => '🎉', 'label' => 'Turut Berbahagia'],
                    ['emoji' => '✨', 'label' => 'Semoga Langgeng'],
                    ['emoji' => '😊', 'label' => 'Manis Sekali'],
                ],
            ],
            [
                'slug' => 'bingung',
                'emoji' => '😕',
                'label' => 'Bingung',
                'color' => '#B2BEC3',
                'prompt_intro' => null,
                'prompt_question' => 'Apa yang sedang membuatmu bingung?',
                'sort_order' => 12,
                'reactions' => [
                    ['emoji' => '💙', 'label' => 'Aku Mendengarkan'],
                    ['emoji' => '🤝', 'label' => 'Semoga Menemukan Jawaban'],
                    ['emoji' => '🌷', 'label' => 'Pelan-Pelan Saja'],
                    ['emoji' => '🫂', 'label' => 'Kamu Tidak Sendirian'],
                    ['emoji' => '🙏', 'label' => 'Semoga Dipermudah'],
                ],
            ],
            [
                'slug' => 'putus-asa',
                'emoji' => '😭',
                'label' => 'Putus Asa',
                'color' => '#6C5CE7',
                'prompt_intro' => 'Terima kasih sudah tetap bertahan sampai hari ini.',
                'prompt_question' => 'Apa yang sedang terasa begitu berat?',
                'sort_order' => 13,
                'reactions' => [
                    ['emoji' => '🤗', 'label' => 'Peluk Virtual'],
                    ['emoji' => '🫂', 'label' => 'Kamu Tidak Sendirian'],
                    ['emoji' => '💙', 'label' => 'Aku Mendengarkan'],
                    ['emoji' => '🙏', 'label' => 'Aku Mendoakan'],
                    ['emoji' => '💪', 'label' => 'Tetap Bertahan'],
                ],
            ],
            [
                'slug' => 'bangga',
                'emoji' => '🥳',
                'label' => 'Bangga',
                'color' => '#E17055',
                'prompt_intro' => null,
                'prompt_question' => 'Hal apa yang membuatmu bangga hari ini?',
                'sort_order' => 14,
                'reactions' => [
                    ['emoji' => '👏', 'label' => 'Keren'],
                    ['emoji' => '🎉', 'label' => 'Selamat'],
                    ['emoji' => '🌟', 'label' => 'Luar Biasa'],
                    ['emoji' => '❤️', 'label' => 'Ikut Bangga'],
                    ['emoji' => '😊', 'label' => 'Hebat'],
                ],
            ],
            [
                'slug' => 'biasa-saja',
                'emoji' => '😐',
                'label' => 'Biasa Saja',
                'color' => '#B2BEC3',
                'prompt_intro' => 'Tidak semua hari harus luar biasa.',
                'prompt_question' => 'Bagaimana harimu berjalan hari ini?',
                'sort_order' => 15,
                'reactions' => [
                    ['emoji' => '☕', 'label' => 'Semoga Harimu Menyenangkan'],
                    ['emoji' => '😊', 'label' => 'Terima Kasih Sudah Berbagi'],
                    ['emoji' => '🌷', 'label' => 'Semoga Hari Ini Baik'],
                    ['emoji' => '❤️', 'label' => 'Salam Hangat'],
                    ['emoji' => '🍃', 'label' => 'Nikmati Harimu'],
                ],
            ],
        ];

        foreach ($emotions as $data) {
            $reactions = $data['reactions'];
            unset($data['reactions']);

            $emotion = Emotion::create($data);

            foreach ($reactions as $index => $reaction) {
                EmotionReaction::create([
                    'emotion_id' => $emotion->id,
                    'emoji' => $reaction['emoji'],
                    'label' => $reaction['label'],
                    'sort_order' => $index + 1,
                ]);
            }
        }
    }
}
