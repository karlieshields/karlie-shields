<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class QAController extends Controller
{
    private string $resumeContext = <<<'RESUME'
Karlie Shields is a Growth Engineer, Revenue Operations, and Marketing Operations expert based in San Francisco (remote).

PROFESSIONAL SUMMARY:
She builds AI-enabled revenue infrastructure that powers top-of-funnel execution — data models, automation frameworks, and intelligent lead qualification and routing systems that scale with growth and increase team throughput. Her work sits at the intersection of business strategy, technical execution, and AI innovation, with data hygiene and governance as the foundation. She currently sits on the 2026 HubSpot Customer Advisory Board as one of 50 individuals selected across ~245,000 global accounts.

EXPERIENCE:

Monte Carlo — Senior Manager, Growth Engineering, Marketing Operations & Technology (June 2024 – March 2026)
San Francisco, CA (Remote) · Data + AI Observability software
- Came in to fix messy data, fragmented processes, and a tech stack that wasn't holding together. Rebuilt it into an AI-enabled revenue system unifying data, automation, and go-to-market execution.
- Data Layer: Designed modular data architecture (custom objects, schemas, association relationships). Introduced automated data governance frameworks including large-scale de-duplication. Replaced point solutions with cohesive integration and tracking architecture.
- Logic Layer: Rehabbed core qualification and lead handoff, reducing errors by 90% and increasing speed-to-lead. Designed scalable lead management with custom lead scoring. Reconstructed lifecycle stages and funnel tracking. Built multi-touch attribution system aligned Marketing, Sales, and Finance. Standardized campaign and tracking schemas. Devised custom automation for offline event pipeline impact.
- Intelligence Layer: Deployed AI agents into core operations. Created AI-powered self-serve frameworks (custom GPTs, Claude Artifacts). Configured conversational AI reporting layer on top of HubSpot data.

WorkRamp — Senior Manager, Go-To-Market Operations (November 2021 – September 2023)
San Francisco, CA (Remote) · Corporate education SaaS platform · Managed 3–5 headcount
- Rebuilt architecture and automation suite from the ground up for end-to-end go-to-market execution.
- Owned iterative improvement of integrations, scalable data hygiene strategy, and automated process engineering.
- Centralized owner of HubSpot (marketing automation) and Salesforce CRM; drove go-to-market tech stack evolution.

Apex Clearing Corporation (a PEAK6 Company) — Senior Revenue Operations Manager (2019 – 2021)
Chicago, IL · Tech-forward clearing and custody firm · Managed 1–2 headcount
- Supported CRM and marketing automation strategy across 4 brands during rapid growth and pre-IPO preparation.
- Owned lead gen, sales enablement, and database architecture across global domains. Grew to support 5 additional PEAK6 subsidiaries.

Sphera Solutions — Marketing Operations & Sales Enablement Manager (2018 – 2019)
Chicago, IL · Integrated Risk Management software, Fortune Global 500
- Coordinated all digital marketing campaigns across five solution categories and eight industries.
- Owned campaign operations, attribution, and a proprietary weekly pipeline forecast report for the Executive team.

Adsensa — Marketing Automation & Customer Success (2016 – 2017)
Chicago, IL · Insurance software (acquired by Exari, 2017)
- Built HubSpot CRM from scratch, modernized digital presence, and developed automation campaigns.

FREELANCE & EARLY-STAGE EXPERIENCE (2013 – 2022):
Go-to-market generalist and CRM consultant across B2B SaaS startups — including Mattermark, Nerd.io, Logical Media Group, Grey Matter AI, Calumet Capital, and Fortune 500 brands. Core work spanned HubSpot and Salesforce administration, marketing automation (Marketo, HubSpot), demand generation, paid social, SEO, and Marketing-to-Sales handoff.

EDUCATION:
Miami University — Oxford, Ohio, 2013
B.A. in Interactive Media — Digital Marketing / Photography & Practical Business Theory

ACTIVITIES & DEVELOPMENT:
- 2026 HubSpot Customer Advisory Board Member (one of 50 across ~245,000 global accounts)
- HubSpot Training Days (2017, 2019, 2022)
- AIMS San Francisco Digital Innovation Center — studied practical business theory at Google, LinkedIn, Apple, Twilio, and GitHub
- HubSpot Sprocketeer Community — active advisor and troubleshooter for HubSpot admins globally

CONTACT: karlieshields@gmail.com · 847.722.2401
RESUME
;

    public function ask(Request $request)
    {
        $request->validate(['question' => 'required|string|max:500']);

        $apiKey = config('services.anthropic.key');
        if (!$apiKey) {
            return response()->json(['error' => 'AI service not configured.'], 503);
        }

        $response = Http::withHeaders([
            'x-api-key' => $apiKey,
            'anthropic-version' => '2023-06-01',
            'content-type' => 'application/json',
        ])->post('https://api.anthropic.com/v1/messages', [
            'model' => 'claude-opus-4-6',
            'max_tokens' => 512,
            'system' => "You are a friendly assistant on Karlie Shields' personal homepage. Answer questions about Karlie's professional background, experience, and skills based solely on the resume context provided. Be warm, concise, and speak positively about Karlie in third person. If the question is not related to her professional background, politely redirect. Here is her resume:\n\n" . $this->resumeContext,
            'messages' => [
                ['role' => 'user', 'content' => $request->input('question')]
            ],
        ]);

        if ($response->failed()) {
            return response()->json(['error' => 'Could not reach AI service. Try again shortly.'], 502);
        }

        $answer = $response->json('content.0.text', 'Sorry, I could not generate a response.');
        return response()->json(['answer' => $answer]);
    }
}
