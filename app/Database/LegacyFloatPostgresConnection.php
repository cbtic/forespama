<?php

namespace App\Database;

use Illuminate\Database\PostgresConnection;

/**
 * PostgreSQL connection that keeps the PHP 7.4 representation of floats.
 *
 * Since PHP 8.4, pdo_pgsql returns `double precision` / `real` columns as PHP
 * floats; PHP 7.4 returned them as strings. This application has ~250
 * `double precision` columns (amounts, prices, taxes) whose values are echoed
 * in Blade, sent as JSON to jQuery code and written to Excel. Native floats
 * changed that behaviour (e.g. 0.0 cells disappeared from Excel exports and
 * JSON amounts became numbers), so selected floats are turned back into the
 * same text PostgreSQL 9.6 produced (15 significant digits, like "%.15g").
 *
 * Integers, booleans, numerics and nulls are returned untouched, exactly as
 * on PHP 7.4. Remove this class (see AppServiceProvider) once the code has
 * been reviewed to work with native floats.
 */
class LegacyFloatPostgresConnection extends PostgresConnection
{
    public function select($query, $bindings = [], $useReadPdo = true, array $fetchUsing = [])
    {
        return array_map([static::class, 'stringifyFloats'], parent::select($query, $bindings, $useReadPdo, $fetchUsing));
    }

    public function cursor($query, $bindings = [], $useReadPdo = true, array $fetchUsing = [])
    {
        foreach (parent::cursor($query, $bindings, $useReadPdo, $fetchUsing) as $record) {
            yield static::stringifyFloats($record);
        }
    }

    /**
     * @param  object|array|mixed  $record
     * @return object|array|mixed
     */
    public static function stringifyFloats($record)
    {
        if (is_object($record)) {
            foreach ($record as $key => $value) {
                if (is_float($value)) {
                    $record->{$key} = static::formatFloat($value);
                }
            }
        } elseif (is_array($record)) {
            foreach ($record as $key => $value) {
                if (is_float($value)) {
                    $record[$key] = static::formatFloat($value);
                }
            }
        }

        return $record;
    }

    public static function formatFloat(float $value): string
    {
        if (is_nan($value)) {
            return 'NaN';
        }
        if (is_infinite($value)) {
            return $value > 0 ? 'Infinity' : '-Infinity';
        }

        $text = sprintf('%.15g', $value);

        // PHP writes "1.0e+16" / "1.5e-5"; PostgreSQL writes "1e+16" / "1.5e-05".
        if (stripos($text, 'e') !== false) {
            $text = preg_replace_callback('/^(-?\d+(?:\.\d+)?)e([+-])(\d+)$/i', function ($m) {
                $mantissa = preg_replace('/\.0+$/', '', $m[1]);

                return $mantissa.'e'.$m[2].str_pad($m[3], 2, '0', STR_PAD_LEFT);
            }, $text);
        }

        return $text;
    }
}
