<?php
defined('ABSPATH') || exit;

function s202_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s202_contact_form(), 'ttl' => -1);
}
