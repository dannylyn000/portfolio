<?php

namespace App\Entities;

// INHERITANCE: Designer reuses everything in Member.
class Designer extends Member
{
    // POLYMORPHISM: same methods as Programmer, different results.
    public function getRole(): string
    {
        return 'Project manager and designer';
    }

    public function getBio(): string
    {
        return 'I lead projects and design them.';
    }

    public function getWork(): string
    {
        return 'Designer: creates layouts and visuals that make systems clear, attractive and easy to use.';
    }
}
