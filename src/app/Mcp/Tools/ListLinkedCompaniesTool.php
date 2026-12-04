<?php

declare(strict_types=1);

namespace App\Mcp\Tools;

use App\Mcp\Support\McpAccessScope;
use App\Models\CompanyLink;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;
use Throwable;

#[Name('list_linked_companies')]
#[Description('認証済みユーザーが担当している承認済みの取引先企業（つながり企業）一覧を取得します。role（all/buyer/seller）や企業名キーワードで絞り込み可能です。')]
#[IsReadOnly]
class ListLinkedCompaniesTool extends Tool
{
    public function handle(Request $request): Response
    {
        try {
            ['user' => $user, 'company' => $company] = McpAccessScope::resolveUserAndCompany($request);
            $allowedLinkIds = McpAccessScope::allowedLinkIds($user, $company);

            if ($allowedLinkIds === []) {
                return Response::json([
                    'my_company' => $company->name,
                    'count' => 0,
                    'companies' => [],
                ]);
            }

            $roleFilter = strtolower(trim((string) $request->get('role', 'all')));
            $keyword = trim((string) $request->get('keyword', ''));
            $companyId = (int) $company->id;

            $links = CompanyLink::query()
                ->with(['buyerCompany', 'sellerCompany'])
                ->whereIn('id', $allowedLinkIds)
                ->orderBy('id', 'asc')
                ->get();

            $results = [];
            foreach ($links as $link) {
                $myRole = $link->getRoleForCompany($companyId);
                if ($myRole === null) {
                    continue;
                }
                if ($roleFilter === 'buyer' && $myRole !== 'buyer') {
                    continue;
                }
                if ($roleFilter === 'seller' && $myRole !== 'seller') {
                    continue;
                }

                $partner = ($myRole === 'buyer') ? $link->sellerCompany : $link->buyerCompany;
                if ($partner === null) {
                    continue;
                }

                if ($keyword !== '') {
                    $haystack = mb_strtolower(
                        ($partner->name ?? '') . ' ' . ($partner->abbreviated_name ?? '') . ' ' . ($partner->sub_name ?? '')
                    );
                    if (! str_contains($haystack, mb_strtolower($keyword))) {
                        continue;
                    }
                }

                $results[] = [
                    'company_link_id' => (int) $link->id,
                    'my_role' => $myRole,
                    'my_role_label' => ($myRole === 'buyer') ? '買い手（仕入先へ発注）' : '売り手（得意先から受注）',
                    'partner_company_id' => (int) $partner->id,
                    'partner_name' => $partner->name,
                    'partner_abbreviated_name' => $partner->abbreviated_name,
                    'partner_address' => $partner->getPrefecturalAddress(),
                ];
            }

            return Response::json([
                'my_company' => $company->name,
                'count' => count($results),
                'companies' => $results,
            ]);
        } catch (Throwable $e) {
            return Response::error('取引先一覧の取得に失敗しました: ' . $e->getMessage());
        }
    }

    /**
     * @return array<string, Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'role' => $schema->string()
                ->enum(['all', 'buyer', 'seller'])
                ->description('自社から見た取引役割で絞り込み（all: すべて, buyer: 仕入先, seller: 得意先）'),
            'keyword' => $schema->string()
                ->description('取引先企業名の部分一致検索キーワード（任意）'),
        ];
    }
}
