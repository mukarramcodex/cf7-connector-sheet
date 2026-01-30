# CF 7 Connector Sheet - Testing Checklist

## Pre-Installation Tests

### Environment Verification
- [ ] WordPress version 5.8 or higher
- [ ] PHP version 7.4 or higher
- [ ] Contact Form 7 plugin installed and active
- [ ] Admin access to WordPress
- [ ] Access to Google Apps Script

## Installation Tests

### Plugin Installation
- [ ] Plugin files uploaded successfully
- [ ] Plugin activates without errors
- [ ] No PHP warnings or notices
- [ ] Admin menu appears: "CF 7 Connector Sheet"
- [ ] Settings submenu appears
- [ ] Logs submenu appears

### Dependency Check
- [ ] Plugin detects if CF7 is missing
- [ ] Warning notice displayed if CF7 inactive
- [ ] Plugin works normally when CF7 is active

## Configuration Tests

### Google Apps Script Setup
- [ ] Script created in Google Apps Script
- [ ] Script deployed as Web App
- [ ] Access set to "Anyone"
- [ ] Web app URL copied successfully
- [ ] Test function runs without errors

### WordPress Settings
- [ ] Settings page loads without errors
- [ ] All form fields display correctly
- [ ] CF7 forms populate in dropdown
- [ ] Webhook URL field accepts HTTPS URLs
- [ ] Sheet name field accepts text
- [ ] Redirect URL field accepts URLs
- [ ] Enable logs checkbox works
- [ ] Timeout field accepts numbers (5-300)
- [ ] Settings save successfully
- [ ] Settings persist after save

### Settings Validation
- [ ] Invalid webhook URL rejected
- [ ] Non-HTTPS URLs rejected
- [ ] Empty form ID handled gracefully
- [ ] Timeout values < 5 corrected to 5
- [ ] Timeout values > 300 corrected to 300

## Functionality Tests

### Form Submission - Success Path
- [ ] Form submits successfully
- [ ] Data sent to Google Apps Script
- [ ] HTTP response code is 200
- [ ] Data appears in Google Sheets
- [ ] Correct sheet name used
- [ ] Headers auto-created on first submission
- [ ] Data in correct columns
- [ ] Timestamp formatted correctly
- [ ] Form ID recorded correctly
- [ ] Form name recorded correctly

### Form Submission - All Field Types
Test with different CF7 field types:
- [ ] Text fields
- [ ] Email fields
- [ ] Textarea fields
- [ ] Number fields
- [ ] URL fields
- [ ] Tel fields
- [ ] Date fields
- [ ] Checkboxes (multiple values)
- [ ] Radio buttons
- [ ] Select dropdowns
- [ ] File uploads (metadata only)

### Redirection Tests
- [ ] Redirect URL configured
- [ ] User redirected after successful submission
- [ ] Redirect happens only on webhook success
- [ ] No redirect on webhook failure
- [ ] Redirect URL is correct
- [ ] JavaScript redirect works

### Logging Tests
- [ ] Logs enabled in settings
- [ ] Successful submission logged
- [ ] Failed submission logged
- [ ] Log includes timestamp
- [ ] Log includes form ID
- [ ] Log includes HTTP code
- [ ] Log includes status (success/failed)
- [ ] Log includes message
- [ ] Log includes redirect status
- [ ] Logs display in admin
- [ ] Logs paginated correctly
- [ ] Clear logs button works
- [ ] Logs disabled when setting unchecked

### Error Handling

#### Invalid Webhook URL
- [ ] Error logged
- [ ] User sees form submission error
- [ ] No redirect occurs
- [ ] Log shows appropriate error message

#### Webhook Timeout
- [ ] Timeout handled gracefully
- [ ] Error logged
- [ ] User informed of error
- [ ] No data loss

#### Network Errors
- [ ] Connection errors caught
- [ ] Appropriate error message
- [ ] Logged correctly

#### Google Sheets Errors
- [ ] Script errors handled
- [ ] HTTP 500 responses logged
- [ ] User informed appropriately

## Security Tests

### Input Sanitization
- [ ] Form field names sanitized
- [ ] Form field values sanitized
- [ ] Webhook URL sanitized
- [ ] Sheet name sanitized
- [ ] Redirect URL sanitized

### Output Escaping
- [ ] Admin page outputs escaped
- [ ] Log display outputs escaped
- [ ] No XSS vulnerabilities

### Direct Access Prevention
- [ ] Plugin files reject direct access
- [ ] Include files protected

### Nonce Verification
- [ ] Clear logs action uses nonce
- [ ] Settings save uses nonce
- [ ] CSRF protection active

## Integration Tests

### Multiple Forms
- [ ] Only configured form triggers webhook
- [ ] Other forms work normally
- [ ] No interference between forms

### Multiple Submissions
- [ ] Sequential submissions work
- [ ] No data conflicts
- [ ] Each submission logged separately
- [ ] All data appears in sheets

### Sheet Management
- [ ] New sheet auto-created
- [ ] Existing sheet used correctly
- [ ] Headers added on first use
- [ ] Headers persist across submissions
- [ ] Multiple sheets can be used

## Performance Tests

### Load Testing
- [ ] Single submission < 5 seconds
- [ ] Multiple rapid submissions handled
- [ ] No timeout issues with default 30s
- [ ] Admin pages load quickly
- [ ] Logs page loads with 100+ entries

### Database Performance
- [ ] Options table not bloated
- [ ] Logs limited to 500 entries
- [ ] No query performance issues

## Compatibility Tests

### WordPress Versions
- [ ] Works on WordPress 5.8
- [ ] Works on WordPress 6.0
- [ ] Works on WordPress 6.4
- [ ] Works on WordPress 6.9+

### PHP Versions
- [ ] Works on PHP 7.4
- [ ] Works on PHP 8.0
- [ ] Works on PHP 8.1
- [ ] Works on PHP 8.2

### Contact Form 7 Versions
- [ ] Works with CF7 5.0
- [ ] Works with CF7 5.4
- [ ] Works with CF7 5.8+

### Browser Compatibility
- [ ] Chrome
- [ ] Firefox
- [ ] Safari
- [ ] Edge

### Theme Compatibility
- [ ] Works with default WordPress themes
- [ ] Works with popular page builders
- [ ] No CSS conflicts

## Uninstall Tests

### Plugin Deactivation
- [ ] Plugin deactivates cleanly
- [ ] No errors on deactivation
- [ ] Settings persist after deactivation

### Plugin Deletion
- [ ] Uninstall.php executes
- [ ] Options deleted from database
- [ ] Logs deleted from database
- [ ] Transients cleaned up
- [ ] No orphaned data

## Admin Interface Tests

### Settings Page
- [ ] Page renders correctly
- [ ] All sections display
- [ ] Form fields functional
- [ ] Help text clear and accurate
- [ ] Save button works
- [ ] Success message displays

### Logs Page
- [ ] Logs table displays correctly
- [ ] Pagination works
- [ ] Date/time formatted correctly
- [ ] Status badges display
- [ ] Clear logs confirmation works
- [ ] Empty state shows appropriately

### Menu Integration
- [ ] Menu icon displays
- [ ] Menu items accessible
- [ ] Proper permissions enforced
- [ ] No conflicts with other plugins

## User Experience Tests

### First-Time Setup
- [ ] Welcome message helpful
- [ ] Setup steps clear
- [ ] Instructions accurate
- [ ] No confusing elements

### Documentation
- [ ] README.txt accurate
- [ ] INSTALLATION.md helpful
- [ ] Code comments clear
- [ ] Inline help text useful

### Error Messages
- [ ] Errors are user-friendly
- [ ] Technical details in logs only
- [ ] Actionable guidance provided

## Final Verification Checklist

### Code Quality
- [ ] No PHP errors
- [ ] No PHP warnings
- [ ] No deprecated functions
- [ ] Follows WordPress coding standards
- [ ] Properly commented
- [ ] No debug code left in

### Security
- [ ] All inputs sanitized
- [ ] All outputs escaped
- [ ] Nonces implemented
- [ ] Capabilities checked
- [ ] No SQL injection risks
- [ ] No XSS vulnerabilities

### Features Complete
- [ ] CF7 submission capture ✓
- [ ] Google Apps Script webhook ✓
- [ ] Dynamic sheet name ✓
- [ ] Auto sheet creation ✓
- [ ] Auto header generation ✓
- [ ] Redirect on success ✓
- [ ] Comprehensive logging ✓
- [ ] Settings page ✓
- [ ] Logs viewer ✓

### Documentation Complete
- [ ] Plugin header complete
- [ ] README.txt complete
- [ ] Installation guide complete
- [ ] Code comments complete
- [ ] Google Apps Script documented

## Production Readiness

### Final Checks
- [ ] Version numbers consistent
- [ ] All TODOs resolved
- [ ] Debug mode disabled
- [ ] Error logging appropriate
- [ ] Performance optimized
- [ ] Security hardened

### Release Preparation
- [ ] Plugin tested on clean install
- [ ] Plugin tested with migrations
- [ ] Changelog updated
- [ ] Screenshots prepared (if needed)
- [ ] Support documentation ready

## Sign-Off

- [ ] All critical tests passed
- [ ] No blocking issues
- [ ] Documentation complete
- [ ] Ready for deployment

---

**Tested By**: _________________
**Date**: _________________
**WordPress Version**: _________________
**PHP Version**: _________________
**CF7 Version**: _________________
**Test Result**: PASS / FAIL
**Notes**: 

