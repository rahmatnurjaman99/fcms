import { defineConfig, loadEnv } from "vite";
import laravel from "laravel-vite-plugin";
import tailwindcss from "@tailwindcss/vite";
import fs from "node:fs";

export default defineConfig(({ mode }) => {
    const env = loadEnv(mode, process.cwd(), "");

    const appUrl = env.APP_URL || "http://localhost";
    let parsedAppUrl;
    try {
        parsedAppUrl = new URL(appUrl);
    } catch (error) {
        parsedAppUrl = new URL("http://localhost");
    }

    const devHost = env.VITE_DEV_SERVER_HOST || "0.0.0.0";
    const devDomain = env.VITE_DEV_SERVER_DOMAIN || parsedAppUrl.hostname;
    const devPort = Number(env.VITE_DEV_SERVER_PORT || 5173);
    const shouldUseHttps = (
        env.VITE_DEV_SERVER_HTTPS ??
        (parsedAppUrl.protocol === "https:" ? "true" : "false")
    )
        .toString()
        .toLowerCase();
    const useHttps = !["0", "false", "off", ""].includes(shouldUseHttps);

    const defaultCertPath = `/data/caddy/certificates/local/${devDomain}/${devDomain}.crt`;
    const defaultKeyPath = `/data/caddy/certificates/local/${devDomain}/${devDomain}.key`;
    const certPath = env.VITE_DEV_SERVER_CERT || defaultCertPath;
    const keyPath = env.VITE_DEV_SERVER_KEY || defaultKeyPath;

    let httpsConfig = useHttps;
    if (useHttps && fs.existsSync(certPath) && fs.existsSync(keyPath)) {
        httpsConfig = {
            cert: fs.readFileSync(certPath),
            key: fs.readFileSync(keyPath),
        };
    }

    const protocol = useHttps ? "https" : "http";
    const hmrProtocol = useHttps ? "wss" : "ws";
    const hmrHost = env.VITE_DEV_SERVER_HMR_HOST || devDomain;
    const origin =
        env.VITE_DEV_SERVER_ORIGIN || `${protocol}://${devDomain}:${devPort}`;

    return {
        plugins: [
            laravel({
                input: [
                    "resources/css/app.css",
                    "resources/js/app.js",
                    "resources/css/filament/admin/theme.css",
                ],
                ssr: "resources/js/ssr.js",
                refresh: true,
            }),
            tailwindcss(),
        ],
        server: {
            host: devHost,
            port: devPort,
            strictPort: true,
            https: httpsConfig,
            hmr: {
                host: hmrHost,
                protocol: hmrProtocol,
                port: devPort,
            },
            origin,
            cors: {
                origin: parsedAppUrl.origin,
                credentials: true,
            },
        },
    };
});
