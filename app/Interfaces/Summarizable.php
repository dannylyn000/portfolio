<?php

namespace App\Interfaces;

/** ABSTRACTION: every class that implements this must describe itself. */
interface Summarizable
{
    public function getSummary(): string;
}
