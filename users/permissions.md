# Δικαιώματα & Ρόλοι Χρηστών

## Εκδόσεις
- spec: 0.1.0
- last-updated: 2025-11-05

## Ρόλοι
- **admin**
  - Πλήρης πρόσβαση σε όλα τα πεδία και ρυθμίσεις.
  - Διαχείριση πακέτων, status changes, template registry.
  - Άμεση πρόσβαση σε export history και audit logs.
- **ops**
  - Διαχείριση καθημερινών ρυθμίσεων (κατηγορίες, PROM policies, templates per user).
  - Μπορεί να ενεργοποιήσει/απενεργοποιήσει χρήστες αλλά όχι να αλλάξει πακέτο.
  - Εκκινεί manual exports και βλέπει logs.
- **user**
  - Read-only προβολή των ρυθμίσεων του.
  - Μπορεί να αιτηθεί αλλαγές (categories, templates) μέσω UI αλλά απαιτείται έγκριση.
  - Πρόσβαση σε export downloads και ιστορικό.

## Πίνακας Δικαιωμάτων

| Field/Action                  | admin | ops | user |
|------------------------------|:-----:|:---:|:----:|
| Δημιουργία χρήστη            |  ✅   | ✅* |  ❌  |
| Επεξεργασία `username`/`email` |  ❌   | ❌  |  ❌  |
| Ορισμός `feed_id`            |  ✅   | ✅  |  ❌  |
| Μεταβολή `status`            |  ✅   | ✅  |  ❌  |
| Επιλογή `package`            |  ✅   | ❌  |  ❌  |
| Μεταβολή `xml_templates`     |  ✅   | ✅  |  ❌  |
| Προβολή export history       |  ✅   | ✅  |  ✅  |
| Εκτέλεση export              |  ✅   | ✅  |  ✅**|
| Διαχείριση κατηγοριών        |  ✅   | ✅  |  Αίτημα |
| Διαχείριση PROM              |  ✅   | ✅  |  Αίτημα |


*`ops` μπορούν να δημιουργήσουν χρήστες αλλά απαιτείται auto-assign `admin` review.

**Ο χρήστης μπορεί να εκκινήσει export μόνο όταν βρίσκεται σε `active` status και δεν υπάρχουν validation errors.

## Audit
- Όλες οι μεταβολές σε `status`, `package`, `feed_id` καταγράφονται με timestamp, actor, reason.
- Παρέχεται hook για push σε εξωτερικό SIEM/Sentry.

## Policy Hooks
- `before_status_change`: επιβεβαιώνει ότι ο actor έχει τα απαραίτητα permissions.
- `after_package_change`: recalculates target products και ενημερώνει prediction queue.
- `user_request_submitted`: αποθηκεύει αιτήματα χρηστών που απαιτούν χειροκίνητη επιβεβαίωση.

