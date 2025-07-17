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

// window.Echo.channel('auction.' + 4 + '.bids').listen(".App\\Events\\BidPlaced", (e) => {
//     console.log("BidPlaced Event Data:", e);
// });

console.log(1);
// window.Echo.private("chat.1").listen(
//     ".App\\Events\\MessageCustomEvent",
//     (e) => {
//         console.log("Message:", e.message);
//     }
// );
// Echo.channel(`chat.1`).listen("MessageCustomEvent", (e) => {
//     console.log("Received:", e);
// });

// window.Echo.private(`conversation.1`).listen(
//     ".Namu\\WireChat\\Events\\MessageCreated",
//     (e) => {
//         console.log("Message Body:", e.message);
//     }
// );
