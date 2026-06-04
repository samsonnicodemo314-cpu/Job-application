<?php
use yii\helpers\Url;
use app\models\Job;
use app\models\Application;

$this->title = 'Employer Dashboard';
$user = Yii::$app->user->identity;
$jobs = Job::find()->where(['employer_id' => $user->id])->orderBy(['created_at' => SORT_DESC])->all();
$totalApplicants = 0;
foreach ($jobs as $job) {
    $totalApplicants += count($job->applications);
}
?>

<div style="background:#0f3460;color:white;padding:40px;">
    <h1>Welcome, <?= $user->username ?>!</h1>
    <p>Role: <strong>Employer</strong></p>
</div>

<div style="padding:40px;background:#f8f9fa;">

    <!-- Stats -->
    <div style="display:flex;gap:20px;flex-wrap:wrap;margin-bottom:40px;">
        <div style="background:white;padding:30px;border-radius:15px;flex:1;min-width:200px;box-shadow:0 3px 10px rgba(0,0,0,0.1);text-align:center;">
            <h2 style="color:#e94560;"><?= count($jobs) ?></h2>
            <p>Jobs Posted</p>
        </div>
        <div style="background:white;padding:30px;border-radius:15px;flex:1;min-width:200px;box-shadow:0 3px 10px rgba(0,0,0,0.1);text-align:center;">
            <h2 style="color:#e94560;"><?= $totalApplicants ?></h2>
            <p>Total Applicants</p>
        </div>
        <div style="background:white;padding:30px;border-radius:15px;flex:1;min-width:200px;box-shadow:0 3px 10px rgba(0,0,0,0.1);text-align:center;">
            <a href="<?= Url::to(['job/create']) ?>"
               style="background:#e94560;color:white;padding:12px 25px;border-radius:20px;text-decoration:none;font-size:1em;">
                + Post New Job
            </a>
        </div>
    </div>

    <!-- Jobs List -->
    <h3 style="margin-bottom:20px;">Your Job Listings</h3>

    <?php if (empty($jobs)): ?>
        <div style="background:white;padding:30px;border-radius:15px;text-align:center;">
            <p style="color:#999;">You have not posted any jobs yet.</p>
            <a href="<?= Url::to(['job/create']) ?>"
               style="background:#e94560;color:white;padding:10px 25px;border-radius:20px;text-decoration:none;">
                Post First Job
            </a>
        </div>
    <?php else: ?>
        <?php foreach ($jobs as $job): ?>
            <div style="background:white;padding:25px;border-radius:15px;margin-bottom:20px;box-shadow:0 3px 10px rgba(0,0,0,0.1);">
                <div style="display:flex;justify-content:space-between;align-items:start;flex-wrap:wrap;">
                    <div>
                        <h3 style="color:#0f3460;margin:0;"><?= $job->title ?></h3>
                        <p style="color:#e94560;margin:5px 0;"><?= $job->company ?></p>
                        <div style="display:flex;gap:10px;flex-wrap:wrap;margin:8px 0;">
                            <span style="background:#f0f0f0;padding:4px 10px;border-radius:15px;font-size:0.85em;">
                                <?= $job->location ?>
                            </span>
                            <span style="background:#e8f4fd;color:#0f3460;padding:4px 10px;border-radius:15px;font-size:0.85em;">
                                <?= $job->job_type ?>
                            </span>
                            <span style="background:#fff3e0;color:#e65100;padding:4px 10px;border-radius:15px;font-size:0.85em;">
                                <?= $job->positions ?> Position(s)
                            </span>
                            <span style="background:#e8f5e9;color:#2e7d32;padding:4px 10px;border-radius:15px;font-size:0.85em;">
                                <?= count($job->applications) ?> Applicant(s)
                            </span>
                        </div>
                    </div>
                    <div style="display:flex;gap:10px;flex-wrap:wrap;">
                        <a href="<?= Url::to(['application/view-applicants', 'job_id' => $job->id]) ?>"
                           style="background:#0f3460;color:white;padding:8px 20px;border-radius:20px;text-decoration:none;">
                            View Applicants
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

</div>