<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use App\Models\UserAssignedLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * マイプロフィール入力画面
     */
    public function edit(): View|RedirectResponse
    {
        $user = Auth::guard('web')->user();
        if (!$user) {
            return redirect()->route('dashboard')->with('error', 'ユーザー情報が見つかりません。');
        }

        $company = $user->company;
        $assignedCompanies = [];

        if ((int)($user->is_all_assigned ?? 1) === 0) {
            $assignedLinks = UserAssignedLink::with(['companyLink.buyerCompany', 'companyLink.sellerCompany'])
                ->where('user_id', $user->id)
                ->get();

            foreach ($assignedLinks as $assigned) {
                $link = $assigned->companyLink ?? $assigned->link;
                if ($link) {
                    $partnerComp = ((int)$link->buyer_company_id === (int)$company->id)
                        ? $link->sellerCompany
                        : $link->buyerCompany;

                    if ($partnerComp) {
                        $assignedCompanies[] = [
                            'id'   => $partnerComp->id,
                            'name' => $partnerComp->name,
                        ];
                    }
                }
            }
        }

        $mcpTokens = $user->tokens()
            ->orderBy('created_at', 'desc')
            ->get(['id', 'name', 'abilities', 'last_used_at', 'created_at']);

        return view('profile.edit', [
            'activeMenu'        => 'profile',
            'companyName'       => $company->name ?? '',
            'userName'          => $user->user_name,
            'user'              => $user,
            'assignedCompanies' => $assignedCompanies,
            'mcpTokens'         => $mcpTokens,
            'mcpEndpoint'       => url('/mcp'),
        ]);
    }

    /**
     * AI連携（MCP）Read-Only APIトークン発行
     */
    public function createMcpToken(Request $request): RedirectResponse
    {
        $user = Auth::guard('web')->user();
        if (!$user) {
            return redirect()->route('dashboard')->with('error', 'ユーザー情報が見つかりません。');
        }

        $validated = $request->validate([
            'token_name' => ['required', 'string', 'max:60'],
        ], [
            'token_name.required' => 'トークン名を入力してください。',
            'token_name.max'      => 'トークン名は60文字以内で入力してください。',
        ]);

        if ($user->tokens()->count() >= 10) {
            return redirect()->route('tenant.profile')
                ->with('mcp_error', '発行できるMCPトークンは最大10件までです。不要なトークンを失効してから再発行してください。')
                ->withFragment('mcp-tokens');
        }

        $tokenName = trim($validated['token_name']);
        $newToken = $user->createToken($tokenName, ['mcp:read']);

        return redirect()->route('tenant.profile')
            ->with('new_mcp_token', $newToken->plainTextToken)
            ->with('new_mcp_token_name', $tokenName)
            ->withFragment('mcp-tokens');
    }

    /**
     * AI連携（MCP）APIトークン失効（自ユーザー所有トークンのみ許可）
     */
    public function revokeMcpToken(int $tokenId): RedirectResponse
    {
        $user = Auth::guard('web')->user();
        if (!$user) {
            return redirect()->route('dashboard')->with('error', 'ユーザー情報が見つかりません。');
        }

        $deleted = $user->tokens()->where('id', $tokenId)->delete();

        if ($deleted === 0) {
            return redirect()->route('tenant.profile')
                ->with('mcp_error', '指定されたトークンが見つからないか、操作権限がありません。')
                ->withFragment('mcp-tokens');
        }

        return redirect()->route('tenant.profile')
            ->with('mcp_success', 'MCPトークンを失効（削除）しました。')
            ->withFragment('mcp-tokens');
    }

    /**
     * マイプロフィール確認画面（バリデーション実行）
     */
    public function confirm(Request $request): View|RedirectResponse
    {
        $user = Auth::guard('web')->user();
        if (!$user) {
            return redirect()->route('dashboard')->with('error', 'ユーザー情報が見つかりません。');
        }

        $rules = [
            'email' => [
                'required',
                'string',
                'email:filter',
                'max:255',
                Rule::unique('users', 'email')
                    ->where(fn ($query) => $query->where('company_id', $user->company_id))
                    ->ignore($user->id),
            ],
            'user_name'      => ['required', 'string', 'max:100'],
            'user_name_kana' => ['required', 'string', 'regex:/^[ァ-ヶー\s]+$/u'],
            'department'     => ['nullable', 'string', 'max:100'],
            'position'       => ['nullable', 'string', 'max:100'],
        ];

        $messages = [
            'email.required'          => 'ログインID(メールアドレス)は必須項目です。',
            'email.email'             => '有効なメールアドレス形式で入力してください。',
            'email.unique'            => 'このメールアドレスは社内で既に登録されています。',
            'user_name.required'      => '名前は必須項目です。',
            'user_name_kana.required' => '名前カナは必須項目です。',
            'user_name_kana.regex'    => '名前カナは全角カタカナで入力してください。',
        ];

        $currentPassword = $request->input('current_password');
        $newPassword     = $request->input('password');
        $passwordConfirm = $request->input('password_confirm');

        if (!empty($currentPassword) || !empty($newPassword) || !empty($passwordConfirm)) {
            $rules['current_password'] = ['required'];
            $rules['password']         = ['required', 'string', 'min:8'];
            $rules['password_confirm'] = ['required', 'same:password'];

            $messages['current_password.required'] = 'パスワードを変更する場合は、現在のパスワードを入力してください。';
            $messages['password.required']         = '新しいパスワードを入力してください。';
            $messages['password.min']              = '新しいパスワードは8文字以上で入力してください。';
            $messages['password_confirm.required'] = '新しいパスワード(確認)を入力してください。';
            $messages['password_confirm.same']     = '新しいパスワード(確認)が一致しません。';
        }

        $request->validate($rules, $messages);

        if (!empty($currentPassword) || !empty($newPassword)) {
            if (!Hash::check($currentPassword, $user->password_hash)) {
                return redirect()->back()->withInput()->withErrors(['current_password' => '現在のパスワードが正しくありません。']);
            }
        }

        $postData = $request->all();

        return view('profile.confirm', [
            'activeMenu'  => 'profile',
            'companyName' => $user->company->name ?? '',
            'userName'    => $user->user_name,
            'postData'    => $postData,
            'user'        => $user,
        ]);
    }

    /**
     * マイプロフィール更新処理（DB更新）
     */
    public function update(Request $request): RedirectResponse
    {
        $user = Auth::guard('web')->user();
        if (!$user) {
            return redirect()->route('dashboard')->with('error', 'ユーザーが見つかりません。');
        }

        $postData = $request->all();

        $updateData = [
            'email'          => $postData['email'],
            'user_name'      => $postData['user_name'],
            'user_name_kana' => !empty($postData['user_name_kana']) ? $postData['user_name_kana'] : null,
            'department'     => !empty($postData['department']) ? $postData['department'] : null,
            'position'       => !empty($postData['position']) ? $postData['position'] : null,
            'notify_trade'   => !empty($postData['notify_trade']) && $postData['notify_trade'] == '1' ? 1 : 0,
            'notify_comment' => !empty($postData['notify_comment']) && $postData['notify_comment'] == '1' ? 1 : 0,
            'notify_chat'    => !empty($postData['notify_chat']) && $postData['notify_chat'] == '1' ? 1 : 0,
        ];

        if (!empty($postData['password'])) {
            $updateData['password_hash'] = Hash::make($postData['password']);
        }

        $user->update($updateData);

        session([
            'user_name'  => $user->user_name,
            'user_email' => $user->email,
        ]);

        return redirect()->route('tenant.profile.complete');
    }

    /**
     * マイプロフィール完了画面
     */
    public function complete(): View
    {
        $user = Auth::guard('web')->user();

        return view('profile.complete', [
            'activeMenu'  => 'profile',
            'companyName' => $user->company->name ?? '',
            'userName'    => $user->user_name ?? '',
        ]);
    }
}
