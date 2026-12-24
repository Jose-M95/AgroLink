// ============================================
// IA - MAPA DE MONITORAMENTO
// ============================================

// Placeholder para integração com mapas (Leaflet/Google Maps)
// Quando integrado com GGPEN, será expandido

class MonitoramentoMapa {
    constructor() {
        this.map = null;
        this.markers = [];
        this.layers = [];
        this.init();
    }
    
    init() {
        console.log('🛰️ Sistema de monitoramento inicializado');
        this.carregarDados();
        this.iniciarAtualizacao();
    }
    
    /**
     * Carregar dados do monitoramento
     */
    async carregarDados() {
        try {
            // Em produção, buscar dados da API do GGPEN
            const response = await fetch('index.php?route=ia_dados_monitoramento');
            const data = await response.json();
            
            if (data.success) {
                this.atualizarDashboard(data.data);
            }
        } catch (error) {
            console.error('Erro ao carregar dados:', error);
        }
    }
    
    /**
     * Atualizar dashboard com dados recebidos
     */
    atualizarDashboard(dados) {
        // Atualizar estatísticas
        document.querySelector('.ndvi-value')?.textContent = dados.ndvi || '0.65';
        document.querySelector('.umidade-value')?.textContent = dados.umidade || '62%';
        document.querySelector('.temp-value')?.textContent = dados.temperatura || '28°C';
        
        // Atualizar alertas
        if (dados.alertas && dados.alertas.length > 0) {
            this.mostrarAlertas(dados.alertas);
        }
    }
    
    /**
     * Mostrar alertas na interface
     */
    mostrarAlertas(alertas) {
        const container = document.getElementById('alertas-container');
        if (!container) return;
        
        container.innerHTML = '';
        alertas.forEach(alerta => {
            const div = document.createElement('div');
            div.className = `alert alert-${alerta.nivel === 'critico' ? 'danger' : 'warning'} d-flex align-items-center`;
            div.innerHTML = `
                <i class="bi bi-${alerta.nivel === 'critico' ? 'exclamation-octagon' : 'info-circle'} fs-5 me-3"></i>
                <div>
                    <strong>${alerta.titulo}:</strong> ${alerta.mensagem}
                </div>
            `;
            container.appendChild(div);
        });
    }
    
    /**
     * Iniciar atualização automática
     */
    iniciarAtualizacao() {
        // Atualizar a cada 5 minutos
        setInterval(() => {
            this.carregarDados();
        }, 300000);
    }
    
    /**
     * Inicializar mapa (Leaflet)
     */
    initMap(lat, lng) {
        // Placeholder para integração com Leaflet
        // Quando integrado com GGPEN, será implementado
        console.log('🗺️ Mapa inicializado em:', lat, lng);
    }
}

// Inicializar quando o DOM estiver pronto
document.addEventListener('DOMContentLoaded', function() {
    // Verificar se estamos na página de monitoramento
    if (document.getElementById('monitoramento-container')) {
        window.monitoramento = new MonitoramentoMapa();
    }
});