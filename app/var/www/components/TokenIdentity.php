<?php

namespace app\components;

use app\models\ApiToken;
use yii\web\IdentityInterface;

class TokenIdentity implements IdentityInterface
{
    public $id;
    public $token;

    public function __construct(ApiToken $token)
    {
        $this->id = $token->id;
        $this->token = $token;
    }

    public static function findIdentity($id): TokenIdentity|IdentityInterface|null
    {
        $token = ApiToken::findOne(['id' => $id, 'is_active' => true]);
        return $token ? new self($token) : null;
    }

    public static function findIdentityByAccessToken($token, $type = null): TokenIdentity|IdentityInterface|null
    {
        $apiToken = ApiToken::findByToken($token);
        return $apiToken ? new self($apiToken) : null;
    }

    public function getId(): int|string
    {
        return $this->id;
    }

    public function getAuthKey(): ?string
    {
        return $this->token->token;
    }

    public function validateAuthKey($authKey): bool
    {
        return $this->token->token === $authKey;
    }
}