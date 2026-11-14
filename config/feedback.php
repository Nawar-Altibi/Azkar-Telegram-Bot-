<?php

return [
    // Telegram ids that may send feedback without the hourly limit, separated by commas.
    'unlimited_telegram_ids' => array_values(array_filter(
        array_map('intval', explode(',', (string) env('FEEDBACK_UNLIMITED_TELEGRAM_IDS', ''))),
    )),
];
