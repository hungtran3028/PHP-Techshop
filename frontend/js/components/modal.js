// Modal Component

const Modal = {
    onConfirmCallback: null,

    show(title, content, onConfirm = null) {
        this.removeContainer();

        const modalHTML = `
            <div class="modal-overlay" onclick="Modal.close(event)">
                <div class="modal-content" onclick="event.stopPropagation()">
                    <div class="p-6">
                        <h3 class="text-lg font-bold tracking-tight mb-4">${title}</h3>
                        <div class="mb-5 max-h-96 overflow-y-auto text-sm text-zinc-700">${content}</div>
                        <div class="flex justify-end gap-2">
                            <button onclick="Modal.close()" class="btn-secondary !py-2 !px-4 !rounded-md text-sm">
                                Hủy
                            </button>
                            ${onConfirm ? `
                                <button id="modal-confirm-btn" onclick="Modal.confirm()" class="btn-primary !py-2 !px-4 !rounded-md text-sm">
                                    Xác nhận
                                </button>
                            ` : ''}
                        </div>
                    </div>
                </div>
            </div>
        `;

        const modalContainer = document.createElement('div');
        modalContainer.id = 'modal-container';
        modalContainer.innerHTML = modalHTML;
        document.body.appendChild(modalContainer);

        if (onConfirm) {
            this.onConfirmCallback = onConfirm;
        }
    },

    removeContainer() {
        const existing = document.getElementById('modal-container');
        if (existing) existing.remove();
    },

    close(event) {
        if (event && event.target !== event.currentTarget) return;
        this.removeContainer();
        this.onConfirmCallback = null;
    },

    async confirm() {
        const btn = document.getElementById('modal-confirm-btn');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i>Đang xử lý...';
        }

        if (this.onConfirmCallback) {
            try {
                await this.onConfirmCallback();
            } catch (error) {
                if (btn) {
                    btn.disabled = false;
                    btn.textContent = 'Xác nhận';
                }
                return;
            }
        }

        this.removeContainer();
        this.onConfirmCallback = null;
    },

    alert(message, type = 'info') {
        this.removeContainer();

        const icons = { success: 'check', error: 'xmark', warning: 'exclamation', info: 'info' };
        const bgColors = { success: 'bg-emerald-50 border-emerald-200', error: 'bg-red-50 border-red-200', warning: 'bg-amber-50 border-amber-200', info: 'bg-zinc-50 border-zinc-200' };
        const iconColors = { success: 'text-emerald-600', error: 'text-red-600', warning: 'text-amber-600', info: 'text-zinc-600' };

        const alertHTML = `
            <div class="modal-overlay" onclick="Modal.close(event)">
                <div class="modal-content max-w-sm" onclick="event.stopPropagation()">
                    <div class="p-6">
                        <div class="flex items-start gap-4 mb-5">
                            <div class="w-10 h-10 ${bgColors[type]} border rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-${icons[type]} ${iconColors[type]}"></i>
                            </div>
                            <p class="text-zinc-800 text-sm pt-2">${message}</p>
                        </div>
                        <div class="flex justify-end">
                            <button onclick="Modal.close()" class="btn-primary !py-2 !px-6 !rounded-md text-sm">
                                OK
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;

        const modalContainer = document.createElement('div');
        modalContainer.id = 'modal-container';
        modalContainer.innerHTML = alertHTML;
        document.body.appendChild(modalContainer);
    }
};
