<?php

namespace App\Entities;

use App\Interfaces\Summarizable;

/** ABSTRACT CLASS: holds what all members share. */
abstract class Member implements Summarizable
{
    /** @var Project[] COMPOSITION: a member has projects. */
    private array $projects = [];

    public function __construct(
        private string $id,
        private string $name,
        private string $nickname,
        private array $details,
        private string $email,
        private string $facebook,
        private string $github
    ) {
    }

    abstract public function getRole(): string;

    abstract public function getBio(): string;

    abstract public function getWork(): string;

    public function getId(): string
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getNickname(): string
    {
        return $this->nickname;
    }

    public function getDetails(): array
    {
        return $this->details;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getFacebook(): string
    {
        return $this->facebook;
    }

    public function getGithub(): string
    {
        return $this->github;
    }

    public function getPhoto(): string
    {
        return 'images/' . $this->id . '.jpg';
    }

    public function addProject(Project $project): void
    {
        $this->projects[] = $project;
    }

    /** @return Project[] */
    public function getProjects(): array
    {
        return $this->projects;
    }

    public function getSummary(): string
    {
        return $this->name . ', ' . $this->getRole();
    }
}
