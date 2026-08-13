
GREY HAT INVESTIGATORS — IONOS DEPLOYMENT PACKAGE

This is a plain HTML/CSS/JavaScript + PHP website designed for standard IONOS Linux Web Hosting.
No Node.js build step is required.

IMPORTANT:
1. The header and footer use assets/grey-hat-logo.png, prepared from the supplied Grey Hat Investigators logo with a transparent background.
2. The two testimonials in reviews.html are SAMPLE/DEMO reviews. Replace them with genuine client reviews before publishing.
3. The ticket form sends inquiries to info@greyhat.com using PHP mail(). For best deliverability, the website should be hosted on the same IONOS account/domain that owns info@greyhat.com.
4. Change the phone/email only in config.php if they ever change.

FILES:
- index.html
- about.html
- services.html
- surveillance.html
- infidelity.html
- background-checks.html
- missing-persons.html
- corporate.html
- cyber-investigations.html
- process.html
- reviews.html
- faq.html
- contact.html
- ticket.html
- submit-ticket.php
- config.php
- privacy.html
- terms.html
- assets/css/style.css
- assets/js/main.js
- assets/grey-hat-logo.png
- assets/favicon.ico
- assets/favicon.png

IONOS:
Upload the CONTENTS of this folder to the document root assigned to your domain.
The exact document-root path varies by IONOS account. Verify it in IONOS before uploading.

After upload:
- Visit https://your-domain.com/
- Test every navigation link.
- Submit a test ticket using a real email address you control.
- Confirm the ticket arrives at info@greyhat.com.
- Check mobile view.
- Enable/verify SSL/HTTPS for the domain.

If PHP mail is unavailable or delivery is unreliable, use an SMTP-based PHP mailer configured with the IONOS mailbox instead of exposing mailbox credentials in public files.
