<?php

namespace Database\Seeders;

use App\Models\Certificate;
use App\Models\Experience;
use App\Models\PersonalInfo;
use App\Models\Project;
use App\Models\SocialLink;
use App\Models\TechStack;
use Illuminate\Database\Seeder;

/**
 * Initial portfolio content. Each section is only seeded while its table is
 * empty, so re-running the seeder never overwrites edits made in /edit.
 * No images are seeded; upload the display picture and certificate images in /edit.
 */
class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedPersonalInfo();
        $this->seedExperiences();
        $this->seedTechStack();
        $this->seedProjects();
        $this->seedCertificates();
        $this->seedSocialLinks();
    }

    private function seedPersonalInfo(): void
    {
        if (PersonalInfo::exists()) {
            return;
        }

        PersonalInfo::create([
            'name' => 'JL Pile',
            'email' => 'pilejlc@gmail.com',
            'location' => 'Camarines Norte, Philippines',
            'job_title' => 'Software Enginner',
            'about' => 'I am a full-stack software engineer building web applications with PHP, Laravel, Livewire, MySQL, Redis, and Tailwind CSS. Holding a Bachelor of Science in Information Technology from the University of Camarines Norte. I handle development from database design through backend logic and frontend interfaces. My work focuses on automating manual workflows and building real-time dashboards by integrating WebSockets, Redis queues, headless browser scraping, and third-party APIs. Beyond the technical side, I communicate clearly and collaborate closely with cross-functional teams to turn operational bottlenecks into reliable software.',
        ]);
    }

    private function seedExperiences(): void
    {
        if (Experience::exists()) {
            return;
        }

        // [job title, employment type, company, website, time rendered, description]
        $experiences = [
            ['Internal Developer', 'Full-time', 'Octagon Express Group', 'https://octagonexpress.co/', 'Jan 2026 - Present', 'Responsible for building full-stack internal web applications from database design to backend and frontend, primarily with PHP, Laravel, MySQL, and Livewire, delivering real-time dashboards and automation tools for compliance, game integrity, and operations teams. Integrated internal APIs, WebSockets, headless browser scraping, CCTV video feeds, and automated Telegram/email alerting to replace manual monitoring and data entry.'],
            ['Software Engineer', 'Full-time', 'Filzof Innovations', 'https://www.filzofinnovations.com/', 'Aug 2025 - Nov 2025', 'Contributed to the full-stack development of an Enterprise  Resource Planning (ERP) system from database design to  backend and frontend implementation, using Laravel, PHP,  MySQL, React, Next.js, TypeScript, and Tailwind CSS,  collaborating in agile sprints via JIRA and GitHub.'],
            ['BS Information Technology', null, 'University of Camarines Norte', 'https://ucn.edu.ph/UCN/', '2021 - 2025', null],
            ['Software Developer', 'Internship', 'Upward Solutions Inc.', 'https://www.facebook.com/AiUpwardSolutions', 'Feb 2025 - May 2025', '• 𝗟𝗮𝗿𝗮𝘃𝗲𝗹 𝗮𝗻𝗱 𝗚𝗶𝘁: Built a Laravel API with complete CRUD operations for a products table using MySQL. Integrated Laravel Sanctum for authentication, applied request validations, and adhered to Git best practices throughout development.
• 𝗦𝗼𝗿𝘀𝗼𝗴𝗼𝗻 𝗖𝗮𝗽𝗶𝘁𝗼𝗹’𝘀 𝗛𝗥 𝗔𝘂𝗴𝗺𝗲𝗻𝘁𝗮𝘁𝗶𝗼𝗻 𝗮𝗻𝗱 𝗡𝗼𝘁𝗮𝘁𝗶𝗼𝗻 (𝗛𝗔𝗡𝗔) 𝗠𝗼𝗯𝗶𝗹𝗲 𝗔𝗽𝗽𝗹𝗶𝗰𝗮𝘁𝗶𝗼𝗻: Developed a mobile app using FlutterFlow and CouchDB for Sorsogon Capitol’s employees to manage attendance and payroll. Utilized CouchDB’s API , Mango Quries,  and Views to efficiently store, retrieve, and filter employee records and attendance data. Key features include OTP-based email verification, selfie capture for time-in/out, shift schedule configuration for admins, and customizable settings for facial recognition, dark mode, manual ID input when timing out, and statutory contribution status (voluntary or deducted).
• 𝗖𝗼𝗻𝘁𝗮𝗶𝗻𝗲𝗿𝗶𝘇𝗲𝗱 𝗧𝗮𝘀𝗸 𝗠𝗮𝗻𝗮𝗴𝗲𝗿: Built a mini task manager application with JWT-based authentication and full CRUD functionality for tasks. Integrated Angular for the frontend, Node.js for the backend, and CouchDB for data storage, all containerized using Docker.
• 𝗣𝗿𝗼𝗷𝗲𝗰𝘁 𝗠𝗮𝗻𝗮𝗴𝗲𝗺𝗲𝗻𝘁 𝘄𝗶𝘁𝗵 𝗝𝗜𝗥𝗔: Gained experience using JIRA for task tracking, sprint planning, and team collaboration throughout the internship projects.'],
            ['Lead Technologist', 'Part-time', 'Upward Solutions Inc.', 'https://www.facebook.com/AiUpwardSolutions', 'Apr 2024 - Dec 2024', '• Led the marketing team of Upward Solutions Inc., overseeing task delegation and ensuring the smooth execution of all team activities.
• Assigned and distributed tasks to the team, ensuring clear communication and workflow coordination.
• Monitored and reviewed the quality of work produced by the team to maintain high standards across all marketing and design materials.
• Acted as the main point of contact for communications between the marketing team and company superiors, and coordinated with the team on project progress.
• Handled technical aspects of marketing by addressing client inquiries and ensuring that technical solutions aligned with marketing goals.'],
        ];

        foreach ($experiences as [$title, $type, $company, $website, $time, $description]) {
            Experience::create([
                'job_title' => $title,
                'employment_type' => $type,
                'company_name' => $company,
                'company_website' => $website,
                'time_rendered' => $time,
                'description' => $description,
            ]);
        }
    }

    private function seedTechStack(): void
    {
        if (TechStack::exists()) {
            return;
        }

        $stacks = [
            'main' => ['Laravel', 'Livewire', 'Tailwind CSS', 'Alpine.js', 'PHP', 'MySQL', 'Redis', 'Git', 'GitLab / GitHub'],
            'others' => ['Python', 'Java', 'Firebase', 'C++', 'Node.js', 'Next.js', 'JavaScript / TypeScript', 'React', 'couchDB', 'VB.NET', 'Docker'],
            'tools' => ['VS Code', 'Postman', 'Visual Studio IDE', 'Android Studio', 'Arduino IDE', 'Trello', 'JIRA', 'Figma', 'Docker Hub / Desktop', 'Claude Code'],
        ];

        foreach ($stacks as $category => $names) {
            foreach ($names as $name) {
                TechStack::create(['name' => $name, 'category' => $category]);
            }
        }
    }

    private function seedProjects(): void
    {
        if (Project::exists()) {
            return;
        }

        $projects = [
            ['FitGate', 'CNSC BPEd Assessment Results Portal', 'https://fitgate.onrender.com/'],
            ['BeatQuest', 'Interactive e-learning 2D Game for MAPEH 5', 'https://1drv.ms/u/c/5c760605806e7973/IQBzeW6ABQZ2IIBcvAAAAAAAAV10-FBj9Ksibw35gCNVfYk?e=smNSv1'],
        ];

        foreach ($projects as [$name, $description, $link]) {
            Project::create(['name' => $name, 'description' => $description, 'link' => $link]);
        }
    }

    private function seedCertificates(): void
    {
        if (Certificate::exists()) {
            return;
        }

        // Seeded without images; upload them later in /edit.
        $certificates = [
            ['Mega Web Development Course', 'Udemy'],
            ['Google AI Essentials', 'Google'],
            ['Problem Solving (Basic)', 'HackerRank'],
            ['HTML, JavaScript, & Bootstrap Course', 'Udemy'],
            ['Advancing the Academe with AWS', 'VST ECS Phils., Inc'],
            ['CNSC Techno Programming Award', 'University of Camarines Norte'],
            ['AppCon 2023', 'OTis Japan Inc.'],
            ['Academic Distinction Award', 'University of Camarines Norte'],
            ['Best Capstone Award', 'University of Camarines Norte'],
            ['Certificate of Internship', 'Upward Solutions Inc.'],
            ['Bicol IT Students Congress 2024', 'CODiTE'],
        ];

        foreach ($certificates as [$name, $platform]) {
            Certificate::create(['name' => $name, 'platform' => $platform]);
        }
    }

    private function seedSocialLinks(): void
    {
        if (SocialLink::exists()) {
            return;
        }

        $socials = [
            ['LinkedIn', 'linkedin', 'https://www.linkedin.com/in/pilejlc/'],
            ['GitHub', 'github', 'https://github.com/PileJL'],
            ['TikTok', 'tiktok', 'https://www.tiktok.com/@jlpile'],
            ['Instagram', 'instagram', 'https://www.instagram.com/jlpile/'],
        ];

        foreach ($socials as [$name, $icon, $url]) {
            SocialLink::create(['name' => $name, 'icon' => $icon, 'url' => $url]);
        }
    }
}
