<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServicesUpdateSeeder extends Seeder
{
    public function run(): void
    {
        // Update existing services to remove dollar signs from prices
        // and ensure all content from the photo is included
        
        Service::updateOrCreate(
            ['slug' => 'masters-research-consultation'],
            [
                'name' => 'Master\'s Research Consultation',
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
            ]
        );

        Service::updateOrCreate(
            ['slug' => 'concept-note-development'],
            [
                'name' => 'Concept Note Development',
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
            ]
        );

        Service::updateOrCreate(
            ['slug' => 'research-proposal-writing'],
            [
                'name' => 'Research Proposal Writing',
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
            ]
        );

        Service::updateOrCreate(
            ['slug' => 'dissertation-writing-support'],
            [
                'name' => 'Dissertation Writing Support',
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
            ]
        );

        Service::updateOrCreate(
            ['slug' => 'data-analysis-services'],
            [
                'name' => 'Data Analysis Services',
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
            ]
        );

        Service::updateOrCreate(
            ['slug' => 'literature-review-assistance'],
            [
                'name' => 'Literature Review Assistance',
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
            ]
        );

        Service::updateOrCreate(
            ['slug' => 'academic-writing-editing'],
            [
                'name' => 'Academic Writing and Editing',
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
            ]
        );

        Service::updateOrCreate(
            ['slug' => 'research-methodology-guidance'],
            [
                'name' => 'Research Methodology Guidance',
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
            ]
        );

        Service::updateOrCreate(
            ['slug' => 'plagiarism-checking'],
            [
                'name' => 'Plagiarism Checking',
                'description' => 'Comprehensive plagiarism detection and originality verification',
                'price' => 25.99,
                'features' => ['Turnitin Reports', 'Citation Checking', 'Detailed Analysis', 'Quick Turnaround'],
                'icon' => 'bi-shield-check',
                'is_active' => true,
            ]
        );

        echo "Services updated successfully with all research consultation content from the photo.\n";
    }
}
