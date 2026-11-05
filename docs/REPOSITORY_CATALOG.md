# Social Zeal — GitHub Repository Directory

> Updated: 2026-11-05. This file is a navigation and organization index, not a deployment or migration instruction. All listed repositories are currently private and belong to the personal GitHub account `socialzealadv`.

## Existing repositories

| Repository | Purpose / current assessment | Notes |
| --- | --- | --- |
| [talos-insurance-crm](https://github.com/socialzealadv/talos-insurance-crm) | TALOS Insurance CRM (PHP/MySQL) | README documents the deployed RC9 source on `main` and the UI concept on `design/app-interface`. Keep private; do not deploy merely by modifying GitHub. |
| [AI-ESTIASIS-APP-2026-15072026](https://github.com/socialzealadv/AI-ESTIASIS-APP-2026-15072026) | Estiasis Apps Script verified v1.8 stable baseline (per its README) | Its README identifies `apps-script/central-control` as the authoritative source for that snapshot. |
| [AI-ESTIASIS-APP-2026](https://github.com/socialzealadv/AI-ESTIASIS-APP-2026) | Restaurant cash, personnel, payroll and operations application | Compare with Estiasis snapshots before consolidation. |
| [AI-ESTIASIS-APP-2026-STABLE](https://github.com/socialzealadv/AI-ESTIASIS-APP-2026-STABLE) | Estiasis named STABLE | Appears empty by repository-size metadata; do not assume it is the current source of truth. |
| [AI-ESTIASIS-APP-2026-15072026](https://github.com/socialzealadv/AI-ESTIASIS-APP-2026-15072026) | Dated Estiasis snapshot | Preserve its historical commits, tags and branches. |
| [ESTIASIS-AI-V16](https://github.com/socialzealadv/ESTIASIS-AI-V16) | Estiasis V16 repository | No root README found in the initial review. |
| [ai-estiasis-app](https://github.com/socialzealadv/ai-estiasis-app) | Estiasis application repository | Minimal README; needs comparison before any merge or archive. |
| [personal-space](https://github.com/socialzealadv/personal-space) | Personal workspace and this index | This directory is administrative documentation only. |

## Intended company structure — not created yet

A separate `Social Zeal` GitHub organization is proposed, with independent private repositories:

- `socialzeal-license-platform`: **one** central licensing authority for all commercial products.
- `socialzeal-plugin-sdk`: shared plugin licensing/update client.
- `socialzeal-plugin-template`: reusable connector skeleton.
- `wp-connector-oktabit`: Oktabit WordPress connector.
- `wp-connector-logicom`: Logicom WordPress connector.
- `talos-insurance-crm`: TALOS application.
- An Estiasis repository, after an authoritative-source audit.

These proposed repositories do **not** exist as a result of this document.

## Rules for safe organization

1. Keep proprietary repositories private by default.
2. Do not rename, transfer, archive, delete, force-push or consolidate repositories without checking source history and dependencies.
3. Do not change application source code when updating repository navigation or documentation.
4. Use feature branches and pull requests for development changes; protect production-relevant default branches where available.
5. Never commit API keys, customer data, SQL backups, environment credentials, production ZIP secrets or licensing signing keys.
6. GitHub is for source, version control and release pipelines. The Social Zeal Licensing Platform is the authority for customer licensing, domain activations and entitled update downloads.
7. For future licensing integration, apply shared SDK changes in isolated development branches with product-specific testing.

## How to find everything

- [GitHub account](https://github.com/socialzealadv)
- [All account repositories](https://github.com/socialzealadv?tab=repositories)
- [This repository directory](https://github.com/socialzealadv/personal-space/blob/main/docs/REPOSITORY_CATALOG.md)
- [TALOS README](https://github.com/socialzealadv/talos-insurance-crm/blob/main/README.md)
- [Estiasis baseline README](https://github.com/socialzealadv/AI-ESTIASIS-APP-2026-15072026/blob/main/README.md)

## Next manual/administrative steps

- Create the company GitHub organization (the current connected GitHub integration cannot create it).
- Decide organization handle and ownership policy.
- Verify references, webhooks, integrations, GitHub Actions and deployment dependencies before transfers.
- Audit Estiasis histories and files before choosing which repository remains the canonical development source.
- Add documented descriptions/topics, branch protection, and teams using GitHub repository/organization settings.

No repository moves, source-code modifications, or licensing integrations are implied by this catalog.
