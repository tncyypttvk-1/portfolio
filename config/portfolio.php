<?php

// Portfolio content (generated from content/data.json).
// PORTFOLIO_HOST in .env names the machine the app runs on.

return array_merge([
    'name' => 'Tuncay Yaptıtevik',
    'initials' => 'TY',
    'role' => [
        'tr' => 'AI mühendisliğine hazırlanan işletme öğrencisi',
        'en' => 'Business student training to become an AI engineer',
    ],
    'lead' => [
        'tr' => 'RAG, ajanlar ve deploy üzerine uygulamalı projeler geliştiriyorum. Sorularını aşağıdaki asistana sorabilirsin.',
        'en' => 'I build hands-on projects around RAG, agents and deployment. Ask my assistant anything below.',
    ],
    'about' => [
        'tr' => 'İstanbul Medeniyet Üniversitesi\'nde İşletme okuyorum. Finans ve makine öğrenmesi derslerinde öğrendiklerimi Tech İstanbul bootcamp\'leriyle birleştirip çalışan prototiplere dönüştürüyorum. Hedefim 2027\'de AI mühendisi olarak çalışmak; odağım uygulamalı LLM ve otomasyon: RAG, ajan araçları, değerlendirme ve bulutta yayınlama.',
        'en' => 'I study Business Administration at Istanbul Medeniyet University. I combine what I learn in finance and machine learning courses with Tech Istanbul bootcamps and turn it into working prototypes. My goal is to work as an AI engineer in 2027, focusing on applied LLMs and automation: RAG, agent tools, evaluation and cloud deployment.',
    ],
    'links' => [
        'linkedin' => 'https://www.linkedin.com/in/tuncay-yaptitevik-85343b406',
        'github' => 'https://github.com/tncyypttvk-1',
    ],
    'projects' => [
        [
            'id' => 'prom',
            'featured' => true,
            'name' => 'Prom (Prometheus University)',
            'year' => '2026',
            'summary' => [
                'tr' => 'Kurgusal bir üniversite için iki dilli asistan. Qwen2.5-1.5B-Instruct modelini T4 GPU\'da QLoRA ile ince ayarladım, üniversite rehberi üzerinde RAG kurdum ve ders arama ile AKTS hesaplama araçları ekledim. 30 soruluk Gemini hakemli testte ortalama 0,78 aldı.',
                'en' => 'A bilingual assistant for a fictional university. I fine-tuned Qwen2.5-1.5B-Instruct with QLoRA on a T4 GPU, built RAG over the university guide and added course search and ECTS calculation tools. It averaged 0.78 on a 30-question Gemini-judged test.',
            ],
            'stack' => [
                'Python',
                'QLoRA',
                'RAG',
                'Agent tools',
                'Gradio',
                'GGUF',
            ],
            'context' => [
                'tr' => 'Tech İstanbul AI Bootcamp + 25 saat ek çalışma',
                'en' => 'Tech Istanbul AI Bootcamp + 25 extra hours',
            ],
            'repo' => 'https://github.com/tncyypttvk-1/prom-student-assistant',
        ],
        [
            'id' => 'gece-kulagi',
            'featured' => false,
            'name' => 'Gece Kulağı',
            'year' => '2026',
            'summary' => [
                'tr' => 'Wilo Water AI Hackathon projesi. Telefon, binanın hidroforunu gece boyunca dinleyip gece su çekişini ve olası kaçakları işaretliyor. CasparAi takımının kaptanı olarak prototip ve sunumu hazırladık.',
                'en' => 'Wilo Water AI Hackathon project. A phone listens to a building\'s booster pump overnight and flags night-time water draw and possible leaks. As captain of team CasparAi I led the prototype and pitch.',
            ],
            'stack' => [
                'Audio AI',
                'Prototype',
                'Pitch',
            ],
            'context' => [
                'tr' => 'Takım kaptanı',
                'en' => 'Team captain',
            ],
            'repo' => '',
        ],
        [
            'id' => 'cami-radar',
            'featured' => false,
            'name' => 'Cami Radar',
            'year' => '2026',
            'summary' => [
                'tr' => 'Aile şirketimiz (cami yerden ısıtma ve halı) için müşteri bulma uygulaması. Haritada inşaatı süren camiye dokununca konumu ve aranacak telefon numarası görünüyor.',
                'en' => 'A lead-finding app for our family business (mosque underfloor heating and carpets). Tap a mosque under construction on the map to see its location and a phone number to call.',
            ],
            'stack' => [
                'Google AI Studio',
                'Maps',
                'GitHub',
            ],
            'context' => [
                'tr' => 'Gerçek bir iş ihtiyacı için',
                'en' => 'Built for a real business need',
            ],
            'repo' => '',
        ],
        [
            'id' => 'zihinex',
            'featured' => false,
            'name' => 'Zihinex',
            'year' => '2026',
            'summary' => [
                'tr' => 'Harita tabanlı not ve hatırlatma uygulaması. İstanbul odaklı; harita iğneleri, takvim ve canlı geri sayımı tek akışta birleştiriyor: ekle, bul, hatırla, tamamla.',
                'en' => 'A map-based notes and reminders app. Istanbul-focused; it combines map pins, a calendar and live countdowns in one flow: add, find, remind, complete.',
            ],
            'stack' => [
                'Google AI Studio',
                'TypeScript',
                'IndexedDB',
            ],
            'context' => [
                'tr' => 'Kişisel kullanım + portföy',
                'en' => 'Personal use + portfolio',
            ],
            'repo' => 'https://github.com/tncyypttvk-1/zihinex',
        ],
        [
            'id' => 'ai-coach',
            'featured' => false,
            'name' => 'AI Performance Coach',
            'year' => '2026',
            'summary' => [
                'tr' => 'Fitness ve vücut geliştirme koçu. Salondaki ekipmanı ve hedefleri alıp kişiye özel antrenman programı oluşturan yapay zekâ bu uygulamanın merkezi.',
                'en' => 'A fitness and bodybuilding coach. Its core is the AI that builds a personal workout program from the gym equipment you have and your goals.',
            ],
            'stack' => [
                'React',
                'TypeScript',
                'FastAPI (plan)',
            ],
            'context' => [
                'tr' => 'Demo aşamasında',
                'en' => 'Demo stage',
            ],
            'repo' => '',
        ],
        [
            'id' => 'mobilite',
            'featured' => false,
            'name' => 'İstanbul Mobilite Veri Platformu',
            'year' => '2026',
            'summary' => [
                'tr' => 'Data Engineering Bootcamp laboratuvarı. Toplu ulaşım ve trafik verisi için bronze ve silver katmanlarını SQL ile kurdum; tekrar gönderilen günleri düzelterek aylık raporların şişmesini önledim.',
                'en' => 'Data Engineering Bootcamp lab. I built bronze and silver layers in SQL for public transport and traffic data, fixing re-sent days so monthly reports are not inflated.',
            ],
            'stack' => [
                'SQL',
                'Medallion',
                'Codespaces',
            ],
            'context' => [
                'tr' => 'Tech İstanbul Data Engineering Bootcamp',
                'en' => 'Tech Istanbul Data Engineering Bootcamp',
            ],
            'repo' => 'https://github.com/tncyypttvk-1/istanbul-mobilite-veri-platformu',
        ],
        [
            'id' => 'depresyon-ml',
            'featured' => false,
            'name' => 'Ergen depresyonu ML analizi',
            'year' => '2026',
            'summary' => [
                'tr' => 'Ülkeler arasında ergen depresyonu yaygınlığını etkileyen faktörleri World Bank WDI ve IHME GBD 2019 verileriyle inceledim; tidymodels ile doğrusal regresyon, karar ağacı ve random forest kurdum.',
                'en' => 'I examined factors behind adolescent depression prevalence across countries using World Bank WDI and IHME GBD 2019 data, building linear regression, decision tree and random forest models with tidymodels.',
            ],
            'stack' => [
                'R',
                'tidymodels',
                'Quarto',
                'Reveal.js',
            ],
            'context' => [
                'tr' => 'İKT446 dönem projesi',
                'en' => 'IKT446 term project',
            ],
            'repo' => 'https://github.com/tncyypttvk-1/adolescent-depression-predict-ML',
        ],
    ],
    'skills' => [
        [
            'title' => [
                'tr' => 'Yapay zekâ ve LLM',
                'en' => 'AI and LLMs',
            ],
            'items' => [
                'RAG',
                'QLoRA fine-tuning',
                'Agent tools',
                'Embeddings',
                'LLM-as-judge eval',
                'Prompt engineering',
            ],
        ],
        [
            'title' => [
                'tr' => 'Veri',
                'en' => 'Data',
            ],
            'items' => [
                'Python',
                'pandas / NumPy',
                'SQL',
                'R · tidymodels',
                'Quarto',
            ],
        ],
        [
            'title' => [
                'tr' => 'Bulut ve yayınlama',
                'en' => 'Cloud and deployment',
            ],
            'items' => [
                'AWS EC2',
                'Google Cloud Compute Engine',
                'Cloudflare Workers',
                'Linux · Nginx',
                'Laravel',
                'Git · GitHub',
            ],
        ],
        [
            'title' => [
                'tr' => 'İş tarafı',
                'en' => 'Business side',
            ],
            'items' => [
                'Finans ve firma değerleme',
                'Dijital pazarlama',
                'Ürün sunumu (pitch)',
            ],
        ],
    ],
    'timeline' => [
        [
            'date' => [
                'tr' => 'Aralık 2026',
                'en' => 'Dec 2026',
            ],
            'title' => [
                'tr' => 'Bulut Altyapısı Tasarımı ve Yönetimi Atölyesi',
                'en' => 'Cloud Infrastructure Design and Management Workshop',
            ],
            'org' => 'Tech İstanbul',
            'note' => [
                'tr' => 'Devam ediyor: AWS, GCP, Azure, Cloudflare',
                'en' => 'Ongoing: AWS, GCP, Azure, Cloudflare',
            ],
        ],
        [
            'date' => [
                'tr' => 'Aralık 2026',
                'en' => 'Dec 2026',
            ],
            'title' => [
                'tr' => 'Build Smarter AI with Embeddings',
                'en' => 'Build Smarter AI with Embeddings',
            ],
            'org' => 'IBM SkillsBuild',
            'note' => [
                'tr' => 'Sertifika',
                'en' => 'Certificate',
            ],
        ],
        [
            'date' => [
                'tr' => 'Kasım 2026',
                'en' => 'Nov 2026',
            ],
            'title' => [
                'tr' => 'Data Engineering Bootcamp',
                'en' => 'Data Engineering Bootcamp',
            ],
            'org' => 'Tech İstanbul',
            'note' => [
                'tr' => 'Devam ediyor',
                'en' => 'Ongoing',
            ],
        ],
        [
            'date' => [
                'tr' => 'Kasım 2026',
                'en' => 'Nov 2026',
            ],
            'title' => [
                'tr' => 'Dijital Pazarlama Girişimciliği Sertifika Programı',
                'en' => 'Digital Marketing Entrepreneurship Certificate Program',
            ],
            'org' => 'Medeniyet Teknopark',
            'note' => [
                'tr' => 'Tamamlandı',
                'en' => 'Completed',
            ],
        ],
        [
            'date' => [
                'tr' => '2026',
                'en' => '2026',
            ],
            'title' => [
                'tr' => 'Yapay Zekâ Bootcamp (40 saat)',
                'en' => 'AI Bootcamp (40 hours)',
            ],
            'org' => 'Tech İstanbul',
            'note' => [
                'tr' => 'Bitirme projesi: Prom',
                'en' => 'Capstone: Prom',
            ],
        ],
        [
            'date' => [
                'tr' => 'Devam ediyor',
                'en' => 'Ongoing',
            ],
            'title' => [
                'tr' => 'İşletme lisans',
                'en' => 'BSc Business Administration',
            ],
            'org' => 'İstanbul Medeniyet Üniversitesi',
            'note' => [
                'tr' => 'Makine öğrenmesi ve finans dersleri',
                'en' => 'Machine learning and finance courses',
            ],
        ],
    ],
    'assistant' => [
        'greeting' => [
            'tr' => 'Merhaba! Ben Tuncay\'ın asistanıyım. Projelerini, yeteneklerini ya da bu sitenin nerede çalıştığını sorabilirsin.',
            'en' => 'Hi! I\'m Tuncay\'s assistant. Ask about his projects, skills, or where this site is running.',
        ],
        'suggestions' => [
            'tr' => [
                'En iyi projesi hangisi?',
                'Hangi teknolojileri biliyor?',
                'Bu site nerede çalışıyor?',
                'Nasıl iletişime geçerim?',
            ],
            'en' => [
                'What is his best project?',
                'Which technologies does he know?',
                'Where is this site running?',
                'How can I contact him?',
            ],
        ],
        'fallback' => [
            'tr' => 'Bunu henüz bilmiyorum. Projeler, yetenekler, eğitim, sertifikalar, hedefler ya da iletişim hakkında sorabilirsin.',
            'en' => 'I don\'t know that yet. Try asking about projects, skills, education, certificates, goals or contact.',
        ],
        'intents' => [
            [
                'id' => 'greet',
                'keywords' => [
                    'merhaba',
                    'selam',
                    'hello',
                    'hey',
                    'naber',
                ],
                'answer' => [
                    'tr' => 'Merhaba! Tuncay hakkında ne öğrenmek istersin? Projeler, yetenekler ya da iletişim olabilir.',
                    'en' => 'Hello! What would you like to know about Tuncay? Projects, skills or contact are good places to start.',
                ],
            ],
            [
                'id' => 'prom',
                'keywords' => [
                    'prom',
                    'prometheus',
                    'rag',
                    'qlora',
                    'qwen',
                    'en iyi',
                    'best',
                    'fine',
                    'ince ayar',
                ],
                'answer' => [
                    'tr' => 'En kapsamlı projesi Prom: iki dilli bir üniversite asistanı. Qwen2.5-1.5B modelini QLoRA ile ince ayarladı, RAG ve ajan araçları (ders arama, AKTS hesaplama) ekledi; 30 soruluk testte ortalama 0,78 aldı.',
                    'en' => 'His most complete project is Prom, a bilingual university assistant. He fine-tuned Qwen2.5-1.5B with QLoRA, added RAG and agent tools (course search, ECTS calculation), and it scored 0.78 on a 30-question test.',
                ],
            ],
            [
                'id' => 'projects',
                'keywords' => [
                    'proje',
                    'portfoy',
                    'portfolio',
                    'ne yapti',
                    'work',
                ],
                'answer' => [
                    'tr' => 'Öne çıkanlar: Prom (RAG + ajan asistan), Gece Kulağı (hackathon, su kaçağı tespiti), Cami Radar (müşteri bulma haritası), Zihinex (harita tabanlı not uygulaması) ve AI Performance Coach (kişisel antrenman programı).',
                    'en' => 'Highlights: Prom (RAG + agent assistant), Gece Kulağı (hackathon, water leak detection), Cami Radar (lead-finding map), Zihinex (map-based notes app) and AI Performance Coach (personal workout programs).',
                ],
            ],
            [
                'id' => 'hackathon',
                'keywords' => [
                    'hackathon',
                    'wilo',
                    'gece kulagi',
                    'su',
                    'water',
                    'kacak',
                    'kacag',
                    'leak',
                    'takim',
                    'team',
                ],
                'answer' => [
                    'tr' => 'Wilo Water AI Hackathon\'da CasparAi takımının kaptanıydı. Projeleri Gece Kulağı, telefonla hidroforu gece dinleyip gece su çekişini ve kaçakları işaretliyor.',
                    'en' => 'He captained team CasparAi at the Wilo Water AI Hackathon. Their project, Gece Kulağı, uses a phone to listen to a booster pump overnight and flag night water draw and leaks.',
                ],
            ],
            [
                'id' => 'cami',
                'keywords' => [
                    'cami',
                    'radar',
                    'mosque',
                    'aile',
                    'family',
                    'isletme sirketi',
                ],
                'answer' => [
                    'tr' => 'Cami Radar, ailesinin cami ısıtma ve halı işi için yaptığı bir uygulama: haritada inşaatı süren camiyi seçince konum ve telefon görünüyor.',
                    'en' => 'Cami Radar is an app for his family\'s mosque heating and carpet business: pick a mosque under construction on the map to see its location and phone number.',
                ],
            ],
            [
                'id' => 'skills',
                'keywords' => [
                    'yetenek',
                    'skill',
                    'teknoloji',
                    'technolog',
                    'stack',
                    'biliyor',
                    'know',
                    'python',
                    'dil',
                    'language',
                ],
                'answer' => [
                    'tr' => 'LLM tarafında RAG, QLoRA ince ayar, ajan araçları ve embedding; veri tarafında Python, pandas, SQL ve R; bulutta AWS EC2, Google Cloud, Cloudflare Workers, Linux ve Laravel.',
                    'en' => 'On the LLM side: RAG, QLoRA fine-tuning, agent tools and embeddings; data: Python, pandas, SQL and R; cloud: AWS EC2, Google Cloud, Cloudflare Workers, Linux and Laravel.',
                ],
            ],
            [
                'id' => 'education',
                'keywords' => [
                    'okul',
                    'universite',
                    'university',
                    'egitim',
                    'education',
                    'bolum',
                    'ogrenci',
                    'student',
                    'isletme',
                    'business',
                ],
                'answer' => [
                    'tr' => 'İstanbul Medeniyet Üniversitesi\'nde İşletme okuyor; makine öğrenmesi ve finans derslerini Tech İstanbul bootcamp\'leriyle destekliyor.',
                    'en' => 'He studies Business Administration at Istanbul Medeniyet University and supports his machine learning and finance courses with Tech Istanbul bootcamps.',
                ],
            ],
            [
                'id' => 'certs',
                'keywords' => [
                    'sertifika',
                    'certificate',
                    'bootcamp',
                    'kurs',
                    'course',
                    'ibm',
                    'atolye',
                    'workshop',
                ],
                'answer' => [
                    'tr' => 'IBM SkillsBuild \'Build Smarter AI with Embeddings\', Medeniyet Teknopark Dijital Pazarlama Girişimciliği programı ve Tech İstanbul\'un AI bootcamp\'i; Data Engineering bootcamp\'i ve bulut atölyesi devam ediyor.',
                    'en' => 'IBM SkillsBuild \'Build Smarter AI with Embeddings\', the Medeniyet Teknopark Digital Marketing Entrepreneurship program and Tech Istanbul\'s AI bootcamp; the Data Engineering bootcamp and cloud workshop are ongoing.',
                ],
            ],
            [
                'id' => 'goal',
                'keywords' => [
                    'hedef',
                    'goal',
                    'plan',
                    'gelecek',
                    'future',
                    'kariyer',
                    'career',
                    'neden',
                    'why',
                ],
                'answer' => [
                    'tr' => 'Hedefi 2027\'de AI mühendisi olarak çalışmak. Odağı uygulamalı LLM ve otomasyon: RAG, ajanlar, değerlendirme ve deploy. İleride TNCY adında bir yapay zekâ şirketi kurmak istiyor.',
                    'en' => 'His goal is to work as an AI engineer in 2027, focusing on applied LLMs and automation: RAG, agents, evaluation and deployment. Later he wants to found an AI company called TNCY.',
                ],
            ],
            [
                'id' => 'contact',
                'keywords' => [
                    'iletisim',
                    'contact',
                    'ulas',
                    'reach',
                    'linkedin',
                    'github',
                    'mail',
                    'hire',
                    'is teklifi',
                ],
                'answer' => [
                    'tr' => 'LinkedIn üzerinden mesaj atabilir ya da GitHub\'daki projelerine bakabilirsin. Bağlantılar sayfanın en altında.',
                    'en' => 'Message him on LinkedIn or browse his projects on GitHub. The links are at the bottom of the page.',
                ],
            ],
            [
                'id' => 'runtime',
                'keywords' => [
                    'site',
                    'nerede',
                    'where',
                    'calisiyor',
                    'running',
                    'sunucu',
                    'server',
                    'host',
                    'deploy',
                    'bulut',
                    'cloud',
                    'laravel',
                    'worker',
                    'cloudflare',
                    'gcp',
                    'google',
                ],
                'answer' => [
                    'tr' => '{runtime_tr}',
                    'en' => '{runtime_en}',
                ],
            ],
        ],
    ],
], [
    'host' => env('PORTFOLIO_HOST', 'localhost'),
]);
