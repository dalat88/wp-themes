<?php
defined('ABSPATH') || exit;

function s231_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s231_contact_form(), 'ttl' => -1);
}
