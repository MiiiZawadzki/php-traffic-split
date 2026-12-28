<?php

namespace Src\UI\Http;

use Exception;
use Src\Application\Payment\PaymentService;
use Src\Domain\Payment\Payment;
use Src\Domain\Payment\ValueObject\Money;
use Src\Domain\Payment\ValueObject\PaymentId;
use Src\Domain\TrafficRouting\SplitStrategyInterface;
use Src\Domain\TrafficRouting\TrafficSplit;
use Src\Domain\TrafficRouting\WeightedGateway;
use Src\Infrastructure\DependencyInjection\Container;
use Src\Infrastructure\Gateway\PaymentGateway;

final readonly class TrafficSimulation
{
    public function __construct(
        private Container $container,
        private int       $paymentsCount = 100
    )
    {
    }

    /**
     * @param SplitStrategyInterface $strategy
     * @param array<PaymentGateway|WeightedGateway> $gateways
     * @return list<array{name: string, count: int, percent: string}>
     * @throws Exception
     */
    public function run(SplitStrategyInterface $strategy, array $gateways): array
    {
        $paymentGateways = array_map(
            fn($gateway) => $gateway instanceof WeightedGateway ? $gateway->getGateway() : $gateway,
            $gateways
        );
        $initialLoads = array_map(fn(PaymentGateway $gateway) => $gateway->getTrafficLoad(), $paymentGateways);

        $service = $this->createPaymentService($strategy, $gateways);

        for ($i = 0; $i < $this->paymentsCount; $i++) {
            $service->process(new Payment(new PaymentId(uniqid()), new Money(10)));
        }

        return array_map($this->summarize(...), $paymentGateways, $initialLoads);
    }

    /**
     * @param SplitStrategyInterface $strategy
     * @param array $gateways
     * @return PaymentService
     * @throws Exception
     */
    private function createPaymentService(SplitStrategyInterface $strategy, array $gateways): PaymentService
    {
        $this->container->bind(SplitStrategyInterface::class, fn() => $strategy);
        $this->container->bind(
            TrafficSplit::class,
            fn(Container $container) => new TrafficSplit($gateways, $container->make(SplitStrategyInterface::class))
        );
        $this->container->bind(
            PaymentService::class,
            fn(Container $container) => new PaymentService($container->make(TrafficSplit::class))
        );

        return $this->container->make(PaymentService::class);
    }

    /**
     * @param PaymentGateway $gateway
     * @param int $initialLoad
     * @return array{name: string, count: int, percent: string}
     */
    private function summarize(PaymentGateway $gateway, int $initialLoad): array
    {
        // Count only payments routed in this simulation, not the load the gateway started with
        $count = $gateway->getTrafficLoad() - $initialLoad;

        return [
            'name' => $gateway->getName(),
            'count' => $count,
            'percent' => round($count / $this->paymentsCount * 100) . '%',
        ];
    }
}
