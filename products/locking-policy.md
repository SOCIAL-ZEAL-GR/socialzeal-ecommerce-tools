# Product Locking Policy

## Εκδόσεις
- spec: 0.1.0
- last-updated: 2025-11-05

## Στόχος
Να διασφαλίσουμε ότι κάθε προϊόν εμφανίζεται έως σε 3 XML feeds συνολικά,
με σταθερές αναθέσεις («locks») ανά export ώστε να αποφεύγονται διακυμάνσεις.

## Βασικές Έννοιες
- **Lock Slot**: Μία δέσμευση προϊόντος για συγκεκριμένο χρήστη/template.
- **Global Cap**: Μέγιστο 3 locks ανά προϊόν (σε όλα τα templates/χρήστες).
- **Lock Status**: {reserved, active, released}.

## Ροή Λειτουργίας
1. Κατά το export engine, για κάθε προϊόν που επιλέγεται, δημιουργείται/ενημερώνεται εγγραφή `ProductAssignment`.
2. Τα locks χαρακτηρίζονται `active` μετά την επιτυχή παραγωγή XML.
3. Όταν ένα προϊόν αφαιρεθεί από το feed, το lock γίνεται `released` αλλά διατηρείται ιστορικά.

## Validation
- Πριν δεσμεύσουμε νέο προϊόν, ελέγχουμε `active` locks count.
- Αν `count >= 3`, το προϊόν απορρίπτεται.
- Για custom policy μπορούμε να επιτρέψουμε «soft hold» όπου ένα released lock κρατά 1 slot για ορισμένο διάστημα.

## APIs
- `POST /locks` για batch δημιουργία (internal use).
- `DELETE /locks/{id}` → release (μόνο admin/ops).
- `GET /products/{id}/locks` → αναφορά ανά προϊόν.

## Συντήρηση
- Nightly job καθαρίζει `released` locks > 30 ημέρες (εκτός αν policy κρατά slot).
- Logs αποθηκεύονται στο `logs/locks.log` με product_id, user_id, action.

