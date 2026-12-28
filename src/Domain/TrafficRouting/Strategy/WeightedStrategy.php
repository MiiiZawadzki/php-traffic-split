<?php

namespace Src\Domain\TrafficRouting\Strategy;

use InvalidArgumentException;
use LogicException;
use Src\Domain\Payment\PaymentGatewayInterface;
use Src\Domain\TrafficRouting\SplitStrategyInterface;
use Src\Domain\TrafficRouting\WeightedGateway;

final class WeightedStrategy implements SplitStrategyInterface
{
    /**
     * @param array $gateways
     * @return PaymentGatewayInterface
     * @throws InvalidArgumentException
     */
    public function selectGateway(array $gateways): PaymentGatewayInterface
    {
        $totalWeight = array_sum(
            array_map(
                fn(WeightedGateway $gateway) => $gateway->getWeight()->toInt(),
                $gateways
            )
        );

        if ($totalWeight <= 0) {
            throw new InvalidArgumentException('At least one gateway with a weight greater than 0 is required');
        }

        $rand = rand(1, $totalWeight);
        $cumulative = 0;

        foreach ($gateways as $gateway) {
            $cumulative += $gateway->getWeight()->toInt();
            if ($rand <= $cumulative) {
                return $gateway->getGateway();
            }
        }

        throw new LogicException(self::class . " Algorithm error");
    }
}