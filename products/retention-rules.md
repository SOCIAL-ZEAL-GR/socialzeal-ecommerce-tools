# Retention Rules & Sales Counters

## Εκδόσεις
- spec: 0.1.0
- last-updated: 2025-11-05

## Στόχος
Να διατηρούμε σταθερά προϊόντα στα feeds με βάση επιδόσεις πωλήσεων,
αποφεύγοντας την περιστροφή υψηλών performers κατά τις ανανεώσεις.

## Sales Counters
- `sales_rolling`: μετρητής πωλήσεων σε configurable rolling window (default 30 ημέρες).
- `sales_total`: συνολικός lifetime counter (για analytics).
- Τα counters ενημερώνονται μέσω API integration με ERP / order system.

## Retention Logic
- Αν `sales_rolling >= 10`, το προϊόν δεν αφαιρείται σε re-calc (hard retain).
- Στόχος: ≥50% του feed να έχει `sales_rolling >= 2`.
- Προϊόντα με `sales_rolling < 2` επιτρέπεται να αντικαθίστανται, εκτός αν δεν υπάρχει επαρκές pool.

## Process
1. Πριν το prediction, φιλτράρουμε retained προϊόντα και τα καταμετρούμε ως «locked».
2. Αν retained προϊόντα υπερβαίνουν `package_overflow`, ειδοποιούμε ops για cleanup.
3. Κατά το export, retained προϊόντα σημειώνονται με flag `retained=true`.

## Exceptions
- Admin μπορεί να force-remove retained προϊόντα (λόγοι: λάθη δεδομένων, ban supplier).
- Διατηρούμε audit trail με actor, reason.

## Reports
- Dashboard: δείχνει ποσοστό retained προϊόντων και επίτευξη στόχου 50%.
- Alerts όταν retention πέφτει < 40% ή > 80% (ένδειξη χαμηλής/υψηλής ανανέωσης).

