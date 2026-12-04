<?php

use App\Mcp\Servers\MeshuServer;
use Laravel\Mcp\Facades\Mcp;

// MESHu 公式 Read-Only MCP サーバー（Sanctum Bearer トークン認証必須）
Mcp::web('/mcp', MeshuServer::class)->middleware(['auth:sanctum']);
