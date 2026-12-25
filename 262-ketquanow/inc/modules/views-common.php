<?php
defined('ABSPATH') || exit;

function s205_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s205_contact_form(), 'ttl' => -1);
}
