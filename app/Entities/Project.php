<?php

namespace App\Entities;

use App\Interfaces\Summarizable;

class Project implements Summarizable
{
    // ENCAPSULATION: properties are private and reached only through methods.
    private string $title;
    private string $description;

    private ?string $image;

    public function __construct(string $title, string $description, ?string $image = null)
    {
        $this->image = $image;
        $this->setTitle($title);
        $this->setDescription($description);
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = trim($title);
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): void
    {
        $this->description = trim($description);
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function getSummary(): string
    {
        return $this->title . ': ' . $this->description;
    }
}
