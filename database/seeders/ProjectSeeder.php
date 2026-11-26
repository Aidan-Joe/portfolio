<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        Project::truncate();

        // 01. MoodBrew - AI Coffee Shop
        Project::create([
            'title' => 'MoodBrew - AI Coffee Shop',
            'description' => "This project was from my hackathon from IMPHNEN X Kolosal.AI.
I worked on this hackathon with my team named 'Depok Pembawa Resolusi', which consisted of 2 people with me as the leader of the team.

As the team leader, I was responsible for designing the overall system architecture, building the database schema, and integrating the AI. The AI API is from Kolosal.AI, and for this project, I used the Qwen model from Kolosal.AI. Additionally, I actively contributed to the front-end development and conducted UI/UX quality reviews to ensure an intuitive and seamless user experience.

So the main feature of this project is AI chat for menu recommendations—people who don't know what menu they want to choose can talk to the AI, and the AI gives personalized beverage recommendations based on their mood. The other features are for the admin and cashier to manage the menu, analyze cashflow, and understand customer needs.",
            'image' => 'moodbrew.jpg',
            'tech_stack' => 'Laravel, Kolosal.AI (Qwen), MySQL, Tailwind CSS, JavaScript',
            'github_link' => 'https://github.com/TonAhmad/MoodBrew',
            'created_at' => '2025-11-15 10:00:00',
            'updated_at' => '2025-11-15 10:00:00',
        ]);

        // 02. Primajasa - Mobile Ticketing & Back-Office
        Project::create([
            'title' => 'Primajasa - Mobile Ticketing & Back-Office',
            'description' => "This project was my capstone project at PT. Primajasa with CEP-CCIT FTUI.
I worked on this project as a Full-Stack Developer to modernize Primajasa's bus ticketing system into an automated digital service.

I was responsible for building the entire backend REST API using Laravel and Sanctum, as well as the administrative back-office web portal. My main engineering contributions were building the automated Seat Hold mechanism (a 15-minute temporary reservation lock scheduled with Laravel Scheduler to completely eliminate double-booking) and integrating the Midtrans Payment Gateway with automated webhook callbacks and SHA-512 signature verification.

So the main feature of this project is real-time bus ticket booking with instant seat locking and payment verification, while the back-office portal allows administrators and dispatchers to manage bus fleets, routes, schedules, and monitor live ticket transactions.",
            'image' => 'primajasa.jpg',
            'tech_stack' => 'Laravel, Midtrans API, Sanctum, MySQL, Tailwind CSS',
            'github_link' => 'https://github.com/Aidan-Joe/Primajasa-Web'
        ]);

        // 03. CuitBox - Smart Photobooth System
        Project::create([
            'title' => 'CuitBox - Smart Photobooth Kiosk',
            'description' => "This project was developed under Venture Studio CCIT-FTUI and showcased live at CCIT Creation 2026.
I worked on this project as the Hacker / Core Software Engineer alongside my team.

I was responsible for building the desktop kiosk application using Electron and React.js, as well as developing the backend REST API with CodeIgniter 4 and MySQL. I also handled hardware integration with the camera driver and thermal printer.

So the main feature of this project is a fully automated self-service photobooth—users enter a 6-digit booking code or pay via dynamic QRIS (with real-time payment status polling), followed by an automated photo session with live countdown, auto-cropping, filters, instant thermal printing, and automatic delivery of digital photos to the user's email. We tested it with 40+ active users at CCIT Creation 2026, achieving a 9.09/10 UAT score.",
            'image' => 'cuitbox.jpg',
            'tech_stack' => 'Electron, React.js, CodeIgniter 4, MySQL, Python',
            'github_link' => 'https://github.com/Aidan-Joe/Photobox'
        ]);

        // 04. Klinik Lira Medika - Web Clinic Management (CI4 Web App)
        Project::create([
            'title' => 'Klinik Lira Medika (Web Clinic App)',
            'description' => "This project was a comprehensive Web-based Clinic Management System developed at CEP-CCIT FTUI.
I worked on this project as a Full-Stack Developer to streamline healthcare administrative and operational workflows into a central web application.

I was responsible for architecting the database schema and building the core system with Role-Based Access Control (RBAC) connecting patients, doctors, and clinic administrators. I developed the patient self-registration and booking portal, doctor digital medical record (EMR) interfaces, and full back-office data management for clinic admins.

So the main feature of this web application is complete healthcare facility management—enabling patient self-service, structured doctor consultation note-taking, and centralized administrative control over clinic schedules, staff, and medical services.",
            'image' => 'clinic.jpg',
            'tech_stack' => 'CodeIgniter 4, Tailwind CSS, PHP, MySQL',
            'github_link' => 'https://github.com/Aidan-Joe/clinic-app'
        ]);

        // 05. Parapluie - Mobile Clinic Application (Flutter)
        Project::create([
            'title' => 'Parapluie - Mobile Clinic System',
            'description' => "This project was the mobile client application for the Parapluie Clinic System at CEP-CCIT FTUI (Batch 4FSD2, Group 11).
I worked on this project as a Mobile & API Developer with my team partner Azka.

I was responsible for developing the API service layer (api_service.dart with HTTP session cookie management and static API methods), creating all Dart data models (MedicalRecord, Appointment, Doctor, Patient, Room), and building the entire Doctor mobile interface—including Doctor Home (daily patient queue), Doctor Appointments, Doctor Patient List, and Doctor Medical Records (with add and edit record dialogs for diagnosis, treatments, and prescriptions). I also designed the application Information Architecture and Sitemaps.

So the main feature of this mobile application is providing doctors and patients with a responsive, native mobile experience—allowing doctors to manage live queues and update clinical EMR records on the go, communicating in real time with the CodeIgniter 4 REST API backend.",
            'image' => 'parapluie-mobile.jpg',
            'tech_stack' => 'Flutter, Dart, CodeIgniter 4 REST API, MySQL',
            'github_link' => 'https://github.com/Aidan-Joe/clinic-app'
        ]);

        // 06. Parapluie - SQA & BDD Testing Suite
        Project::create([
            'title' => 'Parapluie - SQA & BDD Testing Suite',
            'description' => "This project was a Software Quality Assurance (SQA) and testing project for the Parapluie Clinic Management System at CEP-CCIT FTUI and NIIT.
I worked on this project as a QA / Test Engineer, responsible for quality validation, test automation, and reliability engineering.

I was responsible for designing and implementing Behavior-Driven Development (BDD) test suites using Behat and Gherkin syntax (FeatureContext.php), as well as executing comprehensive REST API endpoint test suites using Postman. I validated authentication flows, role-based access control, appointment booking pipelines, and electronic medical record (EMR) operations.

So the main result of this project was executing 110 automated test cases with a 99.09% pass rate (109 passed), achieving a Defect Removal Efficiency (DRE) of 1.00 and a minimal Defect Density of 0.043, ensuring zero critical defects before release.",
            'image' => 'qa-parapluie.jpg',
            'tech_stack' => 'SQA, Behat (BDD), Gherkin, Postman, PHP, API Testing',
            'github_link' => 'https://drive.google.com/drive/folders/1UF4xfD_3wQYJ2bUvxBPGa9dmB2ir_RJ6?usp=sharing'
        ]);

        // 07. Museum Bekasi - Heritage Portal
        Project::create([
            'title' => 'Museum Bekasi - Heritage Portal',
            'description' => "This project was a web development project at CEP-CCIT FTUI aimed at digitizing historical heritage and education for Museum Bekasi.
I worked on this project with my team, responsible as the Frontend Developer.

I was responsible for designing and developing the responsive web interface using HTML5, CSS3, JavaScript, and Bootstrap, ensuring high accessibility and smooth layout adaptation across mobile and desktop devices.

So the main feature of this project is an interactive digital museum guide—visitors can explore current exhibitions, read detailed stories and historical context of artifact collections, and access visitor guidelines and scheduling before visiting the museum in person.",
            'image' => 'museum.jpg',
            'tech_stack' => 'HTML5, CSS3, JavaScript, Bootstrap',
            'github_link' => 'https://github.com/Aidan-Joe/museum-website',
            'created_at' => '2025-03-20 10:00:00',
            'updated_at' => '2025-03-20 10:00:00',
        ]);
    }
}
