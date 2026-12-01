<?php

// Reads the shipped config file directly: tests/Pest.php switches these flags
// on for the rest of the suite so the dormant billing code stays tested.
test('billing features ship switched off', function () {
    $flags = (require base_path('config/features.php'))['flags'];

    expect($flags['shop']['default'])->toBeFalse()
        ->and($flags['courses']['default'])->toBeFalse()
        ->and($flags['ads']['default'])->toBeFalse();
});

test('the PayFast webhook is closed while the shop is off', function () {
    config(['features.flags.shop.default' => false]);

    $this->post('/api/v1/shop/payfast/itn', [])->assertNotFound();
});
