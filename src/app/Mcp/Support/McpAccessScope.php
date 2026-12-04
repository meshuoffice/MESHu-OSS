<?php

declare(strict_types=1);

namespace App\Mcp\Support;

use App\Models\Company;
use App\Models\CompanyLink;
use App\Models\User;
use App\Models\UserAssignedLink;
use Laravel\Mcp\Request;
use RuntimeException;

/**
 * MCP ツール共通の3層ゼロトラスト権限スコープ解決ヘルパー
 */
final class McpAccessScope
{
    /**
     * 認証済みかつ有効なユーザーと所属企業を解決する
     *
     * @return array{user: User, company: Company}
     */
    public static function resolveUserAndCompany(Request $request): array
    {
        $user = $request->user();

        if (! $user instanceof User) {
            throw new RuntimeException('認証済みユーザーを取得できませんでした。');
        }

        if ($user->status !== 'active') {
            throw new RuntimeException('このユーザーアカウントは無効化されています。');
        }

        $company = $user->company;
        if (! $company instanceof Company || $company->status !== 'active') {
            throw new RuntimeException('所属企業アカウントが有効ではありません。');
        }

        return [
            'user' => $user,
            'company' => $company,
        ];
    }

    /**
     * 対象ユーザーが閲覧を許可されている承認済み company_links.id 一覧を返す
     *
     * @return array<int, int>
     */
    public static function allowedLinkIds(User $user, Company $company): array
    {
        $companyId = (int) $company->id;

        $query = CompanyLink::query()
            ->where('status', 'approved')
            ->where(function ($q) use ($companyId): void {
                $q->where('buyer_company_id', $companyId)
                    ->orWhere('seller_company_id', $companyId);
            });

        $isAllAssigned = ($user->role === 'admin' || (int) $user->is_all_assigned === 1);
        if (! $isAllAssigned) {
            $assignedIds = UserAssignedLink::query()
                ->where('user_id', (int) $user->id)
                ->pluck('company_link_id')
                ->map(static fn ($id): int => (int) $id)
                ->all();

            if ($assignedIds === []) {
                return [];
            }

            $query->whereIn('id', $assignedIds);
        }

        return $query->pluck('id')
            ->map(static fn ($id): int => (int) $id)
            ->all();
    }
}
