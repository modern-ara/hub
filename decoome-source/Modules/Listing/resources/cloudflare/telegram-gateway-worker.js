/**
 * Deploy this file as a Cloudflare Worker and set TELEGRAM_WORKER_SECRET as a Worker secret.
 * Configure the Worker base URL and the same secret in the social-media settings page.
 */
export default {
    async fetch(request, env) {
        if (request.method !== 'POST') {
            return new Response('Method not allowed.', { status: 405 });
        }

        if (env.TELEGRAM_WORKER_SECRET && request.headers.get('X-Telegram-Worker-Secret') !== env.TELEGRAM_WORKER_SECRET) {
            return new Response('Unauthorized.', { status: 401 });
        }

        const requestUrl = new URL(request.url);
        if (!/^\/bot[^/]+\/[A-Za-z]+$/.test(requestUrl.pathname)) {
            return new Response('Invalid Telegram API path.', { status: 400 });
        }

        const telegramUrl = new URL(`https://api.telegram.org${requestUrl.pathname}${requestUrl.search}`);
        const headers = new Headers();
        const contentType = request.headers.get('Content-Type');
        if (contentType) {
            headers.set('Content-Type', contentType);
        }

        const response = await fetch(telegramUrl, {
            method: 'POST',
            headers,
            body: request.body,
        });

        return new Response(response.body, {
            status: response.status,
            headers: {
                'Content-Type': response.headers.get('Content-Type') || 'application/json; charset=UTF-8',
            },
        });
    },
};
