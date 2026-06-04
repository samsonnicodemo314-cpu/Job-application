<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\web\UploadedFile;
use app\models\Application;
use app\models\Job;

class ApplicationController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    public function actionApply($job_id)
    {
        $job = Job::findOne($job_id);
        if (!$job) throw new \yii\web\NotFoundHttpException('Job not found');

        $user = Yii::$app->user->identity;
        if ($user->role !== 'jobseeker') {
            Yii::$app->session->setFlash('error', 'Only job seekers can apply.');
            return $this->redirect(['job/index']);
        }

        $existing = Application::find()->where([
            'job_id' => $job_id,
            'user_id' => Yii::$app->user->id
        ])->one();

        if ($existing) {
            Yii::$app->session->setFlash('error', 'You have already applied for this job.');
            return $this->redirect(['job/view', 'id' => $job_id]);
        }

        $model = new Application();
        $model->full_name = $user->username;
        $model->email = $user->email;

        if ($model->load(Yii::$app->request->post())) {
            $model->job_id = $job_id;
            $model->user_id = Yii::$app->user->id;
            $model->status = 'pending';
            $model->created_at = time();
            $model->updated_at = time();

            $model->cv_upload = UploadedFile::getInstance($model, 'cv_upload');
            $model->certificate_upload = UploadedFile::getInstance($model, 'certificate_upload');
            $model->other_upload = UploadedFile::getInstance($model, 'other_upload');

            $model->uploadFiles();

            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Application submitted successfully!');
                return $this->redirect(['application/my-applications']);
            }
        }

        return $this->render('apply', ['model' => $model, 'job' => $job]);
    }

    public function actionMyApplications()
    {
        $applications = Application::find()
            ->where(['user_id' => Yii::$app->user->id])
            ->orderBy(['created_at' => SORT_DESC])
            ->all();

        return $this->render('my-applications', ['applications' => $applications]);
    }
}