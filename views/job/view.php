<?php
use yii\helpers\Url;
$this->title = $job->title;
?>

<div style="background:#0f3460;color:white;padding:40px;">
    <h1><?= $job->title ?></h1>
    <p style="color:#e94560;font-size:1.2em;"><?= $job->company ?></p>
</div>

<div style="padding:40px;background:#f8f9fa;">
    <div style="background:white;padding:40px;border-radius:15px;box-shadow:0 3px 10px rgba(0,0,0,0.1);">

        <div style="display:flex;gap:40px;flex-wrap:wrap;margin-bottom:30px;">
            <div>
                <strong>Location:</strong>
                <p><?= $job->location ?></p>
            </div>
            <?php if ($job->salary): ?>
            <div>
                <strong>Salary:</strong>
                <p><?= $job->salary ?></p>
            </div>
            <?php endif; ?>
            <?php if ($job->deadline): ?>
            <div>
                <strong>Deadline:</strong>
                <p><?= $job->deadline ?></p>
            </div>
            <?php endif; ?>
        </div>

        <h3>Job Description</h3>
        <p style="line-height:1.8;"><?= nl2br($job->description) ?></p>

        <div style="margin-top:30px;">
            <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->role === 'jobseeker'): ?>
                <a href="<?= Url::to(['application/apply', 'job_id' => $job->id]) ?>"
                   style="background:#e94560;color:white;padding:15px 40px;border-radius:30px;text-decoration:none;font-size:1.1em;">
                    Apply Now
                </a>
            <?php elseif (Yii::$app->user->isGuest): ?>
                <a href="<?= Url::to(['site/login']) ?>"
                   style="background:#e94560;color:white;padding:15px 40px;border-radius:30px;text-decoration:none;font-size:1.1em;">
                    Login to Apply
                </a>
            <?php endif; ?>

            <a href="<?= Url::to(['job/index']) ?>"
               style="background:#0f3460;color:white;padding:15px 40px;border-radius:30px;text-decoration:none;font-size:1.1em;margin-left:10px;">
                Back to Jobs
            </a>
        </div>
    </div>
</div>