<?php
defined('ABSPATH') || exit;

function s280_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s280_contact_form(), 'ttl' => -1);
}
