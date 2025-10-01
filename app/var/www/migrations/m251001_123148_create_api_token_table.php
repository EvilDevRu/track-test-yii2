<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%api_token}}`.
 */
class m251001_123148_create_api_token_table extends Migration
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

        $this->createTable('{{%api_token}}', [
            'id' => $this->primaryKey(),
            'token' => $this->string(64)->notNull()->unique(),
            'description' => $this->string(255),
            'is_active' => $this->boolean()->notNull()->defaultValue(true),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
            'last_used_at' => $this->timestamp()->null(),
        ], $tableOptions);

        // Индексы
        $this->createIndex('idx-api-token-token', '{{%api_token}}', 'token');
        $this->createIndex('idx-api-token-is_active', '{{%api_token}}', 'is_active');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%api_token}}');
    }
}
