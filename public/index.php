<?php

use Src\Domain\TrafficRouting\Strategy\LeastLoadedStrategy;
use Src\Domain\TrafficRouting\Strategy\WeightedStrategy;
use Src\Domain\TrafficRouting\ValueObject\TrafficWeight;
use Src\Domain\TrafficRouting\WeightedGateway;
use Src\Infrastructure\DependencyInjection\Container;
use Src\Infrastructure\Gateway\PaymentGateway;
use Src\UI\Http\TrafficFlow;
use Src\UI\Http\TrafficSimulation;

require __DIR__ . '/../vendor/autoload.php';

$simulation = new TrafficSimulation(Container::getInstance());

$results = [
    'Weighted Traffic Strategy (25%, 25%, 25%, 25%)' => $simulation->run(new WeightedStrategy(), [
        new WeightedGateway(new PaymentGateway('Gateway 1'), new TrafficWeight(25)),
        new WeightedGateway(new PaymentGateway('Gateway 2'), new TrafficWeight(25)),
        new WeightedGateway(new PaymentGateway('Gateway 3'), new TrafficWeight(25)),
        new WeightedGateway(new PaymentGateway('Gateway 4'), new TrafficWeight(25)),
    ]),
    'Weighted Traffic Strategy (75%, 10%, 15%)' => $simulation->run(new WeightedStrategy(), [
        new WeightedGateway(new PaymentGateway('Gateway 1'), new TrafficWeight(75)),
        new WeightedGateway(new PaymentGateway('Gateway 2'), new TrafficWeight(10)),
        new WeightedGateway(new PaymentGateway('Gateway 3'), new TrafficWeight(15)),
    ]),
    'Least Loaded Traffic Strategy (Gateway 1 starts with a load of 50)' => $simulation->run(new LeastLoadedStrategy(), [
        new PaymentGateway('Gateway 1', 50),
        new PaymentGateway('Gateway 2'),
        new PaymentGateway('Gateway 3'),
        new PaymentGateway('Gateway 4'),
    ]),
];

$flows = array_map(fn(array $result) => new TrafficFlow($result), $results);

include __DIR__ . '/../src/UI/Http/Views/index.php';
