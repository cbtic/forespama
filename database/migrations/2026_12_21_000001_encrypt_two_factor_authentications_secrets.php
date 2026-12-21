<?php

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * laragear/two-factor (que reemplaza a darkghosthunter/laraguard) guarda shared_secret y
 * recovery_codes cifrados con APP_KEY. laraguard los guardaba en texto plano, y la columna
 * recovery_codes era json, que no admite el texto cifrado. Esta migración deja las columnas
 * como text (igual que la migración del paquete) y cifra los valores antiguos.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('two_factor_authentications')) {
            return;
        }

        DB::statement('ALTER TABLE two_factor_authentications ALTER COLUMN shared_secret TYPE text');
        DB::statement('ALTER TABLE two_factor_authentications ALTER COLUMN recovery_codes TYPE text USING recovery_codes::text');

        DB::table('two_factor_authentications')->orderBy('id')->get(['id', 'shared_secret', 'recovery_codes'])
            ->each(function ($row) {
                $changes = [];

                if ($row->shared_secret !== null && ! $this->isEncrypted($row->shared_secret)) {
                    $changes['shared_secret'] = Crypt::encryptString($row->shared_secret);
                }

                if ($row->recovery_codes !== null && ! $this->isEncrypted($row->recovery_codes)) {
                    $changes['recovery_codes'] = Crypt::encryptString($row->recovery_codes);
                }

                if ($changes) {
                    DB::table('two_factor_authentications')->where('id', $row->id)->update($changes);
                }
            });
    }

    public function down(): void
    {
        if (! Schema::hasTable('two_factor_authentications')) {
            return;
        }

        DB::table('two_factor_authentications')->orderBy('id')->get(['id', 'shared_secret', 'recovery_codes'])
            ->each(function ($row) {
                $changes = [];

                if ($row->shared_secret !== null && $this->isEncrypted($row->shared_secret)) {
                    $changes['shared_secret'] = Crypt::decryptString($row->shared_secret);
                }

                if ($row->recovery_codes !== null && $this->isEncrypted($row->recovery_codes)) {
                    $changes['recovery_codes'] = Crypt::decryptString($row->recovery_codes);
                }

                if ($changes) {
                    DB::table('two_factor_authentications')->where('id', $row->id)->update($changes);
                }
            });

        DB::statement('ALTER TABLE two_factor_authentications ALTER COLUMN recovery_codes TYPE json USING recovery_codes::json');
        DB::statement('ALTER TABLE two_factor_authentications ALTER COLUMN shared_secret TYPE varchar(255)');
    }

    private function isEncrypted(string $value): bool
    {
        try {
            Crypt::decryptString($value);

            return true;
        } catch (DecryptException) {
            return false;
        }
    }
};
