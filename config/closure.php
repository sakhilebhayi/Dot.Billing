<?php

return [
    // The product is discontinued: every address answers with the closure notice. Off only in tests of the old screens.
    'closed' => (bool) env('SITE_CLOSED', true),
];
