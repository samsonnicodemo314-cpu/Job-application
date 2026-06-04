<?php

use yii\db\Migration;

class m260529_222937_create_job_table extends Migration
{
    public function up()
    {
        $this->createTable('job', [
            'id' => $this->primaryKey(),
            'employer_id' => $this->integer()->notNull(),
            'title' => $this->string(200)->notNull(),
            'company' => $this->string(200)->notNull(),
            'location' => $this->string(200)->notNull(),
            'description' => $this->text()->notNull(),
            'salary' => $this->string(100),
            'deadline' => $this->date(),
            'status' => $this->smallInteger()->notNull()->defaultValue(1),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);
    }

    public function down()
    {
        $this->dropTable('job');
    }
}