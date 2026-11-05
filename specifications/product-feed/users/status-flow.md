# Ροή Καταστάσεων Χρήστη

## Versioning
- spec: 0.1.0
- last-updated: 2025-11-05

## State Machine
- `pending`
  - Default κατάσταση μετά τη δημιουργία.
  - Επιτρέπονται ενέργειες: συμπλήρωση `feed_id`, ορισμός πακέτου, επιλογή templates.
- `active`
  - Προαπαιτούμενα: `feed_id` συμπληρωμένο, τουλάχιστον ένα template enabled.
  - Επιτρέπει exports & παραγωγή XML.
  - Κατά την ενεργοποίηση εκτελούμε validation (κατηγορίες, PROM, templates).
- `inactive`
  - Ενεργοποιείται από admin/ops.
  - XML templates εμφανίζουν μήνυμα «μη διαθέσιμο».
  - Χρησιμοποιείται για προσωρινό πάγωμα χωρίς απώλεια ρυθμίσεων.
- `banned`
  - Σκληρό κλείδωμα. Εμφανίζεται μόνιμο μήνυμα σφάλματος αντί για XML.
  - Απαιτεί αιτιολόγηση & audit entry.

## Transitions
- `pending → active`
  - Checks: feed_id not null, package set, τουλάχιστον μία κατηγορία και ένα template ενεργά.
  - Trigger: admin/ops «Activate». Συνήθως μετά το πρώτο prediction.
- `active → inactive`
  - Trigger: admin/ops «Pause exports» ή auto-event (π.χ. αποτυχία validation).
- `inactive → active`
  - Οι ίδιες προϋποθέσεις με το αρχικό activate.
- `active → banned`
  - Trigger: admin «Ban user». Απενεργοποίηση exports, διαγραφή future jobs.
- `inactive → banned`
  - Trigger: admin.
- `banned → inactive`
  - Επιτρέπεται μόνο από admin με αιτιολόγηση. Απαιτεί νέο QA cycle πριν το `inactive → active`.

## Edge Cases & Guards
- Έλλειψη `feed_id`: μπλοκάρει οποιαδήποτε προσπάθεια ενεργοποίησης.
- Αφαίρεση όλων των templates: auto-downgrade σε `inactive`.
- Μπλοκάρουμε αλλαγή `status` μέσω API για role=user (read-only view).
- Κατά το `banned`, κλειδώνουμε και τα cron jobs/exports.

## Notifications
- Ενεργοποίηση: email στον χρήστη με links προς templates & category review.
- Pause/Inactive: ενημέρωση με οδηγίες επανενεργοποίησης.
- Ban: μήνυμα προς user + ops channel για audit.

