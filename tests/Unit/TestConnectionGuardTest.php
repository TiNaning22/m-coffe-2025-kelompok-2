<?php

namespace Tests\Unit;

use Tests\TestCase;

class TestConnectionGuardTest extends TestCase
{
    /**
     * Pengaman: test HARUS berjalan di sqlite in-memory, tidak boleh menyentuh pgsql/Supabase.
     */
    public function test_test_suite_uses_sqlite_memory(): void
    {
        $this->assertSame('sqlite', config('database.default'));
        $this->assertSame(':memory:', config('database.connections.sqlite.database'));
    }
}
