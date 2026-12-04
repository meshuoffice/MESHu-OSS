<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class McpTokenManagementTest extends TestCase
{
    use DatabaseTransactions;

    private function createCompanyAndUser(string $companyName): array
    {
        $company = Company::create([
            'url_code' => 'tok' . strtolower(Str::random(8)),
            'name' => $companyName,
            'abbreviated_name' => $companyName,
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

        $user = User::create([
            'company_id' => $company->id,
            'email' => 'tok-' . strtolower(Str::random(8)) . '@example.com',
            'password_hash' => Hash::make('Password123!'),
            'user_name' => 'トークンテスト担当',
            'user_name_kana' => 'トークンテスト',
            'role' => 'admin',
            'status' => 'active',
            'is_all_assigned' => 1,
        ]);

        return [$company, $user];
    }

    #[Test]
    public function マイページからMCPトークンを発行し実際にMCPエンドポイントへ疎通できる(): void
    {
        [, $user] = $this->createCompanyAndUser('トークン発行テスト社');

        $this->actingAs($user, 'web')
            ->get('/profile')
            ->assertOk()
            ->assertSee('AI連携（MCP）APIトークン管理');

        $response = $this->actingAs($user, 'web')
            ->post('/profile/mcp-tokens', [
                'token_name' => 'alisa-test-token',
            ]);

        $response->assertRedirect(route('tenant.profile') . '#mcp-tokens');
        $response->assertSessionHas('new_mcp_token');

        $plainToken = (string) session('new_mcp_token');
        $this->assertNotEmpty($plainToken);

        // 発行されたトークンで実際に /mcp の tools/list が通ること
        $this->withHeaders([
            'Authorization' => 'Bearer ' . $plainToken,
            'Accept' => 'application/json',
        ])->postJson('/mcp', [
            'jsonrpc' => '2.0',
            'id' => 1,
            'method' => 'tools/list',
        ])->assertOk()
            ->assertJsonPath('result.tools.0.name', 'list_linked_companies');
    }

    #[Test]
    public function 自分のトークンを失効でき他ユーザーのトークンはIDORで削除できない(): void
    {
        [, $owner] = $this->createCompanyAndUser('所有企業A');
        [, $attacker] = $this->createCompanyAndUser('他社ユーザーB');

        $created = $owner->createToken('owner-alisa', ['mcp:read']);
        $tokenId = (int) $created->accessToken->id;

        // 他ユーザーによる削除試行（IDOR攻撃）はブロックされ、トークンが残ること
        $this->actingAs($attacker, 'web')
            ->delete("/profile/mcp-tokens/{$tokenId}")
            ->assertRedirect(route('tenant.profile') . '#mcp-tokens')
            ->assertSessionHas('mcp_error');

        $this->assertDatabaseHas('personal_access_tokens', ['id' => $tokenId]);

        // 本人による失効は成功し、DBから削除されること
        $this->actingAs($owner, 'web')
            ->delete("/profile/mcp-tokens/{$tokenId}")
            ->assertRedirect(route('tenant.profile') . '#mcp-tokens')
            ->assertSessionHas('mcp_success');

        $this->assertDatabaseMissing('personal_access_tokens', ['id' => $tokenId]);
    }
}
