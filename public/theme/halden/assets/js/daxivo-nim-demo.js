(function () {
    const endpoints = {
        chat: {
            method: 'POST',
            path: '/v1/chat/completions',
            summary: 'Create a chat completion using a packaged NIM inference model.',
            parameters: [
                { name: 'model', location: 'body', type: 'string', required: 'Yes', desc: 'Model identifier served by the NIM container' },
                { name: 'messages', location: 'body', type: 'array', required: 'Yes', desc: 'Ordered list of role/content message objects' },
                { name: 'max_tokens', location: 'body', type: 'integer', required: 'No', desc: 'Maximum tokens to generate in the response' },
                { name: 'temperature', location: 'body', type: 'number', required: 'No', desc: 'Sampling temperature between 0 and 2' }
            ],
            requests: {
                curl: `curl -X POST "https://nim-host.example.internal/v1/chat/completions" \\\n  -H "Content-Type: application/json" \\\n  -H "Authorization: Bearer <TOKEN_REFERENCE>" \\\n  -d '{\n    "model": "meta/llama-3.1-8b-instruct",\n    "messages": [{"role": "user", "content": "Summarize API versioning."}],\n    "max_tokens": 128\n  }'`,
                php: `$response = Http::withToken($tokenReference)\n    ->post('https://nim-host.example.internal/v1/chat/completions', [\n        'model' => 'meta/llama-3.1-8b-instruct',\n        'messages' => [['role' => 'user', 'content' => 'Summarize API versioning.']],\n        'max_tokens' => 128,\n    ]);`,
                python: `import requests\n\nresp = requests.post(\n    "https://nim-host.example.internal/v1/chat/completions",\n    headers={"Authorization": f"Bearer {token_reference}"},\n    json={\n        "model": "meta/llama-3.1-8b-instruct",\n        "messages": [{"role": "user", "content": "Summarize API versioning."}],\n        "max_tokens": 128,\n    },\n)`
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
                            content: 'API versioning tracks changes across releases so consumers can migrate safely.'
                        },
                        finish_reason: 'stop'
                    }
                ]
            }
        },
        embeddings: {
            method: 'POST',
            path: '/v1/embeddings',
            summary: 'Generate vector embeddings for input text.',
            parameters: [
                { name: 'model', location: 'body', type: 'string', required: 'Yes', desc: 'Embedding model identifier' },
                { name: 'input', location: 'body', type: 'string | array', required: 'Yes', desc: 'Text string or array of strings to embed' },
                { name: 'encoding_format', location: 'body', type: 'string', required: 'No', desc: 'Output format (float or base64)' }
            ],
            requests: {
                curl: `curl -X POST "https://nim-host.example.internal/v1/embeddings" \\\n  -H "Content-Type: application/json" \\\n  -H "Authorization: Bearer <TOKEN_REFERENCE>" \\\n  -d '{\n    "model": "nvidia/nv-embedqa-e5-v5",\n    "input": "Document endpoint parameters before release."\n  }'`,
                php: `$response = Http::withToken($tokenReference)\n    ->post('https://nim-host.example.internal/v1/embeddings', [\n        'model' => 'nvidia/nv-embedqa-e5-v5',\n        'input' => 'Document endpoint parameters before release.',\n    ]);`,
                python: `import requests\n\nresp = requests.post(\n    "https://nim-host.example.internal/v1/embeddings",\n    headers={"Authorization": f"Bearer {token_reference}"},\n    json={\n        "model": "nvidia/nv-embedqa-e5-v5",\n        "input": "Document endpoint parameters before release.",\n    },\n)`
            },
            response: {
                object: 'list',
                model: 'nvidia/nv-embedqa-e5-v5',
                data: [
                    {
                        object: 'embedding',
                        index: 0,
                        embedding: [0.0142, -0.0281, 0.0094, '...']
                    }
                ]
            }
        },
        models: {
            method: 'GET',
            path: '/v1/models',
            summary: 'List models currently exposed by the NIM instance.',
            parameters: [],
            requests: {
                curl: `curl -X GET "https://nim-host.example.internal/v1/models" \\\n  -H "Authorization: Bearer <TOKEN_REFERENCE>"`,
                php: `$response = Http::withToken($tokenReference)\n    ->get('https://nim-host.example.internal/v1/models');`,
                python: `import requests\n\nresp = requests.get(\n    "https://nim-host.example.internal/v1/models",\n    headers={"Authorization": f"Bearer {token_reference}"},\n)`
            },
            response: {
                object: 'list',
                data: [
                    { id: 'meta/llama-3.1-8b-instruct', object: 'model', owned_by: 'nim-instance' }
                ]
            }
        }
    };

    let currentEndpoint = 'chat';
    let currentLang = 'curl';

    const methodEl = document.getElementById('nim-method');
    const pathEl = document.getElementById('nim-path');
    const summaryEl = document.getElementById('nim-summary');
    const paramsEl = document.getElementById('nim-params');
    const codeEl = document.getElementById('nim-code');
    const responseWrap = document.getElementById('nim-response-wrap');
    const responseEl = document.getElementById('nim-response');
    const versionNote = document.getElementById('nim-version-note');

    function render() {
        const ep = endpoints[currentEndpoint];
        methodEl.textContent = ep.method;
        pathEl.textContent = ep.path;
        summaryEl.textContent = ep.summary;
        codeEl.textContent = ep.requests[currentLang];

        if (ep.parameters.length === 0) {
            paramsEl.innerHTML = '<tr><td colspan="5" class="px-3 py-3 text-text-muted">No parameters required.</td></tr>';
        } else {
            paramsEl.innerHTML = ep.parameters.map(function (p) {
                return '<tr class="border-t border-border">' +
                    '<td class="px-3 py-2 font-mono text-xs">' + p.name + '</td>' +
                    '<td class="px-3 py-2 text-xs">' + p.location + '</td>' +
                    '<td class="px-3 py-2 text-xs">' + p.type + '</td>' +
                    '<td class="px-3 py-2 text-xs">' + p.required + '</td>' +
                    '<td class="px-3 py-2 text-xs text-text-muted">' + p.desc + '</td>' +
                    '</tr>';
            }).join('');
        }
        responseWrap.hidden = true;
    }

    document.querySelectorAll('[data-nim-ep]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            currentEndpoint = btn.getAttribute('data-nim-ep');
            document.querySelectorAll('[data-nim-ep]').forEach(function (b) {
                var active = b.getAttribute('data-nim-ep') === currentEndpoint;
                b.className = active ? 'px-3 py-2 text-sm border bg-accent text-on-accent border-accent' : 'px-3 py-2 text-sm border bg-bg text-text border-border';
            });
            render();
        });
    });

    document.querySelectorAll('[data-nim-lang]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            currentLang = btn.getAttribute('data-nim-lang');
            document.querySelectorAll('[data-nim-lang]').forEach(function (b) {
                var active = b.getAttribute('data-nim-lang') === currentLang;
                b.className = active ? 'px-3 py-1 text-xs border bg-text text-bg border-text' : 'px-3 py-1 text-xs border bg-bg text-text border-border';
            });
            codeEl.textContent = endpoints[currentEndpoint].requests[currentLang];
        });
    });

    document.getElementById('nim-show-response').addEventListener('click', function () {
        responseEl.textContent = JSON.stringify(endpoints[currentEndpoint].response, null, 2);
        responseWrap.hidden = false;
    });

    document.getElementById('nim-save-version').addEventListener('click', function () {
        var ep = endpoints[currentEndpoint];
        versionNote.textContent = 'Browser-only note: Saved "' + ep.method + ' ' + ep.path + '" as version 1.1 draft (not persisted to a server).';
        versionNote.hidden = false;
    });

    render();
})();
