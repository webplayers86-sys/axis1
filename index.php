<?php $pageTitle = 'Axis Bank | Service Information & Enquiries';
require __DIR__ . '/includes/header.php'; ?>
<section class="welcome-wrap">
    <div class="welcome-head">
        <span class="session-label">
            <i class="bi bi-shield-check"></i> SERVICE INFORMATION</span>
        <h1>Welcome to <em>Card Services</em></h1>
        <p>Explore card-service information, rewards guidance and customer assistance in one place.</p>
    </div>
    <div class="swiper rewardSwiper">
        <div class="swiper-wrapper">
            <div class="swiper-slide">
                <article class="promo-card promo-orange">
                    <div><small>REWARDS</small>
                        <h2>Reward Points</h2>
                        <p>Explore reward information, redemption guidance and offers.</p>
                        <a href="application.php?type=Rewards%20%26%20Cashback%20Enquiry">Explore Rewards <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                    <i class="bi bi-gift promo-art"></i>
                </article>
            </div>
            <div class="swiper-slide">
                <article class="promo-card promo-coral">
                    <div><small>LIMIT INFORMATION</small>
                        <h2>Card Limit</h2>
                        <p>Send an enquiry about card-limit information and upgrade options.</p>
                        <a href="application.php?type=Card%20Limit%20Upgrade%20Enquiry">Learn More <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                    <i class="bi bi-graph-up-arrow promo-art"></i>
                </article>
            </div>
            <div class="swiper-slide">
                <article class="promo-card promo-violet">
                    <div><small>SUPPORT</small>
                        <h2>Service Assistance</h2>
                        <p>Find guidance and request a follow-up from our enquiry team.</p>
                        <a href="application.php">Get Assistance <i class="bi bi-arrow-right"></i></a>
                    </div>
                    <i class="bi bi-headset promo-art"></i>
                </article>
            </div>
        </div>
        <div class="swiper-pagination"></div>
    </div>
</section>
<a class="app-promo" href="application.php">
    <span class="app-icon">
        <i class="bi bi-chat-square-text-fill"></i>
    </span>
    <span><b>Card Services Assistance</b>
        <small>Send a service enquiry securely</small>
    </span>
    <i class="bi bi-chevron-right"></i>
</a>
<section class="section-block">
    <div class="section-heading">
        <h2>Card Management <em>Services</em></h2>
        <p>Information and enquiry support for common card-service topics.</p>
    </div>
    <div class="quick-head"><b>Quick Actions</b>
        <span>Instant Services</span>
    </div>
    <div class="quick-grid">
        <?php $quick = [['CPP Active', 'bi-shield-check', 'mint', 'Card Protection Plan'], ['CPP Deactive', 'bi-shield-x', 'rose', 'Card Protection Plan'], ['Pay Bill', 'bi-wallet2', 'lavender', 'Credit Card Service Enquiry'], ['Limit Upgrade', 'bi-graph-up-arrow', 'mint', 'Card Limit Upgrade Enquiry'], ['Redeem Points', 'bi-gift', 'gold', 'Rewards & Cashback Enquiry'], ['Generate PIN', 'bi-key', 'lavender', 'safe'], ['Convert EMI', 'bi-arrow-left-right', 'rose', 'Credit Card Service Enquiry'], ['Track Status', 'bi-search', 'mint', 'Card Application Assistance']];
        foreach ($quick as $q): ?>
            <a class="quick-item" href="<?= $q[3] === 'safe' ? '#securityNotice' : 'application.php?type=' . rawurlencode($q[3]) ?>" <?= $q[3] === 'safe' ? 'data-safe-action="pin"' : '' ?>>
                <span class="quick-icon <?= h($q[2]) ?>">
                    <i class="bi <?= h($q[1]) ?>"></i>
                </span>
                <b>
                    <?= h($q[0]) ?>
                </b>
            </a>
        <?php endforeach; ?>
    </div>
    <p class="security-note" id="securityNotice">
        <i class="bi bi-info-circle"></i> PIN creation, login and payment actions must only be completed through your bank’s official app or website. This portal never collects banking credentials.
    </p>
</section>
<section class="section-block" id="services">
    <div class="section-heading">
        <h2>Explore Our <em>Services</em></h2>
        <p>Select a topic to read about it or send an enquiry.</p>
    </div>
    <?php $services = [
        ['Card Protection Plan (CPP)', 'bi-shield-check', 'mint', 'Understand general protection-plan information and request assistance.', 'Card Protection Plan', 'Activate CPP', 'Deactivate CPP'],
        ['Rewards & Cashback', 'bi-gift', 'gold', 'Explore reward points, cashback information and promotional offers.', 'Rewards & Cashback Enquiry', 'Redeem Rewards', 'View Offers'],
        ['Card Limit & Upgrade', 'bi-graph-up-arrow', 'mint', 'Request information about limit increases and upgrade options.', 'Card Limit Upgrade Enquiry', 'Increase Limit', 'Upgrade Card'],
        ['Apply & Track Card', 'bi-credit-card-2-front', 'lavender', 'Find application guidance and follow-up information.', 'Card Application Assistance', 'Apply Card', 'Track Status'],
        ['Billing & Payments', 'bi-receipt', 'lavender', 'Learn about statements, payment methods and billing enquiries.', 'Credit Card Service Enquiry', 'Pay Bill', 'View Statements'],
        ['Supplementary & Add-on Cards', 'bi-people', 'rose', 'Explore general information about supplementary cards and eligibility.', 'Credit Card Service Enquiry', 'Apply Add-on', 'Manage Add-on'],
        ['Transaction Management', 'bi-arrow-left-right', 'orange', 'Get help with transaction queries, failed payments and disputes.', 'Transaction Enquiry', 'View Transactions', 'Report Transaction'],
        ['Card Settings & Controls', 'bi-gear', 'lavender', 'Explore general card-control and notification information.', 'Credit Card Service Enquiry', 'Manage Settings', 'Set Limits'],
        ['EMI & Loan Services', 'bi-cash-stack', 'mint', 'Learn about EMI-related information and available enquiry support.', 'Credit Card Service Enquiry', 'Convert to EMI', 'Loan Enquiry'],
        ['International Usage', 'bi-globe2', 'mint', 'Find general guidance about international usage and related settings.', 'Credit Card Service Enquiry', 'Learn More', 'Send Enquiry']
    ];
    foreach ($services as $s): ?>
        <article class="service-row">
            <div class="service-icon <?= h($s[2]) ?>">
                <i class="bi <?= h($s[1]) ?>"></i>
            </div>
            <div class="service-content">
                <h3><?= h($s[0]) ?></h3>
                <p><?= h($s[3]) ?></p>
                <div class="service-actions">
                    <a href="application.php?type=<?= rawurlencode($s[4]) ?>">
                        <?= h($s[5]) ?></a>
                    <a href="application.php?type=<?= rawurlencode($s[4]) ?>">
                        <?= h($s[6]) ?></a>
                </div>
            </div>
        </article>
    <?php endforeach; ?>
</section>
<section class="support-panel" id="support">
    <span>NEED HELP?</span>
    <h2>Customer Support & Help</h2>
    <p>For service information or a follow-up request, send an enquiry. Never share your PIN, CVV, OTP or password.</p><a href="application.php">Contact Support <i class="bi bi-arrow-right"></i></a>
</section>
<section class="trust-row">
    <div><i class="bi bi-shield-lock"></i>
        <b>Privacy aware</b>
    </div>
    <div><i class="bi bi-lightning-charge"></i>
        <b>Easy enquiries</b>
    </div>
    <div>
        <i class="bi bi-headset"></i>
        <b>Support</b>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>