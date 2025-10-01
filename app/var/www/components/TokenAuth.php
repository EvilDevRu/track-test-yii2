<?php

namespace app\components;

use yii\filters\auth\AuthMethod;
use yii\web\UnauthorizedHttpException;

class TokenAuth extends AuthMethod
{
    /**
     * @var string параметр, в котором передается токен
     */
    public $tokenParam = 'access-token';

    /**
     * Аутентификация пользователя
     */
    public function authenticate($user, $request, $response): TokenIdentity|\yii\web\IdentityInterface|null
    {
        $token = $this->getToken($request);

        if ($token === null) {
            return null;
        }

        $identity = TokenIdentity::findIdentityByAccessToken($token);

        if ($identity === null) {
            throw new UnauthorizedHttpException('Invalid access token');
        }

        // Обновляем время последнего использования
        $identity->token->updateLastUsed();

        $user->login($identity);

        return $identity;
    }

    /**
     * Получить токен из запроса
     */
    protected function getToken($request)
    {
        // Ищем токен в заголовках
        $authHeader = $request->getHeaders()->get('Authorization');
        if ($authHeader !== null && preg_match('/^Bearer\s+(.*?)$/', $authHeader, $matches)) {
            return $matches[1];
        }

        // Ищем токен в параметрах запроса
        return $request->get($this->tokenParam);
    }

    /**
     * Обработка случая, когда аутентификация не пройдена
     */
    public function handleFailure($response)
    {
        throw new UnauthorizedHttpException('Your request was made with invalid credentials.');
    }
}