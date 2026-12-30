@extends('layouts.public')

@php
    $titles = [
        'privacy' => 'Privacy Policy',
        'terms' => 'Terms of Use',
        'cookies' => 'Cookie Notice',
        'accessibility' => 'Accessibility Statement',
    ];
    $heading = $titles[$page] ?? 'Legal';
@endphp

@section('title', $heading . ' — Daxivo')
@section('meta_description', $heading . ' for Daxivo Analytics Solutions (Pvt) Ltd and Daxivo Console.')

@section('content')
<section class="border-b border-border bg-bg py-14 lg:py-18">
    <div class="mx-auto w-full max-w-shell px-margin">
        <div class="max-w-4xl space-y-4">
            <div class="inline-flex items-center gap-2 text-xs tracking-label text-link case-label">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/></svg>
                <span>Legal · Daxivo Analytics Solutions (Pvt) Ltd</span>
            </div>
            <h1 class="font-display text-4xl sm:text-5xl font-heading tracking-heading">{{ $heading }}</h1>
            <div class="flex flex-wrap items-center gap-3 text-xs sm:text-sm text-text-muted">
                <span class="inline-flex items-center gap-1.5 rounded-full border border-border bg-surface px-3 py-1">
                    Last updated: December 30, 2026
                </span>
                <span>Daxivo Analytics Solutions (Pvt) Ltd, No. 33, Station Road, Matara, 81000, Sri Lanka</span>
            </div>
        </div>
    </div>
</section>

<section class="bg-bg-subtle py-14 lg:py-16">
    <div class="mx-auto w-full max-w-shell px-margin">
        @if($page === 'privacy')
            @php
                $toc = [
                    ['id' => 'interpretation', 'label' => '1. Interpretation & Definitions'],
                    ['id' => 'data-collected', 'label' => '2. Types of Data Collected'],
                    ['id' => 'cookies', 'label' => '3. Tracking & Cookies'],
                    ['id' => 'use-sharing', 'label' => '4. Use & Sharing of Data'],
                    ['id' => 'sms-notice', 'label' => '5. Text Messages Notice'],
                    ['id' => 'retention', 'label' => '6. Retention of Personal Data'],
                    ['id' => 'transfer', 'label' => '7. Transfer of Personal Data'],
                    ['id' => 'delete-data', 'label' => '8. Delete Your Personal Data'],
                    ['id' => 'disclosure', 'label' => '9. Disclosure & Security'],
                    ['id' => 'children', 'label' => '10. Children & External Links'],
                    ['id' => 'contact', 'label' => '11. Changes & Contact Us'],
                ];
            @endphp
            <div class="grid gap-10 lg:grid-cols-12 items-start">
                <!-- Sticky Table of Contents -->
                <aside class="lg:col-span-4 lg:sticky lg:top-24 border border-border bg-surface p-6 space-y-4">
                    <div class="text-xs font-semibold uppercase tracking-widest text-link">On this page</div>
                    <nav aria-label="Privacy Policy Sections" class="flex flex-col space-y-1.5 text-sm">
                        @foreach($toc as $item)
                            <a href="#{{ $item['id'] }}" class="rounded px-2.5 py-1.5 text-text-muted hover:text-text hover:bg-bg transition-quiet">
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    </nav>
                    <div class="border-t border-border pt-4 text-xs text-text-muted space-y-1.5">
                        <div class="font-strong text-text">Privacy Inquiries</div>
                        <p><a href="mailto:hello@daxivo.net" class="text-link hover:underline">hello@daxivo.net</a></p>
                        <p><a href="{{ route('contact') }}" class="text-link hover:underline">daxivo.net/contact</a></p>
                    </div>
                </aside>

                <!-- Main Policy Content -->
                <div class="lg:col-span-8 space-y-6 text-sm text-text-muted leading-relaxed">
                    <div class="border border-border bg-surface p-6 sm:p-8 space-y-3">
                        <p>This Privacy Policy describes Our policies and procedures on the collection, use, and disclosure of Your information when You use the Service and tells You about Your privacy rights and how the law protects You.</p>
                        <p>We use Your Personal Data to provide and improve the Service. We collect, use, and disclose Your information as described in this Privacy Policy and, where required by applicable law, only where We have a valid legal basis to do so, including Your consent (where consent is required). This Privacy Policy has been created with the help of the <a href="https://www.freeprivacypolicy.com/free-privacy-policy-generator/" target="_blank" rel="noopener noreferrer" class="text-link hover:underline">Privacy Policy Generator</a>.</p>
                    </div>

                    <!-- 1. Interpretation and Definitions -->
                    <article id="interpretation" class="scroll-mt-24 border border-border bg-surface p-6 sm:p-8 space-y-5">
                        <h2 class="font-display text-xl font-heading text-text">1. Interpretation and Definitions</h2>
                        <div class="space-y-2">
                            <h3 class="font-semibold text-text">Interpretation</h3>
                            <p>The words whose initial letters are capitalized have meanings defined under the following conditions. The following definitions shall have the same meaning regardless of whether they appear in singular or in plural.</p>
                        </div>
                        <div class="space-y-3">
                            <h3 class="font-semibold text-text">Definitions</h3>
                            <p>For the purposes of this Privacy Policy:</p>
                            <dl class="grid gap-3 sm:grid-cols-2">
                                @foreach([
                                    ['Account', 'A unique account created for You to access Our Service or parts of Our Service.'],
                                    ['Affiliate', 'An entity that controls, is controlled by, or is under common control with a party, where "control" means ownership of 50% or more of the shares, equity interest or other securities entitled to vote for election of directors or other managing authority.'],
                                    ['Company', 'Refers to Daxivo Analytics Solutions (Pvt) Ltd, No. 33, Station Road, Matara, Sri Lanka, 81000 (referred to as "the Company", "We", "Us" or "Our").'],
                                    ['Cookies', 'Small files that are placed on Your computer, mobile device or any other device by a website, containing the details of Your browsing history on that website, among its many uses.'],
                                    ['Country/State', 'Refers to: Sri Lanka.'],
                                    ['Device', 'Any device that can access the Service, such as a computer, a cell phone or a digital tablet.'],
                                    ['Personal Data', 'Any information that relates to an identified or identifiable individual. We use "Personal Data" and "Personal Information" interchangeably unless a law uses a specific term.'],
                                    ['Service', 'Refers to the Website.'],
                                    ['Service Provider', 'Any natural or legal person who processes the data on behalf of the Company, including third-party companies or individuals employed to facilitate, provide, or analyze the Service.'],
                                    ['Usage Data', 'Data collected automatically, either generated by the use of the Service or from the Service infrastructure itself (for example, the duration of a page visit).'],
                                    ['User', 'Any individual who accesses or uses the Service.'],
                                    ['Website', 'Refers to Daxivo.net, accessible from https://daxivo.net/.'],
                                    ['You', 'The individual accessing or using the Service, or the company, or other legal entity on behalf of which such individual is accessing or using the Service, as applicable.'],
                                ] as [$term, $desc])
                                    <div class="rounded border border-border bg-bg p-3.5 space-y-1">
                                        <dt class="font-semibold text-text text-xs uppercase tracking-wide">{{ $term }}</dt>
                                        <dd class="text-xs leading-relaxed">{{ $desc }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                        </div>
                    </article>

                    <!-- 2. Collecting and Using Your Personal Information -->
                    <article id="data-collected" class="scroll-mt-24 border border-border bg-surface p-6 sm:p-8 space-y-4">
                        <h2 class="font-display text-xl font-heading text-text">2. Collecting and Using Your Personal Information</h2>
                        <div class="space-y-2">
                            <h3 class="font-semibold text-text">Personal Data</h3>
                            <p>While using Our Service, We may ask You to provide Us with certain personally identifiable information that can be used to contact or identify You. Personally identifiable information may include, but is not limited to:</p>
                            <ul class="list-disc pl-5 space-y-1">
                                <li>Email address</li>
                                <li>First name and last name</li>
                                <li>Phone number</li>
                                <li>Address, State, Province, ZIP/Postal code, City</li>
                            </ul>
                        </div>
                        <div class="space-y-2 pt-2 border-t border-border">
                            <h3 class="font-semibold text-text">Usage Data</h3>
                            <p>Usage Data is collected automatically when using the Service. Usage Data may include information such as Your Device's Internet Protocol address (e.g. IP address), browser type, browser version, the pages of Our Service that You visit, the time and date of Your visit, the time spent on those pages, unique device identifiers and other diagnostic data.</p>
                            <p>When You access the Service by or through a mobile device, We may collect certain information automatically, including, but not limited to, the type of mobile device You use, Your mobile device's unique ID, the IP address of Your mobile device, Your mobile operating system, the type of mobile Internet browser You use, unique device identifiers and other diagnostic data.</p>
                            <p>We may also collect information that Your browser sends whenever You visit Our Service or when You access the Service by or through a mobile device.</p>
                        </div>
                    </article>

                    <!-- 3. Tracking Technologies and Cookies -->
                    <article id="cookies" class="scroll-mt-24 border border-border bg-surface p-6 sm:p-8 space-y-4">
                        <h2 class="font-display text-xl font-heading text-text">3. Tracking Technologies and Cookies</h2>
                        <p>We use tracking technologies (such as cookies) to track activity and to improve Our Service. The technologies We use may include:</p>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Cookies or Browser Cookies:</strong> A cookie is a small file placed on Your Device. You can instruct Your browser to refuse all Cookies or to indicate when a Cookie is being sent. However, if You do not accept Cookies, You may not be able to use some parts of Our Service.</li>
                            <li><strong>Web Beacons:</strong> Certain sections of Our Service may contain small electronic files known as web beacons (also referred to as clear gifs, pixel tags, and single-pixel gifs) that permit the Company, for example, to count users who have visited those pages and for other related website statistics (such as recording section popularity and verifying system and server integrity).</li>
                        </ul>
                        <p>Cookies can be "Persistent" or "Session" Cookies. Persistent Cookies remain on Your personal computer or mobile device when You go offline, while Session Cookies are deleted as soon as You close Your web browser.</p>
                        <p>Where required by law, We use non-essential cookies (Cookies other than the Necessary / Essential Cookies described below) only with Your consent. You can withdraw or change Your consent at any time using Our cookie preferences tool or through Your browser/device settings. Withdrawing consent does not affect the lawfulness of processing based on consent before its withdrawal.</p>
                        <div class="grid gap-4 md:grid-cols-3 pt-2">
                            @foreach([
                                ['Necessary / Essential Cookies', 'Session Cookies · Administered by Us', 'Essential to provide You with services available through the Website and enable You to use its features. They help authenticate users and prevent fraudulent use of user accounts.'],
                                ['Cookies Policy / Notice Acceptance Cookies', 'Persistent Cookies · Administered by Us', 'Identify whether users have accepted the use of cookies on the Website and record the consent choices You have made for future visits.'],
                                ['Functionality Cookies', 'Persistent Cookies · Administered by Us', 'Allow Us to remember choices You make when You use the Website, such as remembering Your Account login details or language preference, to provide a more personal experience.'],
                            ] as [$title, $meta, $purpose])
                                <div class="rounded border border-border bg-bg p-4 space-y-2">
                                    <div class="font-semibold text-text text-sm">{{ $title }}</div>
                                    <div class="text-xs text-link">{{ $meta }}</div>
                                    <p class="text-xs leading-relaxed">{{ $purpose }}</p>
                                </div>
                            @endforeach
                        </div>
                    </article>

                    <!-- 4. Use & Sharing of Your Personal Data -->
                    <article id="use-sharing" class="scroll-mt-24 border border-border bg-surface p-6 sm:p-8 space-y-4">
                        <h2 class="font-display text-xl font-heading text-text">4. Use and Sharing of Your Personal Data</h2>
                        <div class="space-y-2">
                            <h3 class="font-semibold text-text">Purposes of Processing</h3>
                            <p>The Company may use Personal Data for the following purposes:</p>
                            <ul class="list-disc pl-5 space-y-1.5">
                                <li><strong>To provide and maintain Our Service:</strong> including to monitor the usage of Our Service.</li>
                                <li><strong>To manage Your Account:</strong> to manage Your registration as a user of the Service and provide access to registered functionalities.</li>
                                <li><strong>For the performance of a contract:</strong> the development, compliance, and undertaking of the purchase contract for products, items, or services You have purchased or any other contract with Us.</li>
                                <li><strong>To contact You:</strong> by email, telephone calls, SMS, or other equivalent forms of electronic communication regarding updates, security updates, or informative communications related to contracted services.</li>
                                <li><strong>To provide news and offers:</strong> regarding similar goods, services, and events where permitted by applicable law (with prior consent where required, such as in the EEA and UK, and an opt-out/unsubscribe option at any time).</li>
                                <li><strong>To manage Your requests:</strong> to attend and manage Your requests to Us.</li>
                                <li><strong>For business transfers:</strong> to evaluate or conduct a merger, divestiture, restructuring, reorganization, dissolution, or other sale or transfer of assets.</li>
                                <li><strong>For other purposes:</strong> such as data analysis, identifying usage trends, determining promotional campaign effectiveness, and improving Our Service and user experience.</li>
                            </ul>
                        </div>
                        <div class="space-y-2 pt-3 border-t border-border">
                            <h3 class="font-semibold text-text">When We May Share Your Personal Data</h3>
                            <ul class="list-disc pl-5 space-y-1.5">
                                <li><strong>With Service Providers:</strong> to monitor and analyze the use of Our Service and to contact You.</li>
                                <li><strong>For business transfers:</strong> in connection with, or during negotiations of, any merger, sale of Company assets, financing, or acquisition.</li>
                                <li><strong>With Affiliates:</strong> in which case We will require those affiliates to honor this Privacy Policy.</li>
                                <li><strong>With other users:</strong> if Our Service offers public areas where You share Personal Data or interact publicly, such information may be viewed by all users and publicly distributed.</li>
                                <li><strong>With Your consent:</strong> We may disclose Your Personal Data for any other purpose with Your consent.</li>
                            </ul>
                        </div>
                    </article>

                    <!-- 5. Text Messages Privacy Notice -->
                    <article id="sms-notice" class="scroll-mt-24 border border-border bg-surface p-6 sm:p-8 space-y-3">
                        <h2 class="font-display text-xl font-heading text-text">5. Text Messages Privacy Notice</h2>
                        <p>You have the option to receive text (SMS) messages from Us. If You opt in to text messages, We will send You updates, notifications, and other communications as described below, and collect Your phone number, the date and method of Your consent, and message delivery and read information.</p>
                        <p><strong>No mobile information will be shared with or sold to third parties or affiliates for marketing or promotional purposes.</strong> Phone numbers and consent records collected for texting are never shared with anyone for any purpose, except the Service Providers that technically have to handle them to deliver the texts.</p>
                        <p>Consent to receive text messages is not a condition of any purchase or use of Our Service. If You consent to receive SMS from Us, You agree to receive messages related to:</p>
                        <ul class="list-disc pl-5 space-y-1">
                            <li>Customer care and support</li>
                            <li>Account notifications, such as activity, status, or renewal reminders</li>
                            <li>Delivery notifications and updates on the status of a delivery</li>
                            <li>Authentication messages, such as one-time passwords (OTP) and passcodes</li>
                            <li>Security alerts, such as suspicious login attempts or unusual account activity</li>
                            <li>Marketing and promotional offers, discounts, and other promotional content</li>
                        </ul>
                        <p class="text-xs text-text">Reply <strong>STOP</strong> to opt-out. Reply <strong>HELP</strong> for support. Message &amp; data rates may apply. Messaging frequency may vary. Carriers are not liable for delayed or undelivered messages.</p>
                    </article>

                    <!-- 6. Retention of Your Personal Data -->
                    <article id="retention" class="scroll-mt-24 border border-border bg-surface p-6 sm:p-8 space-y-4">
                        <h2 class="font-display text-xl font-heading text-text">6. Retention of Your Personal Data</h2>
                        <p>The Company will retain Your Personal Data only for as long as is necessary for the purposes set out in this Privacy Policy, to comply with legal obligations, resolve disputes, and enforce Our legal agreements and policies. Unless otherwise stated, the retention periods below are maximum periods ("up to") and We may delete or anonymize data sooner when no longer needed:</p>
                        <div class="grid gap-3 sm:grid-cols-3">
                            <div class="rounded border border-border bg-bg p-4 space-y-1.5">
                                <div class="font-semibold text-text text-xs uppercase tracking-wide">Account Information</div>
                                <p class="text-xs">User Accounts: retained for the duration of Your Account relationship plus up to <strong>24 months</strong> after closure.</p>
                            </div>
                            <div class="rounded border border-border bg-bg p-4 space-y-1.5">
                                <div class="font-semibold text-text text-xs uppercase tracking-wide">Customer Support Data</div>
                                <p class="text-xs">Support tickets, correspondence, and chat transcripts: up to <strong>24 months</strong> for quality assurance, follow-up, and legal defense.</p>
                            </div>
                            <div class="rounded border border-border bg-bg p-4 space-y-1.5">
                                <div class="font-semibold text-text text-xs uppercase tracking-wide">Usage &amp; Server Logs</div>
                                <p class="text-xs">Website analytics (cookies, IPs, device IDs) and server logs: up to <strong>24 months</strong> from collection.</p>
                            </div>
                        </div>
                        <p>We may retain Personal Data beyond these periods for legal obligations (such as tax records), legal claims, Your explicit request, or routine backup schedules. When retention periods expire, Personal Data is securely deleted from active systems, isolated in encrypted backups until routine expiration, or converted into anonymized statistical data.</p>
                    </article>

                    <!-- 7. Transfer of Your Personal Data -->
                    <article id="transfer" class="scroll-mt-24 border border-border bg-surface p-6 sm:p-8 space-y-3">
                        <h2 class="font-display text-xl font-heading text-text">7. Transfer of Your Personal Data</h2>
                        <p>Your information, including Personal Data, is processed at the Company's operating offices and in any other places where the parties involved in the processing are located. This means that this information may be transferred to and maintained on computers located outside of Your state, province, country, or other governmental jurisdiction where data protection laws may differ.</p>
                        <p>Where required by applicable law, We will ensure that international transfers of Your Personal Data are subject to appropriate safeguards and supplementary measures. No transfer of Your Personal Data will take place to an organization or a country unless there are adequate controls in place for the security of Your data.</p>
                    </article>

                    <!-- 8. Delete Your Personal Data -->
                    <article id="delete-data" class="scroll-mt-24 border border-border bg-surface p-6 sm:p-8 space-y-3">
                        <h2 class="font-display text-xl font-heading text-text">8. Delete Your Personal Data</h2>
                        <p>You have the right to delete or request that We assist in deleting the Personal Data that We have collected about You. Our Service may give You the ability to delete certain information about You from within the Service.</p>
                        <p>You may update, amend, or delete Your information at any time by signing in to Your Account and visiting the account settings section, or by contacting Us to request access to, correction of, or deletion of Personal Data You have provided. We may retain certain information when We have a legal obligation or lawful basis to do so.</p>
                    </article>

                    <!-- 9. Disclosure & Security -->
                    <article id="disclosure" class="scroll-mt-24 border border-border bg-surface p-6 sm:p-8 space-y-4">
                        <h2 class="font-display text-xl font-heading text-text">9. Disclosure and Security of Your Personal Data</h2>
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong>Business Transactions:</strong> If the Company is involved in a merger, acquisition, or asset sale, Your Personal Data may be transferred. We will provide notice before Your Personal Data is transferred and becomes subject to a different Privacy Policy.</li>
                            <li><strong>Law Enforcement:</strong> Under certain circumstances, the Company may disclose Your Personal Data if required to do so by law or in response to valid requests by public authorities (e.g. a court or government agency).</li>
                            <li><strong>Other Legal Requirements:</strong> The Company may disclose Your Personal Data in the good-faith belief that such action is necessary to comply with a legal obligation, protect and defend Company rights or property, prevent or investigate wrongdoing, protect personal safety, or protect against legal liability.</li>
                        </ul>
                        <div class="pt-3 border-t border-border space-y-1.5">
                            <h3 class="font-semibold text-text">Security of Your Personal Data</h3>
                            <p>The security of Your Personal Data is important to Us, but remember that no method of transmission over the Internet or method of electronic storage is 100% secure. While We strive to use commercially reasonable means to protect Your Personal Data, We cannot guarantee its absolute security.</p>
                        </div>
                    </article>

                    <!-- 10. Children's Privacy & External Links -->
                    <article id="children" class="scroll-mt-24 border border-border bg-surface p-6 sm:p-8 space-y-4">
                        <h2 class="font-display text-xl font-heading text-text">10. Children's and Minors' Privacy &amp; External Links</h2>
                        <div class="space-y-2">
                            <h3 class="font-semibold text-text">Children's and Minors' Privacy</h3>
                            <p>The Service is not directed to, and We do not knowingly collect Personal Information from, anyone under the age of 16. If You are a parent or guardian and You believe Your child has provided Us with Personal Information, please contact Us. If We become aware that We have collected Personal Information from anyone under the age of 16, We will take steps to remove that information from Our servers as soon as reasonably possible. Where applicable law sets a higher age of consent, We may require parental or guardian consent.</p>
                        </div>
                        <div class="space-y-2 pt-3 border-t border-border">
                            <h3 class="font-semibold text-text">Links to Other Websites</h3>
                            <p>Our Service may contain links to other websites that are not operated by Us. If You click on a third-party link, You will be directed to that third party's site. We strongly advise You to review the Privacy Policy of every site You visit. We have no control over and assume no responsibility for the content, privacy policies, or practices of any third-party sites or services.</p>
                        </div>
                    </article>

                    <!-- 11. Changes & Contact Us -->
                    <article id="contact" class="scroll-mt-24 border border-border bg-surface p-6 sm:p-8 space-y-4">
                        <h2 class="font-display text-xl font-heading text-text">11. Changes to this Privacy Policy &amp; Contact Us</h2>
                        <p>We may update Our Privacy Policy from time to time. We will notify You of any changes by posting the new Privacy Policy on this page and letting You know via email and/or a prominent notice on Our Service prior to the change becoming effective, updating the "Last updated" date at the top of this Privacy Policy.</p>
                        <div class="rounded border border-border bg-bg p-5 space-y-2">
                            <div class="font-semibold text-text">Contact Us</div>
                            <p>If You have any questions about this Privacy Policy, You can contact Us:</p>
                            <ul class="list-disc pl-5 space-y-1">
                                <li>By email: <a href="mailto:hello@daxivo.net" class="text-link hover:underline">hello@daxivo.net</a></li>
                                <li>By visiting: <a href="{{ route('contact') }}" class="text-link hover:underline">https://daxivo.net/contact</a></li>
                            </ul>
                        </div>
                    </article>
                </div>
            </div>
        @else
            <div class="max-w-3xl space-y-6">
                @if($page === 'terms')
                    <div class="border border-border bg-surface p-6 space-y-3 text-sm text-text-muted leading-relaxed">
                        <h2 class="font-display text-lg font-heading text-text">1. Acknowledgment &amp; Contracting Entities</h2>
                        <p>These are the Terms and Conditions governing the use of the Daxivo website and Daxivo Console ("Service") and the agreement between You and Daxivo Analytics Solutions (Pvt) Ltd (Sri Lanka) / Daxivo Analytics Solutions LLC (United States). By accessing or using the Service, You agree to be bound by these Terms.</p>
                    </div>
                    <div class="border border-border bg-surface p-6 space-y-3 text-sm text-text-muted leading-relaxed">
                        <h2 class="font-display text-lg font-heading text-text">2. User Accounts &amp; Acceptable Use</h2>
                        <p>When You create an account with Us (directly or via Google Sign-In), You must provide accurate information and safeguard Your credentials. You may not attempt to access workspaces outside Your assigned permissions, bypass role-based access policies, or upload malicious content. Daxivo Console acts as an API governance system of record and does not proxy live production API traffic.</p>
                    </div>
                    <div class="border border-border bg-surface p-6 space-y-3 text-sm text-text-muted leading-relaxed">
                        <h2 class="font-display text-lg font-heading text-text">3. Subscriptions, Intellectual Property &amp; Limitation of Liability</h2>
                        <p>Paid plans are billed through Stripe according to the selected tier. You retain full ownership of all API specifications and workspace records You submit. To the maximum extent permitted by applicable law, the Service is provided "AS IS" and the Company's aggregate liability shall not exceed the amount actually paid by You through the Service in the preceding twelve months.</p>
                    </div>
                @elseif($page === 'cookies')
                    <div class="border border-border bg-surface p-6 space-y-3 text-sm text-text-muted leading-relaxed">
                        <h2 class="font-display text-lg font-heading text-text">Essential Cookies &amp; Local Preferences</h2>
                        <p>Daxivo uses essential session and CSRF cookies required for authentication and form protection. Browser local storage is used solely to remember your Light, Dark, or Auto theme preference.</p>
                    </div>
                @else
                    <div class="border border-border bg-surface p-6 space-y-3 text-sm text-text-muted leading-relaxed">
                        <h2 class="font-display text-lg font-heading text-text">Accessibility Commitment</h2>
                        <p>Daxivo is designed to support keyboard navigation, visible focus states, semantic headings, ARIA labels, and accessible text contrast across both light and dark themes.</p>
                    </div>
                @endif

                <div class="border border-border bg-surface p-6 flex flex-wrap items-center justify-between gap-4">
                    <p class="text-sm text-text-muted">Questions about privacy, governance, or security?</p>
                    <a href="{{ route('contact') }}" class="bg-accent px-5 py-2.5 text-sm font-medium text-on-accent hover:bg-accent-hover transition-quiet">Contact our team</a>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
