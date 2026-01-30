# CF 7 Connector Sheet - Installation & Usage Guide

## Table of Contents
1. [Installation](#installation)
2. [Google Apps Script Setup](#google-apps-script-setup)
3. [Plugin Configuration](#plugin-configuration)
4. [Testing](#testing)
5. [Troubleshooting](#troubleshooting)

## Installation

### WordPress Plugin Installation

1. **Upload the Plugin**
   - Download the plugin zip file
   - Go to WordPress Admin → Plugins → Add New
   - Click "Upload Plugin"
   - Choose the zip file and click "Install Now"
   - Click "Activate Plugin"

2. **Verify Requirements**
   - WordPress 5.8 or higher ✓
   - PHP 7.4 or higher ✓
   - Contact Form 7 plugin installed and activated ✓

## Google Apps Script Setup

### Step 1: Create a New Google Apps Script

1. Go to [Google Apps Script](https://script.google.com/)
2. Click "New Project"
3. Name your project (e.g., "CF7 to Sheets Connector")

### Step 2: Add the Script Code

Copy and paste the following code into the script editor:

```javascript
/**
 * CF 7 Connector Sheet - Google Apps Script Webhook
 * This script receives data from WordPress and writes it to Google Sheets
 */

function doPost(e) {
  try {
    // Parse the JSON payload
    var data = JSON.parse(e.postData.contents);
    
    // Get or create the spreadsheet
    var spreadsheet = getOrCreateSpreadsheet();
    
    // Get sheet name from payload or use default
    var sheetName = data.e_gs_SheetName || 'Website Leads';
    
    // Get or create the sheet
    var sheet = getOrCreateSheet(spreadsheet, sheetName);
    
    // Remove script-specific properties from data
    delete data.e_gs_SheetName;
    delete data.e_gs_order;
    delete data.e_gs_exclude;
    
    // Get headers (field names)
    var headers = Object.keys(data);
    
    // Setup headers if this is a new sheet
    setupHeaders(sheet, headers);
    
    // Prepare row data
    var rowData = headers.map(function(header) {
      return data[header] || '';
    });
    
    // Append the data
    sheet.appendRow(rowData);
    
    // Return success response
    return ContentService.createTextOutput(
      JSON.stringify({
        result: 'success',
        message: 'Data added to Google Sheets',
        sheet: sheetName,
        row: sheet.getLastRow()
      })
    ).setMimeType(ContentService.MimeType.JSON);
    
  } catch (error) {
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
 * Get or create the spreadsheet
 */
function getOrCreateSpreadsheet() {
  var spreadsheetId = PropertiesService.getScriptProperties().getProperty('SPREADSHEET_ID');
  
  if (spreadsheetId) {
    return SpreadsheetApp.openById(spreadsheetId);
  }
  
  // Create new spreadsheet
  var spreadsheet = SpreadsheetApp.create('CF7 Form Submissions');
  PropertiesService.getScriptProperties().setProperty('SPREADSHEET_ID', spreadsheet.getId());
  
  return spreadsheet;
}

/**
 * Get or create a sheet within the spreadsheet
 */
function getOrCreateSheet(spreadsheet, sheetName) {
  var sheet = spreadsheet.getSheetByName(sheetName);
  
  if (!sheet) {
    sheet = spreadsheet.insertSheet(sheetName);
  }
  
  return sheet;
}

/**
 * Setup headers if they don't exist
 */
function setupHeaders(sheet, headers) {
  // Check if headers already exist
  if (sheet.getLastRow() === 0) {
    // Add headers
    sheet.appendRow(headers);
    
    // Format header row
    var headerRange = sheet.getRange(1, 1, 1, headers.length);
    headerRange.setFontWeight('bold');
    headerRange.setBackground('#4285f4');
    headerRange.setFontColor('#ffffff');
    
    // Freeze header row
    sheet.setFrozenRows(1);
  }
}

/**
 * Test function to verify setup
 */
function testWebhook() {
  var testData = {
    postData: {
      contents: JSON.stringify({
        form_id: 0,
        form_name: 'Test Form',
        submitted_at: new Date().toISOString(),
        e_gs_SheetName: 'Test Sheet',
        test_field: 'This is a test'
      })
    }
  };
  
  var result = doPost(testData);
  Logger.log(result.getContent());
}
```

### Step 3: Deploy the Script

1. Click on "Deploy" → "New deployment"
2. Click on the gear icon next to "Select type"
3. Choose "Web app"
4. Configure the deployment:
   - **Description**: "CF7 to Sheets Webhook"
   - **Execute as**: "Me"
   - **Who has access**: "Anyone" (this is required for webhooks)
5. Click "Deploy"
6. Authorize the script (you may need to click "Advanced" and "Go to [Project Name]")
7. Copy the **Web app URL** - you'll need this for the WordPress plugin

**Important**: The web app URL should look like:
```
https://script.google.com/macros/s/AKfycby.../exec
```

## Plugin Configuration

### Step 1: Access Settings

1. Go to WordPress Admin
2. Navigate to **CF 7 Connector Sheet** → **Settings**

### Step 2: Configure Required Fields

1. **Contact Form 7 ID**
   - Select the form you want to connect from the dropdown
   - You can find form IDs in Contact Form 7 → Contact Forms

2. **Google Apps Script Webhook URL**
   - Paste the web app URL you copied from Google Apps Script
   - Must start with `https://`

3. **Google Sheet Name**
   - Enter the name of the sheet where data will be stored
   - Default: "Website Leads"
   - The sheet will be auto-created if it doesn't exist

4. **Thank You Page URL** (Optional)
   - Enter the URL to redirect users after successful submission
   - Example: `https://yoursite.com/thank-you`
   - Leave blank to disable redirection

### Step 3: Configure Advanced Settings

1. **Enable Logging**
   - Keep checked to track all submissions
   - Logs can be viewed in CF 7 Connector Sheet → Logs

2. **Request Timeout**
   - Default: 30 seconds
   - Range: 5-300 seconds
   - Increase if webhook responses are slow

### Step 4: Save Settings

Click **Save Settings** button

## Testing

### Test the Integration

1. **Submit a Test Form**
   - Go to a page with your Contact Form 7 form
   - Fill out and submit the form
   - You should see the CF7 success message

2. **Check Google Sheets**
   - Open your Google Spreadsheet
   - Look for the sheet with the name you configured
   - Verify the submission data appears

3. **Check WordPress Logs**
   - Go to CF 7 Connector Sheet → Logs
   - You should see the submission logged
   - Status should be "Success"
   - HTTP Code should be 200

### What to Look For

✓ Form submits successfully
✓ Data appears in Google Sheets
✓ Headers are auto-generated
✓ Sheet is auto-created
✓ Redirect works (if configured)
✓ Logs show success status

## Troubleshooting

### Common Issues

#### 1. Webhook URL Invalid

**Problem**: "Invalid or missing webhook URL"

**Solution**:
- Verify the URL starts with `https://`
- Ensure you copied the complete URL from Google Apps Script
- Check for extra spaces or characters

#### 2. No Data in Google Sheets

**Problem**: Form submits but data doesn't appear in sheets

**Solution**:
- Check the Logs page for error messages
- Verify the Google Apps Script is deployed as "Anyone"
- Re-deploy the Google Apps Script
- Check the HTTP code in logs (should be 200)

#### 3. HTTP Error 404

**Problem**: "Webhook URL not found"

**Solution**:
- The script URL is incorrect or the deployment was deleted
- Create a new deployment in Google Apps Script
- Update the webhook URL in plugin settings

#### 4. HTTP Error 403

**Problem**: "Forbidden - access denied"

**Solution**:
- The script is not set to "Anyone" access
- Re-deploy with correct access settings
- Check Google Apps Script permissions

#### 5. Redirect Not Working

**Problem**: User not redirected after submission

**Solution**:
- Verify redirect URL is valid
- Check logs - redirect only works if webhook succeeds
- Clear browser cache
- Test without browser caching plugins

#### 6. Contact Form 7 Not Found

**Problem**: "CF 7 Connector Sheet requires Contact Form 7"

**Solution**:
- Install and activate Contact Form 7 plugin
- Verify CF7 is active in Plugins page

### Debug Mode

Enable WordPress debug mode to see detailed errors:

1. Edit `wp-config.php`
2. Add these lines:
```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
```
3. Check `/wp-content/debug.log` for errors

### Getting Help

If you're still experiencing issues:

1. Check the Logs page for specific error messages
2. Verify all requirements are met
3. Test with a simple form first
4. Contact support with:
   - WordPress version
   - PHP version
   - CF7 version
   - Error messages from logs
   - Steps to reproduce the issue

## Best Practices

1. **Test First**: Always test with a simple form before using on production
2. **Monitor Logs**: Regularly check logs for failures
3. **Backup Data**: Keep backups of your Google Spreadsheet
4. **Secure URLs**: Always use HTTPS for webhook and redirect URLs
5. **Timeout Settings**: Adjust timeout based on your server response times
6. **Sheet Organization**: Use meaningful sheet names for different forms
7. **Privacy**: Update your privacy policy to mention data sent to Google Sheets

## Advanced Configuration

### Custom Sheet Columns

You can control column order and exclusions by modifying the Google Apps Script to handle these properties:

- `e_gs_order`: Comma-separated list of field names for column order
- `e_gs_exclude`: Comma-separated list of fields to exclude

### Multiple Forms

To connect multiple forms, you can:
1. Create separate Google Apps Script deployments for each form
2. Configure different sheet names for each form
3. Use the same spreadsheet with different sheets

### Webhook Payload

The plugin sends this data structure:

```json
{
  "form_id": 12,
  "form_name": "Contact Form",
  "submitted_at": "2024-01-30 14:30:00",
  "e_gs_SheetName": "Website Leads",
  "your-name": "John Doe",
  "your-email": "john@example.com",
  "your-message": "Hello!"
}
```

All CF7 field names are included as flat key/value pairs.

## Security Notes

1. **HTTPS Required**: Always use HTTPS URLs
2. **Data Sanitization**: All data is sanitized before sending
3. **No Authentication**: Google Apps Script handles authentication
4. **Access Control**: Manage Google Sheets permissions separately
5. **Privacy Compliance**: Ensure compliance with GDPR/privacy laws

## Support

For additional support:
- Check plugin documentation
- Review logs for specific errors
- Contact plugin support
- Community forums

---

**Version**: 1.0.0
**Last Updated**: January 2024
