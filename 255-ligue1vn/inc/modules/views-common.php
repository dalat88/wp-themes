<?php
defined('ABSPATH') || exit;

function s267_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s267_contact_form(), 'ttl' => -1);
}
