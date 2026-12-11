<?php

namespace App\Database;

use Illuminate\Database\Connectors\PostgresConnector;

/**
 * PostgreSQL 12+ prints double precision values in "shortest exact" form
 * (extra_float_digits = 1): 0.1 + 0.2 becomes '0.30000000000000004' and
 * 1887396.6 can become '1887396.5999999999' when the SQL casts it to text or
 * numeric. PostgreSQL 9.6, which this application was built on, rounded
 * them to 15 significant digits. extra_float_digits = 0 restores that output
 * for every query, including the stored procedures.
 */
class LegacyPostgresConnector extends PostgresConnector
{
    public function connect(array $config)
    {
        $connection = parent::connect($config);

        $connection->exec('SET extra_float_digits = 0');

        return $connection;
    }
}
