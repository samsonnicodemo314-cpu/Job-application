<?php

use yii\db\Migration;

class m260604_073421_add_positions_to_job extends Migration
{
    public function up()
    {
        $this->addColumn('job', 'positions', $this->integer()->notNull()->defaultValue(1)->after('title'));
        $this->addColumn('job', 'job_type', $this->string(50)->defaultValue('Full Time')->after('positions'));
    }

    public function down()
    {
        $this->dropColumn('job', 'positions');
        $this->dropColumn('job', 'job_type');
    }
}