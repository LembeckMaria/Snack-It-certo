/**
 * Sistema de Notificações - SnackIt
 * Gerencia exibição de mensagens de sucesso, erro, aviso e informação
 */

const notifications = {
    container: null,

    /**
     * Inicializa o container de notificações
     */
    init() {
        if (!this.container) {
            this.container = document.createElement('div');
            this.container.className = 'notification-container';
            document.body.appendChild(this.container);
        }
    },

    /**
     * Cria e exibe uma notificação
     * @param {string} message - Mensagem a ser exibida
     * @param {string} type - Tipo da notificação (success, error, warning, info, favorite, unfavorite)
     * @param {number} duration - Duração em milissegundos (padrão: 4000)
     */
    show(message, type = 'info', duration = 4000) {
        this.init();

        const notification = document.createElement('div');
        notification.className = `notification ${type}`;

        // Define ícones baseados no tipo
        const icons = {
            success: '<i class="fa-solid fa-circle-check"></i>',
            error: '<i class="fa-solid fa-circle-xmark"></i>',
            warning: '<i class="fa-solid fa-triangle-exclamation"></i>',
            info: '<i class="fa-solid fa-circle-info"></i>',
            favorite: '<i class="fa-solid fa-star"></i>',
            unfavorite: '<i class="fa-regular fa-star"></i>'
        };

        // Define títulos baseados no tipo
        const titles = {
            success: 'Sucesso!',
            error: 'Erro!',
            warning: 'Atenção!',
            info: 'Informação',
            favorite: 'Favoritado!',
            unfavorite: 'Removido dos favoritos'
        };

        notification.innerHTML = `
            <div class="notification-icon">${icons[type] || icons.info}</div>
            <div class="notification-content">
                <div class="notification-title">${titles[type] || titles.info}</div>
                <div class="notification-message">${message}</div>
            </div>
            <button class="notification-close" aria-label="Fechar">×</button>
        `;

        // Adiciona evento de fechar
        const closeBtn = notification.querySelector('.notification-close');
        closeBtn.addEventListener('click', () => {
            this.remove(notification);
        });

        // Adiciona ao container
        this.container.appendChild(notification);

        // Remove automaticamente após a duração especificada
        if (duration > 0) {
            setTimeout(() => {
                this.remove(notification);
            }, duration);
        }

        return notification;
    },

    /**
     * Remove uma notificação com animação
     * @param {HTMLElement} notification - Elemento da notificação a ser removido
     */
    remove(notification) {
        notification.classList.add('removing');
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 300);
    },

    /**
     * Exibe notificação de sucesso
     * @param {string} message - Mensagem a ser exibida
     * @param {number} duration - Duração em milissegundos
     */
    success(message, duration = 4000) {
        return this.show(message, 'success', duration);
    },

    /**
     * Exibe notificação de erro
     * @param {string} message - Mensagem a ser exibida
     * @param {number} duration - Duração em milissegundos
     */
    error(message, duration = 5000) {
        return this.show(message, 'error', duration);
    },

    /**
     * Exibe notificação de aviso
     * @param {string} message - Mensagem a ser exibida
     * @param {number} duration - Duração em milissegundos
     */
    warning(message, duration = 4500) {
        return this.show(message, 'warning', duration);
    },

    /**
     * Exibe notificação de informação
     * @param {string} message - Mensagem a ser exibida
     * @param {number} duration - Duração em milissegundos
     */
    info(message, duration = 4000) {
        return this.show(message, 'info', duration);
    },

    /**
     * Exibe notificação de favorito adicionado
     * @param {string} message - Mensagem a ser exibida
     * @param {number} duration - Duração em milissegundos
     */
    favorite(message = 'Receita adicionada aos favoritos!', duration = 3500) {
        return this.show(message, 'favorite', duration);
    },

    /**
     * Exibe notificação de favorito removido
     * @param {string} message - Mensagem a ser exibida
     * @param {number} duration - Duração em milissegundos
     */
    unfavorite(message = 'Receita removida dos favoritos!', duration = 3500) {
        return this.show(message, 'unfavorite', duration);
    },

    /**
     * Remove todas as notificações
     */
    clearAll() {
        if (this.container) {
            while (this.container.firstChild) {
                this.container.removeChild(this.container.firstChild);
            }
        }
    }
};

// Inicializa o sistema quando o DOM estiver pronto
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        notifications.init();
    });
} else {
    notifications.init();
}

// Exporta para uso global
window.notifications = notifications;
