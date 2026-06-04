<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Register';
?>
<div class="site-register">
    <h1>Create Account</h1>

    <?php if (Yii::$app->session->hasFlash('success')): ?>
        <div class="alert alert-success">
            <?= Yii::$app->session->getFlash('success') ?>
        </div>
    <?php endif; ?>

    <?php $form = ActiveForm::begin(); ?>

        <?= $form->field($model, 'username') ?>
        <?= $form->field($model, 'email') ?>
        <?= $form->field($model, 'password')->passwordInput() ?>
        <?= $form->field($model, 'password_repeat')->passwordInput()->label('Confirm Password') ?>
        <?= $form->field($model, 'role')->dropDownList([
            'jobseeker' => 'Job Seeker',
            'employer' => 'Employer',
        ]) ?>

        <div class="form-group">
            <?= Html::submitButton('Register', ['class' => 'btn btn-success']) ?>
        </div>

    <?php ActiveForm::end(); ?>

    <p>Una account tayari? <?= Html::a('Login hapa', ['site/login']) ?></p>
</div>