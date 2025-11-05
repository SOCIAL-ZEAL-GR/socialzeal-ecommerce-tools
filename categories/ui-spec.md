# UI Spec: Επιλογή Κατηγοριών

## Εκδόσεις
- spec: 0.1.0
- last-updated: 2025-11-05

## Components
- **CategoryTreeSidebar**
  - Lazy-load nodes μέσω API `/categories/tree?parent_id=...`.
  - Προβολή breadcrumbs + αναζήτηση (full-text πάνω σε name/path).
- **SelectionPanel**
  - Λίστα επιλεγμένων κατηγοριών με input slider για το ποσοστό.
  - Inline validation (min/max, sum=100%).
- **SummaryCard**
  - Δείχνει Target N, διαθέσιμα προϊόντα από prediction, overflow.
  - Alerts για ελλείψεις ή υπερκαλύψεις.
- **ApprovalBanner**
  - Όταν ο χρήστης ζητήσει αλλαγή, εμφανίζει status «Pending Ops approval».

## User Flows
1. Επιλογή νέας κατηγορίας
   - Επιλέγει node → εμφανίζεται modal «Κατανομή ποσοστού».
   - Ορίζει ποσοστό (default: equal redistribution) → αποθηκεύεται τοπικά.
   - Button «Save Draft» (δεν στέλνει approval) και «Submit for Review» (στέλνει request).
2. Τροποποίηση υφιστάμενης
   - Αν κατηγορία είναι locked, εμφανίζεται info tooltip «Contact ops».
   - Αλλιώς ο slider ενεργός, αλλαγές οδηγούν σε νέο approval.
3. Αφαίρεση
   - Επιτρεπτή μόνο μέσω αιτήματος. Προβάλλεται confirmation modal για επιπτώσεις σε prediction.

## API Interactions
- `GET /users/{id}/categories` → current selections (read-only για user).
- `POST /users/{id}/categories/requests` → δημιουργία ή ενημέρωση αιτήματος.
- `GET /users/{id}/categories/requests/{request_id}` → status (pending/approved/rejected).
- `POST /users/{id}/categories/requests/{request_id}/approve` → από admin/ops.

## Validation Messages
- «Τα ποσοστά πρέπει να αθροίζουν σε 100%.»
- «Αυτή η κατηγορία προστέθηκε πρόσφατα, απαιτεί επιβεβαίωση.»
- «Ο συνδυασμός κατηγοριών/target οδηγεί σε <TARGET% κάλυψη. Προσθέστε νέες κατηγορίες.»

## Accessibility
- Keyboard navigation στο δέντρο (arrow keys, enter για επιλογή).
- Sliders με input fallback (numeric field).
- Ειδοποιήσεις via ARIA live regions για validation errors.

