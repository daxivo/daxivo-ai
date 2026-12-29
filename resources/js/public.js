import { createApp } from 'vue';

// Header, Theme Switch, Mega Menu & Mobile Drawer
const headerEl = document.getElementById('daxivo-header-app');
if (headerEl) {
    createApp({
        data() {
            return {
                themeMode: localStorage.getItem('daxivo-theme') || 'dark',
                openMega: null,
                mobileOpen: false,
            };
        },
        mounted() {
            this.applyTheme(this.themeMode);
            document.addEventListener('click', this.handleOutsideClick);
            document.addEventListener('keydown', this.handleEscape);
        },
        beforeUnmount() {
            document.removeEventListener('click', this.handleOutsideClick);
            document.removeEventListener('keydown', this.handleEscape);
        },
        methods: {
            setTheme(mode) {
                this.themeMode = mode;
                localStorage.setItem('daxivo-theme', mode);
                this.applyTheme(mode);
            },
            applyTheme(mode) {
                const isDark =
                    mode === 'dark' ||
                    (mode === 'auto' && window.matchMedia('(prefers-color-scheme: dark)').matches);
                document.documentElement.classList.toggle('dark', isDark);
            },
            toggleMega(name) {
                this.openMega = this.openMega === name ? null : name;
            },
            handleOutsideClick(e) {
                if (!e.target.closest('header')) {
                    this.openMega = null;
                }
            },
            handleEscape(e) {
                if (e.key === 'Escape') {
                    this.openMega = null;
                    this.mobileOpen = false;
                }
            },
        },
    }).mount('#daxivo-header-app');
}

// Home 6-product tabs
const homeTabsEl = document.getElementById('daxivo-home-tabs');
if (homeTabsEl) {
    createApp({
        data() {
            return {
                activeProductTab: 'api-portfolio',
            };
        },
    }).mount('#daxivo-home-tabs');
}

// NIM Endpoint Explorer Vue app (/nim-demo)
const nimEl = document.getElementById('daxivo-nim-app');
if (nimEl) {
    createApp({
        data() {
            return {
                currentEndpoint: 'chat',
                currentLang: 'curl',
                showResponse: false,
                versionNote: '',
                endpoints: {
                    chat: {
                        label: 'Chat completions',
                        method: 'POST',
                        path: '/v1/chat/completions',
                        summary: 'Create a chat completion using a packaged NIM inference model.',
                        parameters: [
                            { name: 'model', location: 'body', type: 'string', required: 'Yes', desc: 'Model identifier served by the NIM container' },
                            { name: 'messages', location: 'body', type: 'array', required: 'Yes', desc: 'Ordered list of role/content message objects' },
                            { name: 'max_tokens', location: 'body', type: 'integer', required: 'No', desc: 'Maximum tokens to generate in the response' },
                            { name: 'temperature', location: 'body', type: 'number', required: 'No', desc: 'Sampling temperature between 0 and 2' },
                        ],
                        requests: {
                            curl: `curl -X POST "https://nim-host.example.internal/v1/chat/completions" \\\n  -H "Content-Type: application/json" \\\n  -H "Authorization: Bearer <TOKEN_REFERENCE>" \\\n  -d '{\n    "model": "meta/llama-3.1-8b-instruct",\n    "messages": [{"role": "user", "content": "Summarize API versioning."}],\n    "max_tokens": 128\n  }'`,
                            php: `$response = Http::withToken($tokenReference)\n    ->post('https://nim-host.example.internal/v1/chat/completions', [\n        'model' => 'meta/llama-3.1-8b-instruct',\n        'messages' => [['role' => 'user', 'content' => 'Summarize API versioning.']],\n        'max_tokens' => 128,\n    ]);`,
                            python: `import requests\n\nresp = requests.post(\n    "https://nim-host.example.internal/v1/chat/completions",\n    headers={"Authorization": f"Bearer {token_reference}"},\n    json={\n        "model": "meta/llama-3.1-8b-instruct",\n        "messages": [{"role": "user", "content": "Summarize API versioning."}],\n        "max_tokens": 128,\n    },\n)`,
                        },
                        response: {
                            id: 'chatcmpl-demo-001',
                            object: 'chat.completion',
                            model: 'meta/llama-3.1-8b-instruct',
                            choices: [
                                {
                                    index: 0,
                                    message: {
                                        role: 'assistant',
                                        content: 'API versioning tracks changes across releases so consumers can migrate safely.',
                                    },
                                    finish_reason: 'stop',
                                },
                            ],
                        },
                    },
                    embeddings: {
                        label: 'Embeddings',
                        method: 'POST',
                        path: '/v1/embeddings',
                        summary: 'Generate vector embeddings for input text.',
                        parameters: [
                            { name: 'model', location: 'body', type: 'string', required: 'Yes', desc: 'Embedding model identifier' },
                            { name: 'input', location: 'body', type: 'string | array', required: 'Yes', desc: 'Text string or array of strings to embed' },
                            { name: 'encoding_format', location: 'body', type: 'string', required: 'No', desc: 'Output format (float or base64)' },
                        ],
                        requests: {
                            curl: `curl -X POST "https://nim-host.example.internal/v1/embeddings" \\\n  -H "Content-Type: application/json" \\\n  -H "Authorization: Bearer <TOKEN_REFERENCE>" \\\n  -d '{\n    "model": "nvidia/nv-embedqa-e5-v5",\n    "input": "Document endpoint parameters before release."\n  }'`,
                            php: `$response = Http::withToken($tokenReference)\n    ->post('https://nim-host.example.internal/v1/embeddings', [\n        'model' => 'nvidia/nv-embedqa-e5-v5',\n        'input' => 'Document endpoint parameters before release.',\n    ]);`,
                            python: `import requests\n\nresp = requests.post(\n    "https://nim-host.example.internal/v1/embeddings",\n    headers={"Authorization": f"Bearer {token_reference}"},\n    json={\n        "model": "nvidia/nv-embedqa-e5-v5",\n        "input": "Document endpoint parameters before release.",\n    },\n)`,
                        },
                        response: {
                            object: 'list',
                            model: 'nvidia/nv-embedqa-e5-v5',
                            data: [
                                {
                                    object: 'embedding',
                                    index: 0,
                                    embedding: [0.0142, -0.0281, 0.0094, '...'],
                                },
                            ],
                        },
                    },
                    models: {
                        label: 'List models',
                        method: 'GET',
                        path: '/v1/models',
                        summary: 'List models currently exposed by the NIM instance.',
                        parameters: [],
                        requests: {
                            curl: `curl -X GET "https://nim-host.example.internal/v1/models" \\\n  -H "Authorization: Bearer <TOKEN_REFERENCE>"`,
                            php: `$response = Http::withToken($tokenReference)\n    ->get('https://nim-host.example.internal/v1/models');`,
                            python: `import requests\n\nresp = requests.get(\n    "https://nim-host.example.internal/v1/models",\n    headers={"Authorization": f"Bearer {token_reference}"},\n)`,
                        },
                        response: {
                            object: 'list',
                            data: [
                                { id: 'meta/llama-3.1-8b-instruct', object: 'model', owned_by: 'nim-instance' },
                            ],
                        },
                    },
                },
            };
        },
        computed: {
            activeEndpoint() {
                return this.endpoints[this.currentEndpoint];
            },
            formattedResponse() {
                return JSON.stringify(this.activeEndpoint.response, null, 2);
            },
        },
        methods: {
            selectEndpoint(key) {
                this.currentEndpoint = key;
                this.showResponse = false;
                this.versionNote = '';
            },
            saveVersion() {
                this.versionNote = `Browser-only note: Saved "${this.activeEndpoint.method} ${this.activeEndpoint.path}" as version 1.1 draft (not persisted to a server).`;
            },
        },
    }).mount('#daxivo-nim-app');
}

import lottie from 'lottie-web';

// Home & Plans FAQ Accordion (Vue.js)
document.querySelectorAll('[data-vue-faq]').forEach((el) => {
    createApp({
        data() {
            return {
                openFaq: 0,
            };
        },
        methods: {
            toggle(idx) {
                this.openFaq = this.openFaq === idx ? null : idx;
            },
        },
    }).mount(el);
});

// Self-contained Lottie vector animation (AI API Governance Pulse)
const daxivoLottieData = {
    v: '5.7.4',
    fr: 30,
    ip: 0,
    op: 90,
    w: 240,
    h: 160,
    nm: 'Daxivo AI Node Pulse',
    ddd: 0,
    assets: [],
    layers: [
        {
            ddd: 0,
            ind: 1,
            ty: 4,
            nm: 'OuterRing',
            sr: 1,
            ks: {
                o: { a: 1, k: [{ t: 0, s: [20], e: [80] }, { t: 45, s: [80], e: [20] }, { t: 90, s: [20] }] },
                s: { a: 1, k: [{ t: 0, s: [85, 85, 100], e: [110, 110, 100] }, { t: 45, s: [110, 110, 100], e: [85, 85, 100] }, { t: 90, s: [85, 85, 100] }] },
                p: { a: 0, k: [120, 80, 0] },
            },
            shapes: [
                { ty: 'el', p: { a: 0, k: [0, 0] }, s: { a: 0, k: [96, 96] } },
                { ty: 'st', c: { a: 0, k: [0.23, 0.51, 0.96, 1] }, w: { a: 0, k: 2 } },
            ],
            ip: 0,
            op: 90,
            st: 0,
        },
        {
            ddd: 0,
            ind: 2,
            ty: 4,
            nm: 'InnerRing',
            sr: 1,
            ks: {
                o: { a: 0, k: 95 },
                r: { a: 1, k: [{ t: 0, s: [0], e: [360] }, { t: 90, s: [360] }] },
                p: { a: 0, k: [120, 80, 0] },
            },
            shapes: [
                { ty: 'rc', p: { a: 0, k: [0, 0] }, s: { a: 0, k: [48, 48] }, r: { a: 0, k: 8 } },
                { ty: 'st', c: { a: 0, k: [0.38, 0.65, 0.98, 1] }, w: { a: 0, k: 2 } },
            ],
            ip: 0,
            op: 90,
            st: 0,
        },
        {
            ddd: 0,
            ind: 3,
            ty: 4,
            nm: 'CenterCore',
            sr: 1,
            ks: {
                o: { a: 0, k: 100 },
                s: { a: 1, k: [{ t: 0, s: [90, 90, 100], e: [115, 115, 100] }, { t: 45, s: [115, 115, 100], e: [90, 90, 100] }, { t: 90, s: [90, 90, 100] }] },
                p: { a: 0, k: [120, 80, 0] },
            },
            shapes: [
                { ty: 'el', p: { a: 0, k: [0, 0] }, s: { a: 0, k: [18, 18] } },
                { ty: 'fl', c: { a: 0, k: [0.15, 0.39, 0.92, 1] } },
            ],
            ip: 0,
            op: 90,
            st: 0,
        },
    ],
};

document.querySelectorAll('[data-lottie]').forEach((container) => {
    lottie.loadAnimation({
        container,
        renderer: 'svg',
        loop: true,
        autoplay: true,
        animationData: daxivoLottieData,
    });
});

// Cookie / GDPR Banner & AI Support Chatbot (Vue.js)
const floatingEl = document.getElementById('daxivo-floating-ui');
if (floatingEl) {
    createApp({
        data() {
            return {
                gdprAccepted: Boolean(localStorage.getItem('daxivo-gdpr-consent')),
                chatOpen: false,
                chatInput: '',
                messages: [
                    {
                        sender: 'bot',
                        text: 'Hello! I am the Daxivo Assistant. Ask me about Daxivo API Nexus, Daxivo Console, user roles, or pricing plans.',
                    },
                ],
            };
        },
        methods: {
            acceptGdpr(choice) {
                localStorage.setItem('daxivo-gdpr-consent', choice);
                this.gdprAccepted = true;
            },
            askQuick(topic) {
                this.chatInput = topic;
                this.sendChat();
            },
            sendChat() {
                const q = this.chatInput.trim();
                if (!q) return;
                this.messages.push({ sender: 'user', text: q });
                this.chatInput = '';

                const lower = q.toLowerCase();
                let reply = 'Daxivo API Nexus helps teams organize APIs, endpoint docs, versions, integrations, and release approvals in Daxivo Console. You can request a walkthrough at /contact.';
                if (lower.includes('console') || lower.includes('login') || lower.includes('dashboard')) {
                    reply = 'Daxivo Console is our workspace dashboard (/login). It includes API Portfolio, Endpoints, Specifications, Versions, Integrations, Testing & Releases, and Usage Reports with 5 role policies.';
                } else if (lower.includes('price') || lower.includes('plan') || lower.includes('cost')) {
                    reply = 'We offer Starter, Team, and Enterprise plans (/plans) tailored to your API count and team size. Visit /plans to compare tiers or request a demo.';
                } else if (lower.includes('nim') || lower.includes('nvidia') || lower.includes('demo')) {
                    reply = 'You can try the simulated Daxivo Endpoint Explorer at /nim-demo to see how inference endpoints, parameters, and versions are documented.';
                } else if (lower.includes('security') || lower.includes('role') || lower.includes('secret')) {
                    reply = 'Daxivo Console enforces 5 roles (Administrator, API Manager, Developer, Reviewer, Read-only), encrypts authentication configs at rest, and logs all actions in an immutable audit trail.';
                }

                setTimeout(() => {
                    this.messages.push({ sender: 'bot', text: reply });
                }, 150);
            },
        },
    }).mount('#daxivo-floating-ui');
}
