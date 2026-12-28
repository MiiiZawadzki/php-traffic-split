<?php

namespace Src\Domain\TrafficRouting\Strategy;

use InvalidArgumentException;
use Src\Domain\Payment\PaymentGatewayInterface;
use Src\Domain\TrafficRouting\SplitStrategyInterface;

final class LeastLoadedStrategy implements SplitStrategyInterface
{
    /**
     * @param array $gateways
     * @return PaymentGatewayInterface
     * @throws InvalidArgumentException
     */
    public function selectGateway(array $gateways): PaymentGatewayInterface
    {
        if ($gateways === []) {
            throw new InvalidArgumentException('At least one gateway is required');
        }

        usort($gateways, fn(PaymentGatewayInterface $a, PaymentGatewayInterface $b) =>
            $a->getTrafficLoad() <=> $b->getTrafficLoad()
        );

        return $gateways[0];
    }
}