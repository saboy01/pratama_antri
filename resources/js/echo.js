import Echo from 'laravel-echo';

import Pusher from 'pusher-js';
window.Pusher = Pusher;

const pageScheme = window.location.protocol === 'https:' ? 'https' : 'http';
const reverbScheme = import.meta.env.VITE_REVERB_SCHEME || pageScheme;
const reverbHost = import.meta.env.VITE_REVERB_HOST || window.location.hostname;
const pagePort = window.location.port || (pageScheme === 'https' ? '443' : '80');
const reverbPort = Number(import.meta.env.VITE_REVERB_PORT || pagePort);

window.Echo = new Echo({
    broadcaster: 'reverb',
    key: import.meta.env.VITE_REVERB_APP_KEY,
    wsHost: reverbHost,
    wsPort: reverbPort,
    wssPort: reverbPort,
    forceTLS: reverbScheme === 'https',
    enabledTransports: ['ws', 'wss'],
});
