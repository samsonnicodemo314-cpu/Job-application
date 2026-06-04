<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
$this->title = 'Apply for ' . $job->title;
?>

<div style="background:#0f3460;color:white;padding:40px;">
    <h1>Apply for <?= $job->title ?></h1>
    <p style="color:#e94560;font-size:1.2em;"><?= $job->company ?> — <?= $job->location ?></p>
</div>

<div style="padding:40px;background:#f8f9fa;">
<div style="max-width:800px;margin:0 auto;">

<?php if (Yii::$app->session->hasFlash('error')): ?>
    <div style="background:#ffe0e0;color:#c00;padding:15px;border-radius:10px;margin-bottom:20px;">
        <?= Yii::$app->session->getFlash('error') ?>
    </div>
<?php endif; ?>

<?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

<!-- Personal Information -->
<div style="background:white;padding:30px;border-radius:15px;margin-bottom:20px;box-shadow:0 3px 10px rgba(0,0,0,0.1);">
    <h3 style="color:#0f3460;border-bottom:2px solid #e94560;padding-bottom:10px;">1. Personal Information</h3>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
        <?= $form->field($model, 'full_name')->textInput(['placeholder' => 'Enter your full name']) ?>
        <?= $form->field($model, 'email')->input('email', ['placeholder' => 'Enter your email']) ?>
        <?= $form->field($model, 'phone')->textInput(['placeholder' => 'e.g. +255 712 345 678']) ?>
        <?= $form->field($model, 'gender')->dropDownList([
            '' => 'Select Gender',
            'male' => 'Male',
            'female' => 'Female',
        ]) ?>
        <?= $form->field($model, 'date_of_birth')->input('date') ?>
        <?= $form->field($model, 'address')->textInput(['placeholder' => 'e.g. Dar es Salaam, Tanzania']) ?>
    </div>
</div>

<!-- Education -->
<div style="background:white;padding:30px;border-radius:15px;margin-bottom:20px;box-shadow:0 3px 10px rgba(0,0,0,0.1);">
    <h3 style="color:#0f3460;border-bottom:2px solid #e94560;padding-bottom:10px;">2. Education Information</h3>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
        <?= $form->field($model, 'education_level')->dropDownList([
            '' => 'Select Level',
            'Certificate' => 'Certificate',
            'Diploma' => 'Diploma',
            'Bachelor' => 'Bachelor Degree',
            'Masters' => 'Masters Degree',
            'PhD' => 'PhD',
        ]) ?>
        <?= $form->field($model, 'institution')->textInput(['placeholder' => 'e.g. University of Dar es Salaam']) ?>
        <?= $form->field($model, 'course')->textInput(['placeholder' => 'e.g. Computer Science']) ?>
        <?= $form->field($model, 'graduation_year')->textInput(['placeholder' => 'e.g. 2023']) ?>
    </div>
</div>

<!-- Work Experience -->
<div style="background:white;padding:30px;border-radius:15px;margin-bottom:20px;box-shadow:0 3px 10px rgba(0,0,0,0.1);">
    <h3 style="color:#0f3460;border-bottom:2px solid #e94560;padding-bottom:10px;">3. Work Experience</h3>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
        <?= $form->field($model, 'years_experience')->dropDownList([
            '' => 'Select Years',
            'Fresh Graduate' => 'Fresh Graduate',
            '1-2 years' => '1-2 Years',
            '3-5 years' => '3-5 Years',
            '5-10 years' => '5-10 Years',
            '10+ years' => '10+ Years',
        ]) ?>
        <?= $form->field($model, 'previous_employer')->textInput(['placeholder' => 'Previous company name']) ?>
        <?= $form->field($model, 'position_held')->textInput(['placeholder' => 'e.g. Software Developer']) ?>
    </div>
    <?= $form->field($model, 'responsibilities')->textarea(['rows' => 4, 'placeholder' => 'Describe your key responsibilities...']) ?>
</div>

<!-- Skills -->
<div style="background:white;padding:30px;border-radius:15px;margin-bottom:20px;box-shadow:0 3px 10px rgba(0,0,0,0.1);">
    <h3 style="color:#0f3460;border-bottom:2px solid #e94560;padding-bottom:10px;">4. Skills</h3>
    <?= $form->field($model, 'technical_skills')->textarea(['rows' => 3, 'placeholder' => 'e.g. PHP, Python, MySQL, JavaScript...']) ?>
    <?= $form->field($model, 'professional_skills')->textarea(['rows' => 3, 'placeholder' => 'e.g. Leadership, Communication, Teamwork...']) ?>
</div>

<!-- Documents -->
<div style="background:white;padding:30px;border-radius:15px;margin-bottom:20px;box-shadow:0 3px 10px rgba(0,0,0,0.1);">
    <h3 style="color:#0f3460;border-bottom:2px solid #e94560;padding-bottom:10px;">5. Documents Upload</h3>
    <?= $form->field($model, 'cv_upload')->fileInput()->label('CV/Resume (PDF, DOC, DOCX) *') ?>
    <?= $form->field($model, 'certificate_upload')->fileInput()->label('Academic Certificate (PDF, JPG, PNG)') ?>
    <?= $form->field($model, 'other_upload')->fileInput()->label('Other Supporting Documents') ?>
</div>

<!-- Cover Letter & Extra -->
<div style="background:white;padding:30px;border-radius:15px;margin-bottom:20px;box-shadow:0 3px 10px rgba(0,0,0,0.1);">
    <h3 style="color:#0f3460;border-bottom:2px solid #e94560;padding-bottom:10px;">6. Additional Information</h3>
    <?= $form->field($model, 'cover_letter')->textarea(['rows' => 5, 'placeholder' => 'Write your cover letter here...']) ?>
    <?= $form->field($model, 'why_hire')->textarea(['rows' => 4, 'placeholder' => 'Why should we hire you?']) ?>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
        <?= $form->field($model, 'expected_salary')->textInput(['placeholder' => 'e.g. TSh 1,500,000']) ?>
        <?= $form->field($model, 'start_date')->input('date')->label('Available Start Date') ?>
    </div>
</div>

<!-- Submit -->
<div style="text-align:center;margin-top:20px;">
    <?= Html::submitButton('Submit Application', [
        'style' => 'background:#e94560;border:none;padding:15px 60px;border-radius:30px;color:white;font-size:1.2em;cursor:pointer;'
    ]) ?>
    <a href="<?= Url::to(['job/view', 'id' => $job->id]) ?>"
       style="background:#0f3460;color:white;padding:15px 40px;border-radius:30px;text-decoration:none;margin-left:15px;font-size:1.1em;">
        Cancel
    </a>
</div>

<?php ActiveForm::end(); ?>
</div>
</div>