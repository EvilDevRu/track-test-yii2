<?php

namespace app\modules\Track\controllers;

use app\models\Track;
use yii\data\ActiveDataFilter;
use yii\rest\ActiveController;
use yii\rest\IndexAction;
use yii\rest\Serializer;

class DefaultController extends ActiveController
{
    public $modelClass = Track::class;

    /**
     * @var array
     */
    public $serializer = [
        'class' => Serializer::class,
        'collectionEnvelope' => 'items',
    ];

    /**
     * @inheritDoc
     */
    public function actions(): array
    {
        return [
            ...parent::actions(),
            'index' => [
                'class' => IndexAction::class,
                'modelClass' => Track::class,
                'pagination' => false,
                'dataFilter' => [
                    'class' => ActiveDataFilter::class,
                    'searchModel' => function () {
                        return (new \yii\base\DynamicModel(['status' => null]))
                            ->addRule(['status'], 'string');
                    }
                ],
            ],
        ];
    }
}
