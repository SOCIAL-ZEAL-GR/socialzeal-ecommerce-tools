# Estiasis — σύγκριση αποθετηρίων 05/11/2026

## Πού συνεχίζεται κάθε εργασία

| Ρόλος | Repository / branch |
| --- | --- |
| Τεκμηριωμένη σταθερή βάση v1.8 | [AI-ESTIASIS-APP-2026-15072026 / main](https://github.com/SOCIAL-ZEAL-GR/estiasis-platform) |
| Ξεχωριστή αναπτυξιακή υλοποίηση | [AI-ESTIASIS-APP-2026 / develop](https://github.com/SOCIAL-ZEAL-GR/estiasis-development/tree/develop) |
| Παλαιότερη βάση | [ai-estiasis-app](https://github.com/SOCIAL-ZEAL-GR/legacy-estiasis-early) |
| Παλαιά έκδοση v1.6 | [ESTIASIS-AI-V16 / release/app16-stable](https://github.com/SOCIAL-ZEAL-GR/legacy-estiasis-v16/tree/release/app16-stable) |
| Άδειο placeholder που ήδη αρχειοθετήθηκε | [AI-ESTIASIS-APP-2026-STABLE](https://github.com/SOCIAL-ZEAL-GR/estiasis-development-STABLE) |

## Αποτέλεσμα σύγκρισης

Ελέγχθηκαν όλα τα διαθέσιμα branches των τεσσάρων repositories με πηγές. Μετρήθηκαν διακριτά blobs για αρχεία `.gs`, `.js`, `.py`, `.php`, `.html`, συμπεριλαμβανομένων παλιών snapshots, δοκιμών και παραγόμενων templates.

| Repository | Διακριτά source blobs σε όλα τα branches | Δεν είναι byte-identical με αρχεία του v1.8 main |
| --- | --- | --- |
| `ai-estiasis-app` | 6 | 6 |
| `ESTIASIS-AI-V16` | 5 | 5 |
| `AI-ESTIASIS-APP-2026` | 89 | 89 |
| `AI-ESTIASIS-APP-2026-15072026` | 83 | 68 |

Αυτό αποδεικνύει ότι δεν πρόκειται απλώς για ίδια αντίγραφα με άλλα ονόματα. Δεν αποδεικνύει ότι κάθε διαφορά είναι χρήσιμη λειτουργία ή ότι κάποια έκδοση είναι ασφαλής για production. Χρειάζεται σύγκριση συμπεριφοράς και της πραγματικής εγκατάστασης πριν από ενοποίηση ή περαιτέρω αρχειοθέτηση.

Η σταθερή βάση περιέχει 15 source files στο `main`, ενώ το `develop` του αναπτυξιακού repository έχει 70 source files. Το `main` του τελευταίου είναι αρχικό scaffold· δεν αντικαταστάθηκε αυτόματα με μη ελεγμένο κώδικα. Δεν έγινε deployment ή διαγραφή ιστορικού.
