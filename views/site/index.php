<?php
use yii\helpers\Url;
$this->title = 'Job Application Platform';
?>

<div style="background:linear-gradient(135deg,#1a1a2e,#16213e,#0f3460);color:white;padding:80px 40px;text-align:center;">
    <h1 style="font-size:3em;margin-bottom:20px;">Find Your Dream Job</h1>
    <p style="font-size:1.3em;margin-bottom:40px;">Connect employers with the best talent in Tanzania</p>

    <?php if (Yii::$app->user->isGuest): ?>
        <a href="<?= Url::to(['site/register']) ?>"
           style="background:#e94560;color:white;padding:15px 40px;border-radius:30px;text-decoration:none;font-size:1.2em;margin-right:10px;">
            Get Started
        </a>
        <a href="<?= Url::to(['site/login']) ?>"
           style="background:transparent;color:white;padding:15px 40px;border-radius:30px;text-decoration:none;font-size:1.2em;border:2px solid white;">
            Login
        </a>
    <?php else: ?>
        <h3 style="color:#e94560;">
            Welcome back, <?= Yii::$app->user->identity->username ?>!
        </h3>
        <p>Role yako: <strong><?= Yii::$app->user->identity->role ?></strong></p>
    <?php endif; ?>
</div>

<div style="padding:60px 40px;text-align:center;background:#f8f9fa;">
    <h2 style="margin-bottom:40px;">How It Works</h2>
    <div style="display:flex;justify-content:center;gap:40px;flex-wrap:wrap;">

        <div style="background:white;padding:30px;border-radius:15px;width:250px;box-shadow:0 5px 15px rgba(0,0,0,0.1);">
            <h2 style="color:#e94560;">1</h2>
            <h3>Register</h3>
            <p>Create your account as Job Seeker or Employer</p>
        </div>

        <div style="background:white;padding:30px;border-radius:15px;width:250px;box-shadow:0 5px 15px rgba(0,0,0,0.1);">
            <h2 style="color:#e94560;">2</h2>
            <h3>Search Jobs</h3>
            <p>Browse available job opportunities</p>
        </div>

        <div style="background:white;padding:30px;border-radius:15px;width:250px;box-shadow:0 5px 15px rgba(0,0,0,0.1);">
            <h2 style="color:#e94560;">3</h2>
            <h3>Apply</h3>
            <p>Submit your application easily</p>
        </div>

    </div>
</div>