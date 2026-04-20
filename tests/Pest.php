<?php

/**
 * Note: Tests are configured to use SQLite as the preferred database driver.
 */

use Tests\TestCase;

pest()->extend(TestCase::class)->in('Feature', 'Unit');