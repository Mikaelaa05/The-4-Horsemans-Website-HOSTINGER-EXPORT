<?php
namespace App\Controllers;

class About_Us extends BaseController
{
    public function index()
    {
        $team = [
            [
                'name' => 'Michael Andrae E. Cid',
                'role' => 'Project Manager, Web Developer',
                'desc' => 'Michael or Mikaela is the Project Manager of The 4 Horsemans, coordinating all aspects of the project. She is also the team\'s lead web developer, ensuring the website is functional and user-friendly. ',
                'img' => '/assets/img/about_us/Mika Solo Serious No BG.png'
            ],
            [
                'name' => 'Baron Jamille J. Andres',
                'role' => '3D Artist, Assistant Programmer',
                'desc' => 'Jam is the team\'s 3D artist, bringing the game\'s characters and environments to life with his creative designs. He also assists in programming tasks, contributing to the overall development of the game. ',
                'img' => '/assets/img/about_us/Jam Solo Serious No BG.png'
            ],
            [
                'name' => 'Syrrlian Nathaniel S. Castro',
                'role' => 'Lead Programmer',
                'desc' => 'Lian is the team\'s lead programmer, responsible for the technical development and implementation of the game\'s core systems.',
                'img' => '/assets/img/about_us/Lian Solo Serious No BG.png'
            ],
            [
                'name' => 'Jan-Michael J.Laguesma II',
                'role' => 'Document Specialist, Assistant 3D Artist',
                'desc' => 'JM is the team\'s document specialist, ensuring all documentation is accurate and up-to-date. He also assists the 3D artist with modeling and texturing tasks.',
                'img' => '/assets/img/about_us/JM Solo Serious No BG.png'
            ],
        ];

        return view('about_us', [
            'teamJson' => json_encode($team, JSON_UNESCAPED_SLASHES)
        ]);
    }
}