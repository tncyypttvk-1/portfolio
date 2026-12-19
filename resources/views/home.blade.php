<!doctype html>
<html lang="tr" data-lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $p['name'] }} | AI Engineering Portfolio</title>
<meta name="description" content="{{ $p['role']['tr'] }}. {{ $p['role']['en'] }}.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@500;600;700&family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/style.css') }}">
</head>
<body data-api="server" data-api-base="{{ rtrim(url('/'), '/') }}/">
<a class="skip" href="#main"><x-t :o="['tr' => 'İçeriğe geç', 'en' => 'Skip to content']" /></a>
<header class="bar">
  <a class="mark" href="#top" aria-label="{{ $p['name'] }}">{{ $p['initials'] }}</a>
  <nav aria-label="Menu">
    <a href="#projects"><x-t :o="['tr' => 'Projeler', 'en' => 'Projects']" /></a>
    <a href="#skills"><x-t :o="['tr' => 'Yetenekler', 'en' => 'Skills']" /></a>
    <a href="#journey"><x-t :o="['tr' => 'Yolculuk', 'en' => 'Journey']" /></a>
    <a href="#contact"><x-t :o="['tr' => 'İletişim', 'en' => 'Contact']" /></a>
  </nav>
  <button class="lang" type="button" aria-label="Dil / Language"><span class="lang-tr">TR</span><span class="lang-en">EN</span></button>
</header>

<main id="main">
  <section class="hero" id="top">
    <div class="hero-text">
      <h1 class="name"><span>Tuncay</span> <span>Yaptıtevik</span></h1>
      <p class="role"><x-t :o="$p['role']" /></p>
      <p class="lead"><x-t :o="$p['lead']" /></p>
      <p class="hero-links">
        <a href="{{ $p['links']['linkedin'] }}" rel="noopener" target="_blank">LinkedIn</a>
        <a href="{{ $p['links']['github'] }}" rel="noopener" target="_blank">GitHub</a>
      </p>
    </div>

    <div class="agent" id="agent">
      <svg class="bot" viewBox="0 0 220 150" role="img" aria-label="Asistan robotu / Assistant robot">
        <line x1="110" y1="34" x2="110" y2="12" class="bot-stem"/>
        <circle cx="110" cy="10" r="6" class="bot-led"/>
        <rect x="8" y="62" width="14" height="40" rx="4" class="bot-ear"/>
        <rect x="198" y="62" width="14" height="40" rx="4" class="bot-ear"/>
        <rect x="20" y="34" width="180" height="108" rx="30" class="bot-head"/>
        <rect x="36" y="56" width="148" height="52" rx="26" class="bot-visor"/>
        <g class="bot-eyes">
          <g class="eye" data-cx="84" data-cy="82"><circle cx="84" cy="82" r="15" class="eye-white"/><circle cx="84" cy="82" r="6.5" class="pupil"/></g>
          <g class="eye" data-cx="136" data-cy="82"><circle cx="136" cy="82" r="15" class="eye-white"/><circle cx="136" cy="82" r="6.5" class="pupil"/></g>
        </g>
        <g class="bot-grill"><rect x="88" y="120" width="44" height="3" rx="1.5"/><rect x="94" y="127" width="32" height="3" rx="1.5"/></g>
      </svg>
      <div class="console">
        <ol class="log" aria-live="polite">
          <li class="msg bot-msg"><x-t :o="$p['assistant']['greeting']" /></li>
        </ol>
        <form class="ask" autocomplete="off">
          <label class="sr" for="q"><x-t :o="['tr' => 'Asistana sor', 'en' => 'Ask the assistant']" /></label>
          <input id="q" name="q" type="text" maxlength="200" data-ph-tr="Bir soru yaz…" data-ph-en="Type a question…" placeholder="Bir soru yaz…">
          <button type="submit"><x-t :o="['tr' => 'Sor', 'en' => 'Ask']" /></button>
        </form>
        <div class="chips">
          @foreach ($p['assistant']['suggestions']['tr'] as $i => $suggestion)
          <button type="button" class="chip" data-q-tr="{{ $suggestion }}" data-q-en="{{ $p['assistant']['suggestions']['en'][$i] }}"><x-t :o="['tr' => $suggestion, 'en' => $p['assistant']['suggestions']['en'][$i]]" /></button>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  <section class="about" id="about" aria-labelledby="about-h">
    <h2 id="about-h"><x-t :o="['tr' => 'Hakkımda', 'en' => 'About']" /></h2>
    <p><x-t :o="$p['about']" /></p>
  </section>

  <section class="projects" id="projects" aria-labelledby="projects-h">
    <h2 id="projects-h"><x-t :o="['tr' => 'Projeler', 'en' => 'Projects']" /></h2>
    @foreach (collect($p['projects'])->where('featured', true) as $project)
    <article class="featured">
      <div class="featured-text">
        <h3>{{ $project['name'] }}</h3>
        <p class="meta">{{ $project['year'] }}, <x-t :o="$project['context']" /></p>
        <p><x-t :o="$project['summary']" /></p>
        @if ($project['repo'])
        <p><a class="repo" href="{{ $project['repo'] }}" rel="noopener" target="_blank"><x-t :o="['tr' => 'Kaynak kodu GitHub\'da gör', 'en' => 'View the source on GitHub']" /></a></p>
        @endif
      </div>
      <dl class="spec">
        <div><dt>Model</dt><dd>Qwen2.5-1.5B-Instruct</dd></div>
        <div><dt><x-t :o="['tr' => 'İnce ayar', 'en' => 'Fine-tuning']" /></dt><dd>QLoRA, T4 GPU</dd></div>
        <div><dt><x-t :o="['tr' => 'Bilgi erişimi', 'en' => 'Retrieval']" /></dt><dd><x-t :o="['tr' => 'Üniversite rehberi üzerinde RAG', 'en' => 'RAG over the university guide']" /></dd></div>
        <div><dt><x-t :o="['tr' => 'Araçlar', 'en' => 'Tools']" /></dt><dd><x-t :o="['tr' => 'Ders arama, AKTS hesaplama', 'en' => 'Course search, ECTS calculator']" /></dd></div>
        <div><dt><x-t :o="['tr' => 'Değerlendirme', 'en' => 'Evaluation']" /></dt><dd><x-t :o="['tr' => '0,78 / 1 (30 soru, Gemini hakem)', 'en' => '0.78 / 1 (30 questions, Gemini judge)']" /></dd></div>
      </dl>
    </article>
    @endforeach
    <div class="project-list">
      @foreach (collect($p['projects'])->where('featured', false) as $project)
      <article class="project">
        <h3>{{ $project['name'] }}</h3>
        <p class="meta">{{ $project['year'] }}, <x-t :o="$project['context']" /></p>
        <p><x-t :o="$project['summary']" /></p>
        <p class="stack">{{ implode(', ', $project['stack']) }}</p>
        @if ($project['repo'])
        <p class="repo-line"><a href="{{ $project['repo'] }}" rel="noopener" target="_blank"><x-t :o="['tr' => 'Kaynak kod', 'en' => 'Source code']" /></a></p>
        @endif
      </article>
      @endforeach
    </div>
  </section>

  <section class="skills" id="skills" aria-labelledby="skills-h">
    <h2 id="skills-h"><x-t :o="['tr' => 'Yetenekler', 'en' => 'Skills']" /></h2>
    <div class="skill-grid">
      @foreach ($p['skills'] as $group)
      <div class="skill-group">
        <h3><x-t :o="$group['title']" /></h3>
        <ul>@foreach ($group['items'] as $skill)<li>{{ $skill }}</li>@endforeach</ul>
      </div>
      @endforeach
    </div>
  </section>

  <section class="journey" id="journey" aria-labelledby="journey-h">
    <h2 id="journey-h"><x-t :o="['tr' => 'Eğitim ve sertifikalar', 'en' => 'Education and certificates']" /></h2>
    <ol class="timeline">
      @foreach ($p['timeline'] as $entry)
      <li>
        <p class="when"><x-t :o="$entry['date']" /></p>
        <div>
          <h3><x-t :o="$entry['title']" /></h3>
          <p>{{ $entry['org'] }}, <x-t :o="$entry['note']" /></p>
        </div>
      </li>
      @endforeach
    </ol>
  </section>

  <section class="contact" id="contact" aria-labelledby="contact-h">
    <h2 id="contact-h"><x-t :o="['tr' => 'İletişim', 'en' => 'Contact']" /></h2>
    <p><x-t :o="['tr' => 'Staj, iş ya da proje fikirleri için LinkedIn\'den yazabilirsin.', 'en' => 'For internships, jobs or project ideas, message me on LinkedIn.']" /></p>
    <p class="contact-links">
      <a href="{{ $p['links']['linkedin'] }}" rel="noopener" target="_blank">LinkedIn</a>
      <a href="{{ $p['links']['github'] }}" rel="noopener" target="_blank">GitHub</a>
    </p>
  </section>
</main>

<footer class="foot">
  <p class="runtime"><span class="led" aria-hidden="true"></span><x-t :o="['tr' => 'Çalışma ortamı: '.$runtime['label_tr'], 'en' => 'Running on: '.$runtime['label_en']]" /></p>
  <p>© 2026 {{ $p['name'] }}</p>
</footer>
<script>window.__PORTFOLIO = @json(['assistant' => $p['assistant'], 'runtime' => $runtime]);</script>
<script src="{{ asset('assets/app.js') }}" defer></script>
</body>
</html>
