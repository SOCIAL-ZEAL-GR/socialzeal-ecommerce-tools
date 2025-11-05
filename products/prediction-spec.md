# Prediction Engine Specification

## Εκδόσεις
- spec: 0.1.0
- last-updated: 2025-11-05

## Στόχος
Να εκτιμηθεί ο αριθμός διαθέσιμων προϊόντων ανά κατηγορία και συνολικά
για κάθε χρήστη, λαμβάνοντας υπόψη πακέτο, ποσοστά, PROM φίλτρα, locks και retention.

## Είσοδοι
- `User.package_limit`, `package_overflow`
- `UserCategorySelection` (category_id, weight)
- `UserPromPolicy` (allow/deny)
- `Product` dataset (category_id, prom_code, stock, is_locked, sales_rolling)
- `ProductAssignment` (τρέχοντα locks)
- Config: minimum stock threshold, retention rules

## Αλγόριθμος
1. Φιλτράρουμε προϊόντα ανά κατηγορία / PROM.
2. Εξαιρούμε `is_locked=true` που ανήκουν σε άλλους χρήστες (cap=3).
3. Υπολογίζουμε διαθέσιμα ανά κατηγορία (`available_count`).
4. Υπολογίζουμε στόχο ανά κατηγορία: `category_target = floor(package_limit * weight / 100)`.
5. Αν `available_count < category_target`, σημειώνουμε deficit.
6. Summaries παράγονται σε επίπεδο χρήστη: `total_available`, `total_target`, `overflow_limit`.
7. Αν `total_available < total_target` → flag recommendation για νέες κατηγορίες.

## Παραδοτέα
- JSON response:
```json
{
  "user_id": "...",
  "categories": [
    {"id": "home-garden/garden", "target": 12000, "available": 11050, "deficit": 950},
    {"id": "auto-moto/auto", "target": 8000, "available": 8500, "overflow": 500}
  ],
  "total_target": 20000,
  "total_available": 19550,
  "overflow_limit": 22000,
  "status": "warning",
  "messages": ["Κατηγορία home-garden/garden χρειάζεται +950 προϊόντα"]
}
```

## Alerts
- `warning`: όταν κάποια κατηγορία έχει deficit ή υπάρχει overflow.
- `error`: όταν συνολικό διαθέσιμο < 70% του target ή export validation αποτυγχάνει.

## Integration
- Εκτελείται πριν από κάθε export και μετά από αλλαγές σε κατηγορίες/PROM.
- Αποτελέσματα αποθηκεύονται στο `ExportJob.prediction_snapshot`.

