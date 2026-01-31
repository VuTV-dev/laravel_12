<?php

namespace Tests\Unit\Http\Actions;

use Tests\TestCase;
use App\Http\Actions\BaseAction;

class BaseActionTest extends TestCase
{
    public function test_execute_delegates_to_run(): void
    {
        $action = new class extends BaseAction {
            protected function run(...$args)
            {
                return ['args' => $args];
            }
        };

        $result = $action->execute(['name' => 'John']);

        $this->assertSame(['args' => [['name' => 'John']]], $result);
    }
}
