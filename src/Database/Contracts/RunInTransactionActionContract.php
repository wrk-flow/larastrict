<?php declare(strict_types=1);

namespace LaraStrict\Database\Contracts;

use Closure;
use Illuminate\Database\QueryException;

/**
 * Run the callback synchronously and propagate its failures to the caller.
 */
interface RunInTransactionActionContract
{
    /**
     * @template T
     *
     * @param Closure():T $callback
     * @param-immediately-invoked-callable $callback
     *
     * @return T
     *
     * @throws QueryException
     */
    public function execute(Closure $callback, int $attempts = 1): mixed;
}
