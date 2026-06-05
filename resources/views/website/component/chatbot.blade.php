{{--
    ==================== SAWARGA CHATBOT COMPONENT ====================
    File  : website/component/chatbot.blade.php
    CSS   : public/css/chatbot.css
    Disertakan di semua halaman website utama via:
    @include('website.component.chatbot')
--}}

@php
    $chatbotSetting = \App\Models\ChatbotSetting::first();
    $isVisible = $chatbotSetting ? $chatbotSetting->is_visible : true;
    $greeting = $chatbotSetting && $chatbotSetting->greeting_message ? $chatbotSetting->greeting_message : 'Halo! Saya Asisten Digital SAWARGA. Ada yang bisa saya bantu terkait layanan desa?';
    $quickActions = $chatbotSetting && is_array($chatbotSetting->quick_actions) ? $chatbotSetting->quick_actions : ['Cara Pendaftaran', 'Layanan Publik'];
@endphp

@if($isVisible)
<link rel="stylesheet" href="{{ asset('css/chatbot.css') }}">

<!-- ===== CHATBOT BUBBLE BUTTON ===== -->
<button class="chatbot-bubble" id="chatbotBubble" onclick="toggleChatbot()" aria-label="Buka Asisten Digital SAWARGA">
    <i class="fa-solid fa-robot"></i>
    <span class="chatbot-online-dot"></span>
</button>

<!-- ===== CHATBOT FLOATING CARD ===== -->
<div class="chatbot-card" id="chatbotCard" role="dialog" aria-label="Asisten Digital SAWARGA">

    <!-- Header -->
    <div class="chatbot-header">
        <div class="chatbot-header-left">
            <div class="chatbot-avatar">
                <i class="fa-solid fa-robot"></i>
            </div>
            <div class="chatbot-header-info">
                <h4 class="chatbot-name">Asisten Digital SAWARGA</h4>
                <span class="chatbot-status">
                    <span class="status-dot"></span> SISTEM AKTIF
                </span>
            </div>
        </div>
        <button class="chatbot-close" onclick="toggleChatbot()" aria-label="Tutup chatbot">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <!-- Messages Area -->
    <div class="chatbot-messages" id="chatbotMessages">

        <!-- Bot welcome message -->
        <div class="chat-row bot-row">
            <div class="chat-bot-avatar">
                <i class="fa-solid fa-robot"></i>
            </div>
            <div class="chat-bubble bot-bubble">
                {{ $greeting }}
            </div>
        </div>

        <!-- Quick reply chips -->
        <div class="quick-replies" id="quickReplies">
            @foreach($quickActions as $qa)
            @if(trim($qa) != '')
            <button class="quick-chip" onclick="sendQuickReply('{{ trim($qa) }}')">
                <i class="fa-regular fa-message"></i> {{ trim($qa) }}
            </button>
            @endif
            @endforeach
        </div>

    </div>

    <!-- Input Footer -->
    <div class="chatbot-input-area">
        <div class="chatbot-input-wrapper">
            <input
                type="text"
                class="chatbot-input"
                id="chatbotInput"
                placeholder="Tulis pesan..."
                onkeydown="handleChatEnter(event)"
                autocomplete="off"
            >
            <button class="chatbot-send" onclick="sendMessage()" aria-label="Kirim pesan" id="btnSendChat">
                <i class="fa-solid fa-paper-plane"></i>
            </button>
        </div>
        <p class="chatbot-footer-text">DIPERSEMBAHKAN OLEH DIGITAL SAWARGA</p>
    </div>

</div>

<!-- ===== CHATBOT SCRIPT ===== -->
<script>
    var chatbotOpen = false;
    var csrfToken = '{{ csrf_token() }}';

    function toggleChatbot() {
        chatbotOpen = !chatbotOpen;
        var card   = document.getElementById('chatbotCard');
        var bubble = document.getElementById('chatbotBubble');
        if (chatbotOpen) {
            card.classList.add('open');
            bubble.classList.add('active');
            document.getElementById('chatbotInput').focus();
        } else {
            card.classList.remove('open');
            bubble.classList.remove('active');
        }
    }

    function handleChatEnter(e) {
        if (e.key === 'Enter') sendMessage();
    }

    function sendMessage() {
        var input = document.getElementById('chatbotInput');
        var text  = input.value.trim();
        if (!text) return;
        
        appendUserMessage(text);
        input.value = '';
        
        var qr = document.getElementById('quickReplies');
        if (qr) qr.style.display = 'none';

        fetchBotReply(text);
    }

    function sendQuickReply(text) {
        appendUserMessage(text);
        var qr = document.getElementById('quickReplies');
        if (qr) qr.style.display = 'none';
        
        fetchBotReply(text);
    }

    function fetchBotReply(text) {
        var btnSend = document.getElementById('btnSendChat');
        btnSend.disabled = true;
        btnSend.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';

        fetch('{{ route('api.chatbot.match') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ message: text })
        })
        .then(response => response.json())
        .then(data => {
            appendBotMessage(data.jawaban || 'Maaf, terjadi kesalahan pada sistem.');
            btnSend.disabled = false;
            btnSend.innerHTML = '<i class="fa-solid fa-paper-plane"></i>';
        })
        .catch(error => {
            console.error('Error:', error);
            appendBotMessage('Maaf, sistem sedang sibuk atau tidak ada koneksi. Silakan coba lagi nanti.');
            btnSend.disabled = false;
            btnSend.innerHTML = '<i class="fa-solid fa-paper-plane"></i>';
        });
    }

    function appendUserMessage(text) {
        var messages = document.getElementById('chatbotMessages');
        var row = document.createElement('div');
        row.className = 'chat-row user-row';
        row.innerHTML = '<div class="chat-bubble user-bubble">' + escapeHtml(text) + '</div>';
        messages.appendChild(row);
        scrollToBottom();
    }

    function appendBotMessage(text) {
        var messages = document.getElementById('chatbotMessages');
        var row = document.createElement('div');
        row.className = 'chat-row bot-row';
        row.innerHTML =
            '<div class="chat-bot-avatar"><i class="fa-solid fa-robot"></i></div>' +
            '<div class="chat-bubble bot-bubble">' + text + '</div>'; // Notice we don't escape HTML here so we can support line breaks or basic formatting from db
        messages.appendChild(row);
        scrollToBottom();
    }

    function scrollToBottom() {
        var m = document.getElementById('chatbotMessages');
        m.scrollTop = m.scrollHeight;
    }

    function escapeHtml(text) {
        return text
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    // Close chatbot when clicking outside
    document.addEventListener('click', function(e) {
        var card   = document.getElementById('chatbotCard');
        var bubble = document.getElementById('chatbotBubble');
        if (chatbotOpen && card && bubble &&
            !card.contains(e.target) && !bubble.contains(e.target)) {
            toggleChatbot();
        }
    });
</script>
@endif
