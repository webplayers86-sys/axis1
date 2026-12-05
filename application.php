<?php require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Service Enquiry | Axis Bank';
require __DIR__ . '/includes/header.php';
$types = ['Card Protection Plan', 'Credit Card Service Enquiry', 'Rewards & Cashback Enquiry', 'Card Limit Upgrade Enquiry', 'Card Application Assistance', 'Transaction Enquiry', 'Other'];
$type = $_GET['type'] ?? '';
if (!in_array($type, $types, true)) $type = '';
$plan = $_GET['plan'] ?? ''; ?>
<section class="portal-hero">
    <div class="container">
        <a href="index.php" class="portal-back">
            <i class="bi bi-arrow-left"></i> Back to Home</a>
        <div class="portal-title">
            <span class="portal-logo">
                <i class="bi bi-layers-half"></i>
            </span>
            <div><span>CARD SERVICES HUB</span>
                <h1>Welcome to Card Services Hub</h1>
                <p>Independent service information and enquiry portal</p>
            </div>
        </div>
    </div>
</section>
<section class="application-area">
    <div class="container narrow-container">
        <div class="form-intro">
            <span class="section-tag">GET IN TOUCH</span>
            <h2>Applicant <em>Details</em></h2>
            <p>Provide your contact details to submit a service enquiry. Do not enter card numbers, CVV, PIN, OTPs or banking passwords.</p>
        </div>
        <div id="formAlert" class="alert d-none" role="status"></div>
        <form id="applicationForm" class="application-form" action="submit-enquiry.php" method="post" novalidate>
            <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
            <div class="hp-field" aria-hidden="true">
                <label>Leave this field empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
            </div>
            <div class="form-panel">
                <div class="panel-heading">
                    <i class="bi bi-person-vcard"></i>
                    <div>
                        <h3>Personal Information</h3>
                        <p>How can we contact you?</p>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label" for="full_name">Full Name <b>*</b></label>
                        <input class="form-control" id="full_name" name="full_name" maxlength="100" required autocomplete="name" placeholder="Enter your full name">
                        <div class="invalid-feedback">Please enter your name.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="email">Email Address <b>*</b>
                        </label>
                        <input class="form-control" type="email" id="email" name="email" maxlength="190" required autocomplete="email" placeholder="name@example.com">
                        <div class="invalid-feedback">Enter a valid email address.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="mobile">Mobile Number <b>*</b></label>
                        <input class="form-control" type="tel" id="mobile" name="mobile" pattern="[0-9+\s()-]{8,20}" maxlength="20" required autocomplete="tel" placeholder="Enter mobile number">
                        <div class="invalid-feedback">Enter a valid phone number.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="dob">Date of Birth <span class="optional">(Optional)</span></label>
                        <input class="form-control" type="date" id="dob" name="dob" max="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="city">City</label>
                        <input class="form-control" id="city" name="city" maxlength="80" autocomplete="address-level2" placeholder="Your city">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="state">State</label>
                        <input class="form-control" id="state" name="state" maxlength="80" autocomplete="address-level1" placeholder="Your state">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="pincode">PIN Code</label>
                        <input class="form-control" id="pincode" name="pincode" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" placeholder="6-digit PIN code">
                    </div>
                </div>
            </div>
            <div class="form-panel">
                <div class="panel-heading"><i class="bi bi-clipboard2-check"></i>
                    <div>
                        <h3>Application Information</h3>
                        <p>Select the service you need help with.</p>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="application_type">Application Type <b>*</b></label>
                        <select class="form-select" id="application_type" name="application_type" required>
                            <option value="">Select an option</option>
                            <?php foreach ($types as $t): ?>
                                <option value="<?= h($t) ?>" <?= $type === $t ? 'selected' : '' ?>><?= h($t) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback">Please select an application type.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="plan">Protection Plan Selection</label>
                        <select class="form-select" id="plan" name="plan">
                            <option value="">Not applicable</option>
                            <?php foreach (['Basic Protection', 'Standard Protection', 'Premium Protection'] as $p): ?>
                                <option <?= $plan === $p ? 'selected' : '' ?> value="<?= h($p) ?>"><?= h($p) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="existing_customer">Existing Customer?</label>
                        <select class="form-select" id="existing_customer" name="existing_customer">
                            <option>No</option>
                            <option>Yes</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="reference">Application Reference Number <span class="optional">(Optional)</span>
                        </label>
                        <input class="form-control" id="reference" name="reference" maxlength="60" placeholder="If you have a reference">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="contact_method">Preferred Contact Method</label>
                        <select class="form-select" id="contact_method" name="contact_method">
                            <option>Email</option>
                            <option>Phone</option>
                            <option>WhatsApp</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="message">Additional Information</label>
                        <textarea class="form-control" id="message" name="message" rows="4" maxlength="2000" placeholder="Briefly describe your enquiry. Do not include confidential card or banking information."></textarea>
                        <div class="form-text">Never include card numbers, CVV, PIN, OTPs or passwords.</div>
                    </div>
                </div>
            </div>
            <div class="consent-panel">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="consent" name="consent" value="1" required>
                    <label class="form-check-label" for="consent">I agree to the <a href="privacy.php" target="_blank">Privacy Policy</a> and <a href="terms.php" target="_blank">Terms & Conditions</a>, and authorize the independent website operator to contact me regarding this enquiry. <b>*</b>
                    </label>
                    <div class="invalid-feedback">Please provide your consent to continue.</div>
                </div>
            </div>
            <button class="btn btn-primary submit-btn" type="submit" id="submitBtn">Submit Enquiry <i class="bi bi-arrow-right"></i></button>
            <p class="form-footnote"><i class="bi bi-info-circle"></i> This form is for general enquiries only. Do not provide card numbers, CVV, PIN, OTPs or banking passwords.</p>
        </form>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>