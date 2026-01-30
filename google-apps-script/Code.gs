/**
 * CF 7 Connector Sheet - Google Apps Script Webhook
 * 
 * This script receives data from the WordPress CF 7 Connector Sheet plugin
 * and writes it to Google Sheets with automatic sheet and header management.
 * 
 * SETUP INSTRUCTIONS:
 * 1. Copy this code into a new Google Apps Script project
 * 2. Deploy as Web App (Anyone can access)
 * 3. Copy the deployment URL to your WordPress plugin settings
 * 
 * @version 1.0.0
 */

/**
 * Handle POST requests from WordPress
 * 
 * @param {Object} e - Event object containing POST data
 * @returns {ContentService.TextOutput} JSON response
 */
function doPost(e) {
  try {
    // Log incoming request for debugging
    Logger.log('Received POST request');
    
    // Parse the JSON payload
    var data = JSON.parse(e.postData.contents);
    Logger.log('Parsed data: ' + JSON.stringify(data));
    
    // Get or create the spreadsheet
    var spreadsheet = getOrCreateSpreadsheet();
    
    // Get sheet name from payload or use default
    var sheetName = data.e_gs_SheetName || 'Website Leads';
    Logger.log('Target sheet: ' + sheetName);
    
    // Get or create the sheet
    var sheet = getOrCreateSheet(spreadsheet, sheetName);
    
    // Handle column ordering if specified
    var columnOrder = data.e_gs_order ? data.e_gs_order.split(',') : null;
    
    // Handle column exclusions if specified
    var excludeColumns = data.e_gs_exclude ? data.e_gs_exclude.split(',') : [];
    
    // Remove script-specific properties from data
    delete data.e_gs_SheetName;
    delete data.e_gs_order;
    delete data.e_gs_exclude;
    
    // Get headers (field names)
    var headers = columnOrder || Object.keys(data);
    
    // Filter out excluded columns
    headers = headers.filter(function(header) {
      return excludeColumns.indexOf(header) === -1;
    });
    
    // Setup headers if this is a new sheet
    var currentHeaders = setupHeaders(sheet, headers);
    
    // Prepare row data matching header order
    var rowData = currentHeaders.map(function(header) {
      return data[header] || '';
    });
    
    // Append the data
    sheet.appendRow(rowData);
    
    // Get the row number where data was added
    var lastRow = sheet.getLastRow();
    
    Logger.log('Data added successfully to row: ' + lastRow);
    
    // Return success response
    return ContentService.createTextOutput(
      JSON.stringify({
        result: 'success',
        message: 'Data added to Google Sheets',
        sheet: sheetName,
        row: lastRow,
        spreadsheet_id: spreadsheet.getId(),
        spreadsheet_url: spreadsheet.getUrl()
      })
    ).setMimeType(ContentService.MimeType.JSON);
    
  } catch (error) {
    // Log error for debugging
    Logger.log('Error: ' + error.toString());
    
    // Return error response
    return ContentService.createTextOutput(
      JSON.stringify({
        result: 'error',
        message: error.toString()
      })
    ).setMimeType(ContentService.MimeType.JSON);
  }
}

/**
 * Get or create the main spreadsheet
 * 
 * @returns {Spreadsheet} The spreadsheet object
 */
function getOrCreateSpreadsheet() {
  // Try to get existing spreadsheet ID from script properties
  var spreadsheetId = PropertiesService.getScriptProperties().getProperty('SPREADSHEET_ID');
  
  if (spreadsheetId) {
    try {
      // Try to open existing spreadsheet
      return SpreadsheetApp.openById(spreadsheetId);
    } catch (error) {
      Logger.log('Stored spreadsheet not found, creating new one');
    }
  }
  
  // Create new spreadsheet
  var spreadsheet = SpreadsheetApp.create('CF7 Form Submissions - ' + Utilities.formatDate(new Date(), Session.getScriptTimeZone(), 'yyyy-MM-dd'));
  
  // Store the ID for future use
  PropertiesService.getScriptProperties().setProperty('SPREADSHEET_ID', spreadsheet.getId());
  
  Logger.log('Created new spreadsheet: ' + spreadsheet.getUrl());
  
  return spreadsheet;
}

/**
 * Get or create a sheet within the spreadsheet
 * 
 * @param {Spreadsheet} spreadsheet - The parent spreadsheet
 * @param {string} sheetName - Name of the sheet to get/create
 * @returns {Sheet} The sheet object
 */
function getOrCreateSheet(spreadsheet, sheetName) {
  var sheet = spreadsheet.getSheetByName(sheetName);
  
  if (!sheet) {
    // Create new sheet
    sheet = spreadsheet.insertSheet(sheetName);
    Logger.log('Created new sheet: ' + sheetName);
  }
  
  return sheet;
}

/**
 * Setup headers if they don't exist or update if needed
 * 
 * @param {Sheet} sheet - The sheet to setup headers for
 * @param {Array} headers - Array of header names
 * @returns {Array} Current headers in the sheet
 */
function setupHeaders(sheet, headers) {
  var lastRow = sheet.getLastRow();
  
  if (lastRow === 0) {
    // No headers exist, add them
    sheet.appendRow(headers);
    
    // Format header row
    formatHeaderRow(sheet, headers.length);
    
    Logger.log('Headers added: ' + headers.join(', '));
    
    return headers;
  }
  
  // Get existing headers
  var existingHeaders = sheet.getRange(1, 1, 1, sheet.getLastColumn()).getValues()[0];
  
  // Check if new headers are needed
  var newHeaders = headers.filter(function(header) {
    return existingHeaders.indexOf(header) === -1;
  });
  
  if (newHeaders.length > 0) {
    // Add new headers to the end
    var startColumn = existingHeaders.length + 1;
    sheet.getRange(1, startColumn, 1, newHeaders.length).setValues([newHeaders]);
    
    // Extend formatting
    formatHeaderRow(sheet, existingHeaders.length + newHeaders.length);
    
    Logger.log('Added new headers: ' + newHeaders.join(', '));
    
    // Return combined headers
    return existingHeaders.concat(newHeaders);
  }
  
  return existingHeaders;
}

/**
 * Format the header row
 * 
 * @param {Sheet} sheet - The sheet containing headers
 * @param {number} columnCount - Number of columns to format
 */
function formatHeaderRow(sheet, columnCount) {
  var headerRange = sheet.getRange(1, 1, 1, columnCount);
  
  // Set formatting
  headerRange.setFontWeight('bold');
  headerRange.setBackground('#4285f4');
  headerRange.setFontColor('#ffffff');
  headerRange.setHorizontalAlignment('center');
  headerRange.setVerticalAlignment('middle');
  
  // Set border
  headerRange.setBorder(true, true, true, true, true, true, '#000000', SpreadsheetApp.BorderStyle.SOLID_MEDIUM);
  
  // Freeze header row
  sheet.setFrozenRows(1);
  
  // Auto-resize columns
  for (var i = 1; i <= columnCount; i++) {
    sheet.autoResizeColumn(i);
  }
}

/**
 * Handle GET requests (for testing)
 * 
 * @returns {HtmlOutput} Simple test page
 */
function doGet() {
  return HtmlService.createHtmlOutput(
    '<h1>CF 7 Connector Sheet Webhook</h1>' +
    '<p>This webhook is active and ready to receive data from WordPress.</p>' +
    '<p>Spreadsheet ID: ' + (PropertiesService.getScriptProperties().getProperty('SPREADSHEET_ID') || 'Not set') + '</p>' +
    '<p>Use POST requests to send data.</p>'
  );
}

/**
 * Test function - Run this to verify setup
 */
function testWebhook() {
  var testData = {
    postData: {
      contents: JSON.stringify({
        form_id: 0,
        form_name: 'Test Form',
        submitted_at: Utilities.formatDate(new Date(), Session.getScriptTimeZone(), 'yyyy-MM-dd HH:mm:ss'),
        e_gs_SheetName: 'Test Sheet',
        'your-name': 'John Doe',
        'your-email': 'john@example.com',
        'your-subject': 'Test Subject',
        'your-message': 'This is a test message from the test function.'
      })
    }
  };
  
  var result = doPost(testData);
  Logger.log('Test Result: ' + result.getContent());
  
  // Also display in UI
  var response = JSON.parse(result.getContent());
  if (response.result === 'success') {
    SpreadsheetApp.getUi().alert(
      'Test Successful!\n\n' +
      'Data added to: ' + response.sheet + '\n' +
      'Row: ' + response.row + '\n' +
      'Spreadsheet: ' + response.spreadsheet_url
    );
  } else {
    SpreadsheetApp.getUi().alert('Test Failed!\n\nError: ' + response.message);
  }
}

/**
 * Reset spreadsheet ID (use if you want to start fresh)
 */
function resetSpreadsheet() {
  PropertiesService.getScriptProperties().deleteProperty('SPREADSHEET_ID');
  Logger.log('Spreadsheet ID reset. Next submission will create a new spreadsheet.');
  SpreadsheetApp.getUi().alert('Spreadsheet ID has been reset. The next form submission will create a new spreadsheet.');
}

/**
 * View current configuration
 */
function viewConfiguration() {
  var spreadsheetId = PropertiesService.getScriptProperties().getProperty('SPREADSHEET_ID');
  var message = 'Current Configuration:\n\n';
  
  if (spreadsheetId) {
    try {
      var spreadsheet = SpreadsheetApp.openById(spreadsheetId);
      message += 'Spreadsheet: ' + spreadsheet.getName() + '\n';
      message += 'URL: ' + spreadsheet.getUrl() + '\n';
      message += 'Sheets: ' + spreadsheet.getSheets().map(function(s) { return s.getName(); }).join(', ');
    } catch (error) {
      message += 'Error: Spreadsheet not found (ID: ' + spreadsheetId + ')';
    }
  } else {
    message += 'No spreadsheet configured yet.\nOne will be created on first submission.';
  }
  
  SpreadsheetApp.getUi().alert(message);
}

/**
 * Create a custom menu in Google Sheets (optional)
 * This will only appear if you open the spreadsheet
 */
function onOpen() {
  var ui = SpreadsheetApp.getUi();
  ui.createMenu('CF7 Connector')
    .addItem('Test Webhook', 'testWebhook')
    .addItem('View Configuration', 'viewConfiguration')
    .addSeparator()
    .addItem('Reset Spreadsheet', 'resetSpreadsheet')
    .addToUi();
}
