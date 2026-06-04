<?php
use yii\helpers\Url;
$this->title = 'My Applications';
?>

<div style="background:#0f3460;color:white;padding:40px;">
    <h1>My Applications</h1>
    <p>Track your job applications</p>
</div>

<div style="padding:40px;background:#f8f9fa;">

    <?php if (Yii::$app->session->hasFlash('success')): ?>
        <div style="background:#e0ffe0;color:#006600;padding:15px;border-radius:10px;margin-bottom:20px;">
            <?= Yii::$app->session->getFlash('success') ?>
        </div>
    <?php endif; ?>

    <?php if (empty($applications)): ?>
        <div style="background:white;padding:40px;border-radius:15px;text-align:center;">
            <h3 style="color:#999;">No applications yet</h3>
            <a href="<?= Url::to(['job/index']) ?>"
               style="background:#e94560;color:white;padding:10px 25px;border-radius:20px;text-decoration:none;">
                Browse Jobs
            </a>
        </div>
    <?php else: ?>
        <?php foreach ($applications as $app): ?>
            <div style="background:white;padding:25px;border-radius:15px;margin-bottom:15px;box-shadow:0 3px 10px rgba(0,0,0,0.1);">
                <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;">
                    <div>
                        <h3 style="color:#0f3460;margin:0;"><?= $app->job->title ?></h3>
                        <p style="color:#e94560;margin:5px 0;"><?= $app->job->company ?></p>
                        <p style="color:#666;margin:0;">Location: <?= $app->job->location ?></p>
                        <p style="color:#666;margin:0;">Applied: <?= date('d M Y', $app->created_at) ?></p>
                    </div>
                    <div style="text-align:center;">
                        <?php
                        $statusColor = $app->status === 'pending' ? '#f39c12' : ($app->status === 'accepted' ? '#27ae60' : '#e74c3c');
                        ?>
                        <span style="background:<?= $statusColor ?>;color:white;padding:8px 20px;border-radius:20px;font-weight:bold;">
                            <?= strtoupper($app->status) ?>
                        </span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

</div>