<?php
namespace app\models;

use yii\db\ActiveRecord;
use yii\web\UploadedFile;

class Application extends ActiveRecord
{
    public static function tableName() { return 'application'; }

    public $cv_upload;
    public $certificate_upload;
    public $other_upload;

    public function rules()
    {
        return [
            [['job_id', 'user_id', 'full_name', 'email', 'phone'], 'required'],
            [['full_name', 'email', 'phone', 'address'], 'string', 'max' => 255],
            [['gender'], 'string', 'max' => 10],
            [['education_level', 'institution', 'course', 'graduation_year'], 'string', 'max' => 200],
            [['years_experience', 'previous_employer', 'position_held'], 'string', 'max' => 200],
            [['technical_skills', 'professional_skills', 'responsibilities'], 'string'],
            [['cover_letter', 'why_hire'], 'string'],
            [['expected_salary', 'start_date'], 'string', 'max' => 100],
            [['date_of_birth', 'start_date'], 'date', 'format' => 'php:Y-m-d'],
            [['status'], 'string', 'max' => 20],
            [['job_id', 'user_id'], 'integer'],
            [['cv_upload'], 'file', 'extensions' => 'pdf,doc,docx', 'maxSize' => 1024*1024*5],
            [['certificate_upload'], 'file', 'extensions' => 'pdf,jpg,jpeg,png', 'maxSize' => 1024*1024*5],
            [['other_upload'], 'file', 'extensions' => 'pdf,doc,docx,jpg,jpeg,png', 'maxSize' => 1024*1024*5],
        ];
    }

    public function getJob()
    {
        return $this->hasOne(Job::class, ['id' => 'job_id']);
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function uploadFiles()
    {
        if ($this->cv_upload) {
            $filename = 'cv_' . time() . '_' . $this->user_id . '.' . $this->cv_upload->extension;
            $this->cv_upload->saveAs('web/uploads/cv/' . $filename);
            $this->cv_file = $filename;
        }
        if ($this->certificate_upload) {
            $filename = 'cert_' . time() . '_' . $this->user_id . '.' . $this->certificate_upload->extension;
            $this->certificate_upload->saveAs('web/uploads/certificates/' . $filename);
            $this->certificate_file = $filename;
        }
        if ($this->other_upload) {
            $filename = 'other_' . time() . '_' . $this->user_id . '.' . $this->other_upload->extension;
            $this->other_upload->saveAs('web/uploads/other/' . $filename);
            $this->other_docs = $filename;
        }
    }
}