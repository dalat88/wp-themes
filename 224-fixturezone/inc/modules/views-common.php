<?php
defined('ABSPATH') || exit;

function s220_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s220_contact_form(), 'ttl' => -1);
}
