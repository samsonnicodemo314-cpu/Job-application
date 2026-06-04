<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap4\Nav;
use yii\bootstrap4\NavBar;

$this->beginPage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= Html::encode($this->title) ?> | Job Portal Tanzania</title>
    <?php $this->head() ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background:#f8f9fa; }
        .navbar-brand { font-weight:800; font-size:1.4em; color:#e94560 !important; }
        .nav-link { color:white !important; font-weight:500; }
        .nav-link:hover { color:#e94560 !important; }
        .navbar { background:#0f3460 !important; padding:15px 30px; }
        footer { background:#0f3460; color:white; text-align:center; padding:20px; margin-top:40px; }
    </style>
</head>
<body>
<?php $this->beginBody() ?>

<nav class="navbar navbar-expand-lg">
    <a class="navbar-brand" href="<?= Url::to(['/']) ?>">Job Portal Tanzania</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a class="nav-link" href="<?= Url::to(['site/index']) ?>">Home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= Url::to(['job/index']) ?>">Browse Jobs</a>
            </li>
            <?php if (!Yii::$app->user->isGuest): ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?= Url::to(['dashboard/index']) ?>">Dashboard</a>
                </li>
                <?php if (Yii::$app->user->identity->role === 'employer'): ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?= Url::to(['job/create']) ?>">Post Job</a>
                </li>
                <?php endif; ?>
                <?php if (Yii::$app->user->identity->role === 'jobseeker'): ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?= Url::to(['application/my-applications']) ?>">My Applications</a>
                </li>
                <?php endif; ?>
                <li class="nav-item">
                    <a class="nav-link" style="color:#e94560 !important;" href="<?= Url::to(['site/logout']) ?>">
                        Logout (<?= Yii::$app->user->identity->username ?>)
                    </a>
                </li>
            <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?= Url::to(['site/login']) ?>">Login</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= Url::to(['site/register']) ?>">Register</a>
                </li>
            <?php endif; ?>
        </ul>
    </div>
</nav>

<main>
    <?= $content ?>
</main>

<footer>
    <p>&copy; Job Portal Tanzania <?= date('Y') ?> — Powered by Yii2 Framework</p>
</footer>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>