<?php

declare(strict_types=1);

namespace App\Mcp\Servers;

use App\Mcp\Tools\ListLinkedCompaniesTool;
use App\Mcp\Tools\ListPendingTransactionsTool;
use App\Mcp\Tools\SearchPastQuotesTool;
use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Attributes\Instructions;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Version;

#[Name('MESHu B2B Ordering MCP Server')]
#[Version('1.0.0')]
#[Instructions(<<<'MARKDOWN'
MESHu（メッシュ）の公式 Read-Only MCP サーバーです。
認証されたユーザーが閲覧権限を持つ担当取引先（3層ゼロトラスト権限スコープ内）のデータのみを安全に参照できます。
- 取引先企業の一覧確認には `list_linked_companies` を使用してください。
- 未回答の見積依頼や進行中の注文一覧の確認には `list_pending_transactions` を使用してください。
- 過去の見積回答単価や品名履歴の検索には `search_past_quotes` を使用してください。
MARKDOWN)]
class MeshuServer extends Server
{
    protected array $tools = [
        ListLinkedCompaniesTool::class,
        ListPendingTransactionsTool::class,
        SearchPastQuotesTool::class,
    ];
}
