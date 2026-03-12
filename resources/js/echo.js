import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

// Configure Pusher and Echo
window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
    encrypted: true,
});

// Listen for infrastructure status changes
window.Echo.channel('infrastructure')
    .listen('InfrastructureStatusChanged', (event) => {
        console.log('Infrastructure Status Changed:', event);
        // Dispatch to Vue/Alpine or emit custom event
        document.dispatchEvent(new CustomEvent('infrastructure-changed', { detail: event }));
    });

// Listen for user lifecycle changes
window.Echo.channel('teachers')
    .listen('TeacherStatusChanged', (event) => {
        console.log('Teacher Status Changed:', event);
        document.dispatchEvent(new CustomEvent('teacher-changed', { detail: event }));
    });

window.Echo.channel('students')
    .listen('StudentStatusChanged', (event) => {
        console.log('Student Status Changed:', event);
        document.dispatchEvent(new CustomEvent('student-changed', { detail: event }));
    });

// Listen for maintenance requests
window.Echo.channel('maintenance')
    .listen('MaintenanceRequestCreated', (event) => {
        console.log('Maintenance Request Created:', event);
        document.dispatchEvent(new CustomEvent('maintenance-created', { detail: event }));
    });

// Per-user notifications (private channels)
if (window.userId) {
    window.Echo.private(`App.Models.User.${window.userId}`)
        .notification((notification) => {
            console.log('Notification received:', notification);
            
            // Show toast notification
            if (window.showNotification) {
                window.showNotification({
                    type: notification.type.split('\\').pop(),
                    message: notification.message,
                    data: notification,
                });
            }
        });
}

// Regional/District/Ward/School scoped channels
if (window.userScope) {
    const { region_id, district_id, ward_id, school_id } = window.userScope;

    if (region_id) {
        window.Echo.channel(`region.${region_id}`)
            .listen('InfrastructureStatusChanged', (e) => {
                console.log(`Region ${region_id} infrastructure change:`, e);
            });
    }

    if (district_id) {
        window.Echo.channel(`district.${district_id}`)
            .listen('InfrastructureStatusChanged', (e) => {
                console.log(`District ${district_id} infrastructure change:`, e);
            });
    }

    if (school_id) {
        window.Echo.channel(`school.${school_id}`)
            .listen('InfrastructureStatusChanged', (e) => {
                console.log(`School ${school_id} infrastructure change:`, e);
            });
    }
}

export default window.Echo;
