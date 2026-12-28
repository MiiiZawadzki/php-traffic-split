<?php

use Src\UI\Http\TrafficFlow;

/** @var array<string, TrafficFlow> $flows */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Traffic Distribution Simulation</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <header>
        <h1>Traffic Distribution</h1>
        <p>Follow simulated payments to the gateways that handle them.</p>
    </header>
    <?php foreach ($flows as $strategyName => $flow): ?>
        <section>
            <h2><?= htmlspecialchars($strategyName) ?></h2>
            <div class="flow">
                <div class="source" style="height: <?= TrafficFlow::SOURCE_HEIGHT ?>px">
                    <strong><?= $flow->total ?></strong>
                    <span>payments</span>
                </div>
                <svg viewBox="0 0 100 <?= $flow->height ?>" height="<?= $flow->height ?>" preserveAspectRatio="none" aria-hidden="true">
                    <?php foreach ($flow->streams as $stream): ?>
                        <?php if ($stream['count'] > 0): ?>
                            <g style="--color: <?= $stream['color'] ?>; --gap: <?= round($stream['dotGap'], 1) ?>px">
                                <path class="stream" d="<?= $stream['path'] ?>" stroke-width="<?= $stream['thickness'] ?>"/>
                                <path class="dots" d="<?= $stream['path'] ?>" style="animation-duration: <?= round($stream['dotGap'] / 30, 2) ?>s"/>
                            </g>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </svg>
                <div>
                    <?php foreach ($flow->streams as $stream): ?>
                        <div class="gateway" style="height: <?= $stream['height'] ?>px; --color: <?= $stream['color'] ?>">
                            <i style="height: <?= $stream['thickness'] ?>px"></i>
                            <span><?= htmlspecialchars($stream['name']) ?></span>
                            <strong><?= $stream['percent'] ?></strong>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endforeach; ?>
</main>
</body>
</html>
