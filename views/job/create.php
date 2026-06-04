<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
$this->title = 'Post New Job';
?>

<div style="background:#0f3460;color:white;padding:40px;text-align:center;">
    <h1>Post a New Job</h1>
    <p>Fill in the details below to post a new job opening</p>
</div>

<div style="padding:40px;background:#f8f9fa;">
<div style="background:white;padding:40px;border-radius:15px;box-shadow:0 3px 10px rgba(0,0,0,0.1);max-width:700px;margin:0 auto;">

    <?php $form = ActiveForm::begin(); ?>

    <h3 style="color:#0f3460;border-bottom:2px solid #e94560;padding-bottom:10px;">Job Details</h3>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
        <?= $form->field($model, 'title')->textInput(['placeholder' => 'e.g. Software Engineer']) ?>
        <?= $form->field($model, 'company')->textInput(['placeholder' => 'e.g. ABC Company Ltd']) ?>
        <?= $form->field($model, 'location')->textInput(['placeholder' => 'e.g. Dar es Salaam']) ?>
        <?= $form->field($model, 'salary')->textInput(['placeholder' => 'e.g. TSh 800,000 - 1,200,000']) ?>
        <?= $form->field($model, 'positions')->textInput(['type' => 'number', 'min' => 1, 'placeholder' => 'e.g. 2'])->label('Number of Positions') ?>
        <?= $form->field($model, 'job_type')->dropDownList([
            'Full Time' => 'Full Time',
            'Part Time' => 'Part Time',
            'Contract' => 'Contract',
            'Internship' => 'Internship',
            'Remote' => 'Remote',
        ])->label('Job Type') ?>
        <?= $form->field($model, 'deadline')->input('date')->label('Application Deadline') ?>
    </div>

    <?= $form->field($model, 'description')->textarea(['rows' => 8, 'placeholder' => 'Describe the job responsibilities, requirements, qualifications...']) ?>

    <div style="text-align:center;margin-top:20px;">
        <?= Html::submitButton('Post Job', [
            'style' => 'background:#e94560;border:none;padding:12px 50px;border-radius:25px;color:white;font-size:1.1em;cursor:pointer;'
        ]) ?>
        <a href="<?= \yii\helpers\Url::to(['dashboard/index']) ?>"
           style="background:#0f3460;color:white;padding:12px 30px;border-radius:25px;text-decoration:none;margin-left:10px;">
            Cancel
        </a>
    </div>

    <?php ActiveForm::end(); ?>

</div>
</div>