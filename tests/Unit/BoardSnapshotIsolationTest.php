<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Domain\Reporting\ReportQuery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;
use Throwable;

class BoardSnapshotIsolationTest extends TestCase
{
    protected function tearDown(): void
    {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        try {
            DB::statement('drop table if exists r12_iso_probe');
        } catch (Throwable) {
            // Tabel probe hanya ada bila tes isolasi sempat membuatnya.
        }

        DB::purge('r12_probe');
        parent::tearDown();
    }

    public function test_filter_token_changes_when_the_instrument_version_changes(): void
    {
        $first = ReportQuery::filterToken(Request::create('/admin?versi=4', 'GET'));
        $second = ReportQuery::filterToken(Request::create('/admin?versi=9', 'GET'));
        $same = ReportQuery::filterToken(Request::create('/admin?versi=4', 'GET'));

        $this->assertNotSame($first, $second);
        $this->assertSame($first, $same);
    }

    public function test_session_isolation_hides_a_committed_update_from_a_second_connection(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            $this->markTestSkipped('NOT RUN: koneksi uji bukan MySQL.');
        }

        try {
            $level = strtoupper((string) DB::scalar('select @@transaction_isolation'));
        } catch (Throwable) {
            $level = strtoupper((string) DB::scalar('select @@tx_isolation'));
        }
        $this->assertSame('REPEATABLE-READ', $level);

        DB::statement('drop table if exists r12_iso_probe');
        DB::statement('create table r12_iso_probe (id int primary key, value int) engine=innodb');
        DB::statement('insert into r12_iso_probe (id, value) values (1, 1)');

        config(['database.connections.r12_probe' => config('database.connections.mysql')]);
        DB::purge('r12_probe');

        DB::beginTransaction();
        $first = (int) DB::scalar('select value from r12_iso_probe where id = 1');
        DB::connection('r12_probe')->update('update r12_iso_probe set value = 2 where id = 1');
        $during = (int) DB::scalar('select value from r12_iso_probe where id = 1');
        DB::rollBack();
        $after = (int) DB::connection('r12_probe')->scalar('select value from r12_iso_probe where id = 1');

        $this->assertSame(1, $first);
        $this->assertSame(1, $during);
        $this->assertSame(2, $after);
    }
}
