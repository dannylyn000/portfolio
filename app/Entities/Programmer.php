<?php

namespace App\Entities;

// INHERITANCE: Programmer reuses everything in Member.
class Programmer extends Member
{
    // POLYMORPHISM: each subclass answers these in its own way.
    public function getRole(): string
    {
        return 'System designer';
    }

    public function getBio(): string
    {
        return 'I design and program systems.';
    }

    public function getWork(): string
    {
        return 'Programmer: writes, tests and fixes code to turn system designs into working features.';
    }
}
