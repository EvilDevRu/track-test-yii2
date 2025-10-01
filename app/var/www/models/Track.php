<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

/**
 * This is the model class for table "n_tracks".
 *
 * @property int $id
 * @property string $track_number
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property string $status
 * @property-read array $statuses
 */
class Track extends \yii\db\ActiveRecord
{
    const STATUS_NEW = 'new';
    const STATUS_IN_PROGRESS = 'in_progress';
    const STATUS_COMPLETED = 'completed';
    const STATUS_FAILED = 'failed';
    const STATUS_CANCELED = 'canceled';

    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return 'n_tracks';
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
    public static function find(): TrackQuery
    {
        return new TrackQuery(get_called_class());
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['status'], 'default', 'value' => self::STATUS_NEW],
            [['track_number'], 'required'],
            [['track_number'], 'string', 'max' => 100],
            [['status'], 'string', 'max' => 20],
            [['track_number'], 'unique'],
            ['status', 'in', 'range' => array_keys(self::getStatuses())],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'track_number' => 'Track Number',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'status' => 'Status',
        ];
    }



    /**
     * Получить список всех доступных статусов
     * @return array
     */
    public static function getStatuses(): array
    {
        return [
            self::STATUS_NEW => 'Новый',
            self::STATUS_IN_PROGRESS => 'В процессе',
            self::STATUS_COMPLETED => 'Завершен',
            self::STATUS_FAILED => 'Неудачно',
            self::STATUS_CANCELED => 'Отменен',
        ];
    }
}
