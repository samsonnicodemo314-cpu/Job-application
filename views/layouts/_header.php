<?php
use yii\helpers\Url;
use yii\helpers\Html;
?>
<header id="header">
<nav style="background:#0f3460;padding:15px 30px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;">
    <a style="font-weight:800;font-size:1.4em;color:#e94560;text-decoration:none;" href="<?= Url::to(['/']) ?>">
        Job Portal Tanzania
    </a>
    <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
        <a style="color:white;padding:8px 15px;text-decoration:none;" href="<?= Url::to(['site/index']) ?>">Home</a>
        <a style="color:white;padding:8px 15px;text-decoration:none;" href="<?= Url::to(['job/index']) ?>">Browse Jobs</a>
        <?php if (!Yii::$app->user->isGuest): ?>
            <a style="color:white;padding:8px 15px;text-decoration:none;" href="<?= Url::to(['dashboard/index']) ?>">Dashboard</a>
            <?php if (Yii::$app->user->identity->role === 'employer'): ?>
                <a style="color:white;padding:8px 15px;text-decoration:none;" href="<?= Url::to(['job/create']) ?>">Post Job</a>
            <?php endif; ?>
            <?php if (Yii::$app->user->identity->role === 'jobseeker'): ?>
                <a style="color:white;padding:8px 15px;text-decoration:none;" href="<?= Url::to(['application/my-applications']) ?>">My Applications</a>
            <?php endif; ?>
            <a style="color:#e94560;padding:8px 15px;text-decoration:none;font-weight:bold;" href="<?= Url::to(['site/logout']) ?>">
                Logout (<?= Html::encode(Yii::$app->user->identity->username) ?>)
            </a>
        <?php else: ?>
            <a style="color:white;padding:8px 15px;text-decoration:none;" href="<?= Url::to(['site/login']) ?>">Login</a>
            <a style="background:#e94560;color:white;padding:8px 20px;border-radius:20px;text-decoration:none;" href="<?= Url::to(['site/register']) ?>">Register</a>
        <?php endif; ?>
    </div>
</nav>
</header>