<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%tracks}}`.
 */
class m251001_102148_create_tracks_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%tracks}}', [
            'id' => $this->primaryKey(),
            'track_number' => $this->string(100)->notNull()->unique(),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
            'status' => $this->string(20)->notNull()->defaultValue('new'),
        ], $tableOptions);

        // Создаем индекс для статуса для быстрого поиска
        $this->createIndex('idx-tracks-status', '{{%tracks}}', 'status');

        // Создаем индекс для дат
        $this->createIndex('idx-tracks-created_at', '{{%tracks}}', 'created_at');
        $this->createIndex('idx-tracks-updated_at', '{{%tracks}}', 'updated_at');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%tracks}}');
    }
}
