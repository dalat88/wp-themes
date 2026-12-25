<?php
defined('ABSPATH') || exit;

function s279_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s279_contact_form(), 'ttl' => -1);
}
