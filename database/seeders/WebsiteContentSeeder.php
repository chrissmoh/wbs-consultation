<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\Publication;
use App\Models\Program;
use App\Models\Admission;
use App\Models\Announcement;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class WebsiteContentSeeder extends Seeder
{
    public function run(): void
    {
        // Services - Research Consultation Services
        Service::create([
            'name' => 'Master\'s Research Consultation',
            'slug' => 'masters-research-consultation',
            'description' => 'Comprehensive research consultation services for master\'s students covering concept notes, proposals, dissertations, and data analysis',
            'price' => 49.99,
            'features' => [
                'Concept Note Development',
                'Research Proposal Writing',
                'Dissertation Guidance',
                'Data Analysis Support',
                'Literature Review Assistance',
                'Methodology Design',
                'Results Interpretation',
                'Academic Writing Support'
            ],
            'icon' => 'bi-mortarboard',
            'is_active' => true,
        ]);

        Service::create([
            'name' => 'Concept Note Development',
            'slug' => 'concept-note-development',
            'description' => 'Professional assistance in developing comprehensive concept notes for your research projects',
            'price' => 29.99,
            'features' => [
                'Research Topic Refinement',
                'Problem Statement Development',
                'Research Questions Formulation',
                'Objectives and Scope Definition',
                'Significance and Justification',
                'Conceptual Framework Design'
            ],
            'icon' => 'bi-lightbulb',
            'is_active' => true,
        ]);

        Service::create([
            'name' => 'Research Proposal Writing',
            'slug' => 'research-proposal-writing',
            'description' => 'Expert guidance in developing comprehensive research proposals for academic submissions',
            'price' => 59.99,
            'features' => [
                'Literature Review Integration',
                'Research Methodology Design',
                'Data Collection Planning',
                'Ethical Considerations',
                'Timeline Development',
                'Budget Planning',
                'Expected Outcomes'
            ],
            'icon' => 'bi-file-earmark-text',
            'is_active' => true,
        ]);

        Service::create([
            'name' => 'Dissertation Writing Support',
            'slug' => 'dissertation-writing-support',
            'description' => 'Complete dissertation writing assistance from planning to final submission',
            'price' => 99.99,
            'features' => [
                'Chapter-by-Chapter Guidance',
                'Structural Organization',
                'Academic Writing Style',
                'Citation and Referencing',
                'Abstract and Introduction',
                'Methodology Chapter',
                'Results and Discussion',
                'Conclusion and Recommendations'
            ],
            'icon' => 'bi-book',
            'is_active' => true,
        ]);

        Service::create([
            'name' => 'Data Analysis Services',
            'slug' => 'data-analysis-services',
            'description' => 'Statistical analysis and interpretation for quantitative and qualitative research data',
            'price' => 79.99,
            'features' => [
                'SPSS and R Software Support',
                'Statistical Testing',
                'Data Visualization',
                'Results Interpretation',
                'Tables and Figures Creation',
                'Statistical Report Writing',
                'Hypothesis Testing'
            ],
            'icon' => 'bi-graph-up',
            'is_active' => true,
        ]);

        Service::create([
            'name' => 'Literature Review Assistance',
            'slug' => 'literature-review-assistance',
            'description' => 'Comprehensive literature review support for research projects',
            'price' => 39.99,
            'features' => [
                'Systematic Literature Search',
                'Source Evaluation and Selection',
                'Synthesis and Analysis',
                'Theoretical Framework Development',
                'Gap Identification',
                'Review Organization',
                'Citation Management'
            ],
            'icon' => 'bi-journal-text',
            'is_active' => true,
        ]);

        Service::create([
            'name' => 'Academic Writing and Editing',
            'slug' => 'academic-writing-editing',
            'description' => 'Professional academic writing, editing, and proofreading services',
            'price' => 35.99,
            'features' => [
                'Grammar and Style Editing',
                'Structure and Flow Improvement',
                'Academic Tone Enhancement',
                'Clarity and Conciseness',
                'Formatting and Layout',
                'Reference List Management',
                'Plagiarism Checking'
            ],
            'icon' => 'bi-pencil-square',
            'is_active' => true,
        ]);

        Service::create([
            'name' => 'Research Methodology Guidance',
            'slug' => 'research-methodology-guidance',
            'description' => 'Expert guidance on research methodology design and implementation',
            'price' => 69.99,
            'features' => [
                'Research Design Selection',
                'Sampling Techniques',
                'Data Collection Methods',
                'Instrument Development',
                'Validity and Reliability',
                'Ethical Considerations',
                'Methodology Chapter Writing'
            ],
            'icon' => 'bi-diagram-3',
            'is_active' => true,
        ]);

        Service::create([
            'name' => 'Plagiarism Checking',
            'slug' => 'plagiarism-checking',
            'description' => 'Comprehensive plagiarism detection and originality verification',
            'price' => 25.99,
            'features' => ['Turnitin Reports', 'Citation Checking', 'Detailed Analysis', 'Quick Turnaround'],
            'is_active' => true,
        ]);

        // Publications
        Publication::create([
            'title' => 'The Knowledge of Research Proposal',
            'slug' => 'knowledge-research-proposal',
            'author' => 'WBS Research Solutions',
            'description' => 'A comprehensive guide to writing effective research proposals',
            'price' => 25.00,
            'is_active' => true,
        ]);

        Publication::create([
            'title' => 'Data Analysis Excellence',
            'slug' => 'data-analysis-excellence',
            'author' => 'Dr. Jane Smith',
            'description' => 'Master the art of data analysis with practical examples',
            'price' => 30.00,
            'is_active' => true,
        ]);

        // Programs
        Program::create([
            'name' => 'Research Proposal Writing Workshop',
            'slug' => 'research-proposal-workshop',
            'description' => 'Learn to write compelling research proposals',
            'duration' => '2 weeks',
            'price' => 150.00,
            'start_date' => now()->addMonth(),
            'end_date' => now()->addMonth()->addDays(14),
            'is_active' => true,
        ]);

        Program::create([
            'name' => 'Statistical Analysis Bootcamp',
            'slug' => 'statistics-bootcamp',
            'description' => 'Intensive training in statistical analysis and interpretation',
            'duration' => '4 weeks',
            'price' => 300.00,
            'start_date' => now()->addMonth(),
            'end_date' => now()->addMonth()->addDays(28),
            'is_active' => true,
        ]);

        // Admissions
        Admission::create([
            'program_name' => 'Research Methodology Certificate',
            'description' => 'Earn a professional certificate in research methodology',
            'requirements' => 'Bachelor\'s degree or higher, or equivalent professional experience',
            'intake_period' => 'Every month',
            'is_active' => true,
        ]);

        Admission::create([
            'program_name' => 'Academic Writing Diploma',
            'description' => 'Comprehensive diploma program in academic writing',
            'requirements' => 'High school diploma and basic writing skills',
            'intake_period' => 'Quarterly (January, April, July, October)',
            'is_active' => true,
        ]);

        // Announcements
        Announcement::create([
            'title' => 'New Research Services Launched',
            'body' => 'We are excited to announce our new advanced data visualization services',
            'category' => 'announcement',
            'is_active' => true,
            'publish_on_home' => true,
            'sort_order' => 1,
            'starts_at' => now(),
            'ends_at' => now()->addMonth(),
        ]);

        Announcement::create([
            'title' => 'Special Discount on Workshop',
            'body' => 'Get 20% discount on all workshops this month',
            'category' => 'advertisement',
            'is_active' => true,
            'publish_on_home' => true,
            'sort_order' => 2,
            'starts_at' => now(),
            'ends_at' => now()->addWeeks(2),
        ]);

        Announcement::create([
            'title' => 'Upcoming Webinar: Research Ethics',
            'body' => 'Join us for a free webinar on research ethics and compliance - Date: Next Friday at 2 PM',
            'category' => 'event',
            'is_active' => true,
            'publish_on_home' => true,
            'sort_order' => 3,
            'starts_at' => now(),
            'ends_at' => now()->addDays(7),
        ]);

        $this->command->info('Website content seeded successfully!');
    }
}
