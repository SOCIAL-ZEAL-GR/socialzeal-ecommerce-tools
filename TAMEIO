function onOpen() {
  SpreadsheetApp.getUi()
    .createMenu('Κλείσιμο Ταμείου')
    .addItem('Αποθήκευση Νέας Έκδοσης', 'saveDraftClosing')
    .addItem('Φόρτωση Τρέχοντος Προχείρου', 'loadCurrentDraft')
    .addItem('Οριστικό Κλείσιμο Τελευταίας Έκδοσης', 'postFinalClosing')
    .addItem('Επανεκτέλεση Οριστικού Κλεισίματος', 'forceRepostFinalClosing')
    .addItem('Έλεγχος Φύλλων', 'checkRequiredSheets')
    .addToUi();
}

function checkRequiredSheets() {
  const ss = SpreadsheetApp.getActiveSpreadsheet();

  const requiredSheets = [
    'ΑΝΑΖΗΤΗΣΗ ΤΑΜΕΙΟΥ',
    'ΦΟΡΜΑ ΤΑΜΕΙΟΥ',
    'ΑΝΑΛΥΣΗ ΚΛΕΙΣΙΜΑΤΟΣ',
    'ΠΡΟΣΩΡΙΝΕΣ ΚΑΤΑΧΩΡΗΣΕΙΣ',
    'ΠΡΟΣΩΡΙΝΕΣ ΒΑΡΔΙΕΣ ΚΛΕΙΣΙΜΑΤΟΣ',
    'ΠΡΟΣΩΡΙΝΕΣ ΠΗΓΕΣ ΕΣΟΔΩΝ',
    'ΠΡΟΣΩΡΙΝΑ ΕΞΟΔΑ ΚΛΕΙΣΙΜΑΤΟΣ',
    'ΠΡΟΣΩΡΙΝΕΣ ΠΛΗΡΩΜΕΣ ΠΡΟΣΩΠΙΚΟΥ',
    'ΠΡΟΣΩΡΙΝΕΣ ΠΛΗΡΩΜΕΣ ΠΡΟΜΗΘΕΥΤΩΝ',
    'ΗΜΕΡΗΣΙΟ ΤΑΜΕΙΟ',
    'ΚΙΝΗΣΕΙΣ ΒΑΡΔΙΕΣ ΠΡΟΣΩΠΙΚΟΥ',
    'ΚΙΝΗΣΕΙΣ ΠΗΓΩΝ ΕΣΟΔΩΝ',
    'ΚΙΝΗΣΕΙΣ ΕΞΟΔΩΝ',
    'ΠΛΗΡΩΜΕΣ ΠΡΟΣΩΠΙΚΟΥ',
    'ΚΙΝΗΣΕΙΣ ΠΡΟΜΗΘΕΥΤΩΝ',
    'ID COUNTERS'
  ];

  let message = '';

  requiredSheets.forEach(name => {
    const sheet = ss.getSheetByName(name);
    message += name + ': ' + (sheet ? 'OK' : 'ΛΕΙΠΕΙ') + '\n';
  });

  Logger.log(message);
  ss.toast('Ο έλεγχος ολοκληρώθηκε. Δες Executions → Logs.', 'Έλεγχος Φύλλων', 8);
}

function saveDraftClosing() {
  const ss = SpreadsheetApp.getActiveSpreadsheet();

  const form = getSheetOrThrow_(ss, 'ΦΟΡΜΑ ΤΑΜΕΙΟΥ');
  const analysis = getSheetOrThrow_(ss, 'ΑΝΑΛΥΣΗ ΚΛΕΙΣΙΜΑΤΟΣ');
  const tempMain = getSheetOrThrow_(ss, 'ΠΡΟΣΩΡΙΝΕΣ ΚΑΤΑΧΩΡΗΣΕΙΣ');

  let closingId = form.getRange('A3').getValue();

  if (!closingId) {
    closingId = generateNextId_('CLOSING', 'CC');
    form.getRange('A3').setValue(closingId);
    analysis.getRange('A3').setValue(closingId);
  }

  if (form.getRange('D3').getValue() === 'Οριστικό') {
    ss.toast('Το κλείσιμο είναι ήδη οριστικό και δεν μπορεί να αποθηκευτεί νέα έκδοση.', 'Κλείσιμο Ταμείου', 7);
    return;
  }

  const closingDate = form.getRange('B3').getValue();
  const store = form.getRange('C3').getValue();

  if (!closingDate || !store) {
    ss.toast('Λείπει ημερομηνία ή κατάστημα.', 'Κλείσιμο Ταμείου', 6);
    return;
  }

  const version = getNextVersion_(tempMain, closingId);
  const currentStatus = form.getRange('D3').getValue();
  const status = currentStatus === 'Προς Έλεγχο' ? 'Προς Έλεγχο' : 'Πρόχειρο';

  const cashier = form.getRange('E3').getValue();
  const auditor = form.getRange('F3').getValue();
  const now = new Date();

  form.getRange('D3').setValue(status);
  form.getRange('G3').setValue(version);
  form.getRange('H3').setValue(now);

  analysis.getRange('A3').setValue(closingId);
  analysis.getRange('B3').setValue(closingDate);
  analysis.getRange('C3').setValue(store);
  analysis.getRange('D3').setValue(status);
  analysis.getRange('E3').setValue(cashier);
  analysis.getRange('F3').setValue(auditor);
  analysis.getRange('G3').setValue(version);
  analysis.getRange('H3').setValue(now);

  tempMain.appendRow([
    closingId, version, closingDate, '', store, status, cashier, auditor, now,
    form.getRange('G6').getValue(),
    form.getRange('G7').getValue(),
    form.getRange('G8').getValue(),
    form.getRange('G9').getValue(),
    form.getRange('G10').getValue(),
    form.getRange('G11').getValue(),
    form.getRange('G12').getValue(),
    form.getRange('G13').getValue(),
    form.getRange('G14').getValue(),
    form.getRange('G15').getValue(),
    form.getRange('G16').getValue(),
    form.getRange('G17').getValue(),
    form.getRange('G18').getValue(),
    form.getRange('G19').getValue(),
    form.getRange('G22').getValue(),
    form.getRange('G23').getValue(),
    form.getRange('G24').getValue(),
    form.getRange('G25').getValue(),
    form.getRange('G26').getValue(),
    form.getRange('G27').getValue(),
    form.getRange('G28').getValue(),
    form.getRange('G31').getValue(),
    form.getRange('G32').getValue(),
    form.getRange('G33').getValue(),
    form.getRange('G34').getValue(),
    form.getRange('G35').getValue(),
    form.getRange('G36').getValue(),
    form.getRange('G37').getValue(),
    form.getRange('G38').getValue(),
    now, '', ''
  ]);

  saveTempShifts_(form, getSheetOrThrow_(ss, 'ΠΡΟΣΩΡΙΝΕΣ ΒΑΡΔΙΕΣ ΚΛΕΙΣΙΜΑΤΟΣ'), closingId, version, closingDate, store);
  saveTempSources_(analysis, getSheetOrThrow_(ss, 'ΠΡΟΣΩΡΙΝΕΣ ΠΗΓΕΣ ΕΣΟΔΩΝ'), closingId, version, closingDate, store);
  saveTempExpenses_(form, getSheetOrThrow_(ss, 'ΠΡΟΣΩΡΙΝΑ ΕΞΟΔΑ ΚΛΕΙΣΙΜΑΤΟΣ'), closingId, version, closingDate, store);
  saveTempStaffPays_(analysis, getSheetOrThrow_(ss, 'ΠΡΟΣΩΡΙΝΕΣ ΠΛΗΡΩΜΕΣ ΠΡΟΣΩΠΙΚΟΥ'), closingId, version, closingDate, store);
  saveTempSupplierPays_(analysis, getSheetOrThrow_(ss, 'ΠΡΟΣΩΡΙΝΕΣ ΠΛΗΡΩΜΕΣ ΠΡΟΜΗΘΕΥΤΩΝ'), closingId, version, closingDate, store);

  ss.toast('Αποθηκεύτηκε νέα έκδοση: V' + version, 'Κλείσιμο Ταμείου', 6);
}

function loadCurrentDraft() {
  const ss = SpreadsheetApp.getActiveSpreadsheet();

  const search = getSheetOrThrow_(ss, 'ΑΝΑΖΗΤΗΣΗ ΤΑΜΕΙΟΥ');
  const form = getSheetOrThrow_(ss, 'ΦΟΡΜΑ ΤΑΜΕΙΟΥ');
  const analysis = getSheetOrThrow_(ss, 'ΑΝΑΛΥΣΗ ΚΛΕΙΣΙΜΑΤΟΣ');
  const tempMain = getSheetOrThrow_(ss, 'ΠΡΟΣΩΡΙΝΕΣ ΚΑΤΑΧΩΡΗΣΕΙΣ');

  const store = search.getRange('B3').getValue();
  const searchDate = search.getRange('B4').getValue();

  if (!store || !searchDate) {
    ss.toast('Συμπλήρωσε B3 Κατάστημα και B4 Ημερομηνία.', 'Κλείσιμο Ταμείου', 7);
    return;
  }

  const draft = findLatestDraftByStoreDate_(tempMain, store, searchDate);

  if (!draft) {
    ss.toast('Δεν βρέθηκε πρόχειρο για αυτό το κατάστημα και ημερομηνία.', 'Κλείσιμο Ταμείου', 8);
    return;
  }

  const closingId = draft[0];
  const version = draft[1];

  search.getRange('B7').setValue(closingId);
  search.getRange('B8').setValue(version);
  search.getRange('B9').setValue(draft[8]);

  clearClosingInputRanges_(form, analysis);

  form.getRange('A3').setValue(draft[0]);
  form.getRange('B3').setValue(draft[2]);
  form.getRange('C3').setValue(draft[4]);
  form.getRange('D3').setValue(draft[5]);
  form.getRange('E3').setValue(draft[6]);
  form.getRange('F3').setValue(draft[7]);
  form.getRange('G3').setValue(draft[1]);
  form.getRange('H3').setValue(draft[8]);

  analysis.getRange('A3').setValue(draft[0]);
  analysis.getRange('B3').setValue(draft[2]);
  analysis.getRange('C3').setValue(draft[4]);
  analysis.getRange('D3').setValue(draft[5]);
  analysis.getRange('E3').setValue(draft[6]);
  analysis.getRange('F3').setValue(draft[7]);
  analysis.getRange('G3').setValue(draft[1]);
  analysis.getRange('H3').setValue(draft[8]);

  form.getRange('G6').setValue(draft[9]);
  form.getRange('G7').setValue(draft[10]);
  form.getRange('G8').setValue(draft[11]);
  form.getRange('G9').setValue(draft[12]);
  form.getRange('G10').setValue(draft[13]);
  form.getRange('G11').setValue(draft[14]);
  form.getRange('G12').setValue(draft[15]);
  form.getRange('G13').setValue(draft[16]);
  form.getRange('G14').setValue(draft[17]);
  form.getRange('G15').setValue(draft[18]);
  form.getRange('G16').setValue(draft[19]);
  form.getRange('G17').setValue(draft[20]);
  form.getRange('G18').setValue(draft[21]);
  form.getRange('G19').setValue(draft[22]);

  form.getRange('G22').setValue(draft[23]);
  form.getRange('G23').setValue(draft[24]);
  form.getRange('G24').setValue(draft[25]);
  form.getRange('G25').setValue(draft[26]);
  form.getRange('G26').setValue(draft[27]);
  form.getRange('G27').setValue(draft[28]);
  form.getRange('G28').setValue(draft[29]);

  form.getRange('G31').setValue(draft[30]);
  form.getRange('G32').setValue(draft[31]);
  form.getRange('G33').setValue(draft[32]);
  form.getRange('G34').setValue(draft[33]);
  form.getRange('G35').setValue(draft[34]);
  form.getRange('G36').setValue(draft[35]);
  form.getRange('G37').setValue(draft[36]);
  form.getRange('G38').setValue(draft[37]);

  loadTempShiftsToForm_(ss, form, closingId, version);
  loadTempSourcesToAnalysis_(ss, analysis, closingId, version);
  loadTempExpensesToForm_(ss, form, closingId, version);
  loadTempStaffPaysToAnalysis_(ss, analysis, closingId, version);
  loadTempSupplierPaysToAnalysis_(ss, analysis, closingId, version);

  ss.toast('Φορτώθηκε το ' + closingId + ' / V' + version, 'Κλείσιμο Ταμείου', 8);
}

function postFinalClosing() {
  const ss = SpreadsheetApp.getActiveSpreadsheet();
  const form = getSheetOrThrow_(ss, 'ΦΟΡΜΑ ΤΑΜΕΙΟΥ');

  const closingId = form.getRange('A3').getValue();

  if (!closingId) {
    ss.toast('Δεν υπάρχει Closing ID.', 'Κλείσιμο Ταμείου', 6);
    return;
  }

  const tempMain = getSheetOrThrow_(ss, 'ΠΡΟΣΩΡΙΝΕΣ ΚΑΤΑΧΩΡΗΣΕΙΣ');
  const finalMain = getSheetOrThrow_(ss, 'ΗΜΕΡΗΣΙΟ ΤΑΜΕΙΟ');

  if (existsClosingId_(finalMain, closingId)) {
    ss.toast('Το κλείσιμο έχει ήδη οριστικοποιηθεί. Χρησιμοποίησε Επανεκτέλεση Οριστικού Κλεισίματος.', 'Κλείσιμο Ταμείου', 8);
    return;
  }

  const latestVersion = getLatestVersion_(tempMain, closingId);

  if (!latestVersion) {
    ss.toast('Δεν βρέθηκε αποθηκευμένη έκδοση.', 'Κλείσιμο Ταμείου', 6);
    return;
  }

  copyRowsByClosingAndVersion_(tempMain, finalMain, closingId, latestVersion);
  copyRowsByClosingAndVersion_(getSheetOrThrow_(ss, 'ΠΡΟΣΩΡΙΝΕΣ ΒΑΡΔΙΕΣ ΚΛΕΙΣΙΜΑΤΟΣ'), getSheetOrThrow_(ss, 'ΚΙΝΗΣΕΙΣ ΒΑΡΔΙΕΣ ΠΡΟΣΩΠΙΚΟΥ'), closingId, latestVersion);
  copyRowsByClosingAndVersion_(getSheetOrThrow_(ss, 'ΠΡΟΣΩΡΙΝΕΣ ΠΗΓΕΣ ΕΣΟΔΩΝ'), getSheetOrThrow_(ss, 'ΚΙΝΗΣΕΙΣ ΠΗΓΩΝ ΕΣΟΔΩΝ'), closingId, latestVersion);
  copyRowsByClosingAndVersion_(getSheetOrThrow_(ss, 'ΠΡΟΣΩΡΙΝΑ ΕΞΟΔΑ ΚΛΕΙΣΙΜΑΤΟΣ'), getSheetOrThrow_(ss, 'ΚΙΝΗΣΕΙΣ ΕΞΟΔΩΝ'), closingId, latestVersion);
  copyRowsByClosingAndVersion_(getSheetOrThrow_(ss, 'ΠΡΟΣΩΡΙΝΕΣ ΠΛΗΡΩΜΕΣ ΠΡΟΣΩΠΙΚΟΥ'), getSheetOrThrow_(ss, 'ΠΛΗΡΩΜΕΣ ΠΡΟΣΩΠΙΚΟΥ'), closingId, latestVersion);
  copyRowsByClosingAndVersion_(getSheetOrThrow_(ss, 'ΠΡΟΣΩΡΙΝΕΣ ΠΛΗΡΩΜΕΣ ΠΡΟΜΗΘΕΥΤΩΝ'), getSheetOrThrow_(ss, 'ΚΙΝΗΣΕΙΣ ΠΡΟΜΗΘΕΥΤΩΝ'), closingId, latestVersion);

  markAllTempRowsAsFinal_(ss, closingId, latestVersion);

  const nextDayCash = form.getRange('G19').getValue();

  form.getRange('D3').setValue('Οριστικό');
  form.getRange('G3').setValue(latestVersion);
  form.getRange('H3').setValue(new Date());
  form.getRange('G7').setValue(nextDayCash);

  prepareNextClosing_(ss, nextDayCash);

  ss.toast('Οριστικοποιήθηκε το ' + closingId + ' / V' + latestVersion + '. Ετοιμάστηκε νέο κλείσιμο.', 'Κλείσιμο Ταμείου', 8);
}

function forceRepostFinalClosing() {
  const ss = SpreadsheetApp.getActiveSpreadsheet();
  const form = getSheetOrThrow_(ss, 'ΦΟΡΜΑ ΤΑΜΕΙΟΥ');

  const closingId = form.getRange('A3').getValue();

  if (!closingId) {
    ss.toast('Δεν υπάρχει Closing ID.', 'Κλείσιμο Ταμείου', 6);
    return;
  }

  const tempMain = getSheetOrThrow_(ss, 'ΠΡΟΣΩΡΙΝΕΣ ΚΑΤΑΧΩΡΗΣΕΙΣ');
  const latestVersion = getLatestVersion_(tempMain, closingId);

  if (!latestVersion) {
    ss.toast('Δεν βρέθηκε αποθηκευμένη έκδοση.', 'Κλείσιμο Ταμείου', 6);
    return;
  }

  const finalSheets = [
    'ΗΜΕΡΗΣΙΟ ΤΑΜΕΙΟ',
    'ΚΙΝΗΣΕΙΣ ΒΑΡΔΙΕΣ ΠΡΟΣΩΠΙΚΟΥ',
    'ΚΙΝΗΣΕΙΣ ΠΗΓΩΝ ΕΣΟΔΩΝ',
    'ΚΙΝΗΣΕΙΣ ΕΞΟΔΩΝ',
    'ΠΛΗΡΩΜΕΣ ΠΡΟΣΩΠΙΚΟΥ',
    'ΚΙΝΗΣΕΙΣ ΠΡΟΜΗΘΕΥΤΩΝ'
  ];

  finalSheets.forEach(name => {
    deleteRowsByClosingId_(getSheetOrThrow_(ss, name), closingId);
  });

  copyRowsByClosingAndVersion_(tempMain, getSheetOrThrow_(ss, 'ΗΜΕΡΗΣΙΟ ΤΑΜΕΙΟ'), closingId, latestVersion);
  copyRowsByClosingAndVersion_(getSheetOrThrow_(ss, 'ΠΡΟΣΩΡΙΝΕΣ ΒΑΡΔΙΕΣ ΚΛΕΙΣΙΜΑΤΟΣ'), getSheetOrThrow_(ss, 'ΚΙΝΗΣΕΙΣ ΒΑΡΔΙΕΣ ΠΡΟΣΩΠΙΚΟΥ'), closingId, latestVersion);
  copyRowsByClosingAndVersion_(getSheetOrThrow_(ss, 'ΠΡΟΣΩΡΙΝΕΣ ΠΗΓΕΣ ΕΣΟΔΩΝ'), getSheetOrThrow_(ss, 'ΚΙΝΗΣΕΙΣ ΠΗΓΩΝ ΕΣΟΔΩΝ'), closingId, latestVersion);
  copyRowsByClosingAndVersion_(getSheetOrThrow_(ss, 'ΠΡΟΣΩΡΙΝΑ ΕΞΟΔΑ ΚΛΕΙΣΙΜΑΤΟΣ'), getSheetOrThrow_(ss, 'ΚΙΝΗΣΕΙΣ ΕΞΟΔΩΝ'), closingId, latestVersion);
  copyRowsByClosingAndVersion_(getSheetOrThrow_(ss, 'ΠΡΟΣΩΡΙΝΕΣ ΠΛΗΡΩΜΕΣ ΠΡΟΣΩΠΙΚΟΥ'), getSheetOrThrow_(ss, 'ΠΛΗΡΩΜΕΣ ΠΡΟΣΩΠΙΚΟΥ'), closingId, latestVersion);
  copyRowsByClosingAndVersion_(getSheetOrThrow_(ss, 'ΠΡΟΣΩΡΙΝΕΣ ΠΛΗΡΩΜΕΣ ΠΡΟΜΗΘΕΥΤΩΝ'), getSheetOrThrow_(ss, 'ΚΙΝΗΣΕΙΣ ΠΡΟΜΗΘΕΥΤΩΝ'), closingId, latestVersion);

  markAllTempRowsAsFinal_(ss, closingId, latestVersion);

  const nextDayCash = form.getRange('G19').getValue();

  form.getRange('D3').setValue('Οριστικό');
  form.getRange('G3').setValue(latestVersion);
  form.getRange('H3').setValue(new Date());
  form.getRange('G7').setValue(nextDayCash);

  prepareNextClosing_(ss, nextDayCash);

  ss.toast('Έγινε επανεκτέλεση οριστικού κλεισίματος και ετοιμάστηκε νέο κλείσιμο.', 'Κλείσιμο Ταμείου', 8);
}

function prepareNextClosing_(ss, previousDayCash) {
  const form = getSheetOrThrow_(ss, 'ΦΟΡΜΑ ΤΑΜΕΙΟΥ');
  const analysis = getSheetOrThrow_(ss, 'ΑΝΑΛΥΣΗ ΚΛΕΙΣΙΜΑΤΟΣ');

  const currentDate = form.getRange('B3').getValue();
  const nextDate = getNextDate_(currentDate);

  form.getRange('A3').clearContent();
  form.getRange('B3').setValue(nextDate);
  form.getRange('D3').setValue('Πρόχειρο');
  form.getRange('G3').clearContent();
  form.getRange('H3').clearContent();

  analysis.getRange('A3').clearContent();
  analysis.getRange('B3').setValue(nextDate);
  analysis.getRange('D3').setValue('Πρόχειρο');
  analysis.getRange('G3').clearContent();
  analysis.getRange('H3').clearContent();

  clearClosingInputRanges_(form, analysis);

  form.getRange('G6').clearContent();
  form.getRange('G7').setValue(previousDayCash);
  form.getRange('G8').clearContent();
  form.getRange('G9').clearContent();
  form.getRange('G16').clearContent();
  form.getRange('G19').clearContent();

  [
    'G10', 'G11', 'G12', 'G13', 'G14', 'G15', 'G17', 'G18',
    'G22', 'G23', 'G24', 'G25', 'G26', 'G27', 'G28',
    'G31', 'G32', 'G33', 'G34', 'G35', 'G36', 'G37', 'G38'
  ].forEach(cell => clearIfNoFormula_(form.getRange(cell)));
}

function getNextDate_(dateValue) {
  if (!(dateValue instanceof Date)) {
    const today = new Date();
    today.setDate(today.getDate() + 1);
    return today;
  }

  const nextDate = new Date(dateValue);
  nextDate.setDate(nextDate.getDate() + 1);
  return nextDate;
}

function clearIfNoFormula_(range) {
  if (!range.getFormula()) {
    range.clearContent();
  }
}

function saveTempShifts_(form, sheet, closingId, version, closingDate, store) {
  const rows = [];

  form.getRange('A6:E14').getValues().forEach(r => {
    if (r[0] !== '') rows.push([closingId, version, closingDate, '', store, 'Πρωί', r[0], r[1], r[2], r[3], r[4]]);
  });

  form.getRange('A19:E27').getValues().forEach(r => {
    if (r[0] !== '') rows.push([closingId, version, closingDate, '', store, 'Βράδυ', r[0], r[1], r[2], r[3], r[4]]);
  });

  appendRows_(sheet, rows);
}

function saveTempSources_(analysis, sheet, closingId, version, closingDate, store) {
  const rows = [];

  analysis.getRange('A41:I60').getValues().forEach(r => {
    if (r[0] !== '') rows.push([closingId, version, closingDate, '', store, r[0], r[1], r[2], r[3], r[4], r[5], r[6], r[7], r[8]]);
  });

  appendRows_(sheet, rows);
}

function saveTempExpenses_(form, sheet, closingId, version, closingDate, store) {
  const rows = [];

  form.getRange('A50:E62').getValues().forEach(r => {
    if (r[0] !== '' || r[2] !== '') rows.push([closingId, version, closingDate, '', store, r[0], r[1], r[2], r[3], r[4]]);
  });

  appendRows_(sheet, rows);
}

function saveTempStaffPays_(analysis, sheet, closingId, version, closingDate, store) {
  const rows = [];

  analysis.getRange('A66:G80').getValues().forEach(r => {
    if (r[0] !== '' || r[3] !== '') rows.push([closingId, version, closingDate, '', store, r[0], r[1], r[2], r[3], r[4], r[5], r[6]]);
  });

  appendRows_(sheet, rows);
}

function saveTempSupplierPays_(analysis, sheet, closingId, version, closingDate, store) {
  const rows = [];

  analysis.getRange('A85:G94').getValues().forEach(r => {
    if (r[0] !== '' || r[3] !== '') rows.push([closingId, version, closingDate, '', store, r[0], r[1], r[2], r[3], r[4], r[5], r[6]]);
  });

  appendRows_(sheet, rows);
}

function loadTempShiftsToForm_(ss, form, closingId, version) {
  const rows = getRowsByClosingAndVersion_(getSheetOrThrow_(ss, 'ΠΡΟΣΩΡΙΝΕΣ ΒΑΡΔΙΕΣ ΚΛΕΙΣΙΜΑΤΟΣ'), closingId, version);
  const morning = [];
  const evening = [];

  rows.forEach(r => {
    const values = [r[6], r[7], r[8], r[9], r[10]];
    if (r[5] === 'Πρωί') morning.push(values);
    if (r[5] === 'Βράδυ') evening.push(values);
  });

  if (morning.length) form.getRange(6, 1, morning.length, 5).setValues(morning);
  if (evening.length) form.getRange(19, 1, evening.length, 5).setValues(evening);
}

function loadTempSourcesToAnalysis_(ss, analysis, closingId, version) {
  const rows = getRowsByClosingAndVersion_(getSheetOrThrow_(ss, 'ΠΡΟΣΩΡΙΝΕΣ ΠΗΓΕΣ ΕΣΟΔΩΝ'), closingId, version);
  const values = rows.map(r => [r[5], r[6], r[7], r[8], r[9], r[10], r[11], r[12], r[13]]);
  if (values.length) analysis.getRange(41, 1, values.length, 9).setValues(values);
}

function loadTempExpensesToForm_(ss, form, closingId, version) {
  const rows = getRowsByClosingAndVersion_(getSheetOrThrow_(ss, 'ΠΡΟΣΩΡΙΝΑ ΕΞΟΔΑ ΚΛΕΙΣΙΜΑΤΟΣ'), closingId, version);
  const values = rows.map(r => [r[5], r[6], r[7], r[8], r[9]]);
  if (values.length) form.getRange(50, 1, values.length, 5).setValues(values);
}

function loadTempStaffPaysToAnalysis_(ss, analysis, closingId, version) {
  const rows = getRowsByClosingAndVersion_(getSheetOrThrow_(ss, 'ΠΡΟΣΩΡΙΝΕΣ ΠΛΗΡΩΜΕΣ ΠΡΟΣΩΠΙΚΟΥ'), closingId, version);
  const values = rows.map(r => [r[5], r[6], r[7], r[8], r[9], r[10], r[11]]);
  if (values.length) analysis.getRange(66, 1, values.length, 7).setValues(values);
}

function loadTempSupplierPaysToAnalysis_(ss, analysis, closingId, version) {
  const rows = getRowsByClosingAndVersion_(getSheetOrThrow_(ss, 'ΠΡΟΣΩΡΙΝΕΣ ΠΛΗΡΩΜΕΣ ΠΡΟΜΗΘΕΥΤΩΝ'), closingId, version);
  const values = rows.map(r => [r[5], r[6], r[7], r[8], r[9], r[10], r[11]]);
  if (values.length) analysis.getRange(85, 1, values.length, 7).setValues(values);
}

function markAllTempRowsAsFinal_(ss, closingId, latestVersion) {
  const tempSheets = [
    'ΠΡΟΣΩΡΙΝΕΣ ΚΑΤΑΧΩΡΗΣΕΙΣ',
    'ΠΡΟΣΩΡΙΝΕΣ ΒΑΡΔΙΕΣ ΚΛΕΙΣΙΜΑΤΟΣ',
    'ΠΡΟΣΩΡΙΝΕΣ ΠΗΓΕΣ ΕΣΟΔΩΝ',
    'ΠΡΟΣΩΡΙΝΑ ΕΞΟΔΑ ΚΛΕΙΣΙΜΑΤΟΣ',
    'ΠΡΟΣΩΡΙΝΕΣ ΠΛΗΡΩΜΕΣ ΠΡΟΣΩΠΙΚΟΥ',
    'ΠΡΟΣΩΡΙΝΕΣ ΠΛΗΡΩΜΕΣ ΠΡΟΜΗΘΕΥΤΩΝ'
  ];

  tempSheets.forEach(name => {
    markRowsAsFinal_(getSheetOrThrow_(ss, name), closingId, latestVersion);
  });
}

function getSheetOrThrow_(ss, sheetName) {
  const sheet = ss.getSheetByName(sheetName);
  if (!sheet) throw new Error('Δεν βρέθηκε φύλλο με όνομα: "' + sheetName + '"');
  return sheet;
}

function appendRows_(sheet, rows) {
  if (!rows || !rows.length) return;
  sheet.getRange(sheet.getLastRow() + 1, 1, rows.length, rows[0].length).setValues(rows);
}

function getNextVersion_(sheet, closingId) {
  const latest = getLatestVersion_(sheet, closingId);
  return latest ? latest + 1 : 1;
}

function getLatestVersion_(sheet, closingId) {
  const lastRow = sheet.getLastRow();
  if (lastRow < 2) return 0;

  const data = sheet.getRange(2, 1, lastRow - 1, 2).getValues();
  let maxVersion = 0;

  data.forEach(r => {
    if (r[0] === closingId) maxVersion = Math.max(maxVersion, Number(r[1]) || 0);
  });

  return maxVersion;
}

function findLatestDraftByStoreDate_(sheet, store, searchDate) {
  const lastRow = sheet.getLastRow();
  const lastCol = sheet.getLastColumn();
  if (lastRow < 2) return null;

  const data = sheet.getRange(2, 1, lastRow - 1, lastCol).getValues();
  let result = null;
  let maxVersion = 0;

  data.forEach(row => {
    const rowDate = row[2];
    const rowStore = row[4];
    const rowStatus = row[5];
    const rowVersion = Number(row[1]) || 0;

    if (rowStore === store && sameDate_(rowDate, searchDate) && rowStatus !== 'Οριστικό' && rowVersion > maxVersion) {
      result = row;
      maxVersion = rowVersion;
    }
  });

  return result;
}

function sameDate_(a, b) {
  if (!(a instanceof Date) || !(b instanceof Date)) return false;
  return a.getFullYear() === b.getFullYear() && a.getMonth() === b.getMonth() && a.getDate() === b.getDate();
}

function clearClosingInputRanges_(form, analysis) {
  form.getRange('A6:E14').clearContent();
  form.getRange('A19:E27').clearContent();
  form.getRange('A50:E62').clearContent();

  analysis.getRange('A41:I60').clearContent();
  analysis.getRange('A66:G80').clearContent();
  analysis.getRange('A85:G94').clearContent();
}

function getRowsByClosingAndVersion_(sheet, closingId, version) {
  const lastRow = sheet.getLastRow();
  const lastCol = sheet.getLastColumn();
  if (lastRow < 2) return [];

  const data = sheet.getRange(2, 1, lastRow - 1, lastCol).getValues();
  return data.filter(r => r[0] === closingId && Number(r[1]) === Number(version));
}

function copyRowsByClosingAndVersion_(sourceSheet, targetSheet, closingId, version) {
  const rows = getRowsByClosingAndVersion_(sourceSheet, closingId, version);
  if (!rows.length) return;

  const targetRange = targetSheet.getRange(targetSheet.getLastRow() + 1, 1, rows.length, rows[0].length);
  targetRange.clearDataValidations();
  targetRange.setValues(rows);
}

function existsClosingId_(sheet, closingId) {
  const lastRow = sheet.getLastRow();
  if (lastRow < 2) return false;

  const ids = sheet.getRange(2, 1, lastRow - 1, 1).getValues();
  return ids.some(r => r[0] === closingId);
}

function markRowsAsFinal_(sheet, closingId, version) {
  const lastRow = sheet.getLastRow();
  if (lastRow < 2) return;

  const statusCol = getHeaderColumn_(sheet, 'Status');
  const postedAtCol = getHeaderColumn_(sheet, 'Posted At');
  const postedByCol = getHeaderColumn_(sheet, 'Posted By');

  const data = sheet.getRange(2, 1, lastRow - 1, 2).getValues();

  for (let i = 0; i < data.length; i++) {
    if (data[i][0] === closingId && Number(data[i][1]) === Number(version)) {
      if (statusCol) sheet.getRange(i + 2, statusCol).setValue('Οριστικό');
      if (postedAtCol) sheet.getRange(i + 2, postedAtCol).setValue(new Date());
      if (postedByCol) sheet.getRange(i + 2, postedByCol).setValue(Session.getActiveUser().getEmail());
    }
  }
}

function getHeaderColumn_(sheet, headerName) {
  const headers = sheet.getRange(1, 1, 1, sheet.getLastColumn()).getValues()[0];
  const index = headers.indexOf(headerName);
  return index === -1 ? null : index + 1;
}

function deleteRowsByClosingId_(sheet, closingId) {
  const lastRow = sheet.getLastRow();
  if (lastRow < 2) return;

  const ids = sheet.getRange(2, 1, lastRow - 1, 1).getValues();

  for (let i = ids.length - 1; i >= 0; i--) {
    if (ids[i][0] === closingId) sheet.deleteRow(i + 2);
  }
}

function generateNextId_(type, prefix) {
  const ss = SpreadsheetApp.getActiveSpreadsheet();
  const sheet = getSheetOrThrow_(ss, 'ID COUNTERS');

  const lastRow = sheet.getLastRow();
  if (lastRow < 2) throw new Error('Το ID COUNTERS δεν έχει γραμμές δεδομένων.');

  const data = sheet.getRange(2, 1, lastRow - 1, 2).getValues();

  for (let i = 0; i < data.length; i++) {
    if (data[i][0] === type) {
      const nextNumber = Number(data[i][1]) + 1;
      sheet.getRange(i + 2, 2).setValue(nextNumber);
      return prefix + '-' + String(nextNumber).padStart(6, '0');
    }
  }

  throw new Error('Δεν βρέθηκε τύπος ID: ' + type);
}
