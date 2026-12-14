<?php

namespace App\Models;

class SchoolModel
{
    public function getStatements(): array
    {
        return [
            'Vision' => [
                'A center of quality and equitable education in the 21st century for environmentally responsible, culture advocate, morally upright, and empowered citizens.',
            ],
            'Mission' => [
                'To provide opportunities and a learning environment that nurtures critical thinking and innovation, interdisciplinary studies, and global perspectives into industry-aligned curricula.',
                'To conduct and disseminate research on diverse issues for the progress of Calapan City and in response to the UN Sustainable Development Goals.',
                'To deliver responsive and sustainable extension services to address the diverse needs of communities through collaboration with partners and stakeholders.',
            ],
            'Philosophy' => [
                'A diverse and empowered community of transformed self-determined lifelong learners.',
            ],
        ];
    }
}
