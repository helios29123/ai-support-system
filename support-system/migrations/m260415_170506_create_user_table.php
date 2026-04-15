<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%user}}`.
 */
class m260415_170506_create_user_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable("{{%user}}", [
            "id" => $this->primaryKey(),
            "username" => $this->string()->notNull()->unique(),
            "password_hash" => $this->string()->notNull(),
            "auth_key" => $this->string(32),
            "create_at" => $this->integer(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable("{{%user}}");
    }
}
