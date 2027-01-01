<?php declare(strict_types=1);

namespace Tests\LaraStrict\Unit\Database;

use PHPUnit\Framework\TestCase;
use Random\Randomizer;
use Symfony\Component\Process\Process;

/**
 * Check that PHPStan sees both callback failures and database exceptions at transaction call sites.
 */
final class TransactionExceptionTest extends TestCase
{
    public function testTransactionExceptionContracts(): void
    {
        $directory = sys_get_temp_dir() . '/larastrict-transaction-' . bin2hex((new Randomizer())->getBytes(8));
        self::assertTrue(mkdir($directory));
        $config = $directory . '/phpstan.neon';
        $example = $directory . '/example.php';

        try {
            file_put_contents($config, <<<'NEON'
parameters:
    level: max
    exceptions:
        implicitThrows: false
        checkedExceptionClasses:
            - Example\Rejected
        check:
            missingCheckedExceptionInThrows: true
            tooWideThrowType: true
NEON);
            file_put_contents($example, <<<'CODE'
<?php
namespace Example;

use Illuminate\Database\QueryException;
use LaraStrict\Database\Contracts\RunInTransactionActionContract;

final class Rejected extends \RuntimeException {}

/** @throws Rejected */
function fromCallback(RunInTransactionActionContract $transaction): void
{
    $transaction->execute(static function (): void {
        throw new Rejected();
    });
}

/** @throws Rejected */
function fromDatabase(RunInTransactionActionContract $transaction): void
{
    try {
        $transaction->execute(static function (): void {});
    } catch (QueryException $error) {
        throw new Rejected(previous: $error);
    }
}

function missingDeclaration(RunInTransactionActionContract $transaction): void
{
    $transaction->execute(static function (): void {
        throw new Rejected();
    });
}
CODE);
            $analysis = new Process([
                PHP_BINARY, 'vendor/bin/phpstan', 'analyse', '--no-progress', '--error-format=json',
                '--configuration', $config, $example,
            ], dirname(__DIR__, 3));
            self::assertSame(1, $analysis->run(), $analysis->getErrorOutput());
            $output = $analysis->getOutput();
            $result = json_decode($output, true, flags: JSON_THROW_ON_ERROR);
            self::assertIsArray($result);
            self::assertIsArray($result['totals']);
            self::assertSame(0, $result['totals']['errors'], $output);
            self::assertSame(1, $result['totals']['file_errors'], $output);
            self::assertStringContainsString('missingType.checkedException', $output);
            self::assertStringContainsString('missingDeclaration', $output);
        } finally {
            unlink($example);
            unlink($config);
            rmdir($directory);
        }
    }
}
