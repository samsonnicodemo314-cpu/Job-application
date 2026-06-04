<?php

use yii\db\Migration;

class m260529_232506_create_application_table extends Migration
{
    public function up()
    {
        $this->createTable('application', [
            'id' => $this->primaryKey(),
            'job_id' => $this->integer()->notNull(),
            'applicant_id' => $this->integer()->notNull(),
            'cover_letter' => $this->text(),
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