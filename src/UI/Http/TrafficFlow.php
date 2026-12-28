<?php

namespace Src\UI\Http;

/**
 * Calculates how to draw simulation results as streams flowing from one source to the gateways.
 */
final readonly class TrafficFlow
{
    public const int SOURCE_HEIGHT = 120;
    private const int MIN_ROW_HEIGHT = 48;
    private const int ROW_GAP = 16;
    private const array COLORS = ['#338ced', '#e76624', '#00a888', '#d28e05'];

    public int $total;
    public float $height;
    public array $streams;

    /**
     * @param list<array{name: string, count: int, percent: string}> $results
     */
    public function __construct(array $results)
    {
        $this->total = array_sum(array_column($results, 'count'));

        $streams = [];
        $height = 0;

        foreach ($results as $index => $result) {
            $share = $this->total > 0 ? $result['count'] / $this->total : 0;
            $thickness = $share * self::SOURCE_HEIGHT;
            $rowHeight = max(self::MIN_ROW_HEIGHT, $thickness + self::ROW_GAP);

            $streams[] = $result + [
                'thickness' => $thickness,
                'height' => $rowHeight,
                'end' => $height + $rowHeight / 2,
                'color' => self::COLORS[$index % count(self::COLORS)],
                'dotGap' => $share > 0 ? 6 / $share : 0, // the busier the gateway, the denser the dots
            ];
            $height += $rowHeight;
        }

        $this->height = $height;
        $this->streams = $this->addPaths($streams);
    }

    /**
     * @param array $streams
     * @return array
     */
    private function addPaths(array $streams): array
    {
        $top = ($this->height - self::SOURCE_HEIGHT) / 2;

        foreach ($streams as $index => $stream) {
            $start = $top + $stream['thickness'] / 2;
            $streams[$index]['path'] = sprintf('M0 %1$.1F C50 %1$.1F 50 %2$.1F 100 %2$.1F', $start, $stream['end']);
            $top += $stream['thickness'];
        }

        return $streams;
    }
}
