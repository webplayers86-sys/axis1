<?php $pageTitle = 'Terms & Conditions | Axis Bank';
require __DIR__ . '/includes/header.php'; ?>
<section class="privacy-content">
    <span class="section-tag">INFORMATION</span>
    <h1>Terms & Conditions</h1>
    <p>Card Services Hub is an independent service-information and enquiry website. It is not affiliated with, endorsed by or operated by any bank.</p>
    <h2>Enquiry-only service</h2>
    <p>Submitting a form is a request for contact, not a credit-card application, approval, payment, insurance contract or confirmation of eligibility.</p>
    <h2>Authorized channels</h2>
    <p>Use the relevant authorized bank-hosted website or application for card applications, account access, payments, PIN generation and all sensitive banking operations.</p>
    <h2>Accuracy</h2>
    <p>Plan descriptions on this website are informational only. Actual availability, pricing, terms, benefits and coverage must be confirmed with the authorized provider.</p>
    <h2>Contact</h2>
    <p>For website enquiries, use the contact details configured by the operator: <?= h(CONTACT_EMAIL) ?>.</p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>