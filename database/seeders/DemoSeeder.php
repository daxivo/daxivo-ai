<?php

namespace Database\Seeders;

use App\Models\Api;
use App\Models\ApiVersion;
use App\Models\AuditLog;
use App\Models\AuthConfig;
use App\Models\ChangeLog;
use App\Models\Endpoint;
use App\Models\EndpointParameter;
use App\Models\Environment;
use App\Models\IntegrationProject;
use App\Models\IntegrationTask;
use App\Models\Issue;
use App\Models\Lead;
use App\Models\Organization;
use App\Models\Project;
use App\Models\Release;
use App\Models\Role;
use App\Models\Service;
use App\Models\TestCase;
use App\Models\TestResult;
use App\Models\UsageRecord;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $org = Organization::updateOrCreate(
            ['slug' => 'daxivo-demo-org'],
            [
                'name' => 'Daxivo Demo Organization',
                'website' => 'https://daxivo.net',
                'contact_email' => 'hello@daxivo.net',
                'description' => 'Demo data organization for API governance and integration tracking.',
            ]
        );

        $workspace = Workspace::updateOrCreate(
            ['slug' => 'core-platform-demo'],
            [
                'organization_id' => $org->id,
                'name' => 'Core Platform (Demo data)',
                'description' => 'Demo data workspace containing sample APIs, endpoints, versions, integrations, tests, and usage records.',
                'is_demo' => true,
            ]
        );

        $roleSpecs = [
            ['role' => 'administrator', 'name' => 'Demo Administrator', 'email' => 'admin@demo.daxivo.net'],
            ['role' => 'api-manager', 'name' => 'Demo API Manager', 'email' => 'manager@demo.daxivo.net'],
            ['role' => 'developer', 'name' => 'Demo Developer', 'email' => 'developer@demo.daxivo.net'],
            ['role' => 'reviewer', 'name' => 'Demo Reviewer', 'email' => 'reviewer@demo.daxivo.net'],
            ['role' => 'read-only', 'name' => 'Demo Read-only', 'email' => 'readonly@demo.daxivo.net'],
        ];

        $credentialsLines = [
            'Daxivo Demo Accounts (Demo data - generated ' . now()->toDateTimeString() . ')',
            '====================================================================',
        ];
        $users = [];

        foreach ($roleSpecs as $spec) {
            $role = Role::where('slug', $spec['role'])->firstOrFail();
            $plainPassword = Str::password(16, true, true, false, false);

            $user = User::updateOrCreate(
                ['email' => $spec['email']],
                [
                    'organization_id' => $org->id,
                    'role_id' => $role->id,
                    'current_workspace_id' => $workspace->id,
                    'name' => $spec['name'],
                    'password' => Hash::make($plainPassword),
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );
            $user->workspaces()->syncWithoutDetaching([$workspace->id]);
            $users[$spec['role']] = $user;
            $credentialsLines[] = sprintf('%-15s | %-28s | %s', $role->name, $spec['email'], $plainPassword);
        }

        file_put_contents(base_path('demo-credentials.txt'), implode(PHP_EOL, $credentialsLines) . PHP_EOL);

        // Environments
        $envs = [];
        foreach ([
            ['name' => 'Production', 'slug' => 'production', 'base_url_template' => 'https://api.example-demo.net', 'is_production' => true],
            ['name' => 'Staging', 'slug' => 'staging', 'base_url_template' => 'https://staging-api.example-demo.net', 'is_production' => false],
            ['name' => 'Sandbox', 'slug' => 'sandbox', 'base_url_template' => 'https://sandbox-api.example-demo.net', 'is_production' => false],
        ] as $envData) {
            $envs[$envData['slug']] = Environment::updateOrCreate(
                ['workspace_id' => $workspace->id, 'slug' => $envData['slug']],
                array_merge($envData, ['workspace_id' => $workspace->id])
            );
        }

        $project = Project::updateOrCreate(
            ['workspace_id' => $workspace->id, 'slug' => 'commerce-suite'],
            ['name' => 'Commerce & Billing Suite', 'description' => 'Demo data grouping for core platform APIs.']
        );

        $service = Service::firstOrCreate(
            ['workspace_id' => $workspace->id, 'name' => 'Platform Core'],
            ['project_id' => $project->id, 'description' => 'Primary backend services']
        );

        // 6 APIs with 5 endpoints each = 30 endpoints
        $apiDefinitions = [
            [
                'name' => 'Customer Identity API',
                'slug' => 'customer-identity-api',
                'category' => 'REST',
                'base_url' => 'https://api.example-demo.net/identity/v1',
                'lifecycle_status' => 'active',
                'description' => 'Manages customer profiles, session tokens, and verification records.',
                'version' => '1.4.0',
                'endpoints' => [
                    ['GET', '/users', 'List customer accounts', 'bearer'],
                    ['POST', '/users', 'Create a customer account', 'bearer'],
                    ['GET', '/users/{id}', 'Retrieve customer profile', 'bearer'],
                    ['PATCH', '/users/{id}', 'Update customer profile', 'bearer'],
                    ['POST', '/tokens/revoke', 'Revoke active session token', 'bearer'],
                ],
            ],
            [
                'name' => 'Billing & Invoices API',
                'slug' => 'billing-invoices-api',
                'category' => 'REST',
                'base_url' => 'https://api.example-demo.net/billing/v2',
                'lifecycle_status' => 'active',
                'description' => 'Records invoices, payment intents, and credit adjustments.',
                'version' => '2.1.0',
                'endpoints' => [
                    ['GET', '/invoices', 'List workspace invoices', 'api_key'],
                    ['POST', '/invoices', 'Draft a new invoice', 'api_key'],
                    ['GET', '/invoices/{id}', 'Get invoice details', 'api_key'],
                    ['POST', '/invoices/{id}/finalize', 'Finalize draft invoice', 'api_key'],
                    ['POST', '/refunds', 'Record an invoice refund', 'api_key'],
                ],
            ],
            [
                'name' => 'Order Fulfillment API',
                'slug' => 'order-fulfillment-api',
                'category' => 'REST',
                'base_url' => 'https://api.example-demo.net/orders/v1',
                'lifecycle_status' => 'active',
                'description' => 'Coordinates order intake, warehouse allocation, and dispatch events.',
                'version' => '1.2.0',
                'endpoints' => [
                    ['GET', '/orders', 'List fulfillment orders', 'oauth2'],
                    ['POST', '/orders', 'Submit a fulfillment order', 'oauth2'],
                    ['GET', '/orders/{id}', 'Fetch order status', 'oauth2'],
                    ['POST', '/orders/{id}/shipments', 'Attach shipment tracking', 'oauth2'],
                    ['POST', '/orders/{id}/cancel', 'Cancel unshipped order', 'oauth2'],
                ],
            ],
            [
                'name' => 'Notification Dispatch API',
                'slug' => 'notification-dispatch-api',
                'category' => 'REST',
                'base_url' => 'https://api.example-demo.net/notify/v1',
                'lifecycle_status' => 'active',
                'description' => 'Handles transactional email, webhook delivery, and template records.',
                'version' => '1.0.3',
                'endpoints' => [
                    ['POST', '/messages/email', 'Queue transactional email', 'bearer'],
                    ['POST', '/messages/webhook', 'Queue outbound webhook', 'bearer'],
                    ['GET', '/templates', 'List message templates', 'bearer'],
                    ['PUT', '/templates/{slug}', 'Update message template', 'bearer'],
                    ['GET', '/deliveries/{id}', 'Check delivery status', 'bearer'],
                ],
            ],
            [
                'name' => 'Ledger & Settlements API',
                'slug' => 'ledger-settlements-api',
                'category' => 'REST',
                'base_url' => 'https://api.example-demo.net/ledger/v1',
                'lifecycle_status' => 'deprecated',
                'description' => 'Legacy settlement batch export and reconciliation endpoints.',
                'version' => '1.9.0',
                'endpoints' => [
                    ['GET', '/batches', 'List settlement batches', 'api_key'],
                    ['POST', '/batches/export', 'Export daily settlement CSV', 'api_key'],
                    ['GET', '/entries', 'Query ledger entries', 'api_key'],
                    ['GET', '/accounts/{id}/balance', 'Retrieve account balance', 'api_key'],
                    ['POST', '/reconciliations', 'Submit reconciliation note', 'api_key'],
                ],
            ],
            [
                'name' => 'Model Inference Gateway API',
                'slug' => 'model-inference-gateway-api',
                'category' => 'Inference',
                'base_url' => 'https://inference.example-demo.net/v1',
                'lifecycle_status' => 'draft',
                'description' => 'Internal specification for OpenAI-compatible chat and embedding endpoints.',
                'version' => '0.9.0',
                'endpoints' => [
                    ['GET', '/models', 'List available inference models', 'bearer'],
                    ['POST', '/chat/completions', 'Generate chat completion', 'bearer'],
                    ['POST', '/embeddings', 'Generate vector embeddings', 'bearer'],
                    ['GET', '/health/ready', 'Check inference service readiness', 'none'],
                    ['GET', '/usage/summary', 'Read recorded token usage', 'bearer'],
                ],
            ],
        ];

        $createdApis = [];
        $allEndpoints = [];
        $allVersions = [];

        foreach ($apiDefinitions as $def) {
            $api = Api::updateOrCreate(
                ['workspace_id' => $workspace->id, 'slug' => $def['slug']],
                [
                    'project_id' => $project->id,
                    'service_id' => $service->id,
                    'owner_id' => $users['api-manager']->id,
                    'name' => $def['name'],
                    'category' => $def['category'],
                    'base_url' => $def['base_url'],
                    'lifecycle_status' => $def['lifecycle_status'],
                    'description' => $def['description'],
                    'is_demo' => true,
                ]
            );
            $createdApis[] = $api;

            AuthConfig::updateOrCreate(
                ['workspace_id' => $workspace->id, 'api_id' => $api->id, 'name' => 'Primary Credential'],
                [
                    'auth_type' => $def['endpoints'][0][3],
                    'secret_reference' => 'vault://demo/' . $def['slug'] . '/token',
                    'encrypted_value' => 'demo-secret-placeholder-' . $def['slug'],
                    'notes' => 'Demo data credential reference.',
                ]
            );

            $version = ApiVersion::updateOrCreate(
                ['api_id' => $api->id, 'version_number' => $def['version']],
                [
                    'workspace_id' => $workspace->id,
                    'status' => $def['lifecycle_status'] === 'deprecated' ? 'deprecated' : ($def['lifecycle_status'] === 'draft' ? 'draft' : 'active'),
                    'release_notes' => 'Initial documented baseline for ' . $def['name'] . '.',
                    'compatibility_notes' => 'Backward compatible within major version.',
                    'released_at' => now()->subDays(15),
                    'created_by' => $users['developer']->id,
                ]
            );
            $allVersions[] = $version;

            foreach ($def['endpoints'] as [$method, $path, $summary, $auth]) {
                $endpoint = Endpoint::updateOrCreate(
                    ['api_id' => $api->id, 'method' => $method, 'path' => $path],
                    [
                        'workspace_id' => $workspace->id,
                        'summary' => $summary,
                        'description' => $summary . ' (Demo data endpoint record).',
                        'auth_type' => $auth,
                        'request_example' => $method === 'GET' ? null : json_encode(['sample' => 'value'], JSON_PRETTY_PRINT),
                        'response_example' => json_encode(['status' => 'ok', 'endpoint' => $path], JSON_PRETTY_PRINT),
                        'is_deprecated' => $def['lifecycle_status'] === 'deprecated',
                    ]
                );
                $allEndpoints[] = $endpoint;

                if (str_contains($path, '{id}')) {
                    EndpointParameter::firstOrCreate(
                        ['endpoint_id' => $endpoint->id, 'name' => 'id'],
                        ['in' => 'path', 'type' => 'string', 'required' => true, 'description' => 'Resource identifier', 'example' => 'rec_01J9X']
                    );
                }
            }
        }

        // Two Integration Projects
        $proj1 = IntegrationProject::updateOrCreate(
            ['workspace_id' => $workspace->id, 'name' => 'Checkout & Billing Consolidation'],
            [
                'objective' => 'Align Customer Identity, Billing, and Order Fulfillment endpoints for Q1 release.',
                'priority' => 'high',
                'status' => 'active',
                'target_date' => now()->addDays(21)->toDateString(),
                'owner_id' => $users['api-manager']->id,
                'is_demo' => true,
            ]
        );
        $proj1->apis()->sync([$createdApis[0]->id, $createdApis[1]->id, $createdApis[2]->id]);
        $proj1->members()->sync([$users['api-manager']->id, $users['developer']->id, $users['reviewer']->id]);

        $proj2 = IntegrationProject::updateOrCreate(
            ['workspace_id' => $workspace->id, 'name' => 'Legacy Ledger Sunset'],
            [
                'objective' => 'Migrate settlement consumers off Ledger & Settlements API v1.9.0.',
                'priority' => 'medium',
                'status' => 'planning',
                'target_date' => now()->addDays(45)->toDateString(),
                'owner_id' => $users['developer']->id,
                'is_demo' => true,
            ]
        );
        $proj2->apis()->sync([$createdApis[4]->id, $createdApis[3]->id]);
        $proj2->members()->sync([$users['developer']->id, $users['reviewer']->id]);

        // Tasks
        IntegrationTask::firstOrCreate(
            ['integration_project_id' => $proj1->id, 'title' => 'Verify invoice finalization response schema'],
            [
                'workspace_id' => $workspace->id,
                'description' => 'Confirm field types match Billing & Invoices API v2.1.0 specification.',
                'status' => 'in_progress',
                'priority' => 'high',
                'assignee_id' => $users['developer']->id,
                'due_date' => now()->addDays(5)->toDateString(),
            ]
        );
        IntegrationTask::firstOrCreate(
            ['integration_project_id' => $proj1->id, 'title' => 'Review order cancellation error codes'],
            [
                'workspace_id' => $workspace->id,
                'description' => 'Ensure 409 Conflict is documented when shipment already exists.',
                'status' => 'todo',
                'priority' => 'medium',
                'assignee_id' => $users['reviewer']->id,
                'due_date' => now()->addDays(8)->toDateString(),
            ]
        );

        // Test Cases, Results, Issues, Releases
        $tc1 = TestCase::firstOrCreate(
            ['workspace_id' => $workspace->id, 'api_id' => $createdApis[1]->id, 'title' => 'Finalize draft invoice returns 200 OK'],
            [
                'endpoint_id' => $allEndpoints[8]->id ?? null,
                'integration_project_id' => $proj1->id,
                'preconditions' => 'Draft invoice exists in staging.',
                'steps' => "1. POST /invoices/{id}/finalize\n2. Inspect status field.",
                'expected_result' => 'Status transitions from draft to finalized.',
                'created_by' => $users['developer']->id,
            ]
        );

        $tr1 = TestResult::firstOrCreate(
            ['workspace_id' => $workspace->id, 'test_case_id' => $tc1->id],
            [
                'environment_id' => $envs['staging']->id,
                'api_version_id' => $allVersions[1]->id,
                'status' => 'pass',
                'notes' => 'Verified manually in staging.',
                'executed_by' => $users['developer']->id,
                'executed_at' => now()->subDays(2),
            ]
        );

        Issue::firstOrCreate(
            ['workspace_id' => $workspace->id, 'title' => 'Missing pagination cursor on GET /orders'],
            [
                'api_id' => $createdApis[2]->id,
                'integration_project_id' => $proj1->id,
                'test_result_id' => $tr1->id,
                'description' => 'Endpoint documentation omits next_cursor query parameter.',
                'severity' => 'medium',
                'status' => 'open',
                'reported_by' => $users['reviewer']->id,
                'assigned_to' => $users['developer']->id,
            ]
        );

        $release = Release::firstOrCreate(
            ['workspace_id' => $workspace->id, 'api_id' => $createdApis[1]->id, 'api_version_id' => $allVersions[1]->id],
            [
                'title' => 'Billing & Invoices v2.1.0 Release',
                'readiness_checklist' => [
                    ['item' => 'All endpoints documented', 'checked' => true],
                    ['item' => 'Test results recorded', 'checked' => true],
                    ['item' => 'Breaking changes reviewed', 'checked' => true],
                ],
                'status' => 'pending_review',
                'notes' => 'Ready for reviewer sign-off.',
                'requested_by' => $users['developer']->id,
            ]
        );

        ChangeLog::firstOrCreate(
            ['workspace_id' => $workspace->id, 'api_id' => $createdApis[1]->id, 'summary' => 'Added /refunds endpoint documentation'],
            [
                'api_version_id' => $allVersions[1]->id,
                'release_id' => $release->id,
                'change_type' => 'added',
                'details' => 'Documented request payload and error codes for partial refunds.',
                'created_by' => $users['developer']->id,
            ]
        );

        // Usage records (7 days for first 3 APIs)
        foreach (array_slice($createdApis, 0, 3) as $idx => $api) {
            for ($d = 6; $d >= 0; $d--) {
                $date = now()->subDays($d)->toDateString();
                UsageRecord::firstOrCreate(
                    ['workspace_id' => $workspace->id, 'api_id' => $api->id, 'recorded_date' => $date],
                    [
                        'environment_id' => $envs['production']->id,
                        'request_count' => 1200 + ($idx * 450) + ($d * 80),
                        'error_count' => 4 + $idx,
                        'avg_response_ms' => 95 + ($idx * 25),
                        'p95_response_ms' => 210 + ($idx * 40),
                        'source' => 'manual',
                        'notes' => 'Demo data usage entry.',
                        'created_by' => $users['api-manager']->id,
                    ]
                );
            }
        }

        // Sample Lead
        Lead::firstOrCreate(
            ['work_email' => 'sample.contact@example.com'],
            [
                'name' => 'Sample Inquiry (Demo data)',
                'company' => 'Example Logistics',
                'team_size' => '11-50',
                'message' => 'Demo data lead entry for testing the Website Leads screen.',
                'consent_given' => true,
                'status' => 'new',
                'source' => 'demo_seeder',
            ]
        );

        AuditLog::record('demo.seeded', $workspace, null, ['apis' => count($createdApis), 'endpoints' => count($allEndpoints)], $workspace->id);
    }
}
