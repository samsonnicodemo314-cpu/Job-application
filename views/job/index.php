<?php
use yii\helpers\Url;
$this->title = 'Available Jobs';
?>

<div style="background:#0f3460;color:white;padding:40px;text-align:center;">
    <h1>Available Jobs</h1>
    <p>Find your perfect job opportunity in Tanzania</p>
</div>

<div style="padding:40px;background:#f8f9fa;">

    <?php if (empty($jobs)): ?>
        <div style="text-align:center;background:white;padding:40px;border-radius:15px;">
            <h3 style="color:#999;">No jobs available yet</h3>
            <p>Check back soon!</p>
        </div>
    <?php else: ?>
        <?php foreach ($jobs as $job): ?>
            <div style="background:white;padding:30px;border-radius:15px;margin-bottom:20px;box-shadow:0 3px 10px rgba(0,0,0,0.1);">
                <div style="display:flex;justify-content:space-between;align-items:start;flex-wrap:wrap;">
                    <div>
                        <h2 style="color:#0f3460;margin:0;"><?= $job->title ?></h2>
                        <p style="color:#e94560;margin:5px 0;font-size:1.1em;"><strong><?= $job->company ?></strong></p>

                        <div style="display:flex;gap:15px;flex-wrap:wrap;margin:10px 0;">
                            <span style="background:#f0f0f0;padding:5px 12px;border-radius:20px;font-size:0.9em;">
                                📍 <?= $job->location ?>
                            </span>
                            <span style="background:#e8f4fd;color:#0f3460;padding:5px 12px;border-radius:20px;font-size:0.9em;">
                                💼 <?= $job->job_type ?>
                            </span>
                            <span style="background:#fff3e0;color:#e65100;padding:5px 12px;border-radius:20px;font-size:0.9em;">
                                👥 <?= $job->positions ?> Position(s)
                            </span>
                            <?php if ($job->salary): ?>
                            <span style="background:#e8f5e9;color:#2e7d32;padding:5px 12px;border-radius:20px;font-size:0.9em;">
                                💰 <?= $job->salary ?>
                            </span>
                            <?php endif; ?>
                            <?php if ($job->deadline): ?>
                            <span style="background:#fce4ec;color:#c62828;padding:5px 12px;border-radius:20px;font-size:0.9em;">
                                ⏰ Deadline: <?= $job->deadline ?>
                            </span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <a href="<?= Url::to(['job/view', 'id' => $job->id]) ?>"
                       style="background:#e94560;color:white;padding:12px 30px;border-radius:25px;text-decoration:none;margin-top:10px;">
                        View Details
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

</div>