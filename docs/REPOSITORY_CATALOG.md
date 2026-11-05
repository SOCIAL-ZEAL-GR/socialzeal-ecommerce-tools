# Social Zeal — GitHub Repository Directory

Updated: **2026-11-05**. Ten private repositories: seven under `socialzealadv` (one archived) and three under `SOCIAL-ZEAL-GR`.

## Company repositories — SOCIAL-ZEAL-GR

These repositories exist and have a README, description and topics. Application implementation is pending.

| Repository | Purpose | Status |
| --- | --- | --- |
| [socialzeal-license-platform](https://github.com/SOCIAL-ZEAL-GR/socialzeal-license-platform) | One central licensing platform for commercial plugins and connectors | Planned project; README only |
| [socialzeal-plugin-sdk](https://github.com/SOCIAL-ZEAL-GR/socialzeal-plugin-sdk) | Shared licensing and update client SDK | Planned project; README only |
| [socialzeal-plugin-template](https://github.com/SOCIAL-ZEAL-GR/socialzeal-plugin-template) | Reusable WordPress plugin and connector starter | Planned project; README only |

The central platform is shared across products; individual connectors do not each need their own licensing server.

## Personal repositories — socialzealadv

| Repository | Classification | Where to find the work |
| --- | --- | --- |
| [talos-insurance-crm](https://github.com/socialzealadv/talos-insurance-crm) | Active product | `main` records the supplied RC9 PHP/MySQL source. UI work is preserved on `design/app-interface` and `feat/php-interface`. This does not establish that GitHub contains the latest hosting version. |
| [AI-ESTIASIS-APP-2026-15072026](https://github.com/socialzealadv/AI-ESTIASIS-APP-2026-15072026) | Documented v1.8 stable baseline | `main/apps-script/central-control`; README records a 2026-07-15 baseline. Preserve `archive/last-saved-2026-07-13` and `feature/operational-master-builder-v2`. Historical validation was not rerun in this account cleanup. |
| [AI-ESTIASIS-APP-2026](https://github.com/socialzealadv/AI-ESTIASIS-APP-2026) | Development work | [`develop`](https://github.com/socialzealadv/AI-ESTIASIS-APP-2026/tree/develop) contains 160 files at inspection, while `main` contains only the initial README and Git attributes. Feature and cleanup branches also contain implementation. Do not judge this repository by `main` alone. |
| [ai-estiasis-app](https://github.com/socialzealadv/ai-estiasis-app) | Earlier implementation / reference | `main` and `app-1.6-rebuild` pointed to the same commit during inspection. Contains cash, finance, personnel, central settings and supporting documentation. |
| [ESTIASIS-AI-V16](https://github.com/socialzealadv/ESTIASIS-AI-V16) | Legacy v1.6 reference | [`release/app16-stable`](https://github.com/socialzealadv/ESTIASIS-AI-V16/tree/release/app16-stable) contains six cash installer scripts plus notes and Git attributes. `main` is mostly notes. |
| [personal-space](https://github.com/socialzealadv/personal-space) | Workspace index and mixed e-commerce tools | See the file and branch map below. Existing source remains in place. |
| [AI-ESTIASIS-APP-2026-STABLE](https://github.com/socialzealadv/AI-ESTIASIS-APP-2026-STABLE) | **Archived placeholder** | README and Git attributes only; one branch and one initial commit at inspection. Archived with user authorization on 2026-11-05. This is not the documented v1.8 stable application source. |

Repository names and file counts alone do not prove code equivalence, deployment status or whether a branch has been merged. The repositories that contain source remain unarchived pending a full comparison.

## Workspace tools in personal-space

Source files were indexed, not moved or edited.

| Group | Existing files or branches |
| --- | --- |
| DailyDeals functions and logistics | [`functions_dailydeals`](../functions_dailydeals), [`functions_logistics_dailydeals`](../functions_logistics_dailydeals) |
| e-Franchising functions and widgets | [`functions_e-franchising.gr`](../functions_e-franchising.gr), [`E-FRANCHISING PLAN widget`](../E-FRANCHISING%20PLAN%20widget), [`maincode_widget_ujser`](../maincode_widget_ujser) |
| Category mapping and repricing | [`mapping_category_cd`](../mapping_category_cd), [`mapping_repricing_product_visibility.php`](../mapping_repricing_product_visibility.php); preserved branch `REPRICES` |
| Feed generation | Branch `cursor/build-product-feed-generation-system-63f0` contains additional files beyond `main` |
| Shopify utility | Branch `cursor/process-shopify-variations-from-text-file-51ca` contains `process_shopify_variations.py` |
| Other work to review | `cursor/analyze-user-feedback-trends-gpt-5.1-codex-high-0768`, `cursor/fix-product-sync-stock-gpt-5.1-codex-78e1`, `cursor/optimize-wp-all-import-speed-e4a0`, `socialzealadv-patch-1` |

Before extracting tools into separate company repositories, compare their branches, identify the authoritative versions and check any integrations. No branch was merged or removed in this pass.

## How to find everything

- [Company repositories](https://github.com/orgs/SOCIAL-ZEAL-GR/repositories): platform, SDK and plugin template.
- [Personal repositories](https://github.com/socialzealadv?tab=repositories): TALOS, Estiasis and workspace tools.
- Look for topics: `active-product`, `stable-baseline`, `development`, `legacy-reference`, `workspace-index`, `planned-project` and `placeholder`.
- The placeholder remains accessible as a private archive and can be unarchived from its settings.
- [Organization setup and future migration plan](ORGANIZATION_SETUP.md).

## Completed and remaining work

Completed: descriptions and topics for all ten repositories; archive of the unused placeholder; updated navigation and workspace inventory.

Pending: source comparison and canonical Estiasis development decision; deployment/integration audit before TALOS transfer; extraction of workspace tools; verified connector source import; licensing implementation; team and branch policy configuration.

All repositories remain private. This pass changed metadata, the archive status of one placeholder and administrative documentation only. It did not change application code, default branches, repository names, ownership, access permissions or deployment targets.
