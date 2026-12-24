// ============================================
// SISTEMA DE NOTIFICAÇÕES EM TEMPO REAL
// ============================================

class NotificationSystem {
    constructor() {
        this.userId = null;
        this.notificationCount = 0;
        this.lastId = 0;
        this.eventSource = null;
        this.soundEnabled = true;
        this.notifications = [];
        
        this.init();
    }
    
    init() {
        // Buscar userId do elemento HTML
        const userElement = document.querySelector('[data-user-id]');
        if (userElement) {
            this.userId = userElement.dataset.userId;
        }
        
        if (!this.userId) {
            console.log('Usuário não logado. Notificações desativadas.');
            return;
        }
        
        // Carregar notificações iniciais
        this.loadNotifications();
        
        // Conectar SSE
        this.connectSSE();
        
        // Setup event listeners
        this.setupEventListeners();
        
        // Refresh a cada 30 segundos (fallback)
        setInterval(() => {
            this.loadNotifications();
        }, 30000);
        
        console.log('🔔 Sistema de notificações iniciado');
    }
    
    connectSSE() {
        if (typeof EventSource === 'undefined') {
            console.log('SSE não suportado. Usando polling.');
            return;
        }
        
        try {
            const url = `/agrolink/public/notificacoes_stream.php?lastId=${this.lastId}`;
            this.eventSource = new EventSource(url);
            
            this.eventSource.addEventListener('notificacao', (event) => {
                try {
                    const data = JSON.parse(event.data);
                    this.onNewNotification(data);
                } catch (e) {
                    console.error('Erro ao processar notificação:', e);
                }
            });
            
            this.eventSource.addEventListener('open', () => {
                console.log('🔌 Conexão SSE estabelecida');
            });
            
            this.eventSource.addEventListener('error', (error) => {
                console.error('❌ Erro na conexão SSE:', error);
                this.eventSource.close();
                setTimeout(() => this.connectSSE(), 5000);
            });
        } catch (e) {
            console.error('Erro ao conectar SSE:', e);
        }
    }
    
    async loadNotifications() {
        try {
            const response = await fetch('/agrolink/public/index.php?route=notificacoes_nao_lidas');
            if (!response.ok) throw new Error('Erro ao carregar notificações');
            
            const data = await response.json();
            if (data.success) {
                this.updateUI(data);
            }
        } catch (error) {
            console.error('Erro:', error);
        }
    }
    
    onNewNotification(data) {
        // Verificar se há notificações novas
        if (data.novas && data.novas.length > 0) {
            // Tocar som
            this.playNotificationSound();
            
            // Mostrar notificação do navegador
            const ultima = data.novas[0];
            this.showBrowserNotification(ultima.titulo, ultima.mensagem);
            
            // Atualizar contador
            this.notificationCount = data.total;
            this.updateBadge(data.total);
            
            // Scroll para a notificação (se estiver na página)
            this.showToastNotification(ultima);
        }
        
        // Atualizar UI
        this.updateUI(data);
        
        // Atualizar lastId
        if (data.notificacoes && data.notificacoes.length > 0) {
            this.lastId = data.notificacoes[0].id;
        }
    }
    
    updateUI(data) {
        this.notificationCount = data.total || 0;
        this.updateBadge(this.notificationCount);
        
        // Atualizar dropdown
        const dropdown = document.getElementById('notificacao-dropdown');
        if (dropdown) {
            dropdown.innerHTML = this.renderNotifications(data.notificacoes || []);
        }
        
        // Atualizar container de notificações
        const container = document.getElementById('notificacoes-container');
        if (container) {
            container.innerHTML = this.renderNotificationsList(data.notificacoes || []);
        }
    }
    
    updateBadge(count) {
        // Badge no header
        const badge = document.getElementById('notificacao-badge');
        if (badge) {
            badge.textContent = count;
            badge.style.display = count > 0 ? 'block' : 'none';
        }
        
        // Badge no dropdown
        const badgeDropdown = document.getElementById('notificacao-badge-dropdown');
        if (badgeDropdown) {
            badgeDropdown.textContent = count;
            badgeDropdown.style.display = count > 0 ? 'block' : 'none';
        }
        
        // Atualizar título da página
        if (count > 0) {
            document.title = `(${count}) AgroLink`;
        } else {
            document.title = 'AgroLink';
        }
    }
    
    renderNotifications(notificacoes) {
        if (!notificacoes || notificacoes.length === 0) {
            return `
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-check-circle fs-2 d-block mb-2"></i>
                    <span>Nenhuma notificação</span>
                </div>
            `;
        }
        
        return notificacoes.slice(0, 5).map(notif => `
            <div class="notification-item d-flex align-items-start p-3 border-bottom ${notif.lida ? 'text-muted' : 'bg-light'}" 
                 data-id="${notif.id}">
                <div class="notification-icon me-3 fs-4">
                    ${this.getIcon(notif.tipo)}
                </div>
                <div class="flex-grow-1" style="min-width: 0;">
                    <div class="fw-semibold small">${notif.titulo}</div>
                    <div class="small text-muted text-truncate">${notif.mensagem.substring(0, 60)}...</div>
                    <div class="small text-muted mt-1">
                        <i class="bi bi-clock me-1"></i>
                        ${this.timeAgo(notif.created_at)}
                    </div>
                </div>
                ${!notif.lida ? `
                    <button class="btn btn-sm btn-link text-success mark-read" data-id="${notif.id}">
                        <i class="bi bi-check-circle"></i>
                    </button>
                ` : ''}
            </div>
        `).join('');
    }
    
    renderNotificationsList(notificacoes) {
        if (!notificacoes || notificacoes.length === 0) {
            return `
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-check-circle fs-1 d-block mb-3"></i>
                    <h5>Nenhuma notificação</h5>
                    <p class="small">Você não tem notificações no momento.</p>
                </div>
            `;
        }
        
        return notificacoes.map(notif => `
            <div class="card mb-3 shadow-sm ${notif.lida ? 'opacity-75' : 'border-success'}">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="d-flex align-items-start">
                            <div class="me-3 fs-4">${this.getIcon(notif.tipo)}</div>
                            <div>
                                <h6 class="fw-bold mb-1">${notif.titulo}</h6>
                                <p class="mb-1 text-muted small" style="white-space: pre-line;">${notif.mensagem}</p>
                                <small class="text-muted">
                                    <i class="bi bi-clock me-1"></i>
                                    ${this.timeAgo(notif.created_at)}
                                    ${notif.remetente_nome ? `· ${notif.remetente_nome}` : ''}
                                </small>
                            </div>
                        </div>
                        ${!notif.lida ? `
                            <button class="btn btn-sm btn-outline-success mark-read" data-id="${notif.id}">
                                <i class="bi bi-check-lg"></i>
                            </button>
                        ` : `
                            <span class="badge bg-secondary">Lida</span>
                        `}
                    </div>
                    ${notif.link ? `
                        <a href="${notif.link}" class="btn btn-sm btn-link mt-2 p-0">
                            Ver mais <i class="bi bi-arrow-right"></i>
                        </a>
                    ` : ''}
                </div>
            </div>
        `).join('');
    }
    
    getIcon(tipo) {
        const icons = {
            'novo_frete': '🚛',
            'frete_aceito': '🚚',
            'novo_pedido': '📦',
            'transporte_solicitado': '📦',
            'entrega_confirmada': '✅',
            'nova_mensagem': '💬',
            'default': '🔔'
        };
        return icons[tipo] || icons.default;
    }
    
    timeAgo(date) {
        const seconds = Math.floor((new Date() - new Date(date)) / 1000);
        
        if (seconds < 60) return 'agora mesmo';
        if (seconds < 3600) return Math.floor(seconds / 60) + ' min atrás';
        if (seconds < 86400) return Math.floor(seconds / 3600) + 'h atrás';
        if (seconds < 604800) return Math.floor(seconds / 86400) + 'd atrás';
        if (seconds < 2592000) return Math.floor(seconds / 604800) + ' sem atrás';
        return Math.floor(seconds / 2592000) + ' meses atrás';
    }
    
    playNotificationSound() {
        if (!this.soundEnabled) return;
        
        try {
            // Usar Web Audio API
            const audioContext = new (window.AudioContext || window.webkitAudioContext)();
            const oscillator = audioContext.createOscillator();
            const gainNode = audioContext.createGain();
            
            oscillator.connect(gainNode);
            gainNode.connect(audioContext.destination);
            
            oscillator.frequency.value = 800;
            oscillator.type = 'sine';
            gainNode.gain.value = 0.1;
            
            oscillator.start();
            setTimeout(() => oscillator.stop(), 200);
        } catch (e) {
            // Fallback: usar elemento de áudio
            try {
                const audio = new Audio('data:audio/wav;base64,UklGRl9vT19XQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0Y...');
                audio.volume = 0.3;
                audio.play();
            } catch (err) {
                console.log('Som não disponível');
            }
        }
    }
    
    showBrowserNotification(titulo, mensagem) {
        if ('Notification' in window && Notification.permission === 'granted') {
            new Notification('🔔 AgroLink', {
                body: titulo + '\n' + mensagem.substring(0, 100),
                icon: '/agrolink/public/assets/images/logo.png',
                requireInteraction: true
            });
        }
    }
    
    showToastNotification(notificacao) {
        // Criar toast se não existir
        let toastContainer = document.getElementById('toast-container');
        if (!toastContainer) {
            toastContainer = document.createElement('div');
            toastContainer.id = 'toast-container';
            toastContainer.style.cssText = 'position: fixed; top: 80px; right: 20px; z-index: 9999; max-width: 350px;';
            document.body.appendChild(toastContainer);
        }
        
        const toast = document.createElement('div');
        toast.className = 'alert alert-success alert-dismissible fade show shadow';
        toast.style.animation = 'slideInRight 0.5s ease';
        toast.innerHTML = `
            <div class="d-flex align-items-start">
                <div class="fs-3 me-2">${this.getIcon(notificacao.tipo)}</div>
                <div>
                    <strong>${notificacao.titulo}</strong>
                    <p class="mb-0 small">${notificacao.mensagem.substring(0, 80)}...</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        
        toastContainer.appendChild(toast);
        
        // Remover após 10 segundos
        setTimeout(() => {
            if (toast.parentNode) {
                toast.style.opacity = '0';
                toast.style.transition = 'opacity 0.5s ease';
                setTimeout(() => toast.remove(), 500);
            }
        }, 10000);
    }
    
    setupEventListeners() {
        // Marcar como lida
        document.addEventListener('click', async (e) => {
            const markBtn = e.target.closest('.mark-read');
            if (markBtn) {
                const id = markBtn.dataset.id;
                await this.markAsRead(id);
                this.loadNotifications();
            }
        });
        
        // Marcar todas como lidas
        const markAllBtn = document.getElementById('mark-all-read');
        if (markAllBtn) {
            markAllBtn.addEventListener('click', async () => {
                await this.markAllAsRead();
                this.loadNotifications();
            });
        }
        
        // Toggle som
        const soundToggle = document.getElementById('sound-toggle');
        if (soundToggle) {
            soundToggle.addEventListener('click', () => {
                this.soundEnabled = !this.soundEnabled;
                soundToggle.innerHTML = this.soundEnabled ? '🔊 Som' : '🔇 Mudo';
            });
        }
    }
    
    async markAsRead(id) {
        try {
            const formData = new FormData();
            formData.append('id', id);
            
            const response = await fetch('/agrolink/public/index.php?route=notificacao_marcar_lida', {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            return data.success;
        } catch (error) {
            console.error('Erro:', error);
            return false;
        }
    }
    
    async markAllAsRead() {
        try {
            const response = await fetch('/agrolink/public/index.php?route=notificacao_marcar_todas', {
                method: 'POST'
            });
            
            const data = await response.json();
            return data.success;
        } catch (error) {
            console.error('Erro:', error);
            return false;
        }
    }
}

// ============================================
// INICIALIZAR
// ============================================

document.addEventListener('DOMContentLoaded', () => {
    // Verificar se usuário está logado
    const userElement = document.querySelector('[data-user-id]');
    if (userElement) {
        window.notificationSystem = new NotificationSystem();
    }
});

// Pedir permissão para notificações do navegador
if ('Notification' in window && Notification.permission === 'default') {
    setTimeout(() => {
        Notification.requestPermission();
    }, 5000);
}

// CSS para animação do toast
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
`;
document.head.appendChild(style);