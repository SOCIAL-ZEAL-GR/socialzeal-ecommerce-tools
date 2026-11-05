# Product Package Limits

## Εκδόσεις
- spec: 0.1.0
- last-updated: 2025-11-05
- references: `users/packages.yaml`

## Target Calculation
- `target_products = package.target_products`
- `overflow_limit = ceil(target_products * 1.10)`
- Για `CUSTOM`, τα όρια καταχωρίζονται ανά χρήστη (`users.model.package_limit`).

## Mapping Πακέτων → Κατηγορίες
- Κάθε πακέτο έχει default guidance:
  - BASIC → 2-3 κατηγορίες, μέγιστες επιλογές 30.
  - STARTER → 4-6 κατηγορίες.
  - ADVANCED → 8-12 κατηγορίες.
  - PRO → 12-18 κατηγορίες.
  - ELITE → 18+ κατηγορίες, απαιτεί extra monitoring.

## Validation στο Prediction
- Αν το αποτέλεσμα < `target_products`, εμφανίζεται warning «Δεν επιτυγχάνεται ο στόχος».
- Αν > `overflow_limit`, εμφανίζεται warning «Υπέρβαση ορίου (10%)» και δεν προχωρά export.

## Auto-adjustments
- Locked products υπολογίζονται first. Αν καταλαμβάνουν > overflow → απαιτείται manual review.
- Κατά υπολογισμό projections, αν οι κατηγορίες δεν επαρκούν, προτείνεται αύξηση ποσοστών ή νέα κατηγορία.

