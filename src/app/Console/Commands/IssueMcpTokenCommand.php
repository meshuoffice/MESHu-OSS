<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Company;
use App\Models\User;
use Illuminate\Console\Command;

class IssueMcpTokenCommand extends Command
{
    protected $signature = 'meshu:mcp-token
        {url_code : 対象企業の url_code}
        {email : 対象ユーザーのメールアドレス}
        {--name=mcp-client : トークン名（例: alisa-mcp）}
        {--revoke : 指定したトークン名の既存トークンを失効のみ行う}';

    protected $description = '指定企業（url_code）＋ユーザー（email）向けに MESHu MCP (Read-Only) 用の Sanctum API トークンを発行・失効します';

    public function handle(): int
    {
        $urlCode = trim((string) $this->argument('url_code'));
        $email = trim((string) $this->argument('email'));
        $tokenName = trim((string) $this->option('name')) ?: 'mcp-client';
        $revokeOnly = (bool) $this->option('revoke');

        $company = Company::query()->where('url_code', $urlCode)->first();
        if (! $company instanceof Company) {
            $this->error("企業が見つかりません: url_code={$urlCode}");
            return self::FAILURE;
        }

        $user = User::query()
            ->where('company_id', (int) $company->id)
            ->where('email', $email)
            ->first();

        if (! $user instanceof User) {
            $this->error("ユーザーが見つかりません: url_code={$urlCode}, email={$email}");
            return self::FAILURE;
        }

        if ($revokeOnly) {
            $deleted = $user->tokens()->where('name', $tokenName)->delete();
            $this->info("トークンを失効しました (company={$company->name}, name={$tokenName}, 件数={$deleted})");
            return self::SUCCESS;
        }

        if ($company->status !== 'active') {
            $this->error("対象企業は有効（active）ではありません: status={$company->status}");
            return self::FAILURE;
        }

        if ($user->status !== 'active') {
            $this->error("対象ユーザーは有効（active）ではありません: status={$user->status}");
            return self::FAILURE;
        }

        // 同名トークンの重複を避けるため既存を置き換え
        $user->tokens()->where('name', $tokenName)->delete();

        $newToken = $user->createToken($tokenName, ['mcp:read']);

        $this->info('MESHu MCP (Read-Only) トークンを発行しました。');
        $this->line('企業: ' . $company->name . ' (url_code=' . $company->url_code . ')');
        $this->line('ユーザー: ' . $user->user_name . ' (' . $user->email . ')');
        $this->line('トークン名: ' . $tokenName);
        $this->newLine();
        $this->line('Bearer Token (一度しか表示されません):');
        $this->warn($newToken->plainTextToken);

        return self::SUCCESS;
    }
}
