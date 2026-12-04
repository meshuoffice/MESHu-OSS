@extends('layouts.tenant')

@section('title', 'マイプロフィール編集 | MESHu')

@section('content')
<!-- パンくずリスト & ページタイトル -->
<div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">ホーム</a></li>
                <li class="breadcrumb-item active" aria-current="page">マイプロフィール</li>
            </ol>
        </nav>
        <h1 class="h3 m-0 fw-bold">マイプロフィール</h1>
    </div>
</div>

<form action="{{ route('tenant.profile.confirm') }}" method="POST" novalidate class="card card-custom bg-white p-4">
        @csrf

        <h5 class="fw-bold mb-3 border-bottom pb-2 text-primary">アカウント・パスワード設定</h5>
        <div class="mb-3">
            <label class="form-label fw-semibold">ログインID (メールアドレス) <span class="badge bg-danger">必須</span></label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', $user->email) }}" required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-12">
                <label class="form-label fw-semibold">現在のパスワード <small class="text-muted">（パスワード変更時のみ入力）</small></label>
                <input type="password" class="form-control @error('current_password') is-invalid @enderror" name="current_password" placeholder="••••••••">
                @error('current_password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">新しいパスワード <small class="text-muted">（8文字以上）</small></label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="••••••••">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">新しいパスワード (確認)</label>
                <input type="password" class="form-control @error('password_confirm') is-invalid @enderror" name="password_confirm" placeholder="••••••••">
                @error('password_confirm')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <h5 class="fw-bold mt-4 mb-3 border-bottom pb-2 text-primary">基本情報</h5>
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">名前 <span class="badge bg-danger">必須</span></label>
                <input type="text" class="form-control @error('user_name') is-invalid @enderror" name="user_name" value="{{ old('user_name', $user->user_name) }}" required>
                @error('user_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">名前カナ <span class="badge bg-danger">必須</span> <small class="text-muted">（全角カナ）</small></label>
                <input type="text" class="form-control @error('user_name_kana') is-invalid @enderror" name="user_name_kana" value="{{ old('user_name_kana', $user->user_name_kana ?? '') }}" placeholder="ヤマダ タロウ" required>
                @error('user_name_kana')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">部署</label>
                <input type="text" class="form-control" name="department" value="{{ old('department', $user->department) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">役職</label>
                <input type="text" class="form-control" name="position" value="{{ old('position', $user->position) }}">
            </div>
        </div>

        <h5 class="fw-bold mt-4 mb-3 border-bottom pb-2 text-primary">通知設定</h5>
        @php
            $isNotifyTrade   = old('_token') ? (old('notify_trade') == '1') : (bool)$user->notify_trade;
            $isNotifyComment = old('_token') ? (old('notify_comment') == '1') : (bool)$user->notify_comment;
            $isNotifyChat    = old('_token') ? (old('notify_chat') == '1') : (bool)$user->notify_chat;
        @endphp
        <div class="mb-4">
            <label class="form-label fw-semibold text-dark mb-2">お知らせメール受信設定</label>
            <div class="d-flex gap-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="notify_trade" value="1" id="notifyTrade" {{ $isNotifyTrade ? 'checked' : '' }}>
                    <label class="form-check-label text-dark" for="notifyTrade">取引</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="notify_comment" value="1" id="notifyComment" {{ $isNotifyComment ? 'checked' : '' }}>
                    <label class="form-check-label text-dark" for="notifyComment">コメント</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="notify_chat" value="1" id="notifyChat" {{ $isNotifyChat ? 'checked' : '' }}>
                    <label class="form-check-label text-dark" for="notifyChat">チャット</label>
                </div>
            </div>
        </div>

        <h5 class="fw-bold mt-4 mb-3 border-bottom pb-2 text-primary">所属・担当企業情報（表示のみ）</h5>
        <div class="mb-4">
            <div class="d-flex align-items-center flex-wrap gap-2">
                <span class="fw-semibold text-dark me-2">取引先担当指定:</span>
                @if ((int)($user->is_all_assigned ?? 1) === 1)
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 fs-6">全担当</span>
                @else
                    @if (empty($assignedCompanies))
                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-3 py-2">割り当て企業なし</span>
                    @else
                        @foreach ($assignedCompanies as $comp)
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 fs-6">{{ $comp['name'] }}</span>
                        @endforeach
                    @endif
                @endif
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center border-top pt-4 mt-4">
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary px-4">
                <i class="bi bi-arrow-left me-1"></i>キャンセル
            </a>
            <button type="submit" class="btn btn-primary px-5 fw-semibold shadow-sm">
                確認画面へ進む <i class="bi bi-arrow-right ms-1"></i>
            </button>
        </div>
    </form>

    <!-- AI連携（MCP）APIトークン管理 -->
    <div id="mcp-tokens" class="card card-custom bg-white p-4 mt-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 border-bottom pb-2 mb-3">
            <h5 class="fw-bold m-0 text-primary">
                <i class="bi bi-cpu me-1"></i>AI連携（MCP）APIトークン管理
            </h5>
            <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-3 py-2">
                Read-Only（参照専用）
            </span>
        </div>

        <p class="text-muted small mb-3">
            Claude・ChatGPT・社内AIエージェントなどMCP対応クライアントから、あなたの権限範囲（担当取引先のみ・読み取り専用）で MESHu の取引状況や過去の見積単価を安全に照会できます。
        </p>

        <div class="mb-3">
            <label class="form-label fw-semibold small text-dark mb-1">MCP エンドポイント URL</label>
            <div class="input-group input-group-sm" style="max-width: 560px;">
                <input type="text" class="form-control font-monospace bg-light" id="mcpEndpointInput" value="{{ $mcpEndpoint }}" readonly>
                <button type="button" class="btn btn-outline-secondary" onclick="copyTextField('mcpEndpointInput', this)">
                    <i class="bi bi-clipboard me-1"></i>コピー
                </button>
            </div>
        </div>

        @if (session('mcp_success'))
            <div class="alert alert-success py-2 small" role="alert">
                <i class="bi bi-check-circle me-1"></i>{{ session('mcp_success') }}
            </div>
        @endif

        @if (session('mcp_error'))
            <div class="alert alert-danger py-2 small" role="alert">
                <i class="bi bi-exclamation-triangle me-1"></i>{{ session('mcp_error') }}
            </div>
        @endif

        @if (session('new_mcp_token'))
            <div class="alert alert-warning border-warning mb-4" role="alert">
                <div class="fw-bold mb-1">
                    <i class="bi bi-key-fill me-1"></i>新しいMCPトークン「{{ session('new_mcp_token_name') }}」を発行しました
                </div>
                <p class="small mb-2">
                    セキュリティのため、<strong>このトークン文字列は今一度しか表示されません</strong>。必ず控えてAIクライアントの Bearer 認証へ設定してください。
                </p>
                <div class="input-group">
                    <input type="text" class="form-control font-monospace bg-white" id="newMcpTokenInput" value="{{ session('new_mcp_token') }}" readonly>
                    <button type="button" class="btn btn-dark" onclick="copyTextField('newMcpTokenInput', this)">
                        <i class="bi bi-clipboard-check me-1"></i>トークンをコピー
                    </button>
                </div>
            </div>
        @endif

        <!-- 新規トークン発行フォーム -->
        <form action="{{ route('tenant.profile.mcp_tokens.store') }}" method="POST" class="row g-2 align-items-end mb-4">
            @csrf
            <div class="col-md-6">
                <label class="form-label fw-semibold small mb-1" for="tokenNameInput">新規トークン名 <span class="badge bg-danger">必須</span></label>
                <input type="text"
                       id="tokenNameInput"
                       name="token_name"
                       class="form-control @error('token_name') is-invalid @enderror"
                       value="{{ old('token_name') }}"
                       placeholder="例: alisa-mcp / Claude Desktop"
                       maxlength="60"
                       required>
                @error('token_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-auto">
                <button type="submit" class="btn btn-success fw-semibold px-4">
                    <i class="bi bi-plus-circle me-1"></i>トークンを発行
                </button>
            </div>
        </form>

        <!-- 発行済みトークン一覧 -->
        <h6 class="fw-bold text-dark mb-2">発行済みトークン一覧（{{ $mcpTokens->count() }} / 10件）</h6>
        @if ($mcpTokens->isEmpty())
            <p class="text-muted small mb-0">まだMCPトークンは発行されていません。</p>
        @else
            <div class="table-responsive">
                <table class="table table-sm table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>トークン名</th>
                            <th>権限</th>
                            <th>最終利用日時</th>
                            <th>発行日時</th>
                            <th class="text-end">操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($mcpTokens as $token)
                            <tr>
                                <td class="fw-semibold">{{ $token->name }}</td>
                                <td>
                                    <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">Read-Only</span>
                                </td>
                                <td class="small text-muted">
                                    {{ $token->last_used_at ? $token->last_used_at->format('Y/m/d H:i') : '未使用' }}
                                </td>
                                <td class="small text-muted">
                                    {{ $token->created_at ? $token->created_at->format('Y/m/d H:i') : '-' }}
                                </td>
                                <td class="text-end">
                                    <form action="{{ route('tenant.profile.mcp_tokens.destroy', ['tokenId' => $token->id]) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('トークン「{{ addslashes($token->name) }}」を失効します。このトークンを使っているAIからは接続できなくなります。よろしいですか？');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash me-1"></i>失効
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <script>
        function copyTextField(inputId, btn) {
            const el = document.getElementById(inputId);
            if (!el) return;

            const showCopied = function () {
                const orig = btn.innerHTML;
                btn.innerHTML = '<i class="bi bi-check2 me-1"></i>コピー済';
                setTimeout(function () { btn.innerHTML = orig; }, 1800);
            };

            // HTTPS / localhost 環境では Clipboard API、LAN内 HTTP 環境では execCommand へフォールバック
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(el.value).then(showCopied).catch(function () {
                    el.focus();
                    el.select();
                    el.setSelectionRange(0, el.value.length);
                    if (document.execCommand('copy')) {
                        showCopied();
                    }
                });
            } else {
                el.focus();
                el.select();
                el.setSelectionRange(0, el.value.length);
                if (document.execCommand('copy')) {
                    showCopied();
                }
            }
        }
    </script>
@endsection
