import Echo from 'laravel-echo';
window.Echo = new Echo({
    broadcaster: 'pusher',
    key: process.env.MIX_PUSHER_APP_KEY,
    cluster: process.env.MIX_PUSHER_APP_CLUSTER,
});
// Di view per role: Echo.channel('role-cashier').listen('surat-baru', (e) => { alert('Surat baru!'); });