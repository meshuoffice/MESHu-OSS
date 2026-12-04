<?php

declare(strict_types=1);

namespace App\Mcp\Tools;

use App\Mcp\Support\McpAccessScope;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;
use Throwable;

#[Name('search_past_quotes')]
#[Description('品名・型番・仕様・取引先名などのキーワードから、過去の見積回答や注文の単価・数量・金額履歴を検索します。「この商品、前はいくらで見積回答したっけ？」といった照会に使用します。')]
#[IsReadOnly]
class SearchPastQuotesTool extends Tool
{
    private const DEFAULT_LIMIT = 20;
    private const MAX_LIMIT = 50;

    public function handle(Request $request): Response
    {
        try {
            ['user' => $user, 'company' => $company] = McpAccessScope::resolveUserAndCompany($request);
            $allowedLinkIds = McpAccessScope::allowedLinkIds($user, $company);

            if ($allowedLinkIds === []) {
                return Response::json([
                    'my_company' => $company->name,
                    'count' => 0,
                    'records' => [],
                ]);
            }

            $keyword = trim((string) $request->get('keyword', ''));
            $partnerKeyword = trim((string) $request->get('partner_name', ''));
            $side = strtolower(trim((string) $request->get('side', 'all')));
            $limit = (int) $request->get('limit', self::DEFAULT_LIMIT);
            $limit = max(1, min(self::MAX_LIMIT, $limit));
            $companyId = (int) $company->id;

            $query = TransactionItem::query()
                ->with(['transaction.companyLink.buyerCompany', 'transaction.companyLink.sellerCompany'])
                ->whereHas('transaction', static function ($txQ) use ($allowedLinkIds, $side, $companyId): void {
                    $txQ->whereIn('company_link_id', $allowedLinkIds);
                    if ($side === 'buy') {
                        $txQ->whereHas('companyLink', static fn ($lq) => $lq->where('buyer_company_id', $companyId));
                    } elseif ($side === 'sell') {
                        $txQ->whereHas('companyLink', static fn ($lq) => $lq->where('seller_company_id', $companyId));
                    }
                })
                ->orderBy('id', 'desc');

            if ($keyword !== '') {
                $like = '%' . mb_strtolower($keyword) . '%';
                $query->where(static function ($q) use ($like): void {
                    $q->whereRaw('LOWER(COALESCE(item_name, \'\')) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(COALESCE(item_code, \'\')) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(COALESCE(spec, \'\')) LIKE ?', [$like])
                        ->orWhereHas('transaction', static function ($txQ) use ($like): void {
                            $txQ->whereRaw('LOWER(COALESCE(title, \'\')) LIKE ?', [$like]);
                        });
                });
            }

            // 取引先名フィルタがある場合は多めに取得してからPHP側で安全に絞り込む
            $fetchLimit = ($partnerKeyword !== '') ? min(200, $limit * 4) : $limit;
            $items = $query->limit($fetchLimit)->get();

            $records = [];
            foreach ($items as $item) {
                $tx = $item->transaction;
                $link = $tx?->companyLink;
                if ($tx === null || $link === null) {
                    continue;
                }

                $myRole = $link->getRoleForCompany($companyId);
                $partner = ($myRole === 'buyer') ? $link->sellerCompany : $link->buyerCompany;
                $partnerName = $partner?->name ?? '不明';

                if ($partnerKeyword !== '') {
                    if (! str_contains(mb_strtolower($partnerName), mb_strtolower($partnerKeyword))) {
                        continue;
                    }
                }

                $records[] = [
                    'transaction_id' => (int) $tx->id,
                    'date' => $tx->updated_at?->format('Y-m-d'),
                    'side' => ($myRole === 'buyer') ? 'buy' : 'sell',
                    'partner_name' => $partnerName,
                    'title' => $tx->title,
                    'status' => $tx->status,
                    'status_label' => Transaction::$statuses[$tx->status] ?? $tx->status,
                    'item_name' => $item->item_name,
                    'item_code' => $item->item_code,
                    'spec' => $item->spec,
                    'quantity' => (string) $item->quantity,
                    'unit' => $item->unit,
                    'unit_price' => $item->unit_price !== null ? (string) $item->unit_price : null,
                    'amount' => $item->amount !== null ? (int) $item->amount : null,
                ];

                if (count($records) >= $limit) {
                    break;
                }
            }

            return Response::json([
                'my_company' => $company->name,
                'query' => [
                    'keyword' => $keyword,
                    'partner_name' => $partnerKeyword,
                    'side' => $side,
                ],
                'count' => count($records),
                'records' => $records,
            ]);
        } catch (Throwable $e) {
            return Response::error('過去見積・単価履歴の検索に失敗しました: ' . $e->getMessage());
        }
    }

    /**
     * @return array<string, Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'keyword' => $schema->string()
                ->description('品名・型番・仕様・案件件名の検索キーワード（例: ボルト, ドリル, お弁当）'),
            'partner_name' => $schema->string()
                ->description('取引先企業名の部分一致フィルタ（任意）'),
            'side' => $schema->string()
                ->enum(['all', 'buy', 'sell'])
                ->description('売買区分（all: 両方, buy: 仕入れ側, sell: 販売・見積回答側）'),
            'limit' => $schema->integer()
                ->description('取得上限件数（1〜50、デフォルト20）'),
        ];
    }
}
