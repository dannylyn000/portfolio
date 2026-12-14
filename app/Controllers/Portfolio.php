<?php

namespace App\Controllers;

use App\Models\MemberModel;
use App\Models\SchoolModel;
use CodeIgniter\Exceptions\PageNotFoundException;

// INHERITANCE: Portfolio extends BaseController.
class Portfolio extends BaseController
{
    public function index(string $id = 'dannylyn'): string
    {
        $member = (new MemberModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();

        return $this->page('home', ['member' => $member]);
    }

    public function projects(string $id = 'dannylyn'): string
    {
        $member = (new MemberModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();

        return $this->page('projects', ['member' => $member]);
    }

    public function contact(string $id = 'dannylyn'): string
    {
        helper('form');
        $member = (new MemberModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();

        return $this->page('contact', ['member' => $member]);
    }

    public function send()
    {
        $rules = [
            'name'    => 'required|min_length[2]|max_length[60]',
            'email'   => 'required|valid_email',
            'message' => 'required|min_length[10]|max_length[1000]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Nothing is saved to a database, as the exam requires.
        return redirect()->back()->with('success', 'Your message passed validation. It was not saved or sent.');
    }

    public function school(string $id = 'dannylyn'): string
    {
        $member = (new MemberModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();

        return $this->page('school', ['member' => $member, 'statements' => (new SchoolModel())->getStatements()]);
    }

    public function developers(string $id = 'dannylyn'): string
    {
        $member = (new MemberModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();

        return $this->page('developers', ['member' => $member]);
    }

    private function page(string $name, array $data = []): string
    {
        $data['members'] = (new MemberModel())->findAll();
        $data['active']  = $name;

        return view('pages/' . $name, $data);
    }
}
