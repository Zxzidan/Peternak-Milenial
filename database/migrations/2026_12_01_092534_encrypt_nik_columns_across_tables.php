<?php

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tables and their pre-encryption NIK column definitions.
     *
     * @var array<string, int>
     */
    private array $nikTableLengths = [
        'users' => 20,
        'peternak_profiles' => 16,
        'training_registrations' => 30,
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('peternak_profiles') && Schema::hasIndex('peternak_profiles', 'peternak_profiles_nik_unique')) {
            Schema::table('peternak_profiles', function (Blueprint $table): void {
                $table->dropUnique('peternak_profiles_nik_unique');
            });
        }

        foreach (array_keys($this->nikTableLengths) as $tableName) {
            if (! Schema::hasTable($tableName) || ! Schema::hasColumn($tableName, 'nik')) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table): void {
                $table->text('nik')->nullable()->change();
            });

            $this->encryptExistingNikRows($tableName);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach ($this->nikTableLengths as $tableName => $maxLength) {
            if (! Schema::hasTable($tableName) || ! Schema::hasColumn($tableName, 'nik')) {
                continue;
            }

            $this->decryptExistingNikRows($tableName, $maxLength);

            Schema::table($tableName, function (Blueprint $table) use ($maxLength): void {
                $table->string('nik', $maxLength)->nullable()->change();
            });
        }

        if (Schema::hasTable('peternak_profiles') && ! Schema::hasIndex('peternak_profiles', 'peternak_profiles_nik_unique')) {
            Schema::table('peternak_profiles', function (Blueprint $table): void {
                $table->unique('nik', 'peternak_profiles_nik_unique');
            });
        }
    }

    /**
     * Encrypt any unencrypted non-empty NIK values present in the given table.
     */
    private function encryptExistingNikRows(string $tableName): void
    {
        $rows = DB::table($tableName)
            ->whereNotNull('nik')
            ->select(['id', 'nik'])
            ->get();

        foreach ($rows as $row) {
            $trimmed = trim((string) $row->nik);

            if ($trimmed === '') {
                DB::table($tableName)->where('id', $row->id)->update(['nik' => null]);

                continue;
            }

            try {
                Crypt::decryptString($trimmed);
            } catch (DecryptException) {
                DB::table($tableName)
                    ->where('id', $row->id)
                    ->update(['nik' => Crypt::encryptString($trimmed)]);
            }
        }
    }

    /**
     * Decrypt stored NIK values back to plaintext before reverting column types.
     */
    private function decryptExistingNikRows(string $tableName, int $maxLength): void
    {
        $rows = DB::table($tableName)
            ->whereNotNull('nik')
            ->select(['id', 'nik'])
            ->get();

        foreach ($rows as $row) {
            try {
                $plaintext = Crypt::decryptString((string) $row->nik);
                DB::table($tableName)
                    ->where('id', $row->id)
                    ->update(['nik' => mb_substr($plaintext, 0, $maxLength)]);
            } catch (DecryptException) {
                // Already plaintext; leave as is.
            }
        }
    }
};
