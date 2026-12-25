<?php
defined('ABSPATH') || exit;

function s237_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s237_contact_form(), 'ttl' => -1);
}
