# CF 7 Connector Sheet - Quick Start Guide

## 🚀 Get Started in 5 Minutes

### What You'll Need
- ✓ WordPress website (5.8+)
- ✓ Contact Form 7 plugin installed
- ✓ Google account
- ✓ 5 minutes of your time

---

## Step 1: Install the Plugin (1 minute)

1. Download the plugin zip file
2. Go to **WordPress Admin** → **Plugins** → **Add New**
3. Click **Upload Plugin**
4. Choose the zip file and click **Install Now**
5. Click **Activate Plugin**

✅ You should see "CF 7 Connector Sheet" in your admin menu

---

## Step 2: Setup Google Apps Script (2 minutes)

### A. Create the Script

1. Go to [script.google.com](https://script.google.com)
2. Click **New Project**
3. Delete any existing code
4. Copy the code from `google-apps-script/Code.gs` in the plugin folder
5. Paste it into the script editor
6. Click the **💾 Save** icon
7. Name your project (e.g., "CF7 to Sheets")

### B. Deploy the Script

1. Click **Deploy** → **New deployment**
2. Click ⚙️ (gear icon) next to "Select type"
3. Choose **Web app**
4. Set these options:
   - **Description**: CF7 Webhook
   - **Execute as**: Me
   - **Who has access**: **Anyone**
5. Click **Deploy**
6. Click **Authorize access** (you may need to click "Advanced" → "Go to [project name]")
7. **Copy the Web App URL** (it looks like `https://script.google.com/macros/s/...exec`)

✅ Keep this URL handy - you'll need it in the next step!

---

## Step 3: Configure the Plugin (1 minute)

1. Go to **WordPress Admin** → **CF 7 Connector Sheet** → **Settings**

2. Fill in these fields:

   **Contact Form 7 ID**
   - Select your form from the dropdown
   
   **Google Apps Script Webhook URL**
   - Paste the URL you copied from Google Apps Script
   
   **Google Sheet Name**
   - Enter: `Website Leads` (or any name you prefer)
   
   **Thank You Page URL** *(optional)*
   - Enter your thank you page URL if you have one
   - Example: `https://yoursite.com/thank-you`

3. Click **Save Settings**

✅ Settings saved!

---

## Step 4: Test It! (1 minute)

1. Go to a page with your Contact Form 7
2. Fill out and submit the form
3. Check your results:

### Check Google Sheets
1. Go back to your Google Apps Script
2. Click **Extensions** → **Apps Script** (or refresh the script.google.com page)
3. Look for a new spreadsheet named "CF7 Form Submissions - [date]"
4. Open it - you should see:
   - A sheet named "Website Leads" (or whatever you named it)
   - Headers in the first row (blue background)
   - Your form data in the second row

### Check WordPress Logs
1. Go to **CF 7 Connector Sheet** → **Logs**
2. You should see your submission with:
   - ✅ Status: **Success**
   - HTTP Code: **200**
   - Message: "Data sent successfully to Google Sheets"

---

## ✨ You're Done!

Every time someone submits your form:
- ✓ Data automatically goes to Google Sheets
- ✓ Headers are auto-created if needed
- ✓ New sheets are auto-created if needed
- ✓ User is redirected (if you set a redirect URL)
- ✓ Everything is logged in WordPress

---

## 🔧 Troubleshooting

### "Invalid or missing webhook URL"
→ Make sure you copied the complete URL from Google Apps Script
→ URL must start with `https://`

### "No data in Google Sheets"
→ Check **CF 7 Connector Sheet** → **Logs** for error messages
→ Make sure Google Apps Script is deployed as "Anyone"
→ Try re-deploying the script

### "HTTP Error 403"
→ The script access setting is wrong
→ Re-deploy with "Who has access" set to **Anyone**

### "Form submits but logs show error"
→ Check the exact error message in logs
→ Verify webhook URL is correct
→ Try the Google Apps Script test function

---

## 📚 Learn More

- **Full Documentation**: See `INSTALLATION.md`
- **Testing Guide**: See `TESTING-CHECKLIST.md`
- **View Logs**: CF 7 Connector Sheet → Logs
- **Settings**: CF 7 Connector Sheet → Settings

---

## 🎯 Pro Tips

1. **Test with a Simple Form First**
   - Create a test form with just name and email
   - Verify it works before using complex forms

2. **Monitor Your Logs**
   - Check logs regularly for any failures
   - Logs help you debug issues quickly

3. **Use Descriptive Sheet Names**
   - Different sheet names for different forms
   - Example: "Contact Requests", "Newsletter Signups", etc.

4. **Keep Your Webhook URL Secret**
   - Don't share it publicly
   - Anyone with the URL can send data to your sheets

5. **Backup Your Spreadsheet**
   - Use Google Sheets version history
   - Download backups regularly

---

## 🆘 Need Help?

1. Check the logs for specific error messages
2. Review the full documentation in `INSTALLATION.md`
3. Make sure all requirements are met:
   - WordPress 5.8+
   - PHP 7.4+
   - Contact Form 7 installed
4. Try the Google Apps Script test function

---

## 🎉 Next Steps

- Create multiple sheets for different forms
- Customize your Google Sheets with formulas
- Add charts and analytics to your data
- Set up email notifications from Google Sheets
- Export data for further analysis

---

**Happy form collecting! 📊**

Version 1.0.0 | CF 7 Connector Sheet
