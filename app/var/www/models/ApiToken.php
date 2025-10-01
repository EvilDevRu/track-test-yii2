<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\db\Exception;
use yii\db\Expression;

/**
 * This is the model class for table "api_token".
 *
 * @property int $id
 * @property string $token
 * @property string|null $description
 * @property bool $is_active
 * @property string $created_at
 * @property string $updated_at
 * @property string|null $last_used_at
 */
class ApiToken extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return '{{%api_token}}';
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors(): array
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
                'value' => new Expression('NOW()'),
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['token'], 'required'],
            [['is_active'], 'boolean'],
            [['created_at', 'updated_at', 'last_used_at'], 'safe'],
            [['token'], 'string', 'max' => 64],
            [['description'], 'string', 'max' => 255],
            [['token'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'token' => 'Token',
            'description' => 'Описание',
            'is_active' => 'Активен',
            'created_at' => 'Создан',
            'updated_at' => 'Обновлен',
            'last_used_at' => 'Последнее использование',
        ];
    }

    /**
     * Генерация нового токена
     * @return string
     */
    public static function generateToken(): string
    {
        return Yii::$app->security->generateRandomString(64);
    }

    /**
     * Найти токен по значению
     * @param string $token
     * @return ApiToken|null
     */
    public static function findByToken($token): ?ApiToken
    {
        return static::findOne(['token' => $token, 'is_active' => true]);
    }

    /**
     * Обновить время последнего использования
     * @return bool
     * @throws Exception
     */
    public function updateLastUsed(): bool
    {
        $this->last_used_at = date('Y-m-d H:i:s');
        return $this->save(false, ['last_used_at']);
    }

    /**
     * Создать новый токен
     * @param string|null $description
     * @return ApiToken
     */
    public static function createToken(string $description = null): ?ApiToken
    {
        $token = new static();
        $token->token = self::generateToken();
        $token->description = $description;
        $token->is_active = true;

        if ($token->save()) {
            return $token;
        }

        return null;
    }
}