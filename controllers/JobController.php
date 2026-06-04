<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use app\models\Job;

class JobController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['create', 'my-jobs'],
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $jobs = Job::find()->where(['status' => 1])->orderBy(['created_at' => SORT_DESC])->all();
        return $this->render('index', ['jobs' => $jobs]);
    }

    public function actionView($id)
    {
        $job = Job::findOne($id);
        if (!$job) throw new \yii\web\NotFoundHttpException('Job not found');
        return $this->render('view', ['job' => $job]);
    }

    public function actionCreate()
    {
        $user = Yii::$app->user->identity;
        if ($user->role !== 'employer') {
            Yii::$app->session->setFlash('error', 'Only employers can post jobs.');
            return $this->redirect(['dashboard/index']);
        }

        $model = new Job();
        if ($model->load(Yii::$app->request->post())) {
            $model->employer_id = Yii::$app->user->id;
            $model->status = 1;
            $model->created_at = time();
            $model->updated_at = time();
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Job posted successfully!');
                return $this->redirect(['job/index']);
            }
        }

        return $this->render('create', ['model' => $model]);
    }
}