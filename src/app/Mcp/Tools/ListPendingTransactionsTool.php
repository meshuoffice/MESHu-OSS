<?php

declare(strict_types=1);

namespace App\Mcp\Tools;

use App\Mcp\Support\McpAccessScope;
use App\Models\Transaction;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;
use Throwable;

#[Name('list_pending_transactions')]
#[Description('担当している取引先との見積依頼・見積回答・注文・注文回答済（未入金／未払金／入金済／支払済）の案件一覧を取得します。「取引先から見積届いてない？」「未対応の受注はある？」「未入金の案件は？」「未払金はいくら？」といった確認に使用します。')]
#[IsReadOnly]
class ListPendingTransactionsTool extends Tool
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
                    'transactions' => [],
                ]);
            }

            $side = strtolower(trim((string) $request->get('side', 'all')));
            $statusFilter = strtolower(trim((string) $request->get('status', 'pending')));
            $paymentStatusFilter = strtolower(trim((string) $request->get('payment_status', 'all')));
            $limit = (int) $request->get('limit', self::DEFAULT_LIMIT);
            $limit = max(1, min(self::MAX_LIMIT, $limit));
            $companyId = (int) $company->id;

            $query = Transaction::query()
                ->with(['companyLink.buyerCompany', 'companyLink.sellerCompany', 'items'])
                ->whereIn('company_link_id', $allowedLinkIds)
                ->orderBy('updated_at', 'desc');

            if (in_array($paymentStatusFilter, ['unpaid', 'paid'], true)) {
                $query->where('status', 'order_accepted');
                if ($paymentStatusFilter === 'unpaid') {
                    $query->whereNull('paid_date');
                } else {
                    $query->whereNotNull('paid_date');
                }
            } elseif ($statusFilter === 'pending') {
                $query->whereIn('status', ['estimate_request', 'estimate_replied', 'order_placed']);
            } elseif ($statusFilter !== 'all' && array_key_exists($statusFilter, Transaction::$statuses)) {
                $query->where('status', $statusFilter);
            }

            if ($side === 'buy') {
                $query->whereHas('companyLink', static function ($q) use ($companyId): void {
                    $q->where('buyer_company_id', $companyId);
                });
            } elseif ($side === 'sell') {
                $query->whereHas('companyLink', static function ($q) use ($companyId): void {
                    $q->where('seller_company_id', $companyId);
                });
            }

            $rows = $query->limit($limit)->get();

            $transactions = [];
            foreach ($rows as $tx) {
                $link = $tx->companyLink;
                if ($link === null) {
                    continue;
                }

                $myRole = $link->getRoleForCompany($companyId);
                $partner = ($myRole === 'buyer') ? $link->sellerCompany : $link->buyerCompany;
                $statusLabel = ($myRole === 'buyer')
                    ? (Transaction::$buyerStatusLabels[$tx->status] ?? $tx->status)
                    : (Transaction::$sellerStatusLabels[$tx->status] ?? $tx->status);

                $paidDateStr = $tx->paid_date?->format('Y-m-d');
                $paymentStatus = null;
                if ($tx->status === 'order_accepted') {
                    $paymentStatus = $paidDateStr !== null ? 'paid' : 'unpaid';
                }
                $paymentStatusLabel = Transaction::getPaymentLabel($paidDateStr, $tx->status, $myRole);

                $transactions[] = [
                    'transaction_id' => (int) $tx->id,
                    'side' => ($myRole === 'buyer') ? 'buy' : 'sell',
                    'partner_name' => $partner?->name ?? '不明',
                    'title' => $tx->title,
                    'status' => $tx->status,
                    'status_label' => $statusLabel,
                    'paid_date' => $paidDateStr,
                    'payment_status' => $paymentStatus,
                    'payment_status_label' => $paymentStatusLabel,
                    'desired_delivery_date' => $tx->desired_delivery_date?->format('Y-m-d'),
                    'delivery_date' => $tx->delivery_date?->format('Y-m-d'),
                    'total_amount' => (int) ($tx->total_amount ?? 0),
                    'items_count' => $tx->items->count(),
                    'items_summary' => $tx->items->take(5)->map(static fn ($item): array => [
                        'item_name' => $item->item_name,
                        'quantity' => (string) $item->quantity,
                        'unit' => $item->unit,
                        'unit_price' => $item->unit_price !== null ? (string) $item->unit_price : null,
                        'amount' => $item->amount !== null ? (int) $item->amount : null,
                    ])->values()->all(),
                    'updated_at' => $tx->updated_at?->toIso8601String(),
                ];
            }

            return Response::json([
                'my_company' => $company->name,
                'filter' => ['side' => $side, 'status' => $statusFilter, 'payment_status' => $paymentStatusFilter],
                'count' => count($transactions),
                'transactions' => $transactions,
            ]);
        } catch (Throwable $e) {
            return Response::error('取引一覧の取得に失敗しました: ' . $e->getMessage());
        }
    }

    /**
     * @return array<string, Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'side' => $schema->string()
                ->enum(['all', 'buy', 'sell'])
                ->description('売買区分（all: 両方, buy: 自社が買い手, sell: 自社が売り手）'),
            'status' => $schema->string()
                ->enum(['pending', 'all', 'estimate_request', 'estimate_replied', 'order_placed', 'order_accepted', 'estimate_declined', 'order_declined'])
                ->description('ステータス絞り込み（デフォルトは pending = 進行中の見積依頼・見積回答・注文）'),
            'payment_status' => $schema->string()
                ->enum(['all', 'unpaid', 'paid'])
                ->description('入金・支払状態の絞り込み（unpaid: 注文回答済の未入金/未払金のみ, paid: 入金済/支払済のみ, all: 指定なし）'),
            'limit' => $schema->integer()
                ->description('取得上限件数（1〜50、デフォルト20）'),
        ];
    }
}
