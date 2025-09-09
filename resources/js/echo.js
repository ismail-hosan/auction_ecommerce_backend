import Echo from "laravel-echo";
import Pusher from "pusher-js";

window.Echo = new Echo({
    broadcaster: "reverb",
    key: import.meta.env.VITE_REVERB_APP_KEY,
    wsHost: import.meta.env.VITE_REVERB_HOST,
    wsPort: import.meta.env.VITE_REVERB_PORT,
    wssPort: import.meta.env.VITE_REVERB_PORT,
    forceTLS: import.meta.env.VITE_REVERB_SCHEME === "https",
    enabledTransports: ["ws", "wss"],
});

console.log(1);
window.Echo.channel('auction.' + 110 + '.bids').listen(".App\\Events\\BidPlaced", (e) => {
    console.log("BidPlaced Event Data:", e);
});

console.log(2);
window.Echo.private('chat.2').listen(".App\\Events\\MessageCustomEvent", (e) => {
    console.log("Message:", e);
});
window.Echo.private('participant.4170705c4d6f64656c735c55736572.1').listen(".Namu\\WireChat\\Events\\NotifyParticipant", (e) => {
    console.log("Notification:", e);
});