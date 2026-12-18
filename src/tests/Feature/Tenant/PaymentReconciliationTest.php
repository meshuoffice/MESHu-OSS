<?php

namespace Tests\Feature\Tenant;

use App\Models\Company;
use App\Models\CompanyLink;
use App\Models\Transaction;
use App\Models\TransactionHistory;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PaymentReconciliationTest extends TestCase
{
    use DatabaseTransactions;

    protected Company $companyBuyer;
    protected Company $companySeller;
    protected Company $companyOther;
    protected User $buyerAdmin;
    protected User $sellerAdmin;
    protected User $sellerStaffUnassigned;
    protected User $otherAdmin;
    protected CompanyLink $approvedLink;

    protected function setUp(): void
    {
        parent::setUp();

        $suffix = uniqid();

        $this->companyBuyer = Company::create([
            'url_code'         => "pay-buyer-{$suffix}",
            'corporate_number' => '4111111111111',
            'name'             => '株式会社ペイメント買手',
            'abbreviated_name' => 'ペイ買手',
            'abbreviated_kana' => 'ペイカイテ',
            'tel'              => '03-1111-3333',
            'zip_code'         => '100-0001',
            'prefecture_code'  => 13,
            'city'             => '千代田区',
            'address'          => '丸の内1-1',
            'tax_rate'         => 10,
            'amount_rounding'  => 'round',
            'tax_rounding'     => 'round',
            'status'           => 'active',
        ]);

        $this->companySeller = Company::create([
            'url_code'         => "pay-seller-{$suffix}",
            'corporate_number' => '4222222222222',
            'name'             => '株式会社ペイメント売手',
            'abbreviated_name' => 'ペイ売手',
            'abbreviated_kana' => 'ペイウリテ',
            'tel'              => '06-2222-3333',
            'zip_code'         => '530-0001',
            'prefecture_code'  => 27,
            'city'             => '大阪市北区',
            'address'          => '梅田2-2',
            'tax_rate'         => 10,
            'amount_rounding'  => 'round',
            'tax_rounding'     => 'round',
            'status'           => 'active',
        ]);

        $this->companyOther = Company::create([
            'url_code'         => "pay-other-{$suffix}",
            'corporate_number' => '4333333333333',
            'name'             => '株式会社無関係第三者',
            'abbreviated_name' => '無関係第三者',
            'abbreviated_kana' => 'ムカンケイダイサンシャ',
            'tel'              => '052-333-4444',
            'zip_code'         => '450-0001',
            'prefecture_code'  => 23,
            'city'             => '名古屋市中村区',
            'address'          => '名駅1-1',
            'tax_rate'         => 10,
            'amount_rounding'  => 'round',
            'tax_rounding'     => 'round',
            'status'           => 'active',
        ]);

        $this->approvedLink = CompanyLink::create([
            'buyer_company_id'  => $this->companyBuyer->id,
            'seller_company_id' => $this->companySeller->id,
            'status'            => 'approved',
        ]);

        $this->buyerAdmin = User::create([
            'company_id'      => $this->companyBuyer->id,
            'email'           => "pay-buyer-admin-{$suffix}@example.com",
            'password_hash'   => Hash::make('Password123'),
            'user_name'       => '買手 管理者',
            'role'            => 'admin',
            'status'          => 'active',
            'is_all_assigned' => 1,
        ]);

        $this->sellerAdmin = User::create([
            'company_id'      => $this->companySeller->id,
            'email'           => "pay-seller-admin-{$suffix}@example.com",
            'password_hash'   => Hash::make('Password123'),
            'user_name'       => '売手 管理者',
            'role'            => 'admin',
            'status'          => 'active',
            'is_all_assigned' => 1,
        ]);

        $this->sellerStaffUnassigned = User::create([
            'company_id'      => $this->companySeller->id,
            'email'           => "pay-seller-staff-{$suffix}@example.com",
            'password_hash'   => Hash::make('Password123'),
            'user_name'       => '売手 担当外スタッフ',
            'role'            => 'staff',
            'status'          => 'active',
            'is_all_assigned' => 0,
        ]);

        $this->otherAdmin = User::create([
            'company_id'      => $this->companyOther->id,
            'email'           => "pay-other-admin-{$suffix}@example.com",
            'password_hash'   => Hash::make('Password123'),
            'user_name'       => '第三者 管理者',
            'role'            => 'admin',
            'status'          => 'active',
            'is_all_assigned' => 1,
        ]);
    }

    private function createAcceptedTransaction(string $title, ?string $paidDate = null, ?int $paidByUserId = null): Transaction
    {
        return Transaction::create([
            'company_link_id' => $this->approvedLink->id,
            'status'          => 'order_accepted',
            'title'           => $title,
            'delivery_date'   => '2026-08-20',
            'paid_date'       => $paidDate,
            'paid_by_user_id' => $paidByUserId,
            'subtotal_amount' => 300000,
            'shipping_fee'    => 0,
            'discount_amount' => 0,
            'tax_rate'        => 10,
            'tax_amount'      => 30000,
            'total_amount'    => 330000,
        ]);
    }

    #[Test]
    public function 売手が入金日を登録・更新・取消でき買手側に鏡合わせで即時反映される(): void
    {
        $tx = $this->createAcceptedTransaction('サーバー機器ラックマウント作業');
        $originalUpdatedAt = $tx->updated_at->toDateTimeString();

        // 初期状態: 売手は「未入金」、買手は「未払金」
        $this->actingAs($this->sellerAdmin, 'web')
            ->get("/sell/detail/{$tx->id}")
            ->assertOk()
            ->assertSee('入金消込（売手管理）')
            ->assertSee('未入金');

        $this->actingAs($this->buyerAdmin, 'web')
            ->get("/buy/detail/{$tx->id}")
            ->assertOk()
            ->assertSee('支払状況')
            ->assertSee('未払金');

        // 1. 売手が入金日を登録
        $this->actingAs($this->sellerAdmin, 'web')
            ->post("/sell/payment/{$tx->id}", [
                'action'    => 'save',
                'paid_date' => '2026-09-05',
            ])
            ->assertRedirect("/sell/detail/{$tx->id}#paymentCard")
            ->assertSessionHas('success');

        $tx->refresh();
        $this->assertSame('2026-09-05', $tx->paid_date?->format('Y-m-d'));
        $this->assertSame((int)$this->sellerAdmin->id, (int)$tx->paid_by_user_id);
        $this->assertSame($originalUpdatedAt, $tx->updated_at->toDateTimeString());

        $this->assertDatabaseHas('transaction_histories', [
            'transaction_id' => $tx->id,
            'user_id'        => $this->sellerAdmin->id,
            'status'         => 'order_accepted',
            'note'           => '入金日（2026/09/05）を登録しました。',
        ]);

        // 買手画面に「支払済」および「2026/09/05」「入金日登録」履歴バッジが自動反映される
        $this->actingAs($this->buyerAdmin, 'web')
            ->get("/buy/detail/{$tx->id}")
            ->assertOk()
            ->assertSee('支払済')
            ->assertSee('2026/09/05')
            ->assertSee('入金日登録');

        // 2. 売手が入金日を変更
        $this->actingAs($this->sellerAdmin, 'web')
            ->post("/sell/payment/{$tx->id}", [
                'action'    => 'save',
                'paid_date' => '2026-09-10',
            ])
            ->assertRedirect("/sell/detail/{$tx->id}#paymentCard")
            ->assertSessionHas('success');

        $tx->refresh();
        $this->assertSame('2026-09-10', $tx->paid_date?->format('Y-m-d'));
        $this->assertDatabaseHas('transaction_histories', [
            'transaction_id' => $tx->id,
            'note'           => '入金日を 2026/09/05 → 2026/09/10 に変更しました。',
        ]);

        // 3. 売手が入金日を取消（未入金に戻す）
        $this->actingAs($this->sellerAdmin, 'web')
            ->post("/sell/payment/{$tx->id}", [
                'action' => 'clear',
            ])
            ->assertRedirect("/sell/detail/{$tx->id}#paymentCard")
            ->assertSessionHas('success');

        $tx->refresh();
        $this->assertNull($tx->paid_date);
        $this->assertNull($tx->paid_by_user_id);

        // 売手詳細で「入金日変更」「入金取消」バッジが表示され、買手画面も「未払金」に戻る
        $this->actingAs($this->sellerAdmin, 'web')
            ->get("/sell/detail/{$tx->id}")
            ->assertOk()
            ->assertSee('入金日変更')
            ->assertSee('入金取消');

        $this->actingAs($this->buyerAdmin, 'web')
            ->get("/buy/detail/{$tx->id}")
            ->assertOk()
            ->assertSee('未払金')
            ->assertSee('入金取消');
    }

    #[Test]
    public function 売手一覧および買手一覧で未入金・未払金フィルタが正しく絞り込まれる(): void
    {
        $unpaidTx = $this->createAcceptedTransaction('未入金テスト案件', null);
        $paidTx   = $this->createAcceptedTransaction('入金済テスト案件', '2026-08-31', $this->sellerAdmin->id);
        $estimateTx = Transaction::create([
            'company_link_id' => $this->approvedLink->id,
            'status'          => 'estimate_request',
            'title'           => '見積依頼テスト案件',
        ]);

        // 売手一覧: 未入金フィルタ
        $this->actingAs($this->sellerAdmin, 'web')
            ->get('/sell?payment=unpaid')
            ->assertOk()
            ->assertSee($unpaidTx->title)
            ->assertDontSee($paidTx->title)
            ->assertDontSee($estimateTx->title);

        // 売手一覧: 入金済フィルタ
        $this->actingAs($this->sellerAdmin, 'web')
            ->get('/sell?payment=paid')
            ->assertOk()
            ->assertSee($paidTx->title)
            ->assertSee('2026/08/31')
            ->assertDontSee($unpaidTx->title)
            ->assertDontSee($estimateTx->title);

        // 買手一覧: 未払金フィルタ
        $this->actingAs($this->buyerAdmin, 'web')
            ->get('/buy?payment=unpaid')
            ->assertOk()
            ->assertSee($unpaidTx->title)
            ->assertSee('未払金')
            ->assertDontSee($paidTx->title)
            ->assertDontSee($estimateTx->title);

        // 買手一覧: 支払済フィルタ
        $this->actingAs($this->buyerAdmin, 'web')
            ->get('/buy?payment=paid')
            ->assertOk()
            ->assertSee($paidTx->title)
            ->assertSee('支払済')
            ->assertDontSee($unpaidTx->title)
            ->assertDontSee($estimateTx->title);
    }

    #[Test]
    public function 買手・第三者・担当外スタッフは入金日を操作できず403で拒否される(): void
    {
        $tx = $this->createAcceptedTransaction('権限検証テスト案件');

        // 買手は操作不可
        $this->actingAs($this->buyerAdmin, 'web')
            ->post("/sell/payment/{$tx->id}", ['action' => 'save', 'paid_date' => '2026-09-01'])
            ->assertStatus(403);

        // 第三者企業は操作不可
        $this->actingAs($this->otherAdmin, 'web')
            ->post("/sell/payment/{$tx->id}", ['action' => 'save', 'paid_date' => '2026-09-01'])
            ->assertStatus(403);

        // 売手の担当外スタッフも操作不可
        $this->actingAs($this->sellerStaffUnassigned, 'web')
            ->post("/sell/payment/{$tx->id}", ['action' => 'save', 'paid_date' => '2026-09-01'])
            ->assertStatus(403);

        $tx->refresh();
        $this->assertNull($tx->paid_date);
    }

    #[Test]
    public function 注文回答以外のステータスでは入金消込ボックスが非表示で登録も拒否される(): void
    {
        $tx = Transaction::create([
            'company_link_id' => $this->approvedLink->id,
            'status'          => 'order_placed',
            'title'           => '受注確認待ちテスト案件',
        ]);

        // 売手・買手ともに詳細画面にボックスが表示されない
        $this->actingAs($this->sellerAdmin, 'web')
            ->get("/sell/detail/{$tx->id}")
            ->assertOk()
            ->assertDontSee('入金消込（売手管理）');

        $this->actingAs($this->buyerAdmin, 'web')
            ->get("/buy/detail/{$tx->id}")
            ->assertOk()
            ->assertDontSee('paymentStatusCard');

        // 直接POSTしてもエラーで弾かれ、paid_date は NULL のまま
        $this->actingAs($this->sellerAdmin, 'web')
            ->post("/sell/payment/{$tx->id}", ['action' => 'save', 'paid_date' => '2026-09-01'])
            ->assertRedirect("/sell/detail/{$tx->id}")
            ->assertSessionHas('error');

        $tx->refresh();
        $this->assertNull($tx->paid_date);
    }
}
