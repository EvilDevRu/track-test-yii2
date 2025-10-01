<?php

namespace app\models;

use yii\db\ActiveQuery;

class TrackQuery extends ActiveQuery
{
    /**
     * {@inheritdoc}
     * @return Track[]|array
     */
    public function all($db = null): array
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return Track|array|null
     */
    public function one($db = null): array|Track|null
    {
        return parent::one($db);
    }
}