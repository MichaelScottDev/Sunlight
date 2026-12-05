

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Sunlight.Quest — Episode 8</title>
    <meta property="og:type" content="website"/>
    <meta property="og:site_name" content="Sunlight.Quest"/>
    <meta property="og:title" content="Sunlight.Quest — Episode 8"/>
    <meta property="og:description" content="Sunlight.Quest — Investigative Vlog Series."/>
    <meta property="og:url" content="https://sunlight.quest/episode-8"/>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['"Bebas Neue"', 'sans-serif'],
                        mono:    ['"DM Mono"', 'monospace'],
                        serif:   ['"Instrument Serif"', 'serif'],
                    },
                    colors: {
                        ink:    '#0c0804',
                        paper:  '#f5ead4',
                        hot:    '#c1440e',
                        dim:    '#7a2d08',
                        gold:   '#c98a10',
                        sage:   '#3d7a4a',
                        violet: '#7c6aaa',
                    },
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Mono:ital,wght@0,300;0,400;0,500;1,400&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    <style>
        body::after{content:'';position:fixed;inset:0;background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.72' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.03'/%3E%3C/svg%3E");pointer-events:none;z-index:9498}
        ::-webkit-scrollbar{width:3px}::-webkit-scrollbar-track{background:#0c0804}::-webkit-scrollbar-thumb{background:#c98a10}
        @keyframes blink{0%,100%{opacity:1}50%{opacity:0.25}}.blink{animation:blink 2s step-end infinite}
        @keyframes fadeUp{from{opacity:0;transform:translateY(18px)}to{opacity:1;transform:translateY(0)}}.fade-up{animation:fadeUp 0.65s ease both}
        .reveal{opacity:0;transform:translateY(24px);transition:opacity 0.55s ease,transform 0.55s ease}.reveal.in{opacity:1;transform:translateY(0)}
        .scanlines{background:repeating-linear-gradient(0deg,transparent,transparent 2px,rgba(0,0,0,0.03) 2px,rgba(0,0,0,0.03) 4px);pointer-events:none}
        .story-chapter{border-left:2px solid rgba(245,234,212,0.08);padding-left:1.5rem;transition:border-color 0.3s ease}.story-chapter:hover{border-left-color:rgba(201,138,16,0.4)}
        .border-line{border-color:rgba(245,234,212,0.12)}
        .bg-surface{background:rgba(245,234,212,0.03)}
        .bg-surface-2{background:rgba(245,234,212,0.015)}
        .text-muted{color:rgba(245,234,212,0.55)}
    </style>
</head>
<body class="bg-ink text-paper font-mono antialiased">

<!-- ══ NAV ══ -->
<nav class="fixed top-0 left-0 right-0 z-50 flex justify-between items-center px-5 py-3 bg-ink/95 backdrop-blur-md border-b border-paper/[0.06]">
    <div class="flex items-center gap-4">
        <a href="/" class="font-display text-2xl tracking-widest">SUNLIGHT<span class="text-hot">.QUEST</span></a>
        <span class="hidden sm:block text-[0.52rem] tracking-[0.2em] uppercase text-paper/20 border-l border-paper/10 pl-4">Investigative Vlog Series</span>
    </div>
    <div class="flex items-center gap-3">
        <a href="/episode-7" class="hidden md:block text-[0.55rem] tracking-[0.2em] uppercase text-paper/35 hover:text-paper transition-colors border border-paper/15 hover:border-gold/50 px-3 py-1.5 transition-all">← Episode 7</a>
        <a href="/episode-7" title="Go to Episode 7" aria-label="Go to Episode 7" class="flex md:hidden items-center gap-1 px-2.5 h-8 border font-display text-[0.6rem] tracking-widest" style="border-color:rgba(201,138,16,0.5);color:#c98a10">‹ EP7</a>
        <span class="text-[0.52rem] tracking-[0.18em] uppercase border px-3 py-1.5 blink" style="border-color:rgba(201,138,16,0.6);color:#c98a10">⬤ EP.08</span>
        <a href="/episode-9" class="hidden md:block text-[0.55rem] tracking-[0.2em] uppercase text-paper/35 hover:text-paper transition-colors border border-paper/15 hover:border-gold/50 px-3 py-1.5 transition-all">Episode 9 →</a>
        <a href="/episode-9" title="Go to Episode 9" aria-label="Go to Episode 9" class="flex md:hidden items-center gap-1 px-2.5 h-8 border font-display text-[0.6rem] tracking-widest" style="border-color:rgba(201,138,16,0.5);color:#c98a10">EP9 ›</a>
    </div>
</nav>

<!-- ══ AU STRIPE ══ -->
<div style="position:fixed;top:56px;left:0;right:0;z-index:49;height:2px;background:linear-gradient(90deg,#c98a10 0%,#c1440e 35%,#c98a10 65%,#3d7a4a 100%);opacity:0.55;pointer-events:none"></div>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 1 · HEADER + INTRO
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-16 md:py-20 lg:px-8 pt-28">
  <div class="mx-auto max-w-4xl">
    <div class="border-b border-line pb-8">
      <p class="font-mono text-xs uppercase tracking-wider text-gold">Exhibit · Bankruptcy Notice &amp; New Teeth</p>
      <h2 class="font-display text-5xl uppercase text-paper md:text-7xl leading-none">
        Kira &amp; Kira
      </h2>
      <p class="mt-2 font-display text-3xl uppercase text-hot md:text-4xl tracking-wide">
        Furniture In, Cocaine Out
      </p>
      <p class="mt-4 font-serif text-2xl italic text-gold md:text-3xl leading-snug">
        A Gold Coast Furniture Store Used as a Yakuza Cocaine Front, and a Homophobic Son Who Cuts Off Gay Dude's Penises While His Gay Friend Films (And Worst of All He Doesn't Pay His Debts!)
      </p>
    </div>

    <div class="mt-10 space-y-8">
      <figure class="rounded-lg border border-line bg-surface overflow-hidden">
        <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/grason_kira/grason_kira_son_broke.jpg" alt="Grason Kira — Bankruptcy Notice / My son is broke / Pay your debts / New teeth after confiscation" class="w-full h-auto object-contain max-h-[560px]" loading="lazy" />
        <figcaption class="border-t border-line px-4 py-3 font-mono text-xs uppercase tracking-wider text-muted">
          Exhibit · Grason Kira — “My son is broke!” · Pay your debts · New teeth after confiscation
        </figcaption>
      </figure>
    </div>

    <div class="mt-10 space-y-6 font-serif text-lg leading-relaxed text-muted md:text-xl">
      <p>
        When Grason Kira is not the ‘Creative Director’ at Kira &amp; Kira — a local Gold Coast Furniture Store and Interior Design shop — he moonlights in conspiring hits with Mr. Gatto. Unfortunately people with a big mouth eventually have to start cashing the cheques — and in Mr. Grason’s trip to the Underworld that meant losing his and his son’s teeth.
      </p>
      <p>
        He can’t be doing too well with his furniture business and underworld empire if his son can’t pay a $10,950 debt to Mr. Watson. The affidavit from the process server, along with the bankruptcy notice and Grason Kira’s new pearly whites — you’ve got to give it to him — no amount of discipline can wipe the smugness off the bloke.
      </p>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 2 · SERVICE DOCUMENTS / AFFIDAVIT
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-12 md:py-16 lg:px-8">
  <div class="mx-auto max-w-4xl">
    <div class="rounded-lg border border-line bg-surface overflow-hidden">
      <div class="border-b border-line px-4 py-3">
        <p class="font-mono text-xs uppercase tracking-wider text-gold">Exhibit · Witnessed Affidavit &amp; Service</p>
        <p class="mt-1 font-serif text-sm text-paper">The paintings and interior decorating must not be doing too well — are the paintings a money laundering front? Would you be surprised if they were?</p>
      </div>
      <div class="bg-surface-2">
        <embed src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/grason_kira/WITNESSED+AFFIDAVIT+Mr+West+Kira+1882026.pdf" type="application/pdf" class="w-full" style="height: 720px;" />
      </div>
      <div class="border-t border-line px-4 py-2 text-center">
        <a href="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/grason_kira/WITNESSED+AFFIDAVIT+Mr+West+Kira+1882026.pdf" target="_blank" rel="noopener noreferrer" class="font-mono text-[10px] uppercase tracking-widest text-muted hover:text-gold transition-colors">
          Open PDF in new tab ↗
        </a>
      </div>
    </div>

    <figure class="mt-8 border-l-2 border-gold bg-surface/60 py-6 pl-6 pr-5">
      <blockquote class="font-serif text-xl italic leading-snug text-paper md:text-2xl">
        “Well good luck, as West has nothing”
      </blockquote>
      <figcaption class="mt-4 font-mono text-xs uppercase tracking-wide text-gold">
        Grason Kira
        <span class="mt-1 block normal-case tracking-normal text-muted">to the process server</span>
      </figcaption>
    </figure>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════════
     SECTION · SOCIAL MEDIA AFFILIATIONS (Variant C)
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-16 md:py-20 lg:px-8">
  <div class="mx-auto max-w-4xl text-center">
    <div class="border-t border-line pt-12">
      <p class="font-mono text-xs uppercase tracking-wider text-gold">Social Media Affiliations</p>
      <h2 class="mt-4 font-display text-5xl uppercase text-paper md:text-7xl leading-none">The Ones Who Elevated and Stood Silent</h2>
      <p class="mt-3 font-serif text-2xl italic text-gold md:text-3xl">
        They All Knew
      </p>
      <p class="mx-auto mt-6 max-w-2xl font-serif text-lg leading-relaxed text-muted md:text-xl">
        When you enable a person like Grason Kira whose kids mutilate gay boy’s testicles in the street, who turn off innocent people’s bank accounts and just in general be fuckwits. You wear the debt. Below are the companies who have bigged up Kira &amp; Kira on social media (Instagram). Now you wear the debt. Wealthy people are watching you, everyone is watching you. Don’t run to the police playing the victim when your shit catches fire. Make an artwork out of you cunts.
      </p>
    </div>
  </div>
  <div class="mx-auto mt-12 max-w-5xl rounded-2xl bg-white px-8 py-10 shadow-lg shadow-black/30 ring-1 ring-black/5">
    <div class="flex flex-wrap items-center justify-center gap-x-12 gap-y-8">
      <a href="https://www.gjgardner.com.au/home-builders/queensland/gold-coast-south-8000/" target="_blank" rel="noopener noreferrer" class="transition hover:opacity-80">
        <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/kira/gj_gardeners_gold_coast.webp" alt="GJ Gardner Homes Gold Coast" class="max-h-10 w-auto object-contain" loading="lazy" />
      </a>
      <a href="https://www.adatewithdesign.com.au/" target="_blank" rel="noopener noreferrer" class="transition hover:opacity-80">
        <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/kira/date_with_design.webp" alt="A Date with Design" class="max-h-10 w-auto object-contain" loading="lazy" />
      </a>
      <a href="https://bhdhome.com.au/" target="_blank" rel="noopener noreferrer" class="transition hover:opacity-80">
        <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/kira/bhd_home.png" alt="BHD Home" class="max-h-10 w-auto object-contain" loading="lazy" />
      </a>
      <a href="https://taniablanchardcreative.com/" target="_blank" rel="noopener noreferrer" class="transition hover:opacity-80">
        <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/kira/tania_blanchard.png" alt="Tania Blanchard Creative" class="max-h-10 w-auto object-contain" loading="lazy" />
      </a>
      <a href="https://www.doshconstruction.com/" target="_blank" rel="noopener noreferrer" class="transition hover:opacity-80">
        <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/kira/dosh_constructions.webp" alt="Dosh Construction" class="max-h-10 w-auto object-contain" loading="lazy" />
      </a>
      <a href="https://bcgbuildingdesign.com.au/" target="_blank" rel="noopener noreferrer" class="transition hover:opacity-80">
        <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/kira/logos/bcg_building_design.png" alt="BCG Building Design" class="max-h-10 w-auto object-contain" loading="lazy" />
      </a>
      <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/kira/logos/gv_property_group.webp" alt="GV Property Group" class="max-h-10 w-auto object-contain" loading="lazy" />
      <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/kira/logos/SRQ_Projects_white-logo.svg" alt="SRQ Projects" class="max-h-10 w-auto object-contain" loading="lazy" />
      <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/kira/logos/real_world.png" alt="Real World" class="max-h-10 w-auto object-contain" loading="lazy" />
      <a href="https://www.bectalbotart.com.au/" target="_blank" rel="noopener noreferrer" class="transition hover:opacity-80">
        <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/kira/logos/bec_talbotart.webp" alt="Bec Talbot Art" class="max-h-10 w-auto object-contain" loading="lazy" />
      </a>
      <a href="https://www.garizio.com.au/" target="_blank" rel="noopener noreferrer" class="transition hover:opacity-80">
        <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/kira/logos/studio_garizio.webp" alt="Studio Garizio" class="max-h-10 w-auto object-contain" loading="lazy" />
      </a>
      <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/kira/logos/kiraz_logo.avif" alt="Kiraz" class="max-h-10 w-auto object-contain" loading="lazy" />
      <a href="https://www.wesellprints.com.au/" target="_blank" rel="noopener noreferrer" class="transition hover:opacity-80">
        <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/kira/logos/we_sell_prints.avif" alt="We Sell Prints" class="max-h-10 w-auto object-contain" loading="lazy" />
      </a>
      <a href="https://www.studiobeck.com.au/" target="_blank" rel="noopener noreferrer" class="transition hover:opacity-80">
        <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/kira/logos/studio_beck.png" alt="Studio Beck" class="max-h-10 w-auto object-contain" loading="lazy" />
      </a>
      <a href="https://www.goldcoastinsider.au/" target="_blank" rel="noopener noreferrer" class="transition hover:opacity-80">
        <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/kira/logos/gold_coast_insider.webp" alt="Gold Coast Insider" class="max-h-10 w-auto object-contain" loading="lazy" />
      </a>
    </div>
  </div>
</section>


<!-- ══════════════════════════════════════════════════════════════
     SECTION · STAFF AFFILIATIONS (Variant A)
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-16 md:py-20 lg:px-8">
  <div class="mx-auto max-w-6xl">
    <div class="border-t border-line pt-12 max-w-2xl">
      <p class="font-mono text-xs uppercase tracking-wider text-gold">Staff Affiliations</p>
      <h2 class="mt-4 font-display text-5xl uppercase text-paper md:text-7xl leading-none">The “Proper” People</h2>
      <p class="mt-3 font-serif text-2xl italic text-gold md:text-3xl">
        The Ones That Smile. That Have the Perfect Social Media Profiles. And That Benefit Indirectly from Drug Distribution Profits.
      </p>
      <p class="mt-6 font-serif text-lg leading-relaxed text-muted md:text-xl">
        They Want All The Benefits with None of the Consequences. You Wear the Debt.
      </p>
    </div>

    <div class="mt-14 grid grid-cols-1 gap-x-8 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
      <div>
        <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/kira/staff/nicayden_sales_assisatnt.jpg" alt="Nicayden" class="aspect-[4/5] w-full rounded-2xl border border-line object-cover bg-surface" loading="lazy" />
        <h3 class="mt-5 font-serif text-xl font-semibold text-paper">Nicayden</h3>
        <p class="mt-1 font-mono text-xs uppercase tracking-wide text-gold">Sales Assistant</p>
      </div>
      <div>
        <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/kira/staff/jess_retail_execive.jpg" alt="Jess" class="aspect-[4/5] w-full rounded-2xl border border-line object-cover bg-surface" loading="lazy" />
        <h3 class="mt-5 font-serif text-xl font-semibold text-paper">Jess</h3>
        <p class="mt-1 font-mono text-xs uppercase tracking-wide text-gold">Retail Executive</p>
      </div>
      <div>
        <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/kira/staff/emma_retail_assistant.jpg" alt="Emma" class="aspect-[4/5] w-full rounded-2xl border border-line object-cover bg-surface" loading="lazy" />
        <h3 class="mt-5 font-serif text-xl font-semibold text-paper">Emma</h3>
        <p class="mt-1 font-mono text-xs uppercase tracking-wide text-gold">Retail Assistant</p>
      </div>
      <div>
        <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/kira/staff/drew_manager.jpg" alt="Drew" class="aspect-[4/5] w-full rounded-2xl border border-line object-cover bg-surface" loading="lazy" />
        <h3 class="mt-5 font-serif text-xl font-semibold text-paper">Drew</h3>
        <p class="mt-1 font-mono text-xs uppercase tracking-wide text-gold">Manager</p>
      </div>
      <div>
        <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/kira/staff/dan_warehouse_manager.jpg" alt="Dan" class="aspect-[4/5] w-full rounded-2xl border border-line object-cover bg-surface" loading="lazy" />
        <h3 class="mt-5 font-serif text-xl font-semibold text-paper">Dan</h3>
        <p class="mt-1 font-mono text-xs uppercase tracking-wide text-gold">Warehouse Manager</p>
      </div>
      <div>
        <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/kira/staff/cyndi_interior_design.jpg" alt="Cyndi" class="aspect-[4/5] w-full rounded-2xl border border-line object-cover bg-surface" loading="lazy" />
        <h3 class="mt-5 font-serif text-xl font-semibold text-paper">Cyndi</h3>
        <p class="mt-1 font-mono text-xs uppercase tracking-wide text-gold">Interior Design</p>
      </div>
      <div>
        <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/kira/staff/chantal_accounts_manager.jpg" alt="Chantal" class="aspect-[4/5] w-full rounded-2xl border border-line object-cover bg-surface" loading="lazy" />
        <h3 class="mt-5 font-serif text-xl font-semibold text-paper">Chantal</h3>
        <p class="mt-1 font-mono text-xs uppercase tracking-wide text-gold">Accounts Manager</p>
      </div>
      <div>
        <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/kira/staff/billy_marketing_assistant.jpg" alt="Billy" class="aspect-[4/5] w-full rounded-2xl border border-line object-cover bg-surface" loading="lazy" />
        <h3 class="mt-5 font-serif text-xl font-semibold text-paper">Billy</h3>
        <p class="mt-1 font-mono text-xs uppercase tracking-wide text-gold">Marketing Assistant</p>
      </div>
      <div>
        <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/kira/staff/shelby_interior_designer.jpg" alt="Shelby" class="aspect-[4/5] w-full rounded-2xl border border-line object-cover bg-surface" loading="lazy" />
        <h3 class="mt-5 font-serif text-xl font-semibold text-paper">Shelby</h3>
        <p class="mt-1 font-mono text-xs uppercase tracking-wide text-gold">Interior Designer</p>
      </div>
      <div>
        <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/kira/staff/simone_kira+(1).jpg" alt="Simone Kira" class="aspect-[4/5] w-full rounded-2xl border border-line object-cover bg-surface" loading="lazy" />
        <h3 class="mt-5 font-serif text-xl font-semibold text-paper">Simone Kira</h3>
        <p class="mt-1 font-mono text-xs uppercase tracking-wide text-gold">Partner</p>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 3 · PEDOPHILE MINOR PANIC / DASHCAM
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-16 md:py-20 lg:px-8">
  <div class="mx-auto max-w-6xl">
    <div class="border-t border-line pt-12">
      <p class="font-mono text-xs uppercase tracking-wider text-gold">01 · The Original Sin</p>
      <h2 class="mt-4 font-display text-5xl uppercase text-paper md:text-7xl leading-none">Pedophile Minor Panic</h2>
      <p class="mt-3 font-serif text-2xl italic text-gold md:text-3xl">
        Broken Glasses and the Dashcam Evidence
      </p>
    </div>

    <div class="mt-10 grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-16">
      <div class="lg:col-span-7 space-y-6 font-serif text-base leading-relaxed text-muted md:text-lg">
        <p>
          Where it all started — Mr. Watson gave a lift to West Kira in his car. In a move that would no doubt show West Kira’s future behaviour — instead of saying thank you little Kira repaid the favour by taking Mr. Watson’s glasses and breaking them and then starting to assault Mr. Watson.
        </p>
        <p>
          Mr. Watson went to get an order from the Court for his glasses — amongst other things — that West Kira took from him and didn’t pay back.
        </p>
        <p>
          In Civil Court for the bankruptcy proceedings Mr. Watson tendered the evidence of the dash cam footage of the assault and his property being broken — West Kira’s lawyer attempted to argue to the Judge that Mr. Watson was sharing content of a minor — the “minor” panic is working out really well for young criminals right now — but people are smart enough to have dash cams in their cars for this very reason — you give a lift to a kid in the neighborhood next minute you know you’re in cuffs on an allegation that you touched his little cock.
        </p>
        <p>
          The community can get outraged — the problem is they get just as outraged by false accusations and attempting to paint a good person as some kind of predator.
        </p>
      </div>
      <div class="lg:col-span-5 space-y-6">
        <figure class="rounded-lg border border-line bg-surface overflow-hidden">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/grason_kira/Cracked+glasses+and+the+dashcam.png" alt="Cracked glasses and the dashcam" class="w-full h-auto object-cover" loading="lazy" />
          <figcaption class="border-t border-line px-4 py-3 font-mono text-[10px] uppercase tracking-widest text-muted">
            Exhibit · Cracked glasses &amp; dashcam
          </figcaption>
        </figure>
        <figure class="border-l-2 border-hot bg-surface/60 py-5 pl-5 pr-4">
          <blockquote class="font-serif text-lg italic leading-snug text-paper">
            “This is sharing content of a minor!”
          </blockquote>
          <figcaption class="mt-3 font-mono text-[10px] uppercase tracking-wide text-gold">
            West Kira’s lawyer
            <span class="mt-1 block normal-case tracking-normal text-muted">when presented with dashcam evidence of West Kira punching Mr. Watson, taking and breaking his glasses</span>
          </figcaption>
        </figure>
      </div>
    </div>
  </div>
</section>


<!-- ══════════════════════════════════════════════════════════════
     SECTION 4 · GAY HATE CRIME
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-16 md:py-20 lg:px-8">
  <div class="mx-auto max-w-6xl">
    <div class="border-t border-line pt-12">
      <p class="font-mono text-xs uppercase tracking-wider text-gold">02 · Grason’s Evil Seed</p>
      <h2 class="mt-4 font-display text-5xl uppercase text-paper md:text-7xl leading-none">Gay Hate Crime Charges</h2>
      <p class="mt-3 font-serif text-2xl italic text-gold md:text-3xl">
        Grason’s Son West Kira Mutilates a Gay Boy’s Testicles
      </p>
    </div>

    <div class="mt-10 grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-16">
      <div class="lg:col-span-7 space-y-6 font-serif text-base leading-relaxed text-muted md:text-lg">
        <p>
          In an announcement that is sure to upset the gay community of Kira &amp; Kira furniture store — Sunlight.Quest can confirm that Grason Kira’s son West Kira has been charged with a gay hate crime after mutilating a “suspected” gay boy’s testicles on camera with an asian gang — all while being filmed by another local criminal named Bodie Chalmers.
        </p>
        <p>
          Here’s the ironic thing here which should be of no surprise to anyone who is gay — the person filming this depraved act — Bodie Chalmers — was himself in a relationship with Mr. Watson — going to an EyeDetect exam to answer questions about his fidelity and faithfulness.
        </p>
        <p>
          And is West Kira sorry? Nope — check out the death threat he issued to Mr. Watson from a prison phone which was immediately disconnected. He spent some time in solitary confinement to think about his behaviour.
        </p>
        <p>
          By the way cutting off a person’s genitals in a gay hate crime carries a 28 year sentence.
        </p>
        <p class="font-display text-2xl uppercase text-hot tracking-wide">
          Bail granted.
        </p>
      </div>
      <div class="lg:col-span-5 space-y-6">
        <figure class="rounded-lg border border-line bg-surface overflow-hidden">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/Screenshot_20260501_184253_Instagram.jpg" alt="West Kira (left) with his son" class="w-full h-auto object-cover" loading="lazy" />
          <figcaption class="border-t border-line px-4 py-3 font-mono text-[10px] uppercase tracking-widest text-muted">
            Exhibit · West Kira (left)
          </figcaption>
        </figure>
        <figure class="border-l-2 border-hot bg-surface/60 py-5 pl-5 pr-4">
          <blockquote class="font-serif text-xl italic leading-snug text-paper">
            “I’ll kill you for being gay!”
          </blockquote>
          <figcaption class="mt-3 font-mono text-[10px] uppercase tracking-wide text-gold">
            West Kira
            <span class="mt-1 block normal-case tracking-normal text-muted">from a prison phone, while up on gay hate crime charges</span>
          </figcaption>
        </figure>
        <figure class="rounded-lg border border-line bg-surface overflow-hidden">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/grason_kira/Recording%2C+bail%2C+and+disputed+allegations.png" alt="Recording, bail, and disputed allegations" class="w-full h-auto object-cover" loading="lazy" />
          <figcaption class="border-t border-line px-4 py-3 font-mono text-[10px] uppercase tracking-widest text-muted">
            Exhibit · Recording, bail &amp; disputed allegations
          </figcaption>
        </figure>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 5 · MICK GATTO OPTS OUT
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-16 md:py-20 lg:px-8">
  <div class="mx-auto max-w-6xl">
    <div class="border-t border-line pt-12">
      <div class="flex flex-col items-start gap-6 sm:flex-row sm:items-center sm:justify-between">
        <div>
          <p class="font-mono text-xs uppercase tracking-wider text-gold">03 · The Kira Murder Conspiracy</p>
          <h2 class="mt-4 font-display text-5xl uppercase text-paper md:text-7xl leading-none">Mick Gatto Opts Out</h2>
          <p class="mt-3 font-serif text-2xl italic text-gold md:text-3xl">
            A Murder Plot So Stupid Even Mr. Gatto Had to Snitch to Absolve Himself
          </p>
        </div>
        <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/mick_gatto.jpg" alt="Mick Gatto" class="h-24 w-24 rounded-full border border-line object-cover shrink-0" loading="lazy" />
      </div>
    </div>

    <div class="mt-10 grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-16">
      <div class="lg:col-span-7 space-y-6 font-serif text-base leading-relaxed text-muted md:text-lg">
        <p>
          After getting with some Yakuza members that wanted to sell a bit of coke out of Kira &amp; Kira — Grason deluded himself into believing he was the big dog. In a conspiracy to rival all stupid conspiracies — in a moment of delusional grandeur he decided to call Mr. Gatto and attempt to rope him into a plot to murder Mr. Watson.
        </p>
        <p>
          Nice way to bring heat on your entire operation and probably right up there in the Darwin awards — Mr. Gatto is not a nice person and has seen and done some naughty things — but even he wouldn’t get roped into something so stupid.
        </p>
        <p>
          By the way Mick Gatto already warned Grason Kira at the Disability Centre near Broadbeach library after he had 2 cops on the payroll corner Mr. Watson and threaten to do the “we’re going to draw firearms because we feel threatened” maneuver — little tip when trying to stage a murder with cops on the payroll and claim self defence don’t do it in front of CCTV cameras with a psychiatrist eye witness — both cops have lost their careers and are snitching as we speak — the Attorney General is not happy and the whole setup is triangulated very quickly.
        </p>
      </div>
      <div class="lg:col-span-5 space-y-5">
        <figure class="border-l-2 border-gold bg-surface/60 py-5 pl-5 pr-4">
          <blockquote class="font-serif text-lg italic leading-snug text-paper">
            “Come on bro, why not?”
          </blockquote>
          <figcaption class="mt-3 font-mono text-[10px] uppercase tracking-wide text-gold">
            Grason Kira
            <span class="mt-1 block normal-case tracking-normal text-muted">after hearing Mick Gatto didn’t want to be part of his stupid scheme to kill an ex-ASIO member</span>
          </figcaption>
        </figure>
        <figure class="border-l-2 border-gold bg-surface/60 py-5 pl-5 pr-4">
          <blockquote class="font-serif text-lg italic leading-snug text-paper">
            “Are you okay in the head?”
          </blockquote>
          <figcaption class="mt-3 font-mono text-[10px] uppercase tracking-wide text-gold">
            Psychologist · Broadbeach Disability Centre
            <span class="mt-1 block normal-case tracking-normal text-muted">after seeing the two dirty coppers threaten to pull their weapon with Grason Kira watching</span>
          </figcaption>
        </figure>
        <figure class="border-l-2 border-gold bg-surface/60 py-5 pl-5 pr-4">
          <blockquote class="font-serif text-lg italic leading-snug text-paper">
            “Everything Mr. Watson touches turns to stone!”
          </blockquote>
          <figcaption class="mt-3 font-mono text-[10px] uppercase tracking-wide text-gold">
            Mick Gatto
            <span class="mt-1 block normal-case tracking-normal text-muted">warning Grason Kira at the Disability Centre</span>
          </figcaption>
        </figure>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 6 · PACIFIC FAIR / PRICELINE
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-16 md:py-20 lg:px-8">
  <div class="mx-auto max-w-6xl">
    <div class="border-t border-line pt-12">
      <div class="flex flex-col items-start gap-6 sm:flex-row sm:items-center sm:justify-between">
        <div>
          <p class="font-mono text-xs uppercase tracking-wider text-gold">04 · The Attempt at Getting Mr. Watson’s Address</p>
          <h2 class="mt-4 font-display text-5xl uppercase text-paper md:text-7xl leading-none">Pacific Fair Centre Manager Standover</h2>
          <p class="mt-3 font-serif text-2xl italic text-gold md:text-3xl">
            Grason Kira Puts Pressure on the Priceline Chemist through His Centre Manager Pal
          </p>
        </div>
        <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/priceline_logo.png" alt="Priceline Pharmacy" class="h-16 w-auto rounded border border-line bg-white/90 p-2 shrink-0" loading="lazy" />
      </div>
    </div>

    <div class="mt-10 grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-16">
      <div class="lg:col-span-7 space-y-6 font-serif text-base leading-relaxed text-muted md:text-lg">
        <p>
          Grason Kira grew obsessed with Mr. Watson (this is a theme throughout this whole encounter). After getting two dirty coppers fired after pressing Mr. Watson at the disability centre (the section above). He stepped up his attempts to find out more about Mr. Watson by going to the Priceline chemist at Pacific Fair that he saw Mr. Watson attend to attempt to get the chemist to leak Mr. Watson’s private medical records and get his address.
        </p>
        <p>
          He roped in the Centre Manager of Pacific Fair to call Jason at Priceline — and inform him that if he didn’t provide the medical record details to Grason Kira his lease would be terminated. Couple of problems with that though — as Jason knew — his lease was not managed through Pacific Fair but through Wesfarmers — who own Priceline.
        </p>
        <p>
          Grason was unsuccessful and Wesfarmers was contacted by Mrs. Rinehart about the incident leading to the Centre Manager and his whole company losing their contract — I can even show you what the Centre Manager in Grason Kira’s network looked like who cost his entire company their shopping centre management contract.
        </p>
        <p>
          What’s ironic about Grason’s obsession with getting Mr. Watson’s address is that his own address is fully visible on the ASIC extract of his Kira &amp; Kira company — perhaps that’s why ASIC has made addresses of Directors no longer visible on Public Extracts downloaded from their website — perhaps that’s how the people that broke him and his son’s teeth found his location.
        </p>
      </div>
      <div class="lg:col-span-5 space-y-6">
        <figure class="rounded-lg border border-line bg-surface overflow-hidden">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/west_kira/neketa_centre_manager.jpeg" alt="Nekta Vitetzakis — Centre Manager" class="w-full h-auto object-cover" loading="lazy" />
          <figcaption class="border-t border-line px-4 py-3 font-mono text-[10px] uppercase tracking-widest text-muted">
            Exhibit · Nekta Vitetzakis · Centre Manager (LinkedIn)
          </figcaption>
        </figure>
        <figure class="rounded-lg border border-line bg-surface overflow-hidden">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/grason_kira/Pharmacy+privacy+in+three+panels.png" alt="Pharmacy privacy in three panels" class="w-full h-auto object-cover" loading="lazy" />
          <figcaption class="border-t border-line px-4 py-3 font-mono text-[10px] uppercase tracking-widest text-muted">
            Exhibit · Pharmacy privacy in three panels
          </figcaption>
        </figure>
        <a href="https://www.linkedin.com/in/nekta-vitetzakis-94377057/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded border border-line bg-surface px-4 py-2.5 font-mono text-xs uppercase tracking-wide text-gold transition-colors hover:border-gold hover:bg-surface-2">
          Nekta Vitetzakis LinkedIn ↗
        </a>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 7 · TEETH / LEBBOS
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-16 md:py-20 lg:px-8">
  <div class="mx-auto max-w-6xl">
    <div class="border-t border-line pt-12">
      <p class="font-mono text-xs uppercase tracking-wider text-gold">05 · Consequences in the Underworld</p>
      <h2 class="mt-4 font-display text-5xl uppercase text-paper md:text-7xl leading-none">The Lebbos Pay a Visit</h2>
      <p class="mt-3 font-serif text-2xl italic text-gold md:text-3xl">
        Grason Kira &amp; Son’s Teeth Get Knocked Out
      </p>
    </div>

    <div class="mt-10 grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-16">
      <div class="lg:col-span-7 space-y-6 font-serif text-base leading-relaxed text-muted md:text-lg">
        <p>
          Grason Kira — like many fly by night plastic gangsters in the Gold Coast that get above their station — decided to make a call to the wrong person — it was an accountant that does work for a big fish crim in Sydney — that call cost him his teeth — literally.
        </p>
        <p>
          After mouthing off — the accountant informed her big boss — and a decision was made — confiscate Grason Kira’s teeth, his son’s teeth and their motor vehicle — which was driven into the river.
        </p>
        <p>
          While Sunlight.Quest does not condone violence — Grason Kira was a character who decided to repeat the malicious rumour that Mr. Watson raped Bodie Chalmers the inbred plastic gangster of the Gold Coast (he hates being called that so much he burnt down Mr. Watson’s mom’s house in retaliation for me calling him that on <a href="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/screencapture-sunlight-quest-test-2025-08-09-13_00_06-compressed.pdf">Sunlight.Quest website v1.0</a> — and left the website printout as a calling card in the mailbox earning a rebuke from the Attorney General that I put Mr. Watson’s life in danger) — so in the end it all works out in the underworld and the universe re-adjusts itself.
        </p>
        <p>
          Grason Kira and his son got a bunch of their vehicles seized by the government — and had their teeth seized by the Underworld. Everyone comes to debt collect — and look how polite Mr. Watson is with his bankruptcy notice.
        </p>
      </div>
      <div class="lg:col-span-5 space-y-6">
        <figure class="rounded-lg border border-line bg-surface overflow-hidden">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/grason_kira/The+wrong+call%2C+unverified+consequences.png" alt="The wrong call, unverified consequences" class="w-full h-auto object-cover" loading="lazy" />
          <figcaption class="border-t border-line px-4 py-3 font-mono text-[10px] uppercase tracking-widest text-muted">
            Exhibit · The wrong call · unverified consequences
          </figcaption>
        </figure>
        <figure class="border-l-2 border-hot bg-surface/60 py-5 pl-5 pr-4">
          <blockquote class="font-serif text-lg italic leading-snug text-paper">
            “Get Away From Me!”
          </blockquote>
          <figcaption class="mt-3 font-mono text-[10px] uppercase tracking-wide text-gold">
            Girl at Australia Fair
            <span class="mt-1 block normal-case tracking-normal text-muted">after West Kira tries to talk to her with no teeth</span>
          </figcaption>
        </figure>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 8 · INSULIN PEN / NEAR FATAL
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-16 md:py-20 lg:px-8">
  <div class="mx-auto max-w-4xl">
    <div class="border-t border-line pt-12">
      <p class="font-mono text-xs uppercase tracking-wider text-gold">06 · Near Fatal</p>
      <h2 class="mt-4 font-display text-5xl uppercase text-paper md:text-7xl leading-none">Insulin Pen Snapped</h2>
      <p class="mt-3 font-serif text-2xl italic text-gold md:text-3xl">
        Mr. Watson Lay Dying, Paramedic Near Rescue
      </p>
    </div>

    <div class="mt-10 space-y-6 font-serif text-lg leading-relaxed text-muted md:text-xl">
      <p>
        Mr. Watson was staying with Bodie Chalmers who he was in a relationship with — and West Kira. He was due to take his diabetic medication. West Kira saw his insulin pen and deliberately snapped Mr. Watson’s injection pen.
      </p>
      <p>
        Mr. Watson lay dying — the paramedic only arriving after Bodie Chalmers decided to call for them.
      </p>
      <p>
        When paramedic arrived Mr. Watson covered for West Kira… although the paramedic saw the snapped insulin pen and saw what was going on but didn’t make too much of a comment — Mr. Watson survived just in time.
      </p>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 9 · DRUG CHARGE
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-16 md:py-20 lg:px-8">
  <div class="mx-auto max-w-6xl">
    <div class="border-t border-line pt-12">
      <div class="flex flex-col items-start gap-6 sm:flex-row sm:items-center sm:justify-between">
        <div>
          <p class="font-mono text-xs uppercase tracking-wider text-gold">07 · Ankle Monitor + $5M Surety</p>
          <h2 class="mt-4 font-display text-5xl uppercase text-paper md:text-7xl leading-none">Drug Charge</h2>
          <p class="mt-3 font-serif text-2xl italic text-gold md:text-3xl">
            $750,000 Worth of Drugs Seized
          </p>
        </div>
        <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/west_kira/simone_kira_2.jpg" alt="Simone Kira — mother of West Kira who put up surety" class="h-24 w-24 rounded-full border border-line object-cover shrink-0" loading="lazy" />
      </div>
    </div>

    <div class="mt-10 grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-16">
      <div class="lg:col-span-7 space-y-6 font-serif text-base leading-relaxed text-muted md:text-lg">
        <p>
          Just like many so-called ‘legitimate’ business owners in the Gold Coast fronts — West Kira, like father like son — followed his dad into the drug business. Eventually he was caught with $750,000 worth of drugs.
        </p>
        <p>
          This is what earned him an ankle monitor.
        </p>
        <p>
          His mother was forced to put up the $5 million house she got given as surety — as many of the cars that West Kira and Grason Kira had access to had already been seized — and the ATO is going through Kira &amp; Kira’s accounts to separate the legitimate money from the illegitimate.
        </p>
        <p>
          What’s ironic is how willing people in West Kira’s criminal “network” were willing to snitch on drugs in his ceiling… before they even got to the interrogation room. Literally singing out of cop car windows — the streets are soft, the city needs a better class of criminal.
        </p>
      </div>
      <div class="lg:col-span-5 space-y-6">
        <figure class="rounded-lg border border-line bg-surface overflow-hidden">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/grason_kira/Search%2C+Bail%2C+and+Property+Surety.png" alt="Search, Bail, and Property Surety" class="w-full h-auto object-cover" loading="lazy" />
          <figcaption class="border-t border-line px-4 py-3 font-mono text-[10px] uppercase tracking-widest text-muted">
            Exhibit · Search, bail &amp; property surety
          </figcaption>
        </figure>
        <figure class="border-l-2 border-gold bg-surface/60 py-5 pl-5 pr-4">
          <blockquote class="font-serif text-lg italic leading-snug text-paper">
            “Check West Kira’s ceiling!”
          </blockquote>
          <figcaption class="mt-3 font-mono text-[10px] uppercase tracking-wide text-gold">
            One of West Kira’s snitch drug associates
            <span class="mt-1 block normal-case tracking-normal text-muted">shouting out of a cop car after being arrested for drug distribution in a separate sting</span>
          </figcaption>
        </figure>
        <figure class="border-l-2 border-gold bg-surface/60 py-5 pl-5 pr-4">
          <blockquote class="font-serif text-lg italic leading-snug text-paper">
            “These guys are just little snitches. They snitch on everyone.”
          </blockquote>
          <figcaption class="mt-3 font-mono text-[10px] uppercase tracking-wide text-gold">
            Anonymous QLD Police Officer
          </figcaption>
        </figure>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 10 · CAVEAT / TRAUMA EXTORTION
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-16 md:py-20 lg:px-8">
  <div class="mx-auto max-w-6xl">
    <div class="border-t border-line pt-12">
      <p class="font-mono text-xs uppercase tracking-wider text-gold">08 · The “Trauma” Extortion Attempt</p>
      <h2 class="mt-4 font-display text-5xl uppercase text-paper md:text-7xl leading-none">The Sexual Assault Caveat</h2>
      <p class="mt-3 font-serif text-2xl italic text-gold md:text-3xl">
        The $50,000 Lapsing Notice
      </p>
    </div>

    <div class="mt-10 grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-16">
      <div class="lg:col-span-7 space-y-6 font-serif text-base leading-relaxed text-muted md:text-lg">
        <p>
          In one for the hater files (a.k.a doing harm to someone with no benefit to yourself whatsoever) — Mr. Watson was due to sell his property up at Coogee, NSW. Although he hit a hiccup when the selling agent noticed there was something blocking the sale — after speaking to the Land Titles Office the selling agent learned that there was a caveat put on the property.
        </p>
        <p>
          This was a joint effort by West Kira, Bodie Chalmers (another character I cover in episode 2) and Amanda Chalmers (Bodie’s mom) — and I should address the notes on the lodged caveat — it read “Adam Watson was convicted of raping Bodie Chalmers”.
        </p>
        <p>
          Although… he wasn’t. The rape charge was dropped at first mention by the QLD Prosecutor (a little plot hatched up by this dirty copper in concert with Albo — Amanda Chalmers is willing to give the evidence for $10,000 but the Prime Minister is so compromised in so many ways it’s not even worth it) — and even if he was convicted (which he wasn’t) — writing it on a caveat really doesn’t do anything. What’s worse is that in order to get a caveat removed Mr. Watson had to pay his lawyer Stephen Alexander $8,000 for a ‘lapsing notice’ to get rid of the caveat — as West Kira was in jail and wouldn’t be able to mount a defence.
        </p>
        <p class="font-display text-2xl uppercase text-gold tracking-wide">
          Give them nothing!
        </p>
      </div>
      <div class="lg:col-span-5">
        <figure class="rounded-lg border border-line bg-surface overflow-hidden">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/grason_kira/Property+sale+halted+by+caveat.png" alt="Property sale halted by caveat" class="w-full h-auto object-cover" loading="lazy" />
          <figcaption class="border-t border-line px-4 py-3 font-mono text-[10px] uppercase tracking-widest text-muted">
            Exhibit · Property sale halted by caveat
          </figcaption>
        </figure>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 11 · COMMONWEALTH BANK
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-16 md:py-20 lg:px-8">
  <div class="mx-auto max-w-6xl">
    <div class="border-t border-line pt-12">
      <p class="font-mono text-xs uppercase tracking-wider text-gold">09 · And Gets His Accomplice Fired</p>
      <h2 class="mt-4 font-display text-5xl uppercase text-paper md:text-7xl leading-none">Commonwealth Shut Down</h2>
      <p class="mt-3 font-serif text-2xl italic text-gold md:text-3xl">
        Grason Kira Runs to the Commbank in Sydney
      </p>
    </div>

    <div class="mt-10 grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-16">
      <div class="lg:col-span-7 space-y-6 font-serif text-base leading-relaxed text-muted md:text-lg">
        <p>
          So the next move that Grason Kira does is run to the Commonwealth Bank to try to get Mr. Watson’s account shut down. This seems to be a common way to ruin people’s lives out of spite by miserable people. Unfortunately with big banks — employees have the power to shut down people’s bank accounts — even people who are not their clients — and the bank manager doesn’t even have to sign off on it — there’s been a spate of these spiteful shut downs.
        </p>
        <p>
          Unfortunately for Grason Kira’s masterful plan — Mr. Watson just called the Commonwealth CEO who was able to trace the shut down to the bank in Sydney and trace it to the employee who had acted on Grason Kira’s instructions — let’s just say her future in banking is over.
        </p>
        <p>
          Imagine that — running to Commonwealth Bank with no teeth to try to get another dude’s account blocked. These guys are so full of spite.
        </p>
      </div>
      <div class="lg:col-span-5 space-y-6">
        <figure class="rounded-lg border border-line bg-surface overflow-hidden">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/grason_kira/Account+restriction+and+audit+trail.png" alt="Account restriction and audit trail" class="w-full h-auto object-cover" loading="lazy" />
          <figcaption class="border-t border-line px-4 py-3 font-mono text-[10px] uppercase tracking-widest text-muted">
            Exhibit · Account restriction &amp; audit trail
          </figcaption>
        </figure>
        <figure class="rounded-lg border border-line bg-surface overflow-hidden">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/grason_kira/From+Refusal+to+Verification.png" alt="From Refusal to Verification" class="w-full h-auto object-cover" loading="lazy" />
          <figcaption class="border-t border-line px-4 py-3 font-mono text-[10px] uppercase tracking-widest text-muted">
            Exhibit · From refusal to verification
          </figcaption>
        </figure>
        <figure class="rounded-lg border border-line bg-surface overflow-hidden">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/grason_kira/Corrected+public+register+details.png" alt="Corrected public register details" class="w-full h-auto object-cover" loading="lazy" />
          <figcaption class="border-t border-line px-4 py-3 font-mono text-[10px] uppercase tracking-widest text-muted">
            Exhibit · Corrected public register details
          </figcaption>
        </figure>
      </div>
    </div>
  </div>
</section>


<!-- ══════════════════════════════════════════════════════════════
     SECTION · THE SON DEFENSE
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-16 md:py-20 lg:px-8">
  <div class="mx-auto max-w-6xl">
    <div class="border-t border-line pt-12">
      <p class="font-mono text-xs uppercase tracking-wider text-gold">The Son Defense</p>
      <h2 class="mt-4 font-display text-5xl uppercase text-paper md:text-7xl leading-none">Starting Shit &amp; Calling Police</h2>
      <p class="mt-3 font-serif text-2xl italic text-gold md:text-3xl">
        Sunlight.Quest Privacy Violation Accusation
      </p>
    </div>

    <div class="mt-10 grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-16">
      <div class="lg:col-span-7 space-y-6 font-serif text-base leading-relaxed text-muted md:text-lg">
        <p>
          So Grason Kira pulls up on Mr. Watson in Southport with his son recording and starts talking shit — his son is recording and he starts going on about how his son is in the car and if Mr. Watson says anything he can call the police.
        </p>
        <p>
          Then Grason Kira makes his allegation on the website
        </p>
        <p class="font-display text-2xl uppercase text-hot tracking-wide">
          “That’s a violation of my privacy!”
        </p>
        <p>
          (referring to the Affidavit of Service from Peter Charles Wood)
        </p>
        <p class="font-display text-xl uppercase text-gold tracking-wide">
          “Court documents cunt!”
        </p>
        <p>
          This Gold Coast culture of the technicality snitches — who all are Ph. D. experts in every little detail that Sunlight.Quest gets wrong while themselves running huge drug empires is starting to get played out and a lot of people are sick of it. Bodie Chalmers threatened to go to the police on Sunlight.Quest because “You can’t offer money for my address” (go check out episode 9) — and now Grason thinks he’s found some loophole to paint himself as the victim. And then…
        </p>
      </div>
      <div class="lg:col-span-5 space-y-6">
        <figure class="rounded-lg border border-line bg-surface overflow-hidden">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/kira/action/violation_privacy.jpg" alt="Grason Kira privacy violation accusation" class="w-full h-auto object-cover" loading="lazy" />
          <figcaption class="border-t border-line px-4 py-3 font-mono text-[10px] uppercase tracking-widest text-muted">
            Exhibit · “That’s a violation of my privacy!”
          </figcaption>
        </figure>
        <figure class="border-l-2 border-hot bg-surface/60 py-5 pl-5 pr-4">
          <blockquote class="font-serif text-lg italic leading-snug text-paper">
            “That’s a violation of my privacy!”
          </blockquote>
          <figcaption class="mt-3 font-mono text-[10px] uppercase tracking-wide text-gold">
            Grason Kira
            <span class="mt-1 block normal-case tracking-normal text-muted">referring to the Affidavit of Service from Peter Charles Wood</span>
          </figcaption>
        </figure>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════════
     SECTION · THE DOGS GET THEIR DAY
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-16 md:py-20 lg:px-8">
  <div class="mx-auto max-w-6xl">
    <div class="border-t border-line pt-12">
      <p class="font-mono text-xs uppercase tracking-wider text-gold">The Dogs Get Their Day</p>
      <h2 class="mt-4 font-display text-5xl uppercase text-paper md:text-7xl leading-none">Mr. Watson Homeless Harassment</h2>
      <p class="mt-3 font-serif text-2xl italic text-gold md:text-3xl">
        White Light Terrorism &amp; Police Have Had Enough
      </p>
    </div>

    <div class="mt-10 grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-16">
      <div class="lg:col-span-7 space-y-6 font-serif text-base leading-relaxed text-muted md:text-lg">
        <p>
          Mr. Watson parked his car somewhere in Southport just to sleep in it as he couldn’t afford to stay in a hotel for the night — word got out where he was and West Kira, Bodie Chalmers and a boxer pulled up behind his car and start playing loud music and turn their lights up to high beam so he couldn’t see them — this annoyed the neighbour who called the police.
        </p>
        <p>
          Then West Kira and Bodie get out with a bag of shit and gloves on and start throwing shit at Mr. Watson’s car — Mr. Watson called Ali the lebbo — who drove up — (the Ali has faster response time than the police) — and saw Bodie Chalmers start assaulting Mr. Watson by punching him in the stomach (Mr. Watson is overweight and has a hernia problem).
        </p>
        <p>
          Ali jumped out and broke Bodie Chalmers’s teeth — not sure if West Kira got some. The police arrived and Bodie once again started his bullshit
        </p>
        <p class="font-display text-xl uppercase text-hot tracking-wide">
          “We’re only 18! I want him charged!”
        </p>
        <p>
          Blood all over the place.
        </p>
        <p>
          “I’m not interested.” — copper.
        </p>
        <p>
          “That’s because he knows Correy Cook!” — Bodie Chalmers
        </p>
        <p>
          “Correy Cook is a prosecutor — this has nothing to do with him.” — police officer.
        </p>
        <p>
          “He groomed me!” — Bodie Chalmers
        </p>
        <p>
          “Well he didn’t do a really good job — you turned out shit!” — Copper
        </p>
        <p>
          “So I can go?” — Ali who just confiscated teeth
        </p>
        <p>
          “Yeh, I don’t want to see you anymore” — copper.
        </p>
        <p>
          It was at this point — with his teeth gone, blood pouring on the floor — Bodie Chalmers learnt that crying wolf is not an unlimited game. Now the question is — how many times will police buy your bullshit? People are keeping count.
        </p>
        <p>
          But Bodie is catching a charge for letting out two tyres… picture that, going to the hospital with missing teeth and a charge — all though if it’s any consolation to Bodie the car did smell like shit and took a while for Mr. Watson to clean off — so the parasite did suck out some joy from the world and was successful in that endeavor.
        </p>
      </div>
      <div class="lg:col-span-5 space-y-6">
        <figure class="rounded-lg border border-line bg-surface overflow-hidden">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/kira/action/kluger_lights_back.jpg" alt="High beams and harassment behind Mr. Watson’s car" class="w-full h-auto object-cover" loading="lazy" />
          <figcaption class="border-t border-line px-4 py-3 font-mono text-[10px] uppercase tracking-widest text-muted">
            Exhibit · High beams · white light terrorism
          </figcaption>
        </figure>
        <figure class="rounded-lg border border-line bg-surface overflow-hidden">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/kira/action/thowing_shit.jpg" alt="Throwing shit at Mr. Watson’s car" class="w-full h-auto object-cover" loading="lazy" />
          <figcaption class="border-t border-line px-4 py-3 font-mono text-[10px] uppercase tracking-widest text-muted">
            Exhibit · Bag of shit · gloves on
          </figcaption>
        </figure>
        <figure class="rounded-lg border border-line bg-surface overflow-hidden">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/kira/action/bodie_teeth_confiscation.jpg" alt="Bodie Chalmers teeth confiscation" class="w-full h-auto object-cover" loading="lazy" />
          <figcaption class="border-t border-line px-4 py-3 font-mono text-[10px] uppercase tracking-widest text-muted">
            Exhibit · Bodie Chalmers · teeth confiscation
          </figcaption>
        </figure>
        <figure class="border-l-2 border-hot bg-surface/60 py-5 pl-5 pr-4">
          <blockquote class="font-serif text-lg italic leading-snug text-paper">
            “Well he didn’t do a really good job — you turned out shit!”
          </blockquote>
          <figcaption class="mt-3 font-mono text-[10px] uppercase tracking-wide text-gold">
            Police officer
            <span class="mt-1 block normal-case tracking-normal text-muted">to Bodie Chalmers after the grooming claim</span>
          </figcaption>
        </figure>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 12 · CLOSING MORAL
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-16 md:py-20 lg:px-8">
  <div class="mx-auto max-w-4xl">
    <div class="border-t border-line pt-12">
      <figure class="border-l-2 border-sage bg-surface/40 py-8 pl-6 pr-5">
        <blockquote class="font-serif text-xl italic leading-relaxed text-paper md:text-2xl">
          “The moral of the story is don’t drag other people’s names through the mud, if you’re getting paid to sell drugs at least pay your debts and discipline the shitty kids you put out — and try to teach them good values like not cutting off dicks randomly in the street.”
        </blockquote>
        <figcaption class="mt-6 font-mono text-xs uppercase tracking-wide text-sage">
          Kosta Kondratenko
        </figcaption>
      </figure>
    </div>
  </div>
</section>


<!-- ══════════════════════════════════════════════════════════════
     CORRESPONDENCE · REQUEST FOR COMMENT
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-16 md:py-20 lg:px-8">
  <div class="mx-auto max-w-3xl">

    <header>
      <div class="border-t border-line pt-12">
        <p class="font-mono text-xs uppercase tracking-wider text-gold">Correspondence</p>
        <h2 class="mt-4 font-display text-5xl uppercase text-paper md:text-6xl leading-none">Request for Comment</h2>
        <p class="mt-3 font-serif text-2xl italic text-gold md:text-3xl">
          Grason Kira · Kira &amp; Kira · Affiliations
        </p>
        <p class="mt-6 font-serif text-lg leading-relaxed text-muted md:text-xl">
          Before publication, Sunlight.Quest put the allegations in Episode 8 to Grason Kira for response, and copied the same request to the social-media affiliations listed below. Newest entries sit at the top; this thread will be updated if a reply arrives.
        </p>
        <p class="mt-4 font-mono text-xs uppercase tracking-wide text-muted">Last updated 10 Sep 2026</p>
      </div>
    </header>

    <!-- recipients -->
    <div class="mt-10 rounded-xl border border-line bg-surface px-5 py-5">
      <p class="font-mono text-[11px] uppercase tracking-wide text-gold">Recipients</p>
      <ul class="mt-4 grid grid-cols-1 gap-2 sm:grid-cols-2 font-mono text-xs leading-relaxed text-muted">
        <li><span class="text-paper/80">Grason Kira</span> · primary subject</li>
        <li><a href="mailto:hello@kiraandkira.com.au" class="hover:text-gold transition-colors">hello@kiraandkira.com.au</a></li>
        <li><a href="mailto:showroom@kiraandkira.com.au" class="hover:text-gold transition-colors">showroom@kiraandkira.com.au</a></li>
        <li><a href="mailto:cory.fotheringhame@gjgardner.com.au" class="hover:text-gold transition-colors">cory.fotheringhame@gjgardner.com.au</a></li>
        <li><a href="mailto:darren.obrien@gjgardner.com.au" class="hover:text-gold transition-colors">darren.obrien@gjgardner.com.au</a></li>
        <li><a href="mailto:les.johnson@gjgardner.com.au" class="hover:text-gold transition-colors">les.johnson@gjgardner.com.au</a></li>
        <li><a href="mailto:info@adatewithdesign.com.au" class="hover:text-gold transition-colors">info@adatewithdesign.com.au</a></li>
        <li><a href="mailto:customerservice@bandhinidesign.com" class="hover:text-gold transition-colors">customerservice@bandhinidesign.com</a></li>
        <li><a href="mailto:info@doshconstruction.com" class="hover:text-gold transition-colors">info@doshconstruction.com</a></li>
        <li><a href="mailto:enquiries@bcgbuildingdesign.com.au" class="hover:text-gold transition-colors">enquiries@bcgbuildingdesign.com.au</a></li>
        <li><a href="mailto:studio@garizio.com.au" class="hover:text-gold transition-colors">studio@garizio.com.au</a></li>
        <li><a href="mailto:sarah@wesellprints.com.au" class="hover:text-gold transition-colors">sarah@wesellprints.com.au</a></li>
        <li><a href="mailto:hello@studiobeck.com.au" class="hover:text-gold transition-colors">hello@studiobeck.com.au</a></li>
        <li><a href="mailto:fee@goldcoastinsider.info" class="hover:text-gold transition-colors">fee@goldcoastinsider.info</a></li>
      </ul>
    </div>

    <ol class="mt-12 relative border-l border-line pl-6">

      <!-- awaiting reply -->
      <li class="relative mb-8">
        <span class="absolute -left-[31px] top-2 h-2.5 w-2.5 rounded-full border-2 border-hot bg-ink"></span>
        <div class="flex flex-wrap items-center gap-3 rounded-lg border border-line bg-surface px-5 py-3 font-mono text-xs uppercase tracking-wide">
          <span class="text-hot">Awaiting reply</span>
          <span class="text-muted">· request for comment sent 10 Sep 2026 · 14 recipients</span>
        </div>
      </li>

      <!-- sent email -->
      <li class="relative">
        <span class="absolute -left-[31px] top-2 h-2.5 w-2.5 rounded-full border-2 border-gold bg-ink"></span>
        <article class="rounded-xl border border-gold/30" style="background:rgba(201,138,16,0.05)">
          <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gold/20 px-5 py-3">
            <div class="font-mono text-xs text-muted">
              <span class="text-gold">Sent</span> Kosta Kondratenko &lt;kostakondratenko77@yahoo.com&gt;
              <span class="mt-1 block text-[10px] normal-case tracking-normal text-muted">To Grason Kira · Cc affiliation contacts listed above</span>
            </div>
            <time class="font-mono text-[11px] uppercase tracking-wide text-muted">10 Sep 2026</time>
          </div>
          <div class="px-5 py-4">
            <p class="mb-3 font-mono text-[11px] uppercase tracking-wide text-gold">Request for Comment on Story About You (Sunlight.Quest — Episode 8)</p>
            <div class="space-y-4 font-serif text-base leading-relaxed text-paper/90">
              <p>Dear Grason Kira,</p>
              <p>
                My name is Kosta Kondratenko and I run a blog called Sunlight.Quest — I am reaching out to you regarding an episode I created (Episode 8) — regarding a debt your son to Mr. Watson.
              </p>
              <p>
                There are a number of allegations made on the website and I wanted to reach out to you for your comment.
              </p>
              <p>
                You can find the episode below:<br>
                <a href="https://sunlight.quest/episode-8" class="text-gold underline underline-offset-2 hover:text-paper">https://sunlight.quest/episode-8</a>
              </p>
              <p>And below are some of the allegations made on the website for reference:</p>
              <ul class="list-disc space-y-2 pl-5 text-paper/85">
                <li>You were involved with the Yakuza in the distribution of cocaine through your furniture shop — for which vehicles of yours were seized and the ATO is currently going through Kira &amp; Kira’s books</li>
                <li>Your son West Kira broke Mr. Watson’s glasses after Mr. Watson gave him a lift</li>
                <li>Your son was charged with a gay hate crime for being involved in mutilating the testicles of a boy because he was gay on camera — which was filmed by Bodie Chalmers (who is mentioned in Episode 9 of Sunlight.Quest)</li>
                <li>You were involved with a person named Nekta Vitetzakis — who worked for Centre Management in Pacific Fair to threaten to shut down the lease of the Priceline chemist if he didn’t reveal personal details about Mr. Watson’s address in your campaign of harassment</li>
                <li>You were involved in harassing Mr. Watson at the Disability Centre near Broadbeach library with two police who were on your payroll who have by now lost their job</li>
                <li>Your son has been charged with distribution of drugs to the value of $750,000</li>
                <li>You went to a Commonwealth Branch in Sydney to shut down Mr. Watson’s bank account for malicious reasons</li>
              </ul>
              <p>
                Please note as a person who has a public profile and a social media account I reserve the right to reach out to your affiliations to get their statements of their support of you and make these affiliations public — and further I reserve the right to make this email public and your response or lack thereof.
              </p>
              <p>Kind Regards,<br>Kosta Kondratenko</p>
            </div>
          </div>
        </article>
      </li>

    </ol>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════════
     POLICIES + CONTACT
══════════════════════════════════════════════════════════════ -->
<section id="policies"
         class="border-t border-line px-6 py-20 md:py-28 lg:px-8"
         style="background:linear-gradient(180deg,rgba(61,122,74,0.07) 0%,rgba(201,138,16,0.04) 55%,transparent 100%)">
  <div class="mx-auto max-w-6xl">

    <figure class="grid grid-cols-1 items-start gap-8 sm:grid-cols-12 sm:gap-12 lg:gap-16">
      <div class="sm:col-span-4 lg:col-span-3">
        <img 
          src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/afsa_move/adam_head.jpg" 
          alt="Adam Watson" 
          class="aspect-[3/4] w-full max-w-[240px] rounded-lg border border-sage/25 object-cover shadow-sm sm:max-w-none"
          loading="lazy"
        />
      </div>
      <div class="sm:col-span-8 lg:col-span-9 flex flex-col justify-center">
        <div class="flex items-center gap-3 mb-5">
          <span class="h-px w-5 bg-sage/70"></span>
          <p class="font-mono text-[0.58rem] uppercase tracking-[0.22em] text-sage">
            Independent Candidate
          </p>
        </div>
        <blockquote class="font-quote text-[1.35rem] sm:text-[1.55rem] md:text-[1.75rem] lg:text-[1.9rem] italic leading-[1.35] text-paper/90 max-w-3xl">
          “When I ran last time — he (Albo) made sure my votes went missing. He was open about it too. He said ‘What are you going to do about it?’ What can I do? But I told him — if you f*** me politically again I’ll strike you like a big taipan snake. And you won’t get up again!”
        </blockquote>
        <div class="mt-7 pt-5 border-t border-line/60">
          <p class="font-mono text-[0.7rem] uppercase tracking-[0.18em] text-sage">Adam Watson</p>
          <p class="mt-1.5 font-mono text-[0.62rem] tracking-wide text-muted/80">
            Independent · legal consultant · Ex-ASIO Negotiator
          </p>
        </div>
      </div>
    </figure>

    <div class="mt-16 border-t border-line pt-12 md:mt-20">
      <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
        <div>
          <h2 class="font-display h-display text-5xl uppercase text-paper md:text-7xl">
            Get Mr. Watson’s Policies Below
          </h2>
          <p class="mt-4 max-w-2xl font-quote text-2xl italic text-gold md:text-3xl">
            Fully detailed — five working documents, published in full.
          </p>
        </div>
        <div class="shrink-0 border border-sage/30 px-5 py-4 text-center" style="background:rgba(61,122,74,0.06)">
          <div class="font-mono text-[0.5rem] uppercase tracking-[0.22em] text-sage">Policy platform</div>
          <div class="font-display text-4xl text-sage">5</div>
          <div class="font-mono text-[0.5rem] uppercase tracking-widest text-muted">Policy areas</div>
        </div>
      </div>

      <p class="mt-8 max-w-3xl font-serif leading-relaxed text-muted md:text-lg">
        Each policy is a working document rather than a campaign slogan, and each is open to challenge. If something in them is wrong, the fastest way to fix it is to say so.
      </p>

      <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <a href="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/adamwatson/adam-watson-fuel-policy.html" target="_blank" rel="noopener noreferrer" class="group block rounded-lg border border-line p-6 transition hover:border-gold/50" style="background:rgba(201,138,16,0.03)">
          <div class="flex items-center justify-between">
            <span class="font-mono text-[0.5rem] uppercase tracking-[0.22em] text-gold">Policy 01</span>
            <span class="rounded border border-gold/20 px-2 py-0.5 font-mono text-[0.55rem] uppercase tracking-widest text-gold/60 group-hover:border-gold/60">View →</span>
          </div>
          <h3 class="mt-4 font-display text-3xl uppercase tracking-wide text-paper/80 group-hover:text-paper">Fuel</h3>
          <p class="mt-3 font-serif text-sm leading-relaxed text-muted">Price transparency, competition policy, and the mechanisms that keep Australians paying more at the pump than they should.</p>
        </a>
        <a href="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/adamwatson/adam-watson-defence-policy.html" target="_blank" rel="noopener noreferrer" class="group block rounded-lg border border-line p-6 transition hover:border-hot/50" style="background:rgba(193,68,14,0.03)">
          <div class="flex items-center justify-between">
            <span class="font-mono text-[0.5rem] uppercase tracking-[0.22em] text-hot">Policy 02</span>
            <span class="rounded border border-hot/20 px-2 py-0.5 font-mono text-[0.55rem] uppercase tracking-widest text-hot/60 group-hover:border-hot/60">View →</span>
          </div>
          <h3 class="mt-4 font-display text-3xl uppercase tracking-wide text-paper/80 group-hover:text-paper">Defence</h3>
          <p class="mt-3 font-serif text-sm leading-relaxed text-muted">National security, capability investment, and what an independent voice looks like when defence policy isn’t written by lobbyists.</p>
        </a>
        <a href="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/adamwatson/adam-watson-immigration-policy.html" target="_blank" rel="noopener noreferrer" class="group block rounded-lg border border-line p-6 transition hover:border-violet/50" style="background:rgba(124,106,170,0.03)">
          <div class="flex items-center justify-between">
            <span class="font-mono text-[0.5rem] uppercase tracking-[0.22em] text-violet">Policy 03</span>
            <span class="rounded border border-violet/20 px-2 py-0.5 font-mono text-[0.55rem] uppercase tracking-widest text-violet/60 group-hover:border-violet/60">View →</span>
          </div>
          <h3 class="mt-4 font-display text-3xl uppercase tracking-wide text-paper/80 group-hover:text-paper">Immigration</h3>
          <p class="mt-3 font-serif text-sm leading-relaxed text-muted">Integrity, capacity, and a frank account of what the current system costs communities that have no political voice to push back.</p>
        </a>
        <a href="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/adamwatson/adam-watson-jobs-policy.html" target="_blank" rel="noopener noreferrer" class="group block rounded-lg border border-line p-6 transition hover:border-sage/50" style="background:rgba(61,122,74,0.03)">
          <div class="flex items-center justify-between">
            <span class="font-mono text-[0.5rem] uppercase tracking-[0.22em] text-sage">Policy 04</span>
            <span class="rounded border border-sage/20 px-2 py-0.5 font-mono text-[0.55rem] uppercase tracking-widest text-sage/60 group-hover:border-sage/60">View →</span>
          </div>
          <h3 class="mt-4 font-display text-3xl uppercase tracking-wide text-paper/80 group-hover:text-paper">Jobs</h3>
          <p class="mt-3 font-serif text-sm leading-relaxed text-muted">Employment, local industry, and economic frameworks that work for people who actually need them — not the ones who already have access.</p>
        </a>
        <a href="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/adamwatson/adam-watson-energy-policy.html" target="_blank" rel="noopener noreferrer" class="group block rounded-lg border border-line p-6 transition hover:border-gold/50" style="background:rgba(201,138,16,0.03)">
          <div class="flex items-center justify-between">
            <span class="font-mono text-[0.5rem] uppercase tracking-[0.22em] text-gold">Policy 05</span>
            <span class="rounded border border-gold/20 px-2 py-0.5 font-mono text-[0.55rem] uppercase tracking-widest text-gold/60 group-hover:border-gold/60">View →</span>
          </div>
          <h3 class="mt-4 font-display text-3xl uppercase tracking-wide text-paper/80 group-hover:text-paper">Energy</h3>
          <p class="mt-3 font-serif text-sm leading-relaxed text-muted">The transition, the grid, household costs, and why energy policy designed in isolation from working people’s bills is policy designed to fail.</p>
        </a>
        <div class="flex flex-col justify-between rounded-lg border border-sage/25 p-6" style="background:rgba(61,122,74,0.06)">
          <div>
            <span class="font-mono text-[0.5rem] uppercase tracking-[0.22em] text-sage">Full platform</span>
            <p class="mt-4 font-display text-2xl leading-tight tracking-wide text-paper/75">Independent.<br>No donor.<br>No faction.</p>
            <p class="mt-3 font-serif text-sm leading-relaxed text-muted">All five policies are live, and each links straight to the working document.</p>
          </div>
          <div class="mt-6 border-t border-sage/20 pt-4">
            <p class="font-mono text-[0.5rem] uppercase tracking-widest text-sage/70">Sunlight.Quest</p>
            <p class="mt-0.5 font-mono text-[0.5rem] text-muted">The Ramsden Matter</p>
          </div>
        </div>
      </div>
    </div>

    <div class="mt-16 border-t border-line pt-12 md:mt-20">
      <h2 class="font-display h-display text-4xl uppercase text-paper md:text-6xl">Get in Contact</h2>
      <p class="mt-4 max-w-2xl font-quote text-xl italic text-gold md:text-2xl">
        Two people, two inboxes — legal enquiries to Adam, everything editorial to Kosta.
      </p>

      <div class="mt-8 grid grid-cols-1 gap-4 md:grid-cols-2">
        <div class="flex flex-col rounded-lg border border-sage/30 bg-surface p-6">
          <div class="flex items-center gap-4">
            <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/afsa_move/adam_head.jpg" alt="Adam Watson" class="h-16 w-16 shrink-0 rounded-full border border-sage/40 object-cover" loading="lazy" />
            <div class="min-w-0">
              <p class="font-display text-3xl uppercase leading-none tracking-wide text-paper">Adam Watson</p>
              <p class="mt-1.5 font-mono text-[0.6rem] uppercase tracking-widest text-sage">Legal consultant · Independent candidate · Ex-ASIO Negotiator</p>
            </div>
          </div>
          <p class="mt-5 font-serif leading-relaxed text-muted">
            Working on various strata disputes, helping local kids with criminal matters, negotiating deals and buying into a property development company in Mackay.
          </p>
          <a href="mailto:adam@adamwatson.au" class="group mt-6 inline-flex items-center justify-between gap-3 rounded border border-sage/40 px-4 py-3 font-mono text-xs uppercase tracking-widest text-sage transition hover:bg-sage hover:text-ink">
            adam@adamwatson.au
            <span class="transition group-hover:translate-x-1">→</span>
          </a>
        </div>

        <div class="flex flex-col rounded-lg border border-gold/30 bg-surface p-6">
          <div class="flex items-center gap-4">
            <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/afsa_move/kosta_head.jpg" alt="Kosta Kondratenko" class="h-16 w-16 shrink-0 rounded-full border border-gold/40 object-cover" loading="lazy" />
            <div class="min-w-0">
              <p class="font-display text-3xl uppercase leading-none tracking-wide text-paper">Kosta Kondratenko</p>
              <p class="mt-1.5 font-mono text-[0.6rem] uppercase tracking-widest text-gold">Adam’s assistant · Journalist, Sunlight.Quest</p>
            </div>
          </div>
          <p class="mt-5 font-serif leading-relaxed text-muted">
            Adam’s assistant and journalist for Sunlight.Quest — dishing you up the latest dirt and political intrigue, reporting on said cases.
          </p>
          <a href="mailto:kostakondratenko77@yahoo.com" class="group mt-6 inline-flex items-center justify-between gap-3 rounded border border-gold/40 px-4 py-3 font-mono text-xs uppercase tracking-widest text-gold transition hover:bg-gold hover:text-ink">
            kostakondratenko77@yahoo.com
            <span class="transition group-hover:translate-x-1">→</span>
          </a>
        </div>
      </div>

      <p class="mt-8 border-t border-line pt-6 font-mono text-xs leading-relaxed text-muted">
        An initial enquiry doesn’t create a retainer and nothing on this page is legal advice for your situation. If you’re near a filing or limitation date, say so in the first line — those get read first.
      </p>
    </div>
  </div>
</section>

<!-- ══ FOOTER ══ -->
<footer class="border-t border-paper/[0.05] px-5 md:px-10 py-8 max-w-6xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-4">
    <div class="font-display text-xl tracking-widest text-paper/18">SUNLIGHT<span class="text-dim">.QUEST</span></div>
    <div class="text-[0.52rem] tracking-[0.14em] uppercase text-paper/10 text-center">© 2026 Sunlight.Quest — Investigative Journalism — Gold Coast, QLD</div>
    <div class="flex gap-4 flex-wrap justify-center">
        <a href="/" class="text-[0.52rem] tracking-[0.14em] uppercase text-paper/15 hover:text-paper/40 transition-colors">Episode 1</a>
        <a href="/episode-2" class="text-[0.52rem] tracking-[0.14em] uppercase text-paper/15 hover:text-paper/40 transition-colors">Episode 2</a>
        <a href="/episode-3" class="text-[0.52rem] tracking-[0.14em] uppercase text-paper/15 hover:text-paper/40 transition-colors">Episode 3</a>
        <a href="/episode-4" class="text-[0.52rem] tracking-[0.14em] uppercase text-paper/15 hover:text-paper/40 transition-colors">Episode 4</a>
        <a href="/episode-5" class="text-[0.52rem] tracking-[0.14em] uppercase text-paper/15 hover:text-paper/40 transition-colors">Episode 5</a>
        <a href="/episode-6" class="text-[0.52rem] tracking-[0.14em] uppercase text-paper/15 hover:text-paper/40 transition-colors">Episode 6</a>
        <a href="/episode-7" class="text-[0.52rem] tracking-[0.14em] uppercase text-paper/15 hover:text-paper/40 transition-colors">Episode 7</a>
        <a href="/episode-8" class="text-[0.52rem] tracking-[0.14em] uppercase text-gold/40 hover:text-gold transition-colors">Episode 8</a>
    </div>
</footer>

<script>
    var obs = new IntersectionObserver(function(entries){
        entries.forEach(function(e){ if(e.isIntersecting){ e.target.classList.add('in'); } });
    }, {threshold:0.12});
    document.querySelectorAll('.reveal').forEach(function(el){ obs.observe(el); });
</script>

</body>
</html>
