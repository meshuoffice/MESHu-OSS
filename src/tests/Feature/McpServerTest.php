<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Mcp\Servers\MeshuServer;
use App\Mcp\Tools\ListLinkedCompaniesTool;
use App\Mcp\Tools\ListPendingTransactionsTool;
use App\Mcp\Tools\SearchPastQuotesTool;
use App\Models\Company;
use App\Models\CompanyLink;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use App\Models\UserAssignedLink;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class McpServerTest extends TestCase
{
    use DatabaseTransactions;

    private function createCompany(string $name): Company
    {
        return Company::create([
            'url_code' => 'mcp' . strtolower(Str::random(8)),
            'name' => $name,
            'abbreviated_name' => $name,
            'abbreviated_kana' => 'テスト',
            'zip_code' => '100-0001',
            'prefecture_code' => 13,
            'city' => '千代田区',
            'address' => '1-1-1',
            'tel' => '03-0000-0000',
            'tax_rate' => 10,
            'amount_rounding' => 'round',
            'tax_rounding' => 'floor',
            'status' => 'active',
        ]);
    }

    private function createUser(Company $company, string $role = 'admin', int $isAllAssigned = 1): User
    {
        return User::create([
            'company_id' => $company->id,
            'email' => 'mcp-' . strtolower(Str::random(8)) . '@example.com',
            'password_hash' => Hash::make('Password123!'),
            'user_name' => 'MCPテスト担当',
            'user_name_kana' => 'テストタントウ',
            'role' => $role,
            'status' => 'active',
            'is_all_assigned' => $isAllAssigned,
        ]);
    }

    #[Test]
    public function 未認証でMCPエンドポイントにアクセスすると401で拒否される(): void
    {
        $response = $this->postJson('/mcp', [
            'jsonrpc' => '2.0',
            'id' => 1,
            'method' => 'tools/list',
        ]);

        $response->assertStatus(401);
    }

    #[Test]
    public function 認証済みユーザーは3つのReadOnlyツールで自社データを照会できる(): void
    {
        $myCompany = $this->createCompany('自社テスト精機');
        $partnerCompany = $this->createCompany('得意先テスト商事');
        $user = $this->createUser($myCompany, 'admin', 1);

        $link = CompanyLink::create([
            'buyer_company_id' => $partnerCompany->id,
            'seller_company_id' => $myCompany->id,
            'status' => 'approved',
        ]);

        $tx = Transaction::create([
            'company_link_id' => $link->id,
            'status' => 'estimate_request',
            'title' => 'M6ステンレスボルト見積依頼',
            'is_tax_exempt' => 0,
            'tax_rate' => 10,
            'amount_rounding' => 'round',
            'tax_rounding' => 'floor',
            'subtotal_amount' => 24000,
            'shipping_fee' => 0,
            'discount_amount' => 0,
            'tax_amount' => 2400,
            'total_amount' => 26400,
        ]);

        TransactionItem::create([
            'transaction_id' => $tx->id,
            'line_no' => 1,
            'item_name' => 'M6ステンレスボルト',
            'item_code' => 'BOLT-M6-SUS',
            'spec' => '長さ30mm',
            'quantity' => 200,
            'unit' => '本',
            'unit_price' => 120,
            'amount' => 24000,
        ]);

        // 1. 取引先一覧ツール
        MeshuServer::actingAs($user)
            ->tool(ListLinkedCompaniesTool::class, ['role' => 'seller'])
            ->assertOk()
            ->assertSee('得意先テスト商事');

        // 2. 進行中案件一覧ツール
        MeshuServer::actingAs($user)
            ->tool(ListPendingTransactionsTool::class, ['side' => 'sell', 'status' => 'pending'])
            ->assertOk()
            ->assertSee('M6ステンレスボルト見積依頼');

        // 3. 過去見積・単価検索ツール
        MeshuServer::actingAs($user)
            ->tool(SearchPastQuotesTool::class, ['keyword' => 'ステンレスボルト'])
            ->assertOk()
            ->assertSee('BOLT-M6-SUS')
            ->assertSee('120.00');
    }

    #[Test]
    public function ゼロトラスト権限により担当外の取引先および他社データは完全に遮断される(): void
    {
        $myCompany = $this->createCompany('自社テスト工業');
        $allowedPartner = $this->createCompany('担当取引先A社');
        $blockedPartner = $this->createCompany('担当外取引先B社');
        $otherCompany1 = $this->createCompany('無関係な他社X');
        $otherCompany2 = $this->createCompany('無関係な他社Y');

        // 担当取引先のみ閲覧可能な一般ユーザー
        $staff = $this->createUser($myCompany, 'staff', 0);

        $allowedLink = CompanyLink::create([
            'buyer_company_id' => $myCompany->id,
            'seller_company_id' => $allowedPartner->id,
            'status' => 'approved',
        ]);
        $blockedLink = CompanyLink::create([
            'buyer_company_id' => $myCompany->id,
            'seller_company_id' => $blockedPartner->id,
            'status' => 'approved',
        ]);
        $otherLink = CompanyLink::create([
            'buyer_company_id' => $otherCompany1->id,
            'seller_company_id' => $otherCompany2->id,
            'status' => 'approved',
        ]);

        UserAssignedLink::create([
            'user_id' => $staff->id,
            'company_link_id' => $allowedLink->id,
        ]);

        $txAllowed = Transaction::create([
            'company_link_id' => $allowedLink->id,
            'status' => 'estimate_replied',
            'title' => '許可された切削ドリル見積',
            'is_tax_exempt' => 0,
            'tax_rate' => 10,
            'amount_rounding' => 'round',
            'tax_rounding' => 'floor',
            'subtotal_amount' => 5000,
            'shipping_fee' => 0,
            'discount_amount' => 0,
            'tax_amount' => 500,
            'total_amount' => 5500,
        ]);
        TransactionItem::create([
            'transaction_id' => $txAllowed->id,
            'line_no' => 1,
            'item_name' => '超硬ドリルA',
            'quantity' => 1,
            'unit' => '本',
            'unit_price' => 5000,
            'amount' => 5000,
        ]);

        $txBlocked = Transaction::create([
            'company_link_id' => $blockedLink->id,
            'status' => 'estimate_replied',
            'title' => '担当外の極秘見積',
            'is_tax_exempt' => 0,
            'tax_rate' => 10,
            'amount_rounding' => 'round',
            'tax_rounding' => 'floor',
            'subtotal_amount' => 99999,
            'shipping_fee' => 0,
            'discount_amount' => 0,
            'tax_amount' => 9999,
            'total_amount' => 109998,
        ]);
        TransactionItem::create([
            'transaction_id' => $txBlocked->id,
            'line_no' => 1,
            'item_name' => '超硬ドリル極秘',
            'quantity' => 1,
            'unit' => '本',
            'unit_price' => 99999,
            'amount' => 99999,
        ]);

        $txOther = Transaction::create([
            'company_link_id' => $otherLink->id,
            'status' => 'estimate_replied',
            'title' => '無関係な他社の超硬ドリル見積',
            'is_tax_exempt' => 0,
            'tax_rate' => 10,
            'amount_rounding' => 'round',
            'tax_rounding' => 'floor',
            'subtotal_amount' => 77777,
            'shipping_fee' => 0,
            'discount_amount' => 0,
            'tax_amount' => 7777,
            'total_amount' => 85554,
        ]);
        TransactionItem::create([
            'transaction_id' => $txOther->id,
            'line_no' => 1,
            'item_name' => '超硬ドリル他社',
            'quantity' => 1,
            'unit' => '本',
            'unit_price' => 77777,
            'amount' => 77777,
        ]);

        // 担当取引先のみ見え、担当外・他社は一切含まれないこと
        MeshuServer::actingAs($staff)
            ->tool(ListLinkedCompaniesTool::class)
            ->assertOk()
            ->assertSee('担当取引先A社')
            ->assertDontSee('担当外取引先B社')
            ->assertDontSee('無関係な他社X');

        MeshuServer::actingAs($staff)
            ->tool(ListPendingTransactionsTool::class, ['status' => 'all'])
            ->assertOk()
            ->assertSee('許可された切削ドリル見積')
            ->assertDontSee('担当外の極秘見積')
            ->assertDontSee('無関係な他社の超硬ドリル見積');

        MeshuServer::actingAs($staff)
            ->tool(SearchPastQuotesTool::class, ['keyword' => '超硬ドリル'])
            ->assertOk()
            ->assertSee('超硬ドリルA')
            ->assertDontSee('超硬ドリル極秘')
            ->assertDontSee('超硬ドリル他社');
    }

    #[Test]
    public function MCPツールで売手は未入金・買手は未払金として鏡合わせで照会できる(): void
    {
        $sellerCompany = $this->createCompany('MCP売手株式会社');
        $buyerCompany = $this->createCompany('MCP買手株式会社');
        $sellerUser = $this->createUser($sellerCompany, 'admin', 1);
        $buyerUser = $this->createUser($buyerCompany, 'admin', 1);

        $link = CompanyLink::create([
            'buyer_company_id' => $buyerCompany->id,
            'seller_company_id' => $sellerCompany->id,
            'status' => 'approved',
        ]);

        Transaction::create([
            'company_link_id' => $link->id,
            'status' => 'order_accepted',
            'title' => 'MCP未入金ラック作業',
            'paid_date' => null,
            'total_amount' => 330000,
        ]);

        Transaction::create([
            'company_link_id' => $link->id,
            'status' => 'order_accepted',
            'title' => 'MCP入金済保守契約',
            'paid_date' => '2026-08-31',
            'paid_by_user_id' => $sellerUser->id,
            'total_amount' => 110000,
        ]);

        // 売手: payment_status=unpaid で「未入金」のみ抽出
        MeshuServer::actingAs($sellerUser)
            ->tool(ListPendingTransactionsTool::class, ['side' => 'sell', 'payment_status' => 'unpaid'])
            ->assertOk()
            ->assertSee('MCP未入金ラック作業')
            ->assertSee('未入金')
            ->assertDontSee('MCP入金済保守契約');

        // 買手: payment_status=unpaid で同じ取引が「未払金」として抽出
        MeshuServer::actingAs($buyerUser)
            ->tool(ListPendingTransactionsTool::class, ['side' => 'buy', 'payment_status' => 'unpaid'])
            ->assertOk()
            ->assertSee('MCP未入金ラック作業')
            ->assertSee('未払金')
            ->assertDontSee('MCP入金済保守契約');

        // 買手: payment_status=paid で「支払済」および日付が抽出
        MeshuServer::actingAs($buyerUser)
            ->tool(ListPendingTransactionsTool::class, ['side' => 'buy', 'payment_status' => 'paid'])
            ->assertOk()
            ->assertSee('MCP入金済保守契約')
            ->assertSee('支払済')
            ->assertSee('2026-08-31')
            ->assertDontSee('MCP未入金ラック作業');
    }
}
