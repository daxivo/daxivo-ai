# Daxivo Open Items

Items logged during build where confirmation, credentials, or external review are needed:

1. **Company Phone Numbers (Section 4):** Supplied numbers (`+94 41 095 0281` and `+1 212 042 0281`) appear to be invalid formats. Not published on the site until confirmed.
2. **Legal Registrations & US Address (Section 4):** Confirm both legal registrations (Sri Lanka Pvt Ltd and US Inc.) and the New York address (`101 Park Avenue, New York, NY 10178`). US entity and address are withheld from public pages until confirmed.
3. **Halden Theme Licence Scope (Section 1.4):** User supplied Halden HTML files in workspace; confirm licence covers `daxivo.net` as an end product and whether theme CSS/fonts may be reused on `app.daxivo.net`. App is styled independently with clean Blade + Tailwind/Alpine + Heroicons.
4. **NeMo Agent Toolkit (Section 6.4):** Excluded from Technology Showcase because NVIDIA marks it deprecated (October 2026) with end of life at the end of 2026. Logged for stakeholder decision.
5. **Lead Notification Email (`DAXIVO_LEAD_RECIPIENT`) (Section 6.3):** Currently unset in `.env`. Leads are stored in the `leads` table and viewable in the admin dashboard; set `DAXIVO_LEAD_RECIPIENT` to enable outbound email notifications.
6. **Legal Pages Review (Section 6.3):** Privacy, Terms, Cookies, and Accessibility pages are published as drafts. Logged for legal review.
7. **Deployment Credentials (Section 11):** `.env.deploy` is not present; deployment over FTPS to cPanel is pending credentials.
