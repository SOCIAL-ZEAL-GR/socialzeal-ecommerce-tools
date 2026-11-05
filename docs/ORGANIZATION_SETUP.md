# SOCIAL-ZEAL-GR — Organization setup and migration plan

Status: **planning / preparation only**. Prepared 2026-11-05.

Organization: https://github.com/SOCIAL-ZEAL-GR
Current personal account: https://github.com/socialzealadv

The ChatGPT Codex Connector has installations on both accounts. At the time of writing, no repositories were returned for the new organization. This file does not create repositories, change deployment targets, transfer ownership, or alter product source code.

## Target repository map

| Proposed private repository under SOCIAL-ZEAL-GR | Role | Source / migration policy |
| --- | --- | --- |
| `socialzeal-license-platform` | The **single central licensing service** for commercial plugins, connectors, and optionally SaaS products. Owns license issuance, product identifiers, entitlements, domain activations, renewals, audit records and update authorization. | New repository; do not split per connector. |
| `socialzeal-plugin-sdk` | Versioned, reusable WordPress/PHP client for activation, validation and updates. No issuer signing keys or server authority in distributed code. | New repository, private. |
| `socialzeal-plugin-template` | Clean starter template, readme, CI skeleton, packaging rules and licensing-SDK interface. | New repository, private. |
| `wp-connector-oktabit` | Oktabit XML connector. | Import only after exact current code package / canonical source is confirmed. |
| `wp-connector-logicom` | Logicom XML connector. | Import only after exact current code package / canonical source is confirmed. |
| `talos-insurance-crm` | TALOS PHP/MySQL application. | Existing: https://github.com/socialzealadv/talos-insurance-crm ; transfer only after deployment/integrations audit. |
| `estiasis-platform` (tentative) | Canonical Estiasis source repository. | **Do not transfer or consolidate yet**. Compare all five repos before selecting a canonical source. |

## Implementation boundaries

- GitHub is source/version control. The license API and product runtime stay on independently controlled infrastructure.
- Customers buy via the appropriate Social Zeal commerce frontend; the central service issues licenses and handles entitlements.
- A product can have its own billing plan and license rules without receiving its own license server.
- Distributed commercial code cannot safely embed server secrets; PHP code obfuscation does not replace a server-side licensing authority.
- Use signed release artifacts / authenticated downloads, product-specific update channels and an outage-tolerant validation strategy.
- Protect license signing keys and any personal information outside repositories.

## Safe migration sequence

- [x] Connect personal GitHub account `socialzealadv`.
- [x] Create organization `SOCIAL-ZEAL-GR`.
- [x] Install the GitHub connector in the organization.
- [x] Inventory 7 personal repositories.
- [x] Publish a personal-account catalog at [REPOSITORY_CATALOG.md](REPOSITORY_CATALOG.md).
- [ ] Create the proposed organization repositories as **private**, with a README and no product source initially.
- [ ] Set repository descriptions, topics, default branches, team access, branch protection, secret-scanning and policy settings.
- [ ] Inventory dependencies: webhooks, production CI, deploy keys, clone URLs, Actions secrets, integrations and external references.
- [ ] Verify the canonical Estiasis application and compare commits, trees and release tags before any archiving.
- [ ] Migrate TALOS without losing Git history, after confirming deployment references and access settings.
- [ ] Import verified connector source from approved artifacts.
- [ ] Add the reusable SDK and central license API as **new development work**, separately from this no-code-change organization phase.
- [ ] Validate everything after migration, then update the catalog links to canonical organization locations.

## Practical instructions: create repositories

At https://github.com/organizations/SOCIAL-ZEAL-GR/repositories choose **New repository**, select the organization as owner, enter each proposed repository name, and select **Private**. Add README only for genuinely new/empty projects; when transferring an existing repository, do **not** create an identically named target in advance.

For existing `talos-insurance-crm`, use **Settings > General > Danger Zone > Transfer ownership** on the original repository *after* completing the preflight; GitHub transfers preserve commit history, but external dependencies must be checked.

Do not rename, delete, archive, force-push, change visibility or change source files as part of this step.

## Where to find everything

- Organization: https://github.com/SOCIAL-ZEAL-GR
- Organization repositories: https://github.com/orgs/SOCIAL-ZEAL-GR/repositories
- Existing personal repositories: https://github.com/socialzealadv?tab=repositories
- Current catalog: https://github.com/socialzealadv/personal-space/blob/main/docs/REPOSITORY_CATALOG.md
- This plan: https://github.com/socialzealadv/personal-space/blob/main/docs/ORGANIZATION_SETUP.md
