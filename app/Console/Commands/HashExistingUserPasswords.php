<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class HashExistingUserPasswords extends Command
{
    protected $signature = 'users:hash-passwords
                            {--dry-run : Memeriksa password tanpa mengubah database}';

    protected $description = 'Mengubah password plaintext pengguna menjadi Laravel Hash';

    public function handle()
    {
        $dryRun = $this->option('dry-run');

        $total = 0;
        $hashed = 0;
        $alreadyHashed = 0;
        $empty = 0;

        if ($dryRun) {
            $this->warn('MODE DRY RUN: Database tidak akan diubah.');
        } else {
            $this->warn('Proses hashing password akan dimulai.');
        }

        DB::table('tb_user')
            ->select('id_user', 'password')
            ->chunkById(100, function ($users) use (
                &$total,
                &$hashed,
                &$alreadyHashed,
                &$empty,
                $dryRun
            ) {
                foreach ($users as $user) {
                    $total++;

                    $password = $user->password;

                    if (empty($password)) {
                        $empty++;
                        continue;
                    }

                    // Periksa apakah password sudah berupa hash.
                    $info = password_get_info($password);

                    if (($info['algoName'] ?? 'unknown') !== 'unknown') {
                        $alreadyHashed++;
                        continue;
                    }

                    // Hash password plaintext.
                    if (!$dryRun) {
                        DB::table('tb_user')
                            ->where('id_user', $user->id_user)
                            ->update([
                                'password' => Hash::make($password),
                                'remember_token' => null,
                            ]);
                    }

                    $hashed++;
                }
            }, 'id_user');

        // Hapus token lama agar cookie Remember Me lama tidak bisa digunakan.
        if (!$dryRun) {
            DB::table('tb_user')
                ->whereNotNull('remember_token')
                ->update([
                    'remember_token' => null
                ]);
        }

        $this->newLine();
        $this->info('HASIL PEMERIKSAAN PASSWORD');
        $this->line('Total akun          : ' . $total);
        $this->line('Password di-hash    : ' . $hashed);
        $this->line('Sudah berupa hash   : ' . $alreadyHashed);
        $this->line('Password kosong     : ' . $empty);

        if ($dryRun) {
            $this->warn('Dry run selesai. Tidak ada perubahan database.');
        } else {
            $this->info('Proses hashing password berhasil diselesaikan.');
        }

        return Command::SUCCESS;
    }
}
