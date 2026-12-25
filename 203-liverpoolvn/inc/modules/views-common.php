<?php
defined('ABSPATH') || exit;

function s272_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s272_contact_form(), 'ttl' => -1);
}
