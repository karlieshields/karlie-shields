<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>Karlie Shields</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet" />
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --mint:        #c8f0df;
            --mint-light:  #e4f8ee;
            --mint-dark:   #9ddfc4;
            --navy:        #1a3461;
            --navy-mid:    #2a4f8a;
            --navy-light:  #3a6ab8;
            --white-card:  rgba(255, 255, 255, 0.70);
            --shadow:      0 4px 24px rgba(26,52,97,0.10);
            --radius:      18px;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Nunito', sans-serif;
            background-color: var(--mint);
            color: var(--navy);
            line-height: 1.7;
            min-height: 100vh;
        }

        /* ── NAV ── */
        nav {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(200, 240, 223, 0.88);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(26,52,97,0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2.5rem;
            height: 64px;
        }

        .nav-logo {
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--navy);
            letter-spacing: -0.5px;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--navy-mid);
            font-weight: 600;
            font-size: 0.95rem;
            transition: color 0.2s;
        }

        .nav-links a:hover { color: var(--navy); }

        /* ── HERO ── */
        .hero {
            max-width: 960px;
            margin: 0 auto;
            padding: 5rem 2rem 4rem;
            display: flex;
            align-items: center;
            gap: 3.5rem;
        }

        .hero-photo {
            flex-shrink: 0;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            overflow: hidden;
            border: 4px solid var(--navy-light);
            box-shadow: var(--shadow);
            background: var(--navy-mid);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .hero-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .hero-text h1 {
            font-size: 2.8rem;
            font-weight: 800;
            line-height: 1.15;
            color: var(--navy);
            letter-spacing: -1px;
        }

        .hero-text .tagline {
            font-size: 1.05rem;
            font-weight: 600;
            color: var(--navy-mid);
            margin: 0.4rem 0 1.2rem;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .hero-text p {
            font-size: 1.1rem;
            color: var(--navy);
            max-width: 600px;
            font-weight: 400;
        }

        .hero-links {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.55rem 1.3rem;
            border-radius: 50px;
            font-family: 'Nunito', sans-serif;
            font-size: 0.9rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.2s;
        }

        .btn-primary {
            background: var(--navy);
            color: #fff;
        }

        .btn-primary:hover { background: var(--navy-mid); }

        .btn-outline {
            background: transparent;
            border-color: var(--navy-mid);
            color: var(--navy-mid);
        }

        .btn-outline:hover {
            background: var(--navy-mid);
            color: white;
        }

        /* ── SECTION WRAPPER ── */
        section {
            max-width: 960px;
            margin: 0 auto;
            padding: 3rem 2rem;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--navy);
            margin-bottom: 1.75rem;
            padding-bottom: 0.6rem;
            border-bottom: 2.5px solid var(--navy-mid);
            display: inline-block;
        }

        /* ── EXPERIENCE ── */
        .experience-list {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        .exp-card {
            background: var(--white-card);
            border-radius: var(--radius);
            padding: 1.5rem 1.75rem;
            box-shadow: var(--shadow);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .exp-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 32px rgba(26,52,97,0.14);
        }

        .exp-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 0.4rem;
            margin-bottom: 0.3rem;
        }

        .exp-company {
            font-size: 1.1rem;
            font-weight: 800;
            color: var(--navy);
        }

        .exp-dates {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--navy-light);
            white-space: nowrap;
        }

        .exp-title {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--navy-mid);
            margin-bottom: 0.5rem;
        }

        .exp-desc {
            font-size: 0.92rem;
            color: var(--navy);
            opacity: 0.85;
        }

        /* ── SKILLS CHIPS ── */
        .skills-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 0.6rem;
        }

        .chip {
            background: var(--white-card);
            border: 1.5px solid rgba(42,79,138,0.25);
            border-radius: 50px;
            padding: 0.35rem 0.9rem;
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--navy-mid);
            box-shadow: var(--shadow);
        }

        /* ── Q&A BOX ── */
        #ask {
            background: var(--white-card);
            border-radius: var(--radius);
            padding: 2.25rem 2rem;
            box-shadow: var(--shadow);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .qa-intro {
            font-size: 1rem;
            color: var(--navy);
            margin-bottom: 1.25rem;
            opacity: 0.85;
        }

        .qa-input-row {
            display: flex;
            gap: 0.75rem;
        }

        #qa-input {
            flex: 1;
            padding: 0.75rem 1.1rem;
            border-radius: 50px;
            border: 2px solid rgba(42,79,138,0.25);
            background: rgba(255,255,255,0.85);
            font-family: 'Nunito', sans-serif;
            font-size: 0.95rem;
            color: var(--navy);
            outline: none;
            transition: border-color 0.2s;
        }

        #qa-input:focus { border-color: var(--navy-mid); }

        #qa-input::placeholder { color: rgba(26,52,97,0.45); }

        #qa-submit {
            flex-shrink: 0;
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            border: none;
            background: var(--navy);
            color: white;
            font-family: 'Nunito', sans-serif;
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s;
        }

        #qa-submit:hover:not(:disabled) { background: var(--navy-mid); }
        #qa-submit:disabled { opacity: 0.55; cursor: not-allowed; }

        .qa-messages {
            margin-top: 1.25rem;
            display: flex;
            flex-direction: column;
            gap: 0.85rem;
        }

        .qa-bubble {
            padding: 0.85rem 1.15rem;
            border-radius: 14px;
            font-size: 0.95rem;
            line-height: 1.6;
            max-width: 90%;
            animation: fadeIn 0.25s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .qa-bubble.user {
            background: var(--navy);
            color: white;
            align-self: flex-end;
            border-bottom-right-radius: 4px;
            max-width: 75%;
        }

        .qa-bubble.assistant {
            background: var(--mint-light);
            border: 1.5px solid var(--mint-dark);
            color: var(--navy);
            align-self: flex-start;
            border-bottom-left-radius: 4px;
        }

        .qa-bubble.loading {
            background: var(--mint-light);
            border: 1.5px solid var(--mint-dark);
            color: var(--navy-mid);
            font-style: italic;
            opacity: 0.75;
        }

        .qa-bubble.error {
            background: #ffe4e4;
            border: 1.5px solid #f5a0a0;
            color: #8b1a1a;
        }

        /* ── FOOTER ── */
        footer {
            background: var(--navy);
            color: rgba(255,255,255,0.8);
            text-align: center;
            padding: 2rem;
            font-size: 0.9rem;
            margin-top: 2rem;
        }

        footer a {
            color: var(--mint-dark);
            text-decoration: none;
            font-weight: 600;
        }

        footer a:hover { color: white; }

        /* ── RESPONSIVE ── */
        @media (max-width: 680px) {
            .hero {
                flex-direction: column;
                text-align: center;
                padding: 3rem 1.5rem 2rem;
                gap: 2rem;
            }
            .hero-links { justify-content: center; }
            .hero-text h1 { font-size: 2rem; }
            .exp-header { flex-direction: column; }
            .qa-input-row { flex-direction: column; }
            #qa-submit { border-radius: var(--radius); }
            nav { padding: 0 1.25rem; }
            .nav-links { gap: 1.1rem; }
        }
    </style>
</head>
<body>

    <!-- NAV -->
    <nav>
        <a href="#" class="nav-logo">Karlie Shields</a>
        <ul class="nav-links">
            <li><a href="#experience">Experience</a></li>
            <li><a href="#skills">Skills</a></li>
            <li><a href="#ask">Ask Me</a></li>
        </ul>
    </nav>

    <!-- HERO -->
    <div class="hero">
        <div class="hero-photo">
            {{--
                To add your headshot:
                1. Save your photo as public/images/karlie.jpg
                2. Replace the <span>KS</span> below with:
                   <img src="/images/karlie.jpg" alt="Karlie Shields" />
            --}}
            <span>KS</span>
        </div>
        <div class="hero-text">
            <h1>Hi, I'm Karlie.</h1>
            <p class="tagline">Growth Engineer &middot; Revenue Operations &middot; Marketing Operations</p>
            <p>
                I build the AI-enabled revenue systems that make go-to-market teams faster, smarter, and harder to break.
                With over a decade of experience turning chaos into scalable infrastructure — across data, automation, and
                intelligent workflows — I live at the intersection of strategy, technical execution, and the question
                <em>"what if this just worked?"</em> When I'm not rebuilding pipelines or deploying AI agents, you'll find me
                exploring the Bay Area with a camera in hand, hunting down great coffee, and staying genuinely excited about
                what's coming next in tech.
            </p>
            <div class="hero-links">
                <a href="#ask" class="btn btn-primary">Ask me anything</a>
                <a href="mailto:karlieshields@gmail.com" class="btn btn-outline">Get in touch</a>
                <a href="https://www.linkedin.com/in/karlieshields/" target="_blank" rel="noopener" class="btn btn-outline">LinkedIn</a>
                <a href="https://www.instagram.com/karlieshields/" target="_blank" rel="noopener" class="btn btn-outline">Instagram</a>
            </div>
        </div>
    </div>

    <!-- EXPERIENCE -->
    <section id="experience">
        <div class="section-title">Experience</div>
        <div class="experience-list">

            <div class="exp-card">
                <div class="exp-header">
                    <span class="exp-company">Monte Carlo</span>
                    <span class="exp-dates">June 2024 – March 2026</span>
                </div>
                <div class="exp-title">Senior Manager, Growth Engineering, Marketing Operations &amp; Technology &middot; Data + AI Observability</div>
                <p class="exp-desc">
                    Rebuilt a fragmented revenue system into a unified, AI-enabled infrastructure. Designed modular data architectures
                    and automated governance frameworks. Rehabbed core qualification and lead handoff, reducing errors by 90% and
                    increasing speed-to-lead. Deployed AI agents and a conversational reporting layer that gave every team direct
                    access to operational insight — no ops ticket required.
                </p>
            </div>

            <div class="exp-card">
                <div class="exp-header">
                    <span class="exp-company">WorkRamp</span>
                    <span class="exp-dates">Nov 2021 – Sep 2023</span>
                </div>
                <div class="exp-title">Senior Manager, Go-To-Market Operations &middot; Corporate Education SaaS &middot; Team of 3–5</div>
                <p class="exp-desc">
                    Rebuilt the GTM architecture from scratch for a platform that had outgrown its early-stage processes.
                    Owned end-to-end HubSpot and Salesforce operations, scalable data hygiene strategy, and automated
                    process engineering across the entire revenue org.
                </p>
            </div>

            <div class="exp-card">
                <div class="exp-header">
                    <span class="exp-company">Apex Clearing Corporation (PEAK6)</span>
                    <span class="exp-dates">2019 – 2021</span>
                </div>
                <div class="exp-title">Senior Revenue Operations Manager &middot; Tech-Forward Clearing &amp; Custody</div>
                <p class="exp-desc">
                    Supported CRM and marketing automation across 4 brands during rapid growth and pre-IPO preparation.
                    Grew the remit to cover 5 additional PEAK6 subsidiaries, focusing on pipeline velocity and data integrity
                    across global domains.
                </p>
            </div>

            <div class="exp-card">
                <div class="exp-header">
                    <span class="exp-company">Sphera Solutions</span>
                    <span class="exp-dates">2018 – 2019</span>
                </div>
                <div class="exp-title">Marketing Operations &amp; Sales Enablement Manager &middot; Fortune Global 500</div>
                <p class="exp-desc">
                    Coordinated digital marketing campaigns across five solution categories and eight industries.
                    Delivered a proprietary weekly pipeline forecast to the Executive team using Salesforce and Excel.
                </p>
            </div>

            <div class="exp-card">
                <div class="exp-header">
                    <span class="exp-company">Freelance &amp; Early-Stage</span>
                    <span class="exp-dates">2013 – 2022</span>
                </div>
                <div class="exp-title">Go-To-Market Generalist &amp; CRM Consultant &middot; B2B SaaS &amp; Agencies</div>
                <p class="exp-desc">
                    Consulted across B2B SaaS startups and agencies — including Mattermark, Grey Matter AI, Logical Media Group,
                    Calumet Capital, and Fortune 500 brands — spanning HubSpot, Salesforce, Marketo, demand generation, paid social,
                    and the Marketing-to-Sales handoff.
                </p>
            </div>

        </div>
    </section>

    <!-- SKILLS -->
    <section id="skills">
        <div class="section-title">Skills &amp; Tools</div>
        <div class="skills-grid">
            <span class="chip">HubSpot</span>
            <span class="chip">Salesforce</span>
            <span class="chip">Marketo</span>
            <span class="chip">AI Agents</span>
            <span class="chip">Revenue Operations</span>
            <span class="chip">Marketing Operations</span>
            <span class="chip">Growth Engineering</span>
            <span class="chip">Lead Scoring</span>
            <span class="chip">Data Governance</span>
            <span class="chip">Multi-Touch Attribution</span>
            <span class="chip">CRM Architecture</span>
            <span class="chip">Marketing Automation</span>
            <span class="chip">Demand Generation</span>
            <span class="chip">Custom GPTs</span>
            <span class="chip">Claude Artifacts</span>
            <span class="chip">Funnel Analytics</span>
            <span class="chip">Paid Social</span>
            <span class="chip">SEO</span>
        </div>
    </section>

    <!-- Q&A -->
    <section>
        <div id="ask">
            <div class="section-title">Ask Me Anything</div>
            <p class="qa-intro">
                Curious about my background, a specific role, or how I approach a problem?
                Ask away — this is powered by AI and knows my resume well.
            </p>
            <div class="qa-input-row">
                <input
                    id="qa-input"
                    type="text"
                    placeholder="e.g. What did you build at Monte Carlo? What's your HubSpot experience?"
                    autocomplete="off"
                    maxlength="500"
                />
                <button id="qa-submit">Ask &rarr;</button>
            </div>
            <div class="qa-messages" id="qa-messages"></div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <p>
            &copy; 2026 Karlie Shields &middot;
            <a href="mailto:karlieshields@gmail.com">karlieshields@gmail.com</a> &middot;
            <a href="https://www.linkedin.com/in/karlieshields/" target="_blank" rel="noopener">LinkedIn</a> &middot;
            <a href="https://www.instagram.com/karlieshields/" target="_blank" rel="noopener">Instagram</a>
        </p>
        <p style="margin-top:0.5rem; opacity:0.5; font-size:0.8rem;">
            2026 HubSpot Customer Advisory Board Member
        </p>
    </footer>

    <script>
        const input    = document.getElementById('qa-input');
        const submit   = document.getElementById('qa-submit');
        const messages = document.getElementById('qa-messages');
        const csrf     = document.querySelector('meta[name="csrf-token"]').content;

        function addBubble(text, type) {
            const div = document.createElement('div');
            div.className = 'qa-bubble ' + type;
            div.textContent = text;
            messages.appendChild(div);
            div.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            return div;
        }

        async function ask() {
            const question = input.value.trim();
            if (!question) return;

            input.value = '';
            input.disabled = true;
            submit.disabled = true;

            addBubble(question, 'user');
            const loading = addBubble('Thinking…', 'loading');

            try {
                const res = await fetch('/ask', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                    },
                    body: JSON.stringify({ question }),
                });

                const data = await res.json();
                loading.remove();

                if (data.error) {
                    addBubble(data.error, 'error');
                } else {
                    addBubble(data.answer, 'assistant');
                }
            } catch {
                loading.remove();
                addBubble('Something went wrong. Please try again.', 'error');
            } finally {
                input.disabled = false;
                submit.disabled = false;
                input.focus();
            }
        }

        submit.addEventListener('click', ask);
        input.addEventListener('keydown', (e) => { if (e.key === 'Enter') ask(); });
    </script>

</body>
</html>
