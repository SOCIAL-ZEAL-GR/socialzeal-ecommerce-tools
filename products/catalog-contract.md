# Product Catalog Contract

## Εκδόσεις
- spec: 0.1.0
- last-updated: 2025-11-05

## Υποχρεωτικά Πεδία
- `id` (UUID ή integer)
- `sku` (string, unique per tenant)
- `title` (string, max 255)
- `description` (string, rich text allowed)
- `category_id` (foreign key προς `categories/tree.json`)
- `prom_code` (enum από `suppliers/prom-codes.yaml`)
- `price` (decimal, 2 digits)
- `stock` (integer ≥ 0)
- `images` (array of URLs, τουλάχιστον 1)
- `availability` (enum: in_stock, out_of_stock, preorder)
- `updated_at` (datetime)

## Προαιρετικά Πεδία
- `brand`
- `mpn`
- `gtin`
- `weight`
- `dimensions`
- `color`, `size`, `material`
- `shipping_cost`
- `extra_attributes` (key/value map)

## Data Quality Rules
- `sku` must be alphanumeric with `-`/`_` allowed.
- `price` > 0 όταν `availability != out_of_stock`.
- `images` πρέπει να είναι HTTPS και προσβάσιμα.
- `prom_code` required σε όλα τα προϊόντα.
- `category_id` πρέπει να αναφέρεται σε leaf node.

## API Contracts
- `GET /products` → pagination, filters σε `category_id`, `prom_code`, `updated_at`.
- `POST /products` → bulk upsert (JSON/CSV).
- `PATCH /products/{id}` → μερική ενημέρωση.
- `DELETE /products/{id}` → soft delete (flag `is_active=false`).

## Validation Flow
1. Ingestion layer διαβάζει δεδομένα από ERP/CSV.
2. Εκτελούνται schema checks.
3. Στέλνεται event `ProductUpdated`.
4. Prediction & locking modules ενημερώνονται.

