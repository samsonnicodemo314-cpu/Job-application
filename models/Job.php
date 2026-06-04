<?php
namespace app\models;

use yii\db\ActiveRecord;

class Job extends ActiveRecord
{
    public static function tableName() { return 'job'; }

    public function rules()
    {
        return [
            [['employer_id', 'title', 'company', 'location', 'description'], 'required'],
            [['title', 'company', 'location'], 'string', 'max' => 200],
            [['salary'], 'string', 'max' => 100],
            [['description'], 'string'],
            [['deadline'], 'date', 'format' => 'php:Y-m-d'],
            [['status', 'employer_id', 'positions'], 'integer'],
            [['job_type'], 'string', 'max' => 50],
        ];
    }

    public function getEmployer()
    {
        return $this->hasOne(User::class, ['id' => 'employer_id']);
    }

    public function getApplications()
    {
        return $this->hasMany(Application::class, ['job_id' => 'id']);
    }
}