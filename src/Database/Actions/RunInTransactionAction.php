<?php declare(strict_types=1);

namespace LaraStrict\Database\Actions;

use Closure;
use Illuminate\Database\Connection;
use Illuminate\Database\QueryException;
use LaraStrict\Database\Contracts\RunInTransactionActionContract;

/**
 * Run a callback inside a database transaction, retrying when the connection permits it.
 */
class RunInTransactionAction implements RunInTransactionActionContract
{
    public function __construct(
        private readonly Connection $connection,
    ) {
    }

    /**
     * @template T
     * @param Closure():T $callback
     * @param-immediately-invoked-callable $callback
     * @phpstan-param int<1, max> $attempts
     *
     * @return T
     *
     * @throws QueryException
     */
    public function execute(Closure $callback, int $attempts = 1): mixed
    {
        return $this->connection->transaction($callback, $attempts);
    }
}
