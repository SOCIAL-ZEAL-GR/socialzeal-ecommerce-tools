# SOCIAL-ZEAL-GR — Organization setup and migration plan

Status: **initial organization completed; product migrations pending**. Updated 2026-11-05.

Organization: https://github.com/SOCIAL-ZEAL-GR
Current personal account: https://github.com/socialzealadv

The GitHub connection can access both accounts. Three private company repositories now exist: `socialzeal-license-platform`, `socialzeal-plugin-sdk` and `socialzeal-plugin-template`, each initialized with a README. Descriptions and topics classify all ten repositories. The unused personal `AI-ESTIASIS-APP-2026-STABLE` placeholder was archived with user authorization. Application source contents, existing branches, repository names, ownership and deployment targets were preserved. A later authorized organization pass moved workspace files into project/function folders and collected branch artifacts with identical blob SHAs. See [the current directory](REPOSITORY_CATALOG.md).

## Target repository map

| Company repository (existing or proposed) | Role | Source / migration policy |
| --- | --- | --- |
| `socialzeal-license-platform` | The **single central licensing service** for commercial plugins, connectors, and optionally SaaS products. Owns license issuance, product identifiers, entitlements, domain activations, renewals, audit records and update authorization. | Created, private, README initialized; implementation pending. Do not split per connector. |
| `socialzeal-plugin-sdk` | Versioned, reusable WordPress/PHP client for activation, validation and updates. No issuer signing keys or server authority in distributed code. | Created, private, README initialized; implementation pending. |
| `socialzeal-plugin-template` | Clean starter template, readme, CI skeleton, packaging rules and licensing-SDK interface. | Created, private, README initialized; implementation pending. |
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
- [x] Create the three platform/SDK/template repositories as **private**, each with a README and no product source initially.
- [x] Set descriptions and topics on all ten repositories.
- [x] Inspect personal default-branch trees and all Estiasis/workspace branch trees; index the findings.
- [x] Archive only the verified unused `AI-ESTIASIS-APP-2026-STABLE` placeholder with user authorization.
- [x] Update repository directory and workspace navigation.
- [ ] Configure team access, branch protection, secret-scanning and other policies separately; existing default branches remain unchanged.
- [ ] Inventory dependencies: webhooks, production CI, deploy keys, clone URLs, Actions secrets, integrations and external references.
- [ ] Complete Estiasis source/history comparison and verify the canonical development application before archiving any source-bearing repository.
- [ ] Migrate TALOS without losing Git history, after confirming deployment references and access settings.
- [ ] Import verified connector source from approved artifacts.
- [ ] Add the reusable SDK and central license API as **new development work**, separately from this no-code-change organization phase.
- [ ] Validate everything after migration, then update the catalog links to canonical organization locations.

## Future repository creation and transfers

At https://github.com/organizations/SOCIAL-ZEAL-GR/repositories choose **New repository**, select the organization as owner, enter each proposed repository name, and select **Private**. Add README only for genuinely new/empty projects; when transferring an existing repository, do **not** create an identically named target in advance.

For existing `talos-insurance-crm`, use **Settings > General > Danger Zone > Transfer ownership** on the original repository *after* completing the preflight; GitHub transfers preserve commit history, but external dependencies must be checked.

The metadata pass and actual workspace folder organization are complete. Seven root source files were relocated and 18 branch artifacts were collected without changes to their source contents. Existing branches were preserved, and a branch records the previous workspace layout. No repository was renamed, deleted or transferred; visibility, default branch names, access and deployments were unchanged. Only the verified placeholder is archived. See FILE_MOVES.md and ESTIASIS_REVIEW.md.

## Where to find everything

- Organization: https://github.com/SOCIAL-ZEAL-GR
- Organization repositories: https://github.com/orgs/SOCIAL-ZEAL-GR/repositories
- Existing personal repositories: https://github.com/socialzealadv?tab=repositories
- Current catalog: https://github.com/socialzealadv/personal-space/blob/main/docs/REPOSITORY_CATALOG.md
- This plan: https://github.com/socialzealadv/personal-space/blob/main/docs/ORGANIZATION_SETUP.md

## Workspace organization completed 2026-11-05

- [x] Relocate seven mixed root files into projects/dailydeals, projects/e-franchising and shared folders.
- [x] Collect 16 feed specifications and two experimental scripts from existing branches without modifying their blobs.
- [x] Preserve the previous layout on archive/workspace-before-organization-2026-11-05.
- [x] Compare source blob sets across all four Estiasis repositories with code. They are not byte-identical duplicates; preserve them pending functional consolidation.

[File moves and provenance](FILE_MOVES.md) · [Estiasis review](ESTIASIS_REVIEW.md).
