<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class PublicSiteController extends Controller
{
    public function home(): View
    {
        return view('public.home');
    }

    public function platform(): View
    {
        return view('public.platform');
    }

    public function security(): View
    {
        return view('public.security');
    }

    public function products(): View
    {
        return view('public.products', [
            'products' => $this->productCatalog(),
        ]);
    }

    public function product(string $slug): RedirectResponse
    {
        $products = $this->productCatalog();
        abort_unless(isset($products[$slug]), 404);

        return redirect()->to(route('products.index') . '#' . $slug);
    }

    private function productCatalog(): array
    {
        return [
            'api-portfolio' => [
                'title' => 'API Portfolio',
                'headline' => 'Know which APIs you have',
                'summary' => 'Register every internal and partner API in one inventory with owner, category, base URL reference, and lifecycle status.',
                'capabilities' => [
                    ['title' => 'Central registration', 'body' => 'Record API name, category, owning team member, and base URL reference in a single workspace record.'],
                    ['title' => 'Lifecycle status tracking', 'body' => 'Mark each API as draft, active, deprecated, or archived so teams know what is safe to integrate.'],
                    ['title' => 'Workspace isolation', 'body' => 'Group APIs by workspace, project, and service with role-based permissions for edits and archival.'],
                ],
                'screen' => 'APIs Inventory',
            ],
            'endpoint-documentation' => [
                'title' => 'Endpoint Documentation',
                'headline' => 'One place for every endpoint',
                'summary' => 'Document HTTP methods, paths, parameters, authentication requirements, request/response examples, and specification files.',
                'capabilities' => [
                    ['title' => 'Structured endpoint records', 'body' => 'Store method, path, summary, parameters (query, path, header, body), and example payloads.'],
                    ['title' => 'Authentication requirements', 'body' => 'Document whether an endpoint uses bearer tokens, API keys, OAuth2, or basic credentials, with encrypted secret references.'],
                    ['title' => 'Specification files', 'body' => 'Attach JSON, YAML, PDF, or Markdown specification files in private storage with controlled download.'],
                ],
                'screen' => 'Endpoint Documentation',
            ],
            'versions' => [
                'title' => 'Versions',
                'headline' => 'See what changed and when',
                'summary' => 'Maintain version history, release notes, compatibility notes, and deprecation timelines for every API.',
                'capabilities' => [
                    ['title' => 'Version timeline', 'body' => 'Track draft, active, deprecated, and retired versions per API with release dates.'],
                    ['title' => 'Compatibility & release notes', 'body' => 'Document breaking changes, migration guidance, and compatibility expectations alongside each version.'],
                    ['title' => 'Change log history', 'body' => 'Keep an explicit log of added, changed, deprecated, or removed behavior linked to releases.'],
                ],
                'screen' => 'Version History',
            ],
            'integrations' => [
                'title' => 'Integrations',
                'headline' => 'Keep integration work on track',
                'summary' => 'Coordinate integration projects with clear objectives, participating APIs, assigned members, priority, target dates, and tasks.',
                'capabilities' => [
                    ['title' => 'Integration projects', 'body' => 'Define the objective, priority, target date, and participating APIs for each integration initiative.'],
                    ['title' => 'Member assignment', 'body' => 'Assign owners and contributors from your workspace so responsibilities are clear.'],
                    ['title' => 'Task tracking', 'body' => 'Break integration work into tasks with status, priority, assignee, and due dates.'],
                ],
                'screen' => 'Integration Projects',
            ],
            'testing-releases' => [
                'title' => 'Testing & Releases',
                'headline' => 'Release with a record behind it',
                'summary' => 'Record test cases, user-entered test results, open issues, readiness checklists, and reviewer approvals.',
                'capabilities' => [
                    ['title' => 'Test cases & results', 'body' => 'Write preconditions, steps, and expected results, then log pass, fail, blocked, or skipped outcomes per environment.'],
                    ['title' => 'Issue tracking', 'body' => 'Log defects or documentation gaps with severity and status linked to APIs and test results.'],
                    ['title' => 'Reviewer sign-off', 'body' => 'Submit releases with a readiness checklist for explicit approval or rejection by a Reviewer or API Manager.'],
                ],
                'screen' => 'Releases & Readiness',
            ],
            'reports' => [
                'title' => 'Reports',
                'headline' => 'Summaries from your own records',
                'summary' => 'Review portfolio counts, lifecycle status splits, and uploaded or manually entered usage, response time, and error summaries.',
                'capabilities' => [
                    ['title' => 'Portfolio counts', 'body' => 'See total APIs, endpoints, versions, and open tasks across your active workspace.'],
                    ['title' => 'Manual & CSV usage data', 'body' => 'Enter usage figures manually or import validated CSV files with request counts, error counts, and response times.'],
                    ['title' => 'CSV export', 'body' => 'Export recorded usage and error summaries to CSV for stakeholder reporting.'],
                ],
                'screen' => 'Usage & Reports',
            ],
        ];
    }

    public function useCase(string $slug): View
    {
        $useCases = [
            'api-developers' => [
                'title' => 'API Developers',
                'headline' => 'Keep endpoint contracts, specs, and version notes aligned',
                'summary' => 'Eliminate stale wikis and mismatched payloads by documenting every endpoint, parameter, and version change in Daxivo Console.',
                'problem' => 'Endpoint paths, example payloads, and breaking version changes often end up scattered across chat threads, pull requests, and local files.',
                'solution' => 'Daxivo Console gives developers a single structured record for every endpoint, parameter, OpenAPI/YAML specification file, and user-entered test result.',
                'outcomes' => [
                    ['title' => 'Structured Endpoint Specs', 'body' => 'Record HTTP methods, paths, query/header/body parameters, and example responses in one place.'],
                    ['title' => 'Private Spec Versioning', 'body' => 'Attach JSON, YAML, PDF, or Markdown specifications directly to each API version.'],
                    ['title' => 'Clear Deprecation Notes', 'body' => 'Publish compatibility guidance and deprecation timelines before retiring older endpoints.'],
                ],
                'modules' => ['Endpoint Documentation', 'Versions', 'Testing & Releases'],
            ],
            'integration-engineers' => [
                'title' => 'Integration Engineers',
                'headline' => 'Coordinate multi-API integrations with clear ownership',
                'summary' => 'Deliver partner and internal system integrations on schedule with shared project objectives, tasks, and issue tracking.',
                'problem' => 'Cross-system integrations stall when participating APIs, open issues, and target dates live in disconnected spreadsheets and issue trackers.',
                'solution' => 'Group participating APIs into an Integration Project inside Daxivo Console, assign tasks to team members, and track defects through to release sign-off.',
                'outcomes' => [
                    ['title' => 'Unified Project Scope', 'body' => 'Link all participating APIs, owners, priority levels, and target dates in one project view.'],
                    ['title' => 'Task & Issue Traceability', 'body' => 'Track integration tasks and link defects directly to test results and affected endpoints.'],
                    ['title' => 'Faster Partner Onboarding', 'body' => 'Share accurate endpoint contracts and authentication requirements without back-and-forth emails.'],
                ],
                'modules' => ['Integrations', 'Testing & Releases', 'API Portfolio'],
            ],
            'platform-teams' => [
                'title' => 'Platform Teams',
                'headline' => 'Maintain governance across workspaces and environments',
                'summary' => 'Eliminate shadow APIs and enforce consistent access policies, encrypted secret references, and audit trails across every squad.',
                'problem' => 'Platform teams need to know which APIs exist, who owns them, and which versions are deprecated without chasing every engineering squad.',
                'solution' => 'Daxivo Console enforces 5-role authorization policies, isolates records per workspace, and maintains an immutable audit log of every change.',
                'outcomes' => [
                    ['title' => 'Zero Shadow APIs', 'body' => 'Maintain a complete, searchable portfolio across Development, Staging, Sandbox, and Production environments.'],
                    ['title' => 'Policy-Enforced Access', 'body' => 'Separate Administrator, API Manager, Developer, Reviewer, and Read-only responsibilities.'],
                    ['title' => 'Executive Usage Summaries', 'body' => 'Aggregate manually entered or CSV-imported request counts, error rates, and response times.'],
                ],
                'modules' => ['API Portfolio', 'Reports', 'Security & Governance'],
            ],
            'saas-companies' => [
                'title' => 'SaaS Companies',
                'headline' => 'Ship customer-facing APIs with audit-ready release sign-off',
                'summary' => 'Protect customer trust and accelerate enterprise deals with repeatable readiness checklists and reviewer approvals.',
                'problem' => 'Growing SaaS teams ship frequent API updates while needing a reliable review trail before changes reach customers and enterprise partners.',
                'solution' => 'Use Daxivo Console readiness checklists, test result records, and reviewer approvals to verify documentation before every release.',
                'outcomes' => [
                    ['title' => 'Repeatable Release Gates', 'body' => 'Require documented endpoints, test evidence, and reviewer sign-off before marking a release approved.'],
                    ['title' => 'Protected Credentials', 'body' => 'Keep API keys and bearer tokens out of documents using encrypted auth configuration records.'],
                    ['title' => 'Audit-Ready History', 'body' => 'Demonstrate release governance and change history during enterprise customer security reviews.'],
                ],
                'modules' => ['API Portfolio', 'Versions', 'Testing & Releases'],
            ],
        ];

        abort_unless(isset($useCases[$slug]), 404);

        return view('public.use-case', [
            'slug' => $slug,
            'useCase' => $useCases[$slug],
        ]);
    }

    public function plans(): View
    {
        return view('public.plans');
    }

    public function checkout(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'plan' => ['required', 'in:starter,team'],
        ]);

        $stripeSecret = (string) config('daxivo.stripe_secret', '');
        if ($stripeSecret === '') {
            return redirect()->route('contact')->with(
                'status',
                'Online Stripe Checkout is not active yet. Submit your details below and our team will provision your ' . ucfirst($data['plan']) . ' plan.'
            );
        }

        $plans = [
            'starter' => ['name' => 'Daxivo Console — Starter Plan', 'amount' => 4900],
            'team' => ['name' => 'Daxivo Console — Team Plan', 'amount' => 19900],
        ];
        $selected = $plans[$data['plan']];

        try {
            $response = Http::withToken($stripeSecret)
                ->asForm()
                ->timeout(10)
                ->post('https://api.stripe.com/v1/checkout/sessions', [
                    'mode' => 'subscription',
                    'line_items[0][price_data][currency]' => 'usd',
                    'line_items[0][price_data][product_data][name]' => $selected['name'],
                    'line_items[0][price_data][unit_amount]' => $selected['amount'],
                    'line_items[0][price_data][recurring][interval]' => 'month',
                    'line_items[0][quantity]' => 1,
                    'success_url' => route('plans') . '?checkout=success',
                    'cancel_url' => route('plans') . '?checkout=cancelled',
                ]);

            if ($response->successful() && $response->json('url')) {
                return redirect()->away($response->json('url'));
            }
        } catch (\Throwable $e) {
            Log::warning('Stripe Checkout session error: ' . $e->getMessage());
        }

        return back()->withErrors([
            'plan' => 'Unable to start Stripe Checkout right now. Please try again or contact our team.',
        ]);
    }

    public function about(): View
    {
        return view('public.about');
    }

    public function contact(): View
    {
        return view('public.contact');
    }

    public function submitContact(Request $request): RedirectResponse
    {
        // Honeypot check
        if ($request->filled('website_url')) {
            return back()->with('status', 'Thank you. Your request has been received.');
        }

        $key = 'contact-form:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withInput()->withErrors([
                'work_email' => 'Too many submissions. Please wait a few minutes before trying again.',
            ]);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'work_email' => ['required', 'email', 'max:255'],
            'company' => ['required', 'string', 'max:150'],
            'team_size' => ['nullable', 'string', 'max:50'],
            'message' => ['required', 'string', 'max:3000'],
            'consent_given' => ['accepted'],
        ]);

        // Cloudflare Turnstile verification when secret key is configured
        $turnstileSecret = (string) config('daxivo.turnstile_secret_key', '');
        if ($turnstileSecret !== '') {
            $token = (string) $request->input('cf-turnstile-response', '');
            if ($token === '') {
                return back()->withInput()->withErrors([
                    'cf-turnstile-response' => 'Please complete the security verification check.',
                ]);
            }

            try {
                $verify = Http::asForm()->timeout(5)->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                    'secret' => $turnstileSecret,
                    'response' => $token,
                    'remoteip' => $request->ip(),
                ]);

                if (! $verify->successful() || ! ($verify->json('success') === true)) {
                    return back()->withInput()->withErrors([
                        'cf-turnstile-response' => 'Security verification failed. Please try again.',
                    ]);
                }
            } catch (\Throwable $e) {
                Log::warning('Cloudflare Turnstile verification error: ' . $e->getMessage());

                return back()->withInput()->withErrors([
                    'cf-turnstile-response' => 'Unable to verify security check right now. Please try again.',
                ]);
            }
        }

        RateLimiter::hit($key, 300);

        $lead = Lead::create([
            'name' => $data['name'],
            'work_email' => $data['work_email'],
            'company' => $data['company'],
            'team_size' => $data['team_size'] ?? null,
            'message' => $data['message'],
            'consent_given' => true,
            'status' => 'new',
            'source' => 'website_contact_form',
            'ip_address' => $request->ip(),
        ]);

        $recipient = config('daxivo.lead_recipient') ?: 'hello@daxivo.net';
        $fromAddress = config('mail.from.address');
        if (empty($fromAddress) || $fromAddress === 'hello@example.com') {
            $fromAddress = config('mail.mailers.smtp.username') ?: 'hello@daxivo.net';
        }
        $fromName = config('mail.from.name', 'Daxivo');

        try {
            Mail::raw(
                "New Daxivo Inquiry / Demo Request\n\nName: {$lead->name}\nEmail: {$lead->work_email}\nCompany: {$lead->company}\nTeam Size: {$lead->team_size}\n\nMessage:\n{$lead->message}",
                fn ($m) => $m->from($fromAddress, $fromName)
                    ->to($recipient)
                    ->replyTo($lead->work_email, $lead->name)
                    ->subject("Daxivo Inquiry: {$lead->company}")
            );
        } catch (\Throwable $e) {
            Log::warning('Lead notification email failed: ' . $e->getMessage());
        }

        return back()->with('status', 'Thank you. Your demo request has been recorded and our team will follow up.');
    }

    public function faqs(): View
    {
        return view('public.faqs');
    }

    public function blog(): View
    {
        $posts = $this->blogPosts();

        return view('public.blog', compact('posts'));
    }

    public function blogPost(string $slug): View
    {
        $posts = $this->blogPosts();
        abort_unless(isset($posts[$slug]), 404);

        return view('public.blog-post', [
            'slug' => $slug,
            'post' => $posts[$slug],
            'related' => collect($posts)->except($slug)->take(2),
        ]);
    }

    private function blogPosts(): array
    {
        return [
            'ai-powered-api-governance' => [
                'title' => 'Why AI-Powered API Governance Beats Scattered Spreadsheets',
                'category' => 'Governance',
                'date' => 'December 10, 2026',
                'read_time' => '6 min read',
                'author' => 'Aaradhya Senthilnathan',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1200&q=80',
                'excerpt' => 'How growing engineering organizations replace fragmented wikis and manual trackers with Daxivo Console.',
                'body' => [
                    'When an engineering organization scales past its first five or ten services, API knowledge begins to fragment faster than most teams realize. Endpoint contracts are debated in chat threads, breaking changes are noted in pull requests that nobody outside the squad reads, deprecation dates sit in personal spreadsheets, and release sign-offs happen over informal email chains.',
                    'At first, that informality feels fast. A senior engineer knows which version of the billing API is safe to call, or which header an internal webhook expects. Yet within two quarters, onboarding a new developer or external partner turns into a multi-day archaeology project. Teams duplicate endpoints that already exist, ship breaking payload adjustments without notifying downstream consumers, and struggle to answer basic audit questions during enterprise security reviews.',
                    'Daxivo was built to eliminate that operational drift without slowing down shipping velocity. Instead of scattering critical metadata across wikis, tickets, and local Postman collections, Daxivo Console establishes a single workspace-scoped system of record where every API has an explicit owner, category, base URL reference, and lifecycle status.',
                    'In practice, modern API governance succeeds when documentation and verification live alongside the release workflow rather than as an afterthought. Inside Daxivo Console, each API record connects directly to structured endpoint definitions, parameter specifications, authentication requirements with encrypted secret references, and private OpenAPI or YAML specification files.',
                    'Layered on top of that structured registry, Daxivo integrates AI-assisted workflows—including the NVIDIA NIM concept demo—to accelerate routine governance tasks. Teams can draft consistent endpoint descriptions, summarize version diffs into clear release notes, and flag incomplete readiness items before a Reviewer ever opens the approval queue.',
                    'The difference shows up immediately in release confidence. Under Daxivo’s Record, Review, Release model, an API Manager or Reviewer does not need to chase three Slack channels to verify whether a version was tested. Pre-release test cases, user-entered pass/fail outcomes across staging and production environments, open issues, and readiness checklists are all attached to the same release record.',
                    'Every approval or rejection is automatically captured in the workspace audit log with timestamp and actor attribution. For SaaS, fintech, and platform engineering teams operating across multiple squads or regions, replacing ad-hoc spreadsheets with Daxivo Console turns API governance from a manual bottleneck into a repeatable, audit-ready advantage.',
                ],
            ],
            'faster-partner-onboarding-daxivo-console' => [
                'title' => 'Reducing Partner Onboarding Time with Daxivo Console',
                'category' => 'Business Value',
                'date' => 'December 4, 2026',
                'read_time' => '6 min read',
                'author' => 'Daxivo Product Team',
                'image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1200&q=80',
                'excerpt' => 'Structured endpoint documentation and AI-assisted release notes cut integration delays for SaaS and fintech teams.',
                'body' => [
                    'Slow partner onboarding directly delays revenue recognition and strains customer success engineering. When an external partner or enterprise customer signs a contract expecting to integrate within two weeks, every ambiguous header, undocumented error code, or outdated sandbox URL adds days of back-and-forth support tickets.',
                    'Most integration delays are not caused by complex business logic; they stem from inconsistent communication between the team building the API and the team consuming it. One squad documents query parameters in Markdown, another shares raw cURL snippets in email, and nobody records which authentication scheme applies to which environment.',
                    'Daxivo Console solves this by giving integration engineers and partner-facing teams a unified workspace where endpoint contracts, specification files, and integration projects stay synchronized. Every endpoint record captures the HTTP method, path, parameter types, authentication requirement, and realistic request and response examples.',
                    'Crucially, credentials never leak into shared documentation. Authentication configurations are stored separately with encrypted secret references, while the public-facing or partner-shared documentation clearly explains whether an endpoint expects a Bearer token, API key, OAuth2 flow, or basic credentials.',
                    'Beyond static reference docs, Daxivo treats partner onboarding as a coordinated integration project. Inside the Integrations module, teams define project objectives, link the exact participating APIs, assign workspace owners, set target go-live dates, and break the rollout into trackable tasks with clear priorities and due dates.',
                    'When an API evolves during an active partner integration, version timelines and compatibility notes ensure both sides see what changed and why. AI-assisted documentation summaries help product and engineering leads turn technical schema updates into concise, partner-friendly migration guidance in minutes rather than hours.',
                    'The result is a measurable drop in integration friction. Partner developers get accurate specifications on day one, internal engineers spend less time answering repetitive Slack or email questions, and leadership gains real-time visibility into which integrations are on track for launch.',
                ],
            ],
            'zero-surprise-api-deprecations' => [
                'title' => 'Planning Zero-Surprise API Deprecations Across Squads',
                'category' => 'Engineering',
                'date' => 'November 26, 2026',
                'read_time' => '6 min read',
                'author' => 'Daxivo Engineering',
                'image' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=1200&q=80',
                'excerpt' => 'Use version lifecycle states, compatibility notes, and reviewer checklists to retire legacy endpoints safely.',
                'body' => [
                    'Retiring a legacy API version without disrupting downstream consumers is one of the hardest coordination challenges in software engineering. Even when a newer version has been live for months, internal microservices, mobile clients, or third-party partners often continue calling older endpoints simply because deprecation timelines were never communicated clearly.',
                    'A zero-surprise deprecation starts long before traffic drops to zero. It requires an explicit lifecycle model that distinguishes between draft, active, deprecated, and retired versions—and makes that status immediately visible to anyone browsing the API portfolio.',
                    'In Daxivo Console, every API maintains an ordered version timeline with release dates, structured change logs, and dedicated compatibility notes. When an API Manager marks v1 as deprecated, teams can document the exact replacement endpoints, payload differences, and target retirement window directly alongside the version record.',
                    'Because integrations and tasks live in the same workspace, platform teams can map deprecated APIs directly to active integration projects. Instead of guessing which internal squad or external partner still depends on an old contract, owners can track migration tasks through to completion with clear due dates and assignees.',
                    'Usage and error reporting provides the quantitative check before final retirement. Teams can enter periodic request counts, error rates, and response times manually or import validated CSV telemetry exports into Daxivo Reports to confirm that legacy traffic has actually drained before flipping a version to retired.',
                    'Finally, Daxivo’s release governance ensures that no breaking removal ships without peer verification. A Developer or API Manager submits the deprecation release with a completed readiness checklist and test results, and a designated Reviewer signs off with an explicit approval recorded in the immutable audit log.',
                    'By combining clear lifecycle states, linked migration tasks, usage tracking, and formal reviewer sign-off, engineering organizations can retire technical debt confidently while preserving trust across every consuming team.',
                ],
            ],
        ];
    }

    public function documentation(): View
    {
        return view('public.documentation');
    }

    public function technologyShowcase(): View
    {
        return view('public.technology-showcase');
    }

    public function nimDemo(): View
    {
        return view('public.nim-demo');
    }

    public function legal(string $page): View
    {
        $allowed = ['privacy', 'terms', 'cookies', 'accessibility'];
        abort_unless(in_array($page, $allowed, true), 404);

        return view('public.legal', ['page' => $page]);
    }

    public function sitemap(): Response
    {
        $urls = [
            url('/'),
            url('/platform'),
            url('/security'),
            url('/products'),
            url('/use-cases/api-developers'),
            url('/use-cases/integration-engineers'),
            url('/use-cases/platform-teams'),
            url('/use-cases/saas-companies'),
            url('/plans'),
            url('/about'),
            url('/contact'),
            url('/faqs'),
            url('/blog'),
            url('/blog/ai-powered-api-governance'),
            url('/blog/faster-partner-onboarding-daxivo-console'),
            url('/blog/zero-surprise-api-deprecations'),
            url('/documentation'),
            url('/technology-showcase'),
            url('/nim-demo'),
            url('/legal/privacy'),
            url('/legal/terms'),
            url('/legal/cookies'),
            url('/legal/accessibility'),
        ];

        return response()
            ->view('public.sitemap', compact('urls'))
            ->header('Content-Type', 'application/xml');
    }
}
