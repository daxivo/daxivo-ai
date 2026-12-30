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
                environment: 'production',
                showResponse: true,
                copied: false,
                versionNote: '',
                endpoints: {
                    chat: {
                        label: 'Chat Completions',
                        method: 'POST',
                        path: '/v1/chat/completions',
                        version: 'v2.1 · Active',
                        sla: 'P95 < 420 ms',
                        authPolicy: 'Bearer Token (AES-256 Ref)',
                        summary: 'Execute low-latency conversational inference against a containerized NIM language model with deterministic schema governance.',
                        metrics: [
                            { label: 'HTTP Status', value: '200 OK' },
                            { label: 'Model', value: 'meta/llama-3.1-8b-instruct' },
                            { label: 'Token Budget', value: '128 max_tokens' },
                            { label: 'Audit Policy', value: 'Logged & Masked' },
                        ],
                        checklist: [
                            'OpenAPI 3.1 request/response schema validated',
                            'Encrypted token reference bound to Production environment',
                            'Reviewer sign-off recorded in workspace audit trail',
                        ],
                        parameters: [
                            { name: 'model', location: 'body', type: 'string', required: 'Yes', desc: 'Containerized NIM model identifier (e.g. meta/llama-3.1-8b-instruct)' },
                            { name: 'messages', location: 'body', type: 'array', required: 'Yes', desc: 'Ordered role/content conversation turns with system & user prompts' },
                            { name: 'max_tokens', location: 'body', type: 'integer', required: 'No', desc: 'Upper bound on generated completion tokens per request' },
                            { name: 'temperature', location: 'body', type: 'number', required: 'No', desc: 'Sampling temperature in [0.0, 2.0] for deterministic vs creative output' },
                        ],
                        requests: {
                            curl: `curl -X POST "https://nim.daxivo.internal/v1/chat/completions" \\\n  -H "Content-Type: application/json" \\\n  -H "Authorization: Bearer <SECRET_REF_PROD>" \\\n  -d '{\n    "model": "meta/llama-3.1-8b-instruct",\n    "messages": [{"role": "user", "content": "Summarize API release readiness."}],\n    "max_tokens": 128\n  }'`,
                            php: `$response = Http::withToken(config('services.nim.secret_ref'))\n    ->post('https://nim.daxivo.internal/v1/chat/completions', [\n        'model' => 'meta/llama-3.1-8b-instruct',\n        'messages' => [['role' => 'user', 'content' => 'Summarize API release readiness.']],\n        'max_tokens' => 128,\n    ]);`,
                            python: `import requests\n\nresp = requests.post(\n    "https://nim.daxivo.internal/v1/chat/completions",\n    headers={"Authorization": f"Bearer {secret_ref}"},\n    json={\n        "model": "meta/llama-3.1-8b-instruct",\n        "messages": [{"role": "user", "content": "Summarize API release readiness."}],\n        "max_tokens": 128,\n    },\n)`,
                        },
                        response: {
                            id: 'chatcmpl-9a4f8c21',
                            object: 'chat.completion',
                            model: 'meta/llama-3.1-8b-instruct',
                            usage: { prompt_tokens: 18, completion_tokens: 24, total_tokens: 42 },
                            choices: [
                                {
                                    index: 0,
                                    message: {
                                        role: 'assistant',
                                        content: 'All endpoint contracts, encrypted auth references, and reviewer sign-offs are verified for v2.1 release.',
                                    },
                                    finish_reason: 'stop',
                                },
                            ],
                        },
                    },
                    embeddings: {
                        label: 'Vector Embeddings',
                        method: 'POST',
                        path: '/v1/embeddings',
                        version: 'v1.4 · Active',
                        sla: 'P95 < 95 ms',
                        authPolicy: 'Bearer Token (AES-256 Ref)',
                        summary: 'Generate dense semantic vector embeddings for RAG indexing, similarity search, and enterprise knowledge retrieval.',
                        metrics: [
                            { label: 'HTTP Status', value: '200 OK' },
                            { label: 'Model', value: 'nvidia/nv-embedqa-e5-v5' },
                            { label: 'Dimensions', value: '1024-dim float' },
                            { label: 'Audit Policy', value: 'Logged & Masked' },
                        ],
                        checklist: [
                            'Batch input payload size limits enforced',
                            'Encoding format verified for downstream vector store',
                            'Staging & Production parity test results attached',
                        ],
                        parameters: [
                            { name: 'model', location: 'body', type: 'string', required: 'Yes', desc: 'Embedding model identifier served by the NIM runtime' },
                            { name: 'input', location: 'body', type: 'string | array', required: 'Yes', desc: 'Single text passage or batch array of passages to vectorize' },
                            { name: 'encoding_format', location: 'body', type: 'string', required: 'No', desc: 'Vector encoding output (float or base64)' },
                        ],
                        requests: {
                            curl: `curl -X POST "https://nim.daxivo.internal/v1/embeddings" \\\n  -H "Content-Type: application/json" \\\n  -H "Authorization: Bearer <SECRET_REF_PROD>" \\\n  -d '{\n    "model": "nvidia/nv-embedqa-e5-v5",\n    "input": "Enforce endpoint governance before production rollout."\n  }'`,
                            php: `$response = Http::withToken(config('services.nim.secret_ref'))\n    ->post('https://nim.daxivo.internal/v1/embeddings', [\n        'model' => 'nvidia/nv-embedqa-e5-v5',\n        'input' => 'Enforce endpoint governance before production rollout.',\n    ]);`,
                            python: `import requests\n\nresp = requests.post(\n    "https://nim.daxivo.internal/v1/embeddings",\n    headers={"Authorization": f"Bearer {secret_ref}"},\n    json={\n        "model": "nvidia/nv-embedqa-e5-v5",\n        "input": "Enforce endpoint governance before production rollout.",\n    },\n)`,
                        },
                        response: {
                            object: 'list',
                            model: 'nvidia/nv-embedqa-e5-v5',
                            usage: { prompt_tokens: 11, total_tokens: 11 },
                            data: [
                                {
                                    object: 'embedding',
                                    index: 0,
                                    dimensions: 1024,
                                    embedding: [0.0142, -0.0281, 0.0094, 0.0317],
                                },
                            ],
                        },
                    },
                    models: {
                        label: 'Model Registry',
                        method: 'GET',
                        path: '/v1/models',
                        version: 'v1.0 · Active',
                        sla: 'P95 < 40 ms',
                        authPolicy: 'Bearer Token (Read-Only)',
                        summary: 'Inspect active inference models, readiness states, and ownership metadata exposed by your NIM deployment.',
                        metrics: [
                            { label: 'HTTP Status', value: '200 OK' },
                            { label: 'Active Models', value: '2 Ready' },
                            { label: 'Auth Scope', value: 'Read-Only Ref' },
                            { label: 'Audit Policy', value: 'Logged & Masked' },
                        ],
                        checklist: [
                            'Read-only credential scope verified',
                            'Deprecation schedule linked to portfolio inventory',
                            'Automated health & inventory sync documented',
                        ],
                        parameters: [],
                        requests: {
                            curl: `curl -X GET "https://nim.daxivo.internal/v1/models" \\\n  -H "Authorization: Bearer <SECRET_REF_PROD>"`,
                            php: `$response = Http::withToken(config('services.nim.secret_ref'))\n    ->get('https://nim.daxivo.internal/v1/models');`,
                            python: `import requests\n\nresp = requests.get(\n    "https://nim.daxivo.internal/v1/models",\n    headers={"Authorization": f"Bearer {secret_ref}"},\n)`,
                        },
                        response: {
                            object: 'list',
                            data: [
                                { id: 'meta/llama-3.1-8b-instruct', object: 'model', status: 'active', owner: 'platform-ai' },
                                { id: 'nvidia/nv-embedqa-e5-v5', object: 'model', status: 'active', owner: 'search-core' },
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
            formattedRequest() {
                const raw = this.activeEndpoint.requests[this.currentLang];
                return this.environment === 'staging'
                    ? raw.replaceAll('nim.daxivo.internal', 'nim-staging.daxivo.internal').replaceAll('SECRET_REF_PROD', 'SECRET_REF_STAGING')
                    : raw;
            },
            formattedResponse() {
                return JSON.stringify(this.activeEndpoint.response, null, 2);
            },
        },
        methods: {
            selectEndpoint(key) {
                this.currentEndpoint = key;
                this.showResponse = true;
                this.versionNote = '';
                this.copied = false;
            },
            copyRequest() {
                if (navigator.clipboard?.writeText) {
                    navigator.clipboard.writeText(this.formattedRequest);
                    this.copied = true;
                    setTimeout(() => { this.copied = false; }, 1800);
                }
            },
            saveVersion() {
                this.versionNote = `Release candidate staged: ${this.activeEndpoint.method} ${this.activeEndpoint.path} (${this.environment}) passed schema, auth masking, and readiness verification.`;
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
