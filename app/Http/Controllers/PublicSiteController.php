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

    public function product(string $slug): View
    {
        $products = [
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

        abort_unless(isset($products[$slug]), 404);

        return view('public.product', [
            'slug' => $slug,
            'product' => $products[$slug],
            'allProducts' => $products,
        ]);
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

    public function about(): View
    {
        return view('public.about');
    }

    public function careers(): View
    {
        return view('public.careers');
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

        $recipient = config('daxivo.lead_recipient');
        if (! empty($recipient)) {
            try {
                Mail::raw(
                    "New Daxivo Demo Request\n\nName: {$lead->name}\nEmail: {$lead->work_email}\nCompany: {$lead->company}\nTeam Size: {$lead->team_size}\n\nMessage:\n{$lead->message}",
                    fn ($m) => $m->to($recipient)->replyTo($lead->work_email, $lead->name)->subject("Daxivo Demo Request: {$lead->company}")
                );
            } catch (\Throwable $e) {
                Log::warning('Lead notification email failed: ' . $e->getMessage());
            }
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
                'read_time' => '4 min read',
                'author' => 'Aaradhya Senthilnathan',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1200&q=80',
                'excerpt' => 'How growing engineering organizations replace fragmented wikis and manual trackers with Daxivo Console.',
                'body' => [
                    'When an organization scales past a handful of microservices, API knowledge fragments quickly. Endpoint contracts live in chat threads, deprecation dates sit in spreadsheets, and release sign-offs happen over email.',
                    'Daxivo brings every API record into Daxivo Console—an AI-powered governance workspace that keeps owners, endpoints, specification files, and version histories aligned.',
                    'Instead of chasing teams for status updates, engineering leaders and reviewers get audit-ready visibility before every release.',
                ],
            ],
            'faster-partner-onboarding-daxivo-console' => [
                'title' => 'Reducing Partner Onboarding Time with Daxivo Console',
                'category' => 'Business Value',
                'date' => 'December 4, 2026',
                'read_time' => '5 min read',
                'author' => 'Daxivo Product Team',
                'image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1200&q=80',
                'excerpt' => 'Structured endpoint documentation and AI-assisted release notes cut integration delays for SaaS and fintech teams.',
                'body' => [
                    'Slow partner onboarding directly delays revenue recognition. When external developers cannot verify authentication schemes, request payloads, or active versions, support tickets pile up.',
                    'With Daxivo Console, teams publish consistent endpoint contracts, link OpenAPI/YAML specifications in private storage, and coordinate multi-API integration projects with clear target dates and task ownership.',
                ],
            ],
            'zero-surprise-api-deprecations' => [
                'title' => 'Planning Zero-Surprise API Deprecations Across Squads',
                'category' => 'Engineering',
                'date' => 'November 26, 2026',
                'read_time' => '4 min read',
                'author' => 'Daxivo Engineering',
                'image' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=1200&q=80',
                'excerpt' => 'Use version lifecycle states, compatibility notes, and reviewer checklists to retire legacy endpoints safely.',
                'body' => [
                    'Retiring an API version without breaking downstream consumers requires coordination between API Managers, Developers, and Reviewers.',
                    'Daxivo enforces a clear Record, Review, Release workflow so every version transition is tested, documented, and logged in the workspace audit trail.',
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
            url('/products/api-portfolio'),
            url('/products/endpoint-documentation'),
            url('/products/versions'),
            url('/products/integrations'),
            url('/products/testing-releases'),
            url('/products/reports'),
            url('/use-cases/api-developers'),
            url('/use-cases/integration-engineers'),
            url('/use-cases/platform-teams'),
            url('/use-cases/saas-companies'),
            url('/plans'),
            url('/about'),
            url('/careers'),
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
