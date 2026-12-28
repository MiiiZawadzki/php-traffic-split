<?php

namespace Tests\Integration\UI\Http;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Src\Domain\TrafficRouting\Strategy\LeastLoadedStrategy;
use Src\Domain\TrafficRouting\Strategy\WeightedStrategy;
use Src\Domain\TrafficRouting\ValueObject\TrafficWeight;
use Src\Domain\TrafficRouting\WeightedGateway;
use Src\Infrastructure\DependencyInjection\Container;
use Src\Infrastructure\Gateway\PaymentGateway;
use Src\UI\Http\TrafficSimulation;

#[CoversClass(TrafficSimulation::class)]
#[Group('ui')]
#[Group('integration')]
final class TrafficSimulationTest extends TestCase
{
    public function test_simulation_does_not_count_initial_load(): void
    {
        $simulation = new TrafficSimulation(new Container(), 10);

        $results = $simulation->run(new LeastLoadedStrategy(), [
            new PaymentGateway('Gateway 1', 50),
            new PaymentGateway('Gateway 2'),
            new PaymentGateway('Gateway 3'),
        ]);

        $this->assertSame([
            ['name' => 'Gateway 1', 'count' => 0, 'percent' => '0%'],
            ['name' => 'Gateway 2', 'count' => 5, 'percent' => '50%'],
            ['name' => 'Gateway 3', 'count' => 5, 'percent' => '50%'],
        ], $results);
    }

    public function test_simulation_supports_weighted_gateways(): void
    {
        $simulation = new TrafficSimulation(new Container(), 10);

        $results = $simulation->run(new WeightedStrategy(), [
            new WeightedGateway(new PaymentGateway('Gateway 1'), new TrafficWeight(100)),
            new WeightedGateway(new PaymentGateway('Gateway 2'), new TrafficWeight(0)),
        ]);

        $this->assertSame([10, 0], array_column($results, 'count'));
    }
}
