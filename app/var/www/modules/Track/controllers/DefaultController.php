<?php

namespace app\modules\Track\controllers;

use app\components\TokenAuth;
use app\models\Track;
use yii\data\ActiveDataFilter;
use yii\filters\AccessControl;
use yii\filters\auth\CompositeAuth;
use yii\filters\ContentNegotiator;
use yii\filters\RateLimiter;
use yii\filters\VerbFilter;
use yii\rest\ActiveController;
use yii\rest\IndexAction;
use yii\rest\Serializer;
use yii\web\ForbiddenHttpException;
use yii\web\Response;
use yii\filters\Cors;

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
    public function behaviors(): array
    {
        $behaviors = parent::behaviors();

        unset($behaviors['authenticator']);

        $behaviors['cors'] = [
            'class' => Cors::class,
            'cors' => [
                'Origin' => ['*'],
                'Access-Control-Request-Method' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'HEAD', 'OPTIONS'],
                'Access-Control-Request-Headers' => ['*'],
                'Access-Control-Allow-Credentials' => null,
                'Access-Control-Max-Age' => 86400,
                'Access-Control-Expose-Headers' => [],
            ],
        ];

        $behaviors['contentNegotiator'] = [
            'class' => ContentNegotiator::class,
            'formats' => [
                'application/json' => Response::FORMAT_JSON,
                'application/xml' => Response::FORMAT_XML,
            ],
        ];

        $behaviors['rateLimiter'] = [
            'class' => RateLimiter::class,
        ];

        $behaviors['verbFilter'] = [
            'class' => VerbFilter::class,
            'actions' => $this->verbs(),
        ];

        $behaviors['authenticator'] = [
            'class' => CompositeAuth::class,
            'authMethods' => [
                TokenAuth::class,
            ],
            'optional' => [
                'index',
                'view',
                'options',
            ],
        ];

        $behaviors['access'] = [
            'class' => AccessControl::class,
            'rules' => [
                [
                    'allow' => true,
                    'actions' => ['index', 'view', 'options'],
                    'verbs' => ['GET', 'OPTIONS'],
                ],
                [
                    'allow' => true,
                    'actions' => ['create', 'update', 'delete'],
                    'verbs' => ['POST', 'PUT', 'PATCH', 'DELETE'],
                    'roles' => ['@'],
                ],
            ],
            'denyCallback' => function ($rule, $action) {
                throw new ForbiddenHttpException('You are not allowed to perform this action.');
            }
        ];

        return $behaviors;
    }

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
