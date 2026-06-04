<?php
use yii\helpers\Url;
?>
<nav class="navbar navbar-expand-lg" style="background:#0f3460;padding:15px 30px;">
    <a style="font-weight:800;font-size:1.4em;color:#e94560;text-decoration:none;" href="<?= Url::to(['/']) ?>">
        Job Portal Tanzania
    </a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
        style="border-color:white;">
        <span style="color:white;">&#9776;</span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a style="color:white;padding:8px 15px;text-decoration:none;" href="<?= Url::to(['site/index']) ?>">Home</a>
            </li>
            <li class="nav-item">
                <a style="color:white;padding:8px 15px;text-decoration:none;" href="<?= Url::to(['job/index']) ?>">Browse Jobs</a>
            </li>
            <?php if (!Yii::$app->user->isGuest): ?>
                <li class="nav-item">
                    <a style="color:white;padding:8px 15px;text-decoration:none;" href="<?= Url::to(['dashboard/index']) ?>">Dashboard</a>
                </li>
                <?php if (Yii::$app->user->identity->role === 'employer'): ?>
                <li class="nav-item">
                    <a style="color:white;padding:8px 15px;text-decoration:none;" href="<?= Url::to(['job/create']) ?>">Post Job</a>
                </li>
                <?php endif; ?>
                <?php if (Yii::$app->user->identity->role === 'jobseeker'): ?>
                <li class="nav-item">
                    <a style="color:white;padding:8px 15px;text-decoration:none;" href="<?= Url::to(['application/my-applications']) ?>">My Applications</a>
                </li>
                <?php endif; ?>
                <li class="nav-item">
                    <a style="color:#e94560;padding:8px 15px;text-decoration:none;font-weight:bold;" href="<?= Url::to(['site/logout']) ?>">
                        Logout (<?= Yii::$app->user->identity->username ?>)
                    </a>
                </li>
            <?php else: ?>
                <li class="nav-item">
                    <a style="color:white;padding:8px 15px;text-decoration:none;" href="<?= Url::to(['site/login']) ?>">Login</a>
                </li>
                <li class="nav-item">
                    <a style="background:#e94560;color:white;padding:8px 20px;border-radius:20px;text-decoration:none;" href="<?= Url::to(['site/register']) ?>">Register</a>
                </li>
            <?php endif; ?>
        </ul>
    </div>
</nav>