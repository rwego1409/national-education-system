{{-- Notification Toast Component --}}
<div id="notification-container" class="fixed top-4 right-4 z-50 space-y-4 max-w-md">
    {{-- Toasts will be inserted here dynamically --}}
</div>

<script>
    // Toast notification system
    window.showNotification = function(options = {}) {
        const {
            type = 'info',
            message = 'Notification',
            duration = 5000,
            data = {}
        } = options;

        const toastId = 'toast-' + Date.now();
        const container = document.getElementById('notification-container');

        // Determine colors based on type
        const colors = {
            'success': 'bg-green-100 text-green-800 border-green-300',
            'error': 'bg-red-100 text-red-800 border-red-300',
            'warning': 'bg-yellow-100 text-yellow-800 border-yellow-300',
            'info': 'bg-blue-100 text-blue-800 border-blue-300',
            'TeacherLifecycleNotification': 'bg-purple-100 text-purple-800 border-purple-300',
            'StudentLifecycleNotification': 'bg-indigo-100 text-indigo-800 border-indigo-300',
            'InfrastructureStatusNotification': 'bg-orange-100 text-orange-800 border-orange-300',
            'RetirementAlertNotification': 'bg-red-100 text-red-800 border-red-300',
            'ApprovalRequiredNotification': 'bg-yellow-100 text-yellow-800 border-yellow-300',
        };

        const colorClass = colors[type] || colors['info'];

        const toast = document.createElement('div');
        toast.id = toastId;
        toast.className = `
            ${colorClass} border-l-4 p-4 rounded shadow-lg
            animate-fade-in-down transition-all duration-300
        `;
        toast.innerHTML = `
            <div class="flex justify-between items-start">
                <div class="flex-1">
                    <p class="font-semibold">${escapeHtml(message)}</p>
                    ${data.subject_name ? `<p class="text-xs mt-1 opacity-75">${escapeHtml(data.subject_name)}</p>` : ''}
                    ${data.old_status ? `<p class="text-xs mt-1 opacity-75">${escapeHtml(data.old_status)} → ${escapeHtml(data.new_status)}</p>` : ''}
                </div>
                <button onclick="document.getElementById('${toastId}').remove()" class="ml-4 text-lg opacity-75 hover:opacity-100">
                    ×
                </button>
            </div>
        `;

        container.appendChild(toast);

        // Auto-remove after duration
        if (duration > 0) {
            setTimeout(() => {
                if (document.getElementById(toastId)) {
                    document.getElementById(toastId).classList.add('animate-fade-out-up');
                    setTimeout(() => {
                        const elem = document.getElementById(toastId);
                        if (elem) elem.remove();
                    }, 300);
                }
            }, duration);
        }
    };

    // Helper to escape HTML
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Listen for custom events from Echo
    document.addEventListener('infrastructure-changed', (e) => {
        window.showNotification({
            type: 'InfrastructureStatusNotification',
            message: `Infrastructure: ${e.detail.payload?.item_name || 'Item'} status changed`,
            data: e.detail.payload || {},
            duration: 5000,
        });
    });

    document.addEventListener('teacher-changed', (e) => {
        window.showNotification({
            type: 'TeacherLifecycleNotification',
            message: `Teacher: ${e.detail.payload?.teacher_name || 'Teacher'} status updated`,
            data: e.detail.payload || {},
            duration: 5000,
        });
    });

    document.addEventListener('student-changed', (e) => {
        window.showNotification({
            type: 'StudentLifecycleNotification',
            message: `Student: ${e.detail.payload?.student_name || 'Student'} status updated`,
            data: e.detail.payload || {},
            duration: 5000,
        });
    });

    document.addEventListener('maintenance-created', (e) => {
        window.showNotification({
            type: 'warning',
            message: 'New maintenance request created',
            data: e.detail.payload || {},
            duration: 6000,
        });
    });
</script>

<style>
    @keyframes fade-in-down {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fade-out-up {
        from {
            opacity: 1;
            transform: translateY(0);
        }
        to {
            opacity: 0;
            transform: translateY(-20px);
        }
    }

    .animate-fade-in-down {
        animation: fade-in-down 0.3s ease-out;
    }

    .animate-fade-out-up {
        animation: fade-out-up 0.3s ease-in;
    }
</style>
