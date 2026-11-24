<?php

use Pest\PendingCalls\TestCall;
use Tests\TestCase;

/**
 * NOTE: This is an Intelephense-only type stub, not a Pest runtime implementation!!!
 *
 * Pest binds each `it()` test closure to the configured `Tests\TestCase` at runtime
 * (`tests/Pest.php`). That Laravel test case provides methods such as `actingAs()`.
 * Intelephense can otherwise infer Pest's generic closure context instead of the
 * configured Laravel test case, and incorrectly reports those methods as undefined.
 *
 * This declaration gives Intelephense the correct closure `$this` type so method
 * diagnostics and autocomplete work normally. Keep this file in the workspace for
 * indexing, but do not require, include, or add it to Composer autoloading: Pest's
 * vendor implementation must remain the function executed by the test runner.
 *
 * @param-closure-this TestCase $closure
 */
function it(string $description, ?Closure $closure = null): TestCall {}
