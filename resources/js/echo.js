import Echo from "laravel-echo";
import axios from "axios";
import Pusher from "pusher-js";
window.Pusher = Pusher;

// Get CSRF token from meta tag
const token = document
    .querySelector('meta[name="csrf-token"]')
    ?.getAttribute("content");

// Configure axios defaults
axios.defaults.headers.common["X-CSRF-TOKEN"] = token;
axios.defaults.headers.common["X-Requested-With"] = "XMLHttpRequest";
axios.defaults.withCredentials = true;

window.Echo = new Echo({
    broadcaster: "reverb",
    key: import.meta.env.VITE_REVERB_APP_KEY,
    wsHost: import.meta.env.VITE_REVERB_HOST,
    wsPort: import.meta.env.VITE_REVERB_PORT ?? 80,
    wssPort: import.meta.env.VITE_REVERB_PORT ?? 443,
    forceTLS: (import.meta.env.VITE_REVERB_SCHEME ?? "https") === "https",
    enabledTransports: ["ws", "wss"],
    disableStats: true,
    withCredentials: true,
    auth: {
        headers: {
            // Authorization: `Bearer ${token}`, // Sanctum / Passport token
            Authorization: `Bearer`, // Sanctum / Passport token
        },
    },
    // authorizer: (channel, options) => {
    //     return {
    //         authorize: (socketId, callback) => {
    //             axios
    //                 .post(
    //                     "/api/broadcasting/auth",
    //                     {
    //                         socket_id: socketId,
    //                         channel_name: channel.name,
    //                     },
    //                     {
    //                         headers: {
    //                             Accept: "application/json",
    //                             "X-Requested-With": "XMLHttpRequest",
    //                         },
    //                     }
    //                 )
    //                 .then((response) => {
    //                     callback(false, response.data);
    //                 })
    //                 .catch((error) => {
    //                     console.error("Broadcasting auth error:", error);
    //                     callback(true, error);
    //                 });
    //         },
    //     };
    // },
});
