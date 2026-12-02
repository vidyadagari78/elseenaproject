<?php
require_once __DIR__ . '/config.php';

$footer_phones = [
    ['name' => 'Adv. K. Shaju Varghese', 'display' => '+91 9447292616', 'clean' => '+919447292616'],
    ['name' => 'Adv. A. V. Vinu', 'display' => '+91 9847093010', 'clean' => '+919847093010'],
    ['name' => 'Adv. Leo Sanjo', 'display' => '+91 9633552910', 'clean' => '+919633552910'],
    ['name' => 'Adv. Alen Shaju', 'display' => '+91 9947782842', 'clean' => '+919947782842'],
];
?>
    <!-- Advocate Contact Numbers Bar -->
    <div class="footer-phones-bar">
        <span class="footer-phones-label">DIRECT COUNSEL LINES</span>
        <div class="footer-phones-list">
            <?php foreach ($footer_phones as $index => $phone): ?>
                <?php if ($index > 0): ?><span class="sep">|</span><?php endif; ?>
                <a href="tel:<?php echo htmlspecialchars($phone['clean']); ?>" class="footer-phone-item">
                    <span class="footer-phone-name"><?php echo htmlspecialchars($phone['name']); ?>:</span>
                    <span class="footer-phone-num"><?php echo htmlspecialchars($phone['display']); ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Regulatory & Compliance Discreet Bar -->
    <div class="bci-footer-discreet">
        <div>&copy; <?php echo date('Y'); ?> S&amp;V Associates. Established May 1998. Ernakulam &amp; North Paravur, Kerala.</div>
        <div class="bci-footer-links">
            <a href="disclaimer.php">BCI Rule 36 Disclaimer</a>
            <span class="sep">|</span>
            <a href="contact.php">Contact &amp; Consultations</a>
        </div>
    </div>

    </div> <!-- Close app-main -->

    <!-- Scripts -->
    <script src="assets/js/main.js"></script>
</body>
</html>
