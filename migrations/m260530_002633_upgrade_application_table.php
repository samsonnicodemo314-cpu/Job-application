<?php

use yii\db\Migration;

class m260530_002633_upgrade_application_table extends Migration
{
    public function up()
    {
        // Drop old application table
        $this->dropTable('application');

        // Create new professional application table
        $this->createTable('application', [
            'id' => $this->primaryKey(),
            'job_id' => $this->integer()->notNull(),
            'user_id' => $this->integer()->notNull(),
            // Personal Information
            'full_name' => $this->string(200)->notNull(),
            'email' => $this->string(200)->notNull(),
            'phone' => $this->string(20)->notNull(),
            'gender' => $this->string(10),
            'date_of_birth' => $this->date(),
            'address' => $this->string(255),
            // Education
            'education_level' => $this->string(100),
            'institution' => $this->string(200),
            'course' => $this->string(200),
            'graduation_year' => $this->string(4),
            // Work Experience
            'years_experience' => $this->string(20),
            'previous_employer' => $this->string(200),
            'position_held' => $this->string(200),
            'responsibilities' => $this->text(),
            // Skills
            'technical_skills' => $this->text(),
            'professional_skills' => $this->text(),
            // Documents
            'cv_file' => $this->string(255),
            'certificate_file' => $this->string(255),
            'other_docs' => $this->string(255),
            // Cover Letter & Extra
            'cover_letter' => $this->text(),
            'why_hire' => $this->text(),
            'expected_salary' => $this->string(100),
            'start_date' => $this->date(),
            // Status
            'status' => $this->string(20)->notNull()->defaultValue('pending'),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);
    }

    public function down()
    {
        $this->dropTable('application');
    }
}