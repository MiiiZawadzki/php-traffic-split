<?php

namespace Tests\Unit\UI\Http;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Src\UI\Http\TrafficFlow;

#[CoversClass(TrafficFlow::class)]
#[Group('ui')]
#[Group('unit')]
final class TrafficFlowTest extends TestCase
{
    public function test_stream_thickness_matches_traffic_share(): void
    {
        $flow = new TrafficFlow([
            ['name' => 'Gateway 1', 'count' => 75, 'percent' => '75%'],
            ['name' => 'Gateway 2', 'count' => 25, 'percent' => '25%'],
        ]);

        $this->assertEquals(100, $flow->total);
        $this->assertEquals(90, $flow->streams[0]['thickness']);
        $this->assertEquals(30, $flow->streams[1]['thickness']);
        $this->assertEquals(154, $flow->height);
        $this->assertSame('M0 62.0 C50 62.0 50 53.0 100 53.0', $flow->streams[0]['path']);
    }

    public function test_flow_handles_gateways_without_traffic(): void
    {
        $flow = new TrafficFlow([
            ['name' => 'Gateway 1', 'count' => 0, 'percent' => '0%'],
        ]);

        $this->assertEquals(0, $flow->total);
        $this->assertEquals(0, $flow->streams[0]['thickness']);
        $this->assertEquals(0, $flow->streams[0]['dotGap']);
    }
}
