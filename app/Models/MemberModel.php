<?php

namespace App\Models;

use App\Entities\Designer;
use App\Entities\Member;
use App\Entities\Programmer;
use App\Entities\Project;

/** Sample array data in place of a database. */
class MemberModel
{
    /** @var array<string, Member> */
    private array $members = [];

    public function __construct()
    {
        $tutorial = 'A step-by-step learning guide that explains a topic or tool with examples, so learners can follow along and practice at their own pace.';

        $danny = new Programmer('dannylyn', 'Dannylyn C. Soberano', 'Danny', [
            'Birthdate'  => 'November 4, 2005',
            'Birthplace' => 'Pachoco, Calapan City',
            'Skills'     => 'Programming, designing',
            'Tools'      => 'Laptop, PHP, HTML',
        ], 'soberanodannylyn@gmail.com', 'Dannylyn Soberano', 'dannylyn000');

        $gilbert = new Designer('gilbert', 'Gilbert A. Panganiban', 'Gilbert', [
            'Birthdate'  => 'July 19, 2005',
            'Birthplace' => 'Batino, Calapan City',
            'Skills'     => 'Designing, leading',
            'Tools'      => 'Laptop, PHP, HTML',
        ], 'gilpanganiban23@gmail.com', 'Gilbert A. Panganiban', 'gilpanganiban19');

        $danny->addProject(new Project('Bootcamp', 'An intensive, hands-on training program where participants build practical programming and design skills through guided activities.', 'images/danny-bootcamp.jpg'));
        $danny->addProject(new Project('Tutorial', $tutorial, 'images/danny-tutorial.jpg'));
        $danny->addProject(new Project('Webinar', 'An online seminar where a speaker presents a topic, shows demonstrations and answers questions in real time.', 'images/danny-webinar.jpg'));

        $gilbert->addProject(new Project('Leadership training', 'A program that develops communication, decision-making and teamwork skills to guide a group toward a shared goal.', 'images/leadership.jpg'));
        $gilbert->addProject(new Project('Tutorial', $tutorial, 'images/tutorial.jpg'));
        $gilbert->addProject(new Project('Mental Awareness Seminar', 'A seminar that helps participants understand mental health, recognize signs of stress and learn how to ask for support.', 'images/mental-awareness.jpg'));

        $this->members = [$danny->getId() => $danny, $gilbert->getId() => $gilbert];
    }

    /** @return array<string, Member> */
    public function findAll(): array
    {
        return $this->members;
    }

    public function find(string $id): ?Member
    {
        return $this->members[$id] ?? null;
    }
}
