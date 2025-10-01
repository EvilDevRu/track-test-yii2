<?php

namespace app\commands;

use app\models\ApiToken;
use yii\console\Controller;
use yii\console\ExitCode;
use yii\db\Exception;
use yii\helpers\Console;

class TokenController extends Controller
{
    /**
     * Создать новый API токен
     * @param string $description Описание токена
     * @return int
     */
    public function actionCreate(string $description = 'API Token'): int
    {
        $token = ApiToken::createToken($description);

        if ($token) {
            $this->stdout("Token created successfully!\n", Console::FG_GREEN);
            $this->stdout("Token: {$token->token}\n", Console::FG_YELLOW);
            $this->stdout("Description: {$token->description}\n");
            $this->stdout("Created: {$token->created_at}\n");
            return ExitCode::OK;
        } else {
            $this->stdout("Failed to create token\n", Console::FG_RED);
            return ExitCode::UNSPECIFIED_ERROR;
        }
    }

    /**
     * Список всех токенов
     * @return int
     */
    public function actionList(): int
    {
        $tokens = ApiToken::find()->all();

        if (empty($tokens)) {
            $this->stdout("No tokens found\n", Console::FG_YELLOW);
            return ExitCode::OK;
        }

        $this->stdout("API Tokens:\n", Console::FG_GREEN);
        foreach ($tokens as $token) {
            $status = $token->is_active ? 'ACTIVE' : 'INACTIVE';
            $statusColor = $token->is_active ? Console::FG_GREEN : Console::FG_RED;

            $this->stdout("ID: {$token->id}\n");
            $this->stdout("Token: {$token->token}\n");
            $this->stdout("Description: {$token->description}\n");
            $this->stdout("Status: ");
            $this->stdout("$status\n", $statusColor);
            $this->stdout("Created: {$token->created_at}\n");
            $this->stdout("Last used: {$token->last_used_at}\n");
            $this->stdout("---\n");
        }

        return ExitCode::OK;
    }

    /**
     * Деактивировать токен
     * @param int $id ID токена
     * @return int
     * @throws Exception
     */
    public function actionDeactivate($id): int
    {
        $token = ApiToken::findOne($id);

        if (!$token) {
            $this->stdout("Token not found\n", Console::FG_RED);
            return ExitCode::UNSPECIFIED_ERROR;
        }

        $token->is_active = false;
        if ($token->save()) {
            $this->stdout("Token deactivated successfully\n", Console::FG_GREEN);
            return ExitCode::OK;
        } else {
            $this->stdout("Failed to deactivate token\n", Console::FG_RED);
            return ExitCode::UNSPECIFIED_ERROR;
        }
    }
}