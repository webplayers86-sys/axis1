<?php $pageTitle = 'Privacy Policy | Card Services Hub';
require __DIR__ . '/includes/header.php'; ?>
<section class="privacy-content">
    <span class="section-tag">INFORMATION</span>
    <h1>Privacy Policy</h1>
    <p>This sample policy should be reviewed and updated by the website operator before launch. This is an independent information and enquiry website, not a bank.</p>
    <h2>Information collected</h2>
    <p>The enquiry form may collect your name, email address, mobile number, city, state, enquiry category and the message you choose to provide. Date of birth and other optional fields should only be supplied when genuinely needed.</p>
    <h2>How information is used</h2>
    <p>Submitted details are used to respond to the enquiry and provide requested service information. Enquiry notifications are sent to the two email recipients configured by the site operator.</p>
    <h2>Information you must not submit</h2>
    <p>Do not submit full payment card numbers, CVV, PINs, OTPs, passwords or banking login credentials. This website does not provide banking authentication or payment processing.</p>
    <h2>Retention and contact</h2>
    <p>The operator should define a retention period, access controls and a verified privacy contact before publishing this site. Contact: <?= h(CONTACT_EMAIL) ?>.</p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>