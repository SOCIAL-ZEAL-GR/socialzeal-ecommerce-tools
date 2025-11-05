# Category Importer Spec

## Εκδόσεις
- spec: 0.1.0
- last-updated: 2025-11-05

## Σκοπός
Αυτόματος συγχρονισμός του δέντρου κατηγοριών από το Google Sheet
`1ZNVeCXehKWbR0r6MxAHoWPKloK2ldghaHpvrdPe650M` ώστε το σύστημα να
διαθέτει πάντα ενημερωμένη δομή χωρίς χειροκίνητη συντήρηση.

## Ροή Εργασίας
1. Scheduler (ανά 6 ώρες) καλεί job `CategoryImporter`.
2. Κατεβάζει CSV μέσω του export link.
3. Validates columns: `id`, `name`, `parent_id`, `level`, `path`.
4. Δημιουργεί/ενημερώνει `categories/tree.json` με νέα `last_import` timestamp.
5. Για κάθε νέο node: θέτει `status=new` για UI highlighting.
6. Για nodes με `disabled=true`: διατηρείται στο JSON αλλά σημαδεύεται για απόκρυψη.

## Δομή CSV (παράδειγμα)
```
id,parent_id,name,level,path,disabled
home-garden,,Σπίτι - Κήπος,0,Σπίτι - Κήπος,
home-garden/garden,home-garden,Κήπος,1,Σπίτι - Κήπος > Κήπος,
```

## Validation
- `level` <= 1 (ώστε το μέγιστο βάθος να είναι 2).
- `parent_id` πρέπει να υπάρχει για level>0.
- Paths πρέπει να είναι μοναδικά.
- Αν εντοπιστεί αλλαγή ονόματος, δημιουργείται audit entry.

## Outputs
- Ενημέρωση JSON + δημιουργία `categories/history/{timestamp}.json` για rollback.
- Trigger `CategoriesUpdated` event για να ενημερωθούν caches/clients.
- Καταγραφή σε log `logs/importer.log`.

## Σφάλματα & Alerts
- Αν αποτύχει το download → retry 3 φορές, έπειτα alert σε ops.
- Validation failure → job stops, κρατά previous version.

