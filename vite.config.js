import tailwindcss from "@tailwindcss/vite";
import laravel from "laravel-vite-plugin";
import { defineConfig } from "vite";

export default defineConfig({
    plugins: [
        laravel({
            input: ["resources/css/app.css", "resources/js/app.js"],
            ssr: "resources/js/ssr.js",
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        cors: true,
    },
});

// import tailwindcss from "@tailwindcss/vite";
// import laravel from "laravel-vite-plugin";
// import { defineConfig } from "vite";

// export default defineConfig({
//     server: {
//         host: '0.0.0.0',         // Expose to local network
//         port: 5173,
//         origin: 'http://192.168.18.4',  // Match your machine's IP, not 127.0.0.1
//         cors: true,             // Allow CORS
//         hmr: {
//             host: '192.168.18.4',   // Use your IP address
//             port: 5173,
//         },
//     },
//     plugins: [
//         laravel({
//             input: ["resources/css/app.css", "resources/js/app.jsx"],
//             ssr: "resources/js/ssr.jsx",
//             refresh: true,
//         }),
//         tailwindcss(),
//     ]
// });
