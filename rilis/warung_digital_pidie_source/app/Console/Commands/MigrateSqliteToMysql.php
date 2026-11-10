<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MigrateSqliteToMysql extends Command
{
    protected $signature = 'data:sqlite-to-mysql {--source=database/database.sqlite : Lokasi file SQLite (relatif terhadap folder project)}';

    protected $description = 'Salin semua data dari database SQLite lama ke database default (MySQL)';

    /**
     * Urutan tabel menjaga relasi foreign key (induk lebih dulu, anak kemudian).
     */
    private array $tables = [
        'users',
        'password_reset_tokens',
        'categories',
        'stores',
        'products',
        'carts',
        'cart_items',
        'addresses',
        'orders',
        'order_items',
        'payments',
        'reviews',
        'wishlists',
        'shipping_rates',
    ];

    public function handle(): int
    {
        $sourcePath = base_path($this->option('source'));

        if (! is_file($sourcePath)) {
            $this->error("File SQLite tidak ditemukan: {$sourcePath}");
            $this->line('Gunakan --source=lokasi/file.sqlite jika letaknya berbeda.');

            return self::FAILURE;
        }

        if (config('database.default') === 'sqlite') {
            $this->error('DB_CONNECTION di .env masih sqlite. Ubah ke mysql dulu, lalu jalankan php artisan optimize:clear.');

            return self::FAILURE;
        }

        config(['database.connections.sqlite_old' => [
            'driver' => 'sqlite',
            'database' => $sourcePath,
            'prefix' => '',
            'foreign_key_constraints' => false,
        ]]);

        $old = DB::connection('sqlite_old');
        $new = DB::connection();

        $this->info('Sumber : '.$sourcePath);
        $this->info('Tujuan : '.config('database.default').' / '.$new->getDatabaseName());

        if (! $this->confirm('Isi tabel tujuan akan DIKOSONGKAN lalu diganti data dari SQLite. Lanjutkan?', false)) {
            $this->warn('Dibatalkan.');

            return self::SUCCESS;
        }

        $new->statement('SET FOREIGN_KEY_CHECKS=0');

        try {
            foreach ($this->tables as $table) {
                if (! Schema::connection('sqlite_old')->hasTable($table)) {
                    $this->warn("- {$table}: tidak ada di SQLite, dilewati");
                    continue;
                }

                if (! Schema::hasTable($table)) {
                    $this->warn("- {$table}: tidak ada di MySQL, dilewati");
                    continue;
                }

                // Hanya kolom yang ada di kedua database
                $columns = array_values(array_intersect(
                    Schema::connection('sqlite_old')->getColumnListing($table),
                    Schema::getColumnListing($table)
                ));

                $new->table($table)->truncate();

                $count = 0;
                $old->table($table)->select($columns)->orderBy($columns[0])->chunk(200, function ($rows) use ($new, $table, &$count) {
                    $payload = $rows->map(fn ($row) => (array) $row)->all();
                    $new->table($table)->insert($payload);
                    $count += count($payload);
                });

                $this->line("✓ {$table}: {$count} baris");
            }
        } finally {
            $new->statement('SET FOREIGN_KEY_CHECKS=1');
        }

        $this->newLine();
        $this->info('Selesai. Data SQLite sudah disalin ke MySQL.');
        $this->line('File SQLite tidak diubah; simpan sebagai cadangan.');

        return self::SUCCESS;
    }
}