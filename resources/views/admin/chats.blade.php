@extends('layouts.app')
@section('title','Konsol Chat — ramay.souvenir')
@section('content')

<!-- ADMIN HEADER -->
<div class="admin-header-bar" id="chats-admin-header">
    <div>
        <h1>Konsol Chat</h1>
        <p>Semua percakapan aktif dengan pelanggan.</p>
    </div>
    <div class="admin-header-actions">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-sm" style="background:rgba(255,255,255,0.15);color:#fff;border:1px solid rgba(255,255,255,0.25);">← Dashboard</a>
    </div>
</div>

<div class="admin-chat-layout" id="admin-chat-layout">

    <!-- SIDEBAR: CHAT LIST -->
    <div class="chat-sidebar" id="chat-sidebar">
        <div class="chat-sidebar-head">
            <h3>Percakapan ({{ $orders->count() }})</h3>
        </div>
        <div class="chat-list" id="chat-list">
            @forelse($orders as $ord)
            <div class="chat-list-item {{ ($active && $active->id === $ord->id) ? 'active' : '' }}"
                 onclick="loadChat({{ $ord->id }})"
                 id="sidebar-item-{{ $ord->id }}"
                 style="cursor:pointer;">
                <div class="chat-list-avatar">{{ substr($ord->customer_name,0,1) }}</div>
                <div class="chat-list-meta">
                    <div class="chat-list-name">{{ $ord->customer_name }}</div>
                    <div class="chat-list-preview">
                        Pesanan #{{ $ord->id }} ·
                        @php $statusCls = strtolower(str_replace(' ','',$ord->status)); @endphp
                        <span class="badge {{ $statusCls }}">{{ $ord->status }}</span>
                    </div>
                    @if($ord->messages->count() > 0)
                    <div class="chat-list-preview" style="margin-top:2px;">{{ Str::limit($ord->messages->last()->message, 30) }}</div>
                    @endif
                </div>
            </div>
            @empty
            <div style="margin-bottom:10px;color:var(--n400);display:flex;justify-content:center;opacity:0.3;">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            </div>
                <p style="font-size:13px;">Belum ada percakapan.</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- MAIN CHAT AREA -->
    <div id="main-chat-area" style="display:flex;flex-direction:column;gap:12px;">

        @if($orders->count() > 0)
        @php $active = $orders->first(); @endphp

        <!-- Order Info Bar -->
        <div style="background:var(--surface);border-radius:var(--r-md);padding:14px 20px;border:1px solid var(--border);
             display:flex;align-items:center;gap:14px;flex-wrap:wrap;" id="chat-order-bar">
            <div>
                <span style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--n400);">Pesanan Aktif</span>
                <div style="font-weight:700;color:var(--n900);margin-top:2px;font-size:14px;">{{ $active->customer_name }} · #{{ $active->id }}</div>
            </div>
            <div style="margin-left:auto;display:flex;gap:8px;flex-wrap:wrap;" id="chat-order-actions">
                @if($active->status !== 'Dikirim')
                @php
                    $nextStatus = match($active->status){
                        'Dikemas'           => 'Diproses Penjahit',
                        'Diproses Penjahit' => 'Diproses Finishing',
                        default             => 'Dikirim',
                    };
                    $btnLabel = match($active->status){
                        'Dikemas'           => 'Penjahit',
                        'Diproses Penjahit' => 'Finishing',
                        default             => 'Kirim',
                    };
                @endphp
                <form action="{{ route('admin.order.updateStatus',$active->id) }}" method="POST" style="display:inline;">
                    @csrf
                    <input type="hidden" name="status" value="{{ $nextStatus }}">
                    <button type="submit" class="btn btn-sm btn-primary" style="border-radius:var(--r-sm);" id="quick-advance-btn">{{ $btnLabel }}</button>
                </form>
                @else
                <span class="badge" style="background:var(--success-bg);color:#065F46;font-size:12px;padding:5px 12px;display:inline-flex;align-items:center;gap:6px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    Selesai
                </span>
                @endif
            </div>
        </div>

        <!-- Chat Window -->
        <div class="chat-container" style="height:460px;" id="admin-chat-window">
            <div class="chat-topbar">
                <div class="chat-topbar-avatar">{{ substr($active->customer_name,0,1) }}</div>
                <div>
                    <div class="chat-topbar-name">{{ $active->customer_name }}</div>
                    <div class="chat-topbar-sub">Pesanan #{{ $active->id }}</div>
                </div>
                <span class="chat-topbar-badge">{{ $active->status }}</span>
            </div>

            <div class="chat-messages" id="admin-chat-messages">
                @forelse($active->messages as $msg)
                    @if($msg->sender === 'customer')
                        <div class="chat-msg-wrap">
                            <div class="chat-avatar-sm">{{ substr($active->customer_name,0,1) }}</div>
                            <div class="chat-bubble-left">
                                <div class="chat-sender-name">{{ $active->customer_name }}</div>
                                {{ $msg->message }}
                                <span class="chat-time">{{ $msg->created_at->format('H:i') }}</span>
                            </div>
                        </div>
                    @elseif($msg->sender === 'admin')
                        <div class="chat-msg-wrap right">
                            <div>
                                <div class="chat-bubble-right">
                                    <div class="chat-sender-name">Admin Ramay</div>
                                    {{ $msg->message }}
                                    <span class="chat-time">{{ $msg->created_at->format('H:i') }}</span>
                                </div>
                            </div>
                            <div class="chat-avatar-sm">R</div>
                        </div>
                    @else
                        <div style="display:flex;justify-content:center;">
                            <div class="chat-bubble-system" style="display:flex;align-items:center;gap:6px;justify-content:center;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--p500);flex-shrink:0;"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                                <span>{{ $msg->message }}</span>
                                <span class="chat-time" style="display:block;text-align:center;">{{ $msg->created_at->format('H:i') }}</span>
                            </div>
                        </div>
                    @endif
                @empty
                    <div style="display:flex;flex-direction:column;align-items:center;justify-content:center;height:100%;color:var(--n400);gap:10px;">
                        <span style="color:var(--n400);opacity:0.25;display:flex;align-items:center;justify-content:center;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                        </span>
                        <p style="font-size:13px;">Belum ada pesan dari pelanggan ini.</p>
                    </div>
                @endforelse
            </div>

            <form action="{{ route('admin.chat.send',$active->id) }}" method="POST" class="chat-inputbar" id="admin-send-form">
                @csrf
                <input type="text" name="message" id="admin-chat-input" placeholder="Balas pesannya…" required autocomplete="off">
                <button type="submit" class="chat-send-btn" id="admin-send-btn" style="display:flex;align-items:center;justify-content:center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                </button>
            </form>
        </div>

        @else
        <div style="background:var(--surface);border-radius:var(--r-xl);padding:80px 40px;text-align:center;border:1px solid var(--border);">
            <div style="color:var(--n400);margin-bottom:16px;opacity:0.25;display:flex;justify-content:center;">
                <svg xmlns="http://www.w3.org/2000/svg" width="52" height="52" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            </div>
            <h3 style="color:var(--n700);font-size:18px;">Belum Ada Percakapan</h3>
            <p style="color:var(--n400);margin-top:8px;font-size:14px;">Pelanggan yang memesan akan muncul di sini.</p>
        </div>
        @endif
    </div>
</div>

@endsection

@section('scripts')
<script>
document.addEventListener("DOMContentLoaded", function(){
    const box = document.getElementById("admin-chat-messages");
    if(box) box.scrollTop = box.scrollHeight;

    @if($active)
        const orderId = "{{ $active->id }}";
        let messageCount = parseInt("{{ $active->messages->count() }}");

        setInterval(function() {
            fetch(`/tracking/${orderId}/messages`)
                .then(response => response.json())
                .then(messages => {
                    if (messages.length > messageCount) {
                        messageCount = messages.length;
                        
                        box.innerHTML = '';
                        messages.forEach(msg => {
                            let msgHtml = '';
                            if (msg.sender === 'customer') {
                                msgHtml = `
                                    <div class="chat-msg-wrap">
                                        <div class="chat-avatar-sm">${escapeHtml(msg.sender.substring(0, 1).toUpperCase())}</div>
                                        <div class="chat-bubble-left">
                                            <div class="chat-sender-name">{{ $active->customer_name }}</div>
                                            ${escapeHtml(msg.message)}
                                            <span class="chat-time">${formatTime(msg.created_at)}</span>
                                        </div>
                                    </div>
                                `;
                            } else if (msg.sender === 'admin') {
                                msgHtml = `
                                    <div class="chat-msg-wrap right">
                                        <div>
                                            <div class="chat-bubble-right">
                                                <div class="chat-sender-name">Admin Ramay</div>
                                                ${escapeHtml(msg.message)}
                                                <span class="chat-time">${formatTime(msg.created_at)}</span>
                                            </div>
                                        </div>
                                        <div class="chat-avatar-sm">R</div>
                                    </div>
                                `;
                                msgHtml = `
                                    <div style="display:flex;justify-content:center;">
                                        <div class="chat-bubble-system" style="display:flex;align-items:center;gap:6px;justify-content:center;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--p500);flex-shrink:0;"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                                            <span>${escapeHtml(msg.message)}</span>
                                            <span class="chat-time" style="display:block;text-align:center;">${formatTime(msg.created_at)}</span>
                                        </div>
                                    </div>
                                `;
                            }
                            box.insertAdjacentHTML('beforeend', msgHtml);
                        });
                        box.scrollTop = box.scrollHeight;
                    }
                })
                .catch(err => console.error('Error polling messages:', err));
        }, 3000);

        function formatTime(dateTimeStr) {
            const date = new Date(dateTimeStr);
            const hours = String(date.getHours()).padStart(2, '0');
            const minutes = String(date.getMinutes()).padStart(2, '0');
            return `${hours}:${minutes}`;
        }

        function escapeHtml(text) {
            if (!text) return '';
            const map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return text.replace(/[&<>"']/g, function(m) { return map[m]; });
        }
    @endif
});

function loadChat(orderId){
    // Highlight active sidebar item
    document.querySelectorAll('.chat-list-item').forEach(el => el.classList.remove('active'));
    const el = document.getElementById('sidebar-item-'+orderId);
    if(el) el.classList.add('active');
    // Full page reload to load correct chat (simple but reliable)
    window.location.href = window.location.pathname + '?order=' + orderId;
}
</script>
@endsection
