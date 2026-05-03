<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MainSeeder extends Seeder
{
    public function run()
    {
        // Disable foreign key checks for SQLite
        $this->db->query('PRAGMA foreign_keys = OFF');

        // Clear existing data
        $this->db->table('votes')->truncate();
        $this->db->table('voters')->truncate();
        $this->db->table('candidates')->truncate();
        $this->db->table('positions')->truncate();

        // Seed Positions
        $positions = [
            ['id' => 1, 'title' => 'President'],
            ['id' => 2, 'title' => 'Vice President'],
            ['id' => 3, 'title' => 'Secretary'],
        ];
        $this->db->table('positions')->insertBatch($positions);

        // Seed Candidates
        $candidates = [
            [
                'id' => 1,
                'position_id' => 1,
                'name' => 'Alice Smith',
                'vision' => 'A brighter future for everyone.',
                'mission' => 'Improve campus facilities and student welfare.',
                'photo' => 'alice.jpg'
            ],
            [
                'id' => 2,
                'position_id' => 1,
                'name' => 'Bob Johnson',
                'vision' => 'Innovation and Progress.',
                'mission' => 'Bring more technology and events to the campus.',
                'photo' => 'bob.jpg'
            ],
            [
                'id' => 3,
                'position_id' => 2,
                'name' => 'Charlie Brown',
                'vision' => 'Unity in Diversity.',
                'mission' => 'Promote cultural events and inclusivity.',
                'photo' => 'charlie.jpg'
            ],
            [
                'id' => 4,
                'position_id' => 3,
                'name' => 'Diana Prince',
                'vision' => 'Transparency and Accountability.',
                'mission' => 'Ensure all student council meetings are open.',
                'photo' => 'diana.jpg'
            ]
        ];
        $this->db->table('candidates')->insertBatch($candidates);

        // Seed Voters
        $voters = [
            [
                'student_id' => '1001',
                'name' => 'John Doe',
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'is_voted' => false
            ],
            [
                'student_id' => '1002',
                'name' => 'Jane Roe',
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'is_voted' => false
            ],
            [
                'student_id' => '1003',
                'name' => 'Peter Parker',
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'is_voted' => true
            ]
        ];
        $this->db->table('voters')->insertBatch($voters);

        // Seed some dummy votes
        $votes = [
            [
                'voter_id' => 3,
                'candidate_id' => 1,
                'position_id' => 1,
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'voter_id' => 3,
                'candidate_id' => 3,
                'position_id' => 2,
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'voter_id' => 3,
                'candidate_id' => 4,
                'position_id' => 3,
                'created_at' => date('Y-m-d H:i:s')
            ]
        ];
        $this->db->table('votes')->insertBatch($votes);

        // Enable foreign key checks for SQLite
        $this->db->query('PRAGMA foreign_keys = ON');
    }
}
