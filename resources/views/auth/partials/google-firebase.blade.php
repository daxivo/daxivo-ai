<div class="my-5 flex items-center gap-3 text-xs text-slate-500">
    <span class="h-px flex-1 bg-slate-800"></span>
    <span>OR</span>
    <span class="h-px flex-1 bg-slate-800"></span>
</div>

<div id="firebase-google-error" class="hidden mb-3 rounded-sm border border-rose-500/30 bg-rose-500/10 px-3 py-2 text-xs text-rose-200"></div>

@if(config('daxivo.firebase.api_key'))
    <button type="button" id="firebase-google-btn"
            class="w-full inline-flex items-center justify-center gap-2.5 rounded-sm border border-slate-700 bg-[#0b0f17] px-4 py-2.5 text-sm font-medium text-slate-100 hover:border-slate-500 transition">
        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
            <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/>
            <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24Z"/>
            <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14Z"/>
            <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96Z"/>
        </svg>
        <span>Continue with Google</span>
    </button>

    <script type="module">
        import { initializeApp } from "https://www.gstatic.com/firebasejs/13.5.1/firebase-app.js";
        import { getAuth, GoogleAuthProvider, signInWithPopup } from "https://www.gstatic.com/firebasejs/13.5.1/firebase-auth.js";

        const firebaseConfig = @json(config('daxivo.firebase'));
        const app = initializeApp(firebaseConfig);
        const auth = getAuth(app);
        const provider = new GoogleAuthProvider();
        provider.setCustomParameters({ prompt: 'select_account' });

        const btn = document.getElementById('firebase-google-btn');
        const errBox = document.getElementById('firebase-google-error');

        btn?.addEventListener('click', async () => {
            errBox?.classList.add('hidden');
            btn.disabled = true;
            try {
                const result = await signInWithPopup(auth, provider);
                const idToken = await result.user.getIdToken();

                const res = await fetch(@json(route('auth.firebase.callback')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': @json(csrf_token()),
                    },
                    body: JSON.stringify({ id_token: idToken }),
                });

                const data = await res.json();
                if (!res.ok || !data.redirect) {
                    throw new Error(data.message || 'Google sign-in failed.');
                }
                window.location.href = data.redirect;
            } catch (err) {
                if (errBox) {
                    errBox.textContent = err?.message || 'Google sign-in was cancelled or failed.';
                    errBox.classList.remove('hidden');
                }
                btn.disabled = false;
            }
        });
    </script>
@else
    <a href="{{ route('auth.google') }}"
       class="w-full inline-flex items-center justify-center gap-2.5 rounded-sm border border-slate-700 bg-[#0b0f17] px-4 py-2.5 text-sm font-medium text-slate-100 hover:border-slate-500 transition">
        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
            <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/>
            <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24Z"/>
            <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14Z"/>
            <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96Z"/>
        </svg>
        <span>Continue with Google</span>
    </a>
@endif
