/**
 * Dream Trips Scotland: enquiries into this Google Sheet, one tab per kind of form:
 * Main Quiz, Get Quote / Instant Quote, Self Drive, Chauffeur Driven and Coach Tour.
 *
 * Paste this whole file into Extensions > Apps Script, put your secret key below, then
 * Deploy > New deployment > Web app (Execute as: Me, Who has access: Anyone) and copy the
 * web app address (ending in /exec) into the website's admin, Google Sheets tab.
 * Updating the script later: Deploy > Manage deployments > Edit (pencil) > Version: New version > Deploy.
 * That keeps the same web app address.
 *
 * Each enquiry is one row on its tab. Sending the same enquiry again updates its row (found by the
 * Enquiry ID in column A) instead of adding a duplicate. New columns are added at the end.
 */
const SECRET = 'PASTE-YOUR-SECRET-KEY-HERE';
const DEFAULT_TAB = 'Get Quote / Instant Quote';

function doPost(e) {
  let body;
  try {
    body = JSON.parse(e.postData.contents);
  } catch (error) {
    return answer({ ok: false, error: 'Not a valid request' });
  }
  if (body.secret !== SECRET) {
    return answer({ ok: false, error: 'Wrong secret key' });
  }

  const lock = LockService.getScriptLock();
  lock.waitLock(20000);
  try {
    const book = SpreadsheetApp.getActiveSpreadsheet();
    const header = body.header || [];

    // Make sure every tab exists, in the website's order, each with the header row.
    (body.tabs || [DEFAULT_TAB]).forEach(function (name) { prepare(book, name, header); });

    let added = 0;
    let updated = 0;
    const cache = {};
    (body.rows || []).forEach(function (row) {
      const tab = row._tab || DEFAULT_TAB;
      if (!cache[tab]) {
        const sheet = prepare(book, tab, header);
        const columns = sheet.getRange(1, 1, 1, sheet.getLastColumn()).getValues()[0];
        const ids = sheet.getLastRow() > 1
          ? sheet.getRange(2, 1, sheet.getLastRow() - 1, 1).getValues().map(function (r) { return String(r[0]); })
          : [];
        cache[tab] = { sheet: sheet, columns: columns, ids: ids };
      }
      const target = cache[tab];
      const values = target.columns.map(function (name) { return row[name] !== undefined ? row[name] : ''; });
      const id = String(row[target.columns[0]]);
      const at = target.ids.indexOf(id);
      if (at === -1) {
        target.sheet.appendRow(values);
        target.ids.push(id);
        added++;
      } else {
        target.sheet.getRange(at + 2, 1, 1, values.length).setValues([values]);
        updated++;
      }
    });

    return answer({ ok: true, added: added, updated: updated });
  } finally {
    lock.releaseLock();
  }
}

/** The tab with this name, created if missing, with the header row (new columns added at the end). */
function prepare(book, name, header) {
  const sheet = book.getSheetByName(name) || book.insertSheet(name, book.getSheets().length);
  if (sheet.getLastRow() === 0) {
    sheet.getRange(1, 1, 1, header.length).setValues([header]).setFontWeight('bold');
    sheet.setFrozenRows(1);
  } else {
    const current = sheet.getRange(1, 1, 1, sheet.getLastColumn()).getValues()[0];
    header.forEach(function (column) {
      if (current.indexOf(column) === -1) {
        current.push(column);
        sheet.getRange(1, current.length).setValue(column).setFontWeight('bold');
      }
    });
  }
  return sheet;
}

function answer(data) {
  return ContentService.createTextOutput(JSON.stringify(data)).setMimeType(ContentService.MimeType.JSON);
}
