<?php

namespace Database\Seeders;

use App\Models\ResearchTopic;
use Illuminate\Database\Seeder;

class ResearchTopicSeeder extends Seeder
{
    public function run(): void
    {
        $topics = [
            ['name' => 'Research Methodology',     'description' => 'Quantitative, qualitative, and mixed methods research design.'],
            ['name' => 'Literature Review',         'description' => 'Systematic literature review, gap analysis, and citation management.'],
            ['name' => 'Data Analysis',             'description' => 'Statistical analysis using SPSS, STATA, NVivo, SmartPLS, AMOS.'],
            ['name' => 'Thesis Writing & Structure','description' => 'Thesis chapter structuring, academic writing, and language editing.'],
            ['name' => 'Research Proposal',         'description' => 'Developing and refining Masters research proposals.'],
            ['name' => 'Theoretical Framework',     'description' => 'Identifying and applying appropriate theories and conceptual frameworks.'],
            ['name' => 'Survey & Questionnaire Design', 'description' => 'Designing valid and reliable research instruments.'],
            ['name' => 'Interview & Qualitative Methods', 'description' => 'Conducting interviews, focus groups, and qualitative data collection.'],
            ['name' => 'Plagiarism & Academic Integrity', 'description' => 'Turnitin, citation, paraphrasing, and ethical compliance.'],
            ['name' => 'Presentation & Viva Preparation', 'description' => 'Preparing for thesis presentations, mock viva, and defense.'],
        ];

        foreach ($topics as $topic) {
            ResearchTopic::create([...$topic, 'is_active' => true]);
        }
    }
}
