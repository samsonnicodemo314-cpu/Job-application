<?php
use yii\helpers\Url;
use app\models\Job;
$this->title = 'Job Seeker Dashboard';
$user = Yii::$app->user->identity;
$jobs = Job::find()->orderBy(['created_at' => SORT_DESC])->all();
?>

<div style="background:#0f3460;color:white;padding:40px;">
    <h1>Welcome, <?= $user->username ?>!</h1>
    <p>Role: <strong>Job Seeker</strong></p>
</div>

<div style="padding:40px;background:#f8f9fa;">

    <div style="display:flex;gap:20px;flex-wrap:wrap;margin-bottom:40px;">
        <div style="background:white;padding:30px;border-radius:15px;flex:1;min-width:200px;box-shadow:0 3px 10px rgba(0,0,0,0.1);text-align:center;">
            <h2 style="color:#e94560;"><?= count($jobs) ?></h2>
            <p>Jobs Available</p>
        </div>
        <div style="background:white;padding:30px;border-radius:15px;flex:1;min-width:200px;box-shadow:0 3px 10px rgba(0,0,0,0.1);text-align:center;">
            <h2 style="color:#e94560;">0</h2>
            <p>My Applications</p>
        </div>
        <div style="background:white;padding:30px;border-radius:15px;flex:1;min-width:200px;box-shadow:0 3px 10px rgba(0,0,0,0.1);text-align:center;">
            <h2 style="color:#e94560;">0</h2>
            <p>Interviews Scheduled</p>
        </div>
    </div>

    <h3 style="margin-bottom:20px;">Latest Jobs</h3>

    <?php if (empty($jobs)): ?>
        <div style="background:white;padding:30px;border-radius:15px;text-align:center;">
            <p style="color:#999;">No jobs available yet. Check back soon!</p>
        </div>
    <?php else: ?>
        <?php foreach ($jobs as $job): ?>
            <div style="background:white;padding:25px;border-radius:15px;margin-bottom:15px;box-shadow:0 3px 10px rgba(0,0,0,0.1);">
                <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;">
                    <div>
                        <h3 style="color:#0f3460;margin:0;"><?= $job->title ?></h3>
                        <p style="color:#e94560;margin:5px 0;"><?= $job->company ?></p>
                        <p style="color:#666;margin:0;">Location: <?= $job->location ?></p>
                        <?php if ($job->salary): ?>
                            <p style="color:#666;margin:0;">Salary: <?= $job->salary ?></p>
                        <?php endif; ?>
                    </div>
                    <a href="<?= Url::to(['job/view', 'id' => $job->id]) ?>"
                       style="background:#e94560;color:white;padding:10px 25px;border-radius:20px;text-decoration:none;margin-top:10px;">
                        View & Apply
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

</div>