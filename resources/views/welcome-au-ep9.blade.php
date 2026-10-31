

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Sunlight.Quest — Episode 9</title>
    <meta property="og:type" content="website"/>
    <meta property="og:site_name" content="Sunlight.Quest"/>
    <meta property="og:title" content="Sunlight.Quest — Episode 9"/>
    <meta property="og:description" content="Sunlight.Quest — Investigative Vlog Series."/>
    <meta property="og:url" content="https://sunlight.quest/episode-9"/>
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
        <a href="/episode-8" class="hidden md:block text-[0.55rem] tracking-[0.2em] uppercase text-paper/35 hover:text-paper transition-colors border border-paper/15 hover:border-gold/50 px-3 py-1.5 transition-all">← Episode 8</a>
        <a href="/episode-8" title="Go to Episode 8" aria-label="Go to Episode 8" class="flex md:hidden items-center gap-1 px-2.5 h-8 border font-display text-[0.6rem] tracking-widest" style="border-color:rgba(201,138,16,0.5);color:#c98a10">‹ EP8</a>
        <span class="text-[0.52rem] tracking-[0.18em] uppercase border px-3 py-1.5 blink" style="border-color:rgba(201,138,16,0.6);color:#c98a10">⬤ EP.09</span>
        <a href="/episode-10" class="hidden md:block text-[0.55rem] tracking-[0.2em] uppercase text-paper/35 hover:text-paper transition-colors border border-paper/15 hover:border-gold/50 px-3 py-1.5 transition-all">Episode 10 →</a>
        <a href="/episode-10" title="Go to Episode 10" aria-label="Go to Episode 10" class="flex md:hidden items-center gap-1 px-2.5 h-8 border font-display text-[0.6rem] tracking-widest" style="border-color:rgba(201,138,16,0.5);color:#c98a10">EP10 ›</a>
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
      <p class="font-mono text-xs uppercase tracking-wider text-gold">Exhibit · The Closet Gay Double Crosser</p>
      <h2 class="font-display text-5xl uppercase text-paper md:text-7xl leading-none">
        Bodie Chalmers
      </h2>
      <p class="mt-2 font-display text-3xl uppercase text-hot md:text-4xl tracking-wide">
        The Arson Inbred Plastic Gangster of the Gold Coast
      </p>
      <p class="mt-4 font-serif text-2xl italic text-gold md:text-3xl leading-snug">
        Revisiting the Guy Who Firebombed a House Because He Saw a Website (This One)
      </p>
    </div>

    <div class="mt-10 space-y-8">
      <figure class="rounded-lg border border-line bg-surface overflow-hidden">
        <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/bodie_chalmers/bodie_inbred_full.jpg" alt="Bodie Chalmers" class="w-full h-auto object-contain max-h-[560px]" loading="lazy" />
        <figcaption class="border-t border-line px-4 py-3 font-mono text-xs uppercase tracking-wider text-muted">
          Exhibit · Bodie Chalmers — Gangster in the streets, freak in the sheets. Snitches on Sunlight.Quest to police
        </figcaption>
      </figure>
    </div>

    <!-- SHARE BLOCK -->
    <div class="mt-10 flex flex-col items-start gap-6 border-y border-line py-8 sm:flex-row sm:items-center sm:justify-between">
      <div>
        <p class="font-mono text-xs uppercase tracking-[0.22em] text-gold">Spread it</p>
        <h2 class="mt-2 font-display text-3xl uppercase leading-none text-paper md:text-4xl">Share this story</h2>
      </div>
      <div class="flex flex-wrap items-center gap-3">
        <a data-share="twitter" href="#" target="_blank" rel="noopener noreferrer" class="flex h-11 w-11 items-center justify-center rounded-full border border-line bg-surface text-paper transition hover:border-gold hover:text-gold" aria-label="Share on X">
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M18.9 2H22l-7.6 8.7L23.4 22h-7l-5.5-7.2L4.6 22H1.5l8.1-9.3L1 2h7.2l4.9 6.5L18.9 2Zm-1.2 18h1.9L7.4 4h-2l12.3 16Z"/></svg>
        </a>
        <a data-share="facebook" href="#" target="_blank" rel="noopener noreferrer" class="flex h-11 w-11 items-center justify-center rounded-full border border-line bg-surface text-paper transition hover:border-gold hover:text-gold" aria-label="Share on Facebook">
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M22 12a10 10 0 1 0-11.6 9.9v-7H7.9V12h2.5V9.8c0-2.5 1.5-3.9 3.7-3.9 1.1 0 2.2.2 2.2.2v2.4h-1.2c-1.2 0-1.6.8-1.6 1.5V12h2.7l-.4 2.9h-2.3v7A10 10 0 0 0 22 12Z"/></svg>
        </a>
        <a data-share="linkedin" href="#" target="_blank" rel="noopener noreferrer" class="flex h-11 w-11 items-center justify-center rounded-full border border-line bg-surface text-paper transition hover:border-gold hover:text-gold" aria-label="Share on LinkedIn">
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5ZM3 9h4v12H3V9Zm7 0h3.8v1.7h.05c.53-1 1.83-2.05 3.77-2.05C21.5 8.65 22 11 22 14.1V21h-4v-6.1c0-1.45-.03-3.3-2-3.3-2 0-2.3 1.57-2.3 3.2V21h-4V9Z"/></svg>
        </a>
        <button type="button" data-copy class="inline-flex h-11 items-center gap-2 rounded-full border border-line bg-surface px-4 font-mono text-xs uppercase tracking-wide text-paper transition hover:border-gold hover:text-gold">
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7 0l2-2a5 5 0 0 0-7-7l-1 1"/><path d="M14 11a5 5 0 0 0-7 0l-2 2a5 5 0 0 0 7 7l1-1"/></svg>
          <span data-copy-label>Copy link</span>
        </button>
      </div>
    </div>

    <div class="mt-10 space-y-6 font-serif text-lg leading-relaxed text-muted md:text-xl">
      <p>
        Mr. Watson met Bodie Chalmers - who was prancing around acting "gangsta" and Mr. Watson liked him - and helped him out with a charge he was facing (poking a gun/fake gun into somebody's ribs).
      </p>
      <p>
        Bodie betrayed Mr. Watson - however Mr. Watson had insurance and outsmarted the double crosser and the dirty copper that Albo had conspired with to destroy his life. Welcome to a Sunlight.Quest exclusive.
      </p>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 2 · THE INSURANCE / EYE-DETECT
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-12 md:py-16 lg:px-8">
  <div class="mx-auto max-w-4xl">
    <div class="border-t border-line pt-12">
      <p class="font-mono text-xs uppercase tracking-wider text-gold">01 · The Insurance</p>
      <h2 class="mt-4 font-display text-5xl uppercase text-paper md:text-7xl leading-none">The Eye-Detect Lie Detector Exam</h2>
      <p class="mt-3 font-serif text-2xl italic text-gold md:text-3xl">
        1/100 Credibility = Bullshit Cunt
      </p>
    </div>

    <div class="mt-10 space-y-6 font-serif text-base leading-relaxed text-muted md:text-lg">
      <p>
        At the start of the relationship Mr. Watson got yours truly to compose some questions to ask Bodie Chalmers in a lie detector exam to prove his fidelity and faithfulness in a relationship. He then sent Bodie Chalmers to the lie detector test to see if he's bullshit.
      </p>
      <p>
        Bodie Chalmers achieved the impossible of getting a 1/100 credibility score from EyeDetect - a feat accomplished by very few. Looking back at the engagement it was the smartest thing Mr. Watson did - it provided him the insurance necessary to survive the false accusation claim Bodie brought against Mr. Watson with the police with his accomplice Ebony and uncovered a conspiracy with the Prime Minister and local police to throw Mr. Watson under the bus - he was just too smart for all of them - oh the joy of entering Australian politics.
      </p>
      <p>
        Interesting side note: after the lie detector test started going viral some of Bodie's pawns called the EyeDetect guy and told him his test is bullshit - and the guy is seeking defamation against these romper stompers.
      </p>
    </div>

    <div class="mt-10 rounded-lg border border-line bg-surface overflow-hidden">
      <div class="border-b border-line px-4 py-3">
        <p class="font-mono text-xs uppercase tracking-wider text-gold">Exhibit · EyeDetect Report</p>
        <p class="mt-1 font-serif text-sm text-paper">1/100 credibility score</p>
      </div>
      <div class="bg-surface-2">
        <embed src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/2025.05.20-lie-detector-test-australia.pdf" type="application/pdf" class="w-full" style="height: 720px;" />
      </div>
      <div class="border-t border-line px-4 py-2 text-center">
        <a href="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/2025.05.20-lie-detector-test-australia.pdf" target="_blank" rel="noopener noreferrer" class="font-mono text-[10px] uppercase tracking-widest text-muted hover:text-gold transition-colors">
          Open PDF in new tab ↗
        </a>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 3 · THE ULTIMATE BETRAYAL
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-16 md:py-20 lg:px-8">
  <div class="mx-auto max-w-6xl">
    <div class="border-t border-line pt-12">
      <p class="font-mono text-xs uppercase tracking-wider text-gold">02 · The Ultimate Betrayal</p>
      <h2 class="mt-4 font-display text-5xl uppercase text-paper md:text-7xl leading-none">Bodie Goes to the Police</h2>
      <p class="mt-3 font-serif text-2xl italic text-gold md:text-3xl">
        Sexual False Accusation and the "White Lie"
      </p>
    </div>

    <div class="mt-10 grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-16">
      <div class="lg:col-span-7 space-y-6 font-serif text-base leading-relaxed text-muted md:text-lg">
        <p>
          After going to Mr. Watson's new rental in Hope Island Bodie brought along a friend named Ebony - another scraggly hoe who Mr. Watson didn't want at his house - and he was annoyed he even brought her.
        </p>
        <p>
          Bodie then started smashing up the rental leading to tens of thousands of dollars worth of damage (which I have to get from Mr. Watson so I can total it and add it to Bodie's total debt) - then he did the ultimate betrayal. He went to the police station with Ebony and made a story of sexual assault - the allegation was that he was in the bedroom - in the corner - watching as Mr. Watson was touching Ebony's pussy.
        </p>
        <p>
          The problem (besides the fact that Mr. Watson is gay - or bi-curious - as he says). False accusations are a huge problem and Bodie activated the "minor" panic that is common amongst setups - the police officer was in Albo's pocket - and he had told Bodie's mom Amanda Chalmers that the Prime Minister put him up to it - and Bodie's mom said she would release the tape for $10,000 - however you don't need to pay for dirt on Albo - there's so much dirt on Albo by every organized crime figure he's basically a walking public money cash machine dispensing the sucker tax payer's gains - it's all in the game.
        </p>
        <p>
          It was quite obvious when the malicious officer didn't even want to accept the lie detector as proof of how bodgy his case is - but when you combined that with the dick pics Bodie kept sending Mr. Watson that he showed the prosecutor the case was finished before it even took flight.
        </p>
        <p>
          By the way the "white lie" was that Mr. Watson knew Bodie since he was 17 and that he "groomed him" - this white lie was able to survive in the street for some time but not in the real world - as the DPP goes through phone records, pay receipts and determined that Bodie was full of shit.
        </p>
      </div>
      <div class="lg:col-span-5 space-y-6">
        <figure class="rounded-lg border border-line bg-surface overflow-hidden">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/bodie_chalmers/old_website_version.jpg" alt="The house where Bodie claims his friend Ebony was touched" class="w-full h-auto object-cover" loading="lazy" />
          <figcaption class="border-t border-line px-4 py-3 font-mono text-[10px] uppercase tracking-widest text-muted">
            Exhibit · The house where Bodie claims his friend Ebony was touched. By the way the photo on the laptop is Emma Jennings who used to work at Total Property Group and now works at Propell Property that Bodie was planning to make a porno with to send to Mr. Watson.
          </figcaption>
        </figure>
        <a href="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/screencapture-sunlight-quest-test-2025-08-09-13_00_06-compressed.pdf" target="_blank" rel="noopener noreferrer" class="group flex items-start gap-4 rounded-lg border border-line bg-surface p-5 transition hover:border-gold focus:outline-none focus-visible:ring-2 focus-visible:ring-gold">
          <span class="mt-0.5 shrink-0 rounded bg-hot px-2 py-1 font-mono text-[10px] font-medium uppercase tracking-wider text-paper">PDF</span>
          <span class="min-w-0">
            <span class="block font-serif font-semibold text-paper">Sunlight.Quest v1.0 archive</span>
            <span class="mt-1 block font-mono text-xs leading-relaxed text-muted">Full screencapture of the original site Bodie saw before the firebombing.</span>
            <span class="mt-3 inline-block font-mono text-xs uppercase text-gold transition group-hover:translate-x-1">Open →</span>
          </span>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 4 · CRIMINAL INJURIES COMPENSATION
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-16 md:py-20 lg:px-8">
  <div class="mx-auto max-w-6xl">
    <div class="border-t border-line pt-12">
      <p class="font-mono text-xs uppercase tracking-wider text-gold">03 · Easy Money</p>
      <h2 class="mt-4 font-display text-5xl uppercase text-paper md:text-7xl leading-none">Bodie Hits Up the QLD Police for Criminal Injuries Compensation</h2>
      <p class="mt-3 font-serif text-2xl italic text-gold md:text-3xl">
        $185,000 Rewarded for Making Fake Stories to Police — And Finds Himself a New Charge
      </p>
    </div>

    <div class="mt-10 space-y-6 font-serif text-base leading-relaxed text-muted md:text-lg max-w-4xl">
      <p>
        So get this - the sexual assault charge that was put on Mr. Watson that was dropped at first mention (because it had no merit) - exposed a huge flaw in the Criminal Injuries Compensation Scheme. You see people who get bashed or hurt can apply to the police to get a payment - and then the police chase the perpetrators for the money.
      </p>
      <p>
        Now in this particular case - Bodie positioned himself as the victim to this scheme - and the dimwits working over at the Criminal Injuries Compensation board didn't even have enough pro-active incentive to actually check if the sexual assault that he was claiming compensation as the victim - if the charge was even a conviction or dropped at first mention at Court.
      </p>
      <p>
        So now Bodie has been rewarded with $185,000 in sucker tax payer's funds for a supposed sexual assault that was dropped at first mention. Cha-ching. Easy money.
      </p>
      <p>
        The Attorney General is plugging up this hole as we speak - but Bodie had some ill gotten gains to have a great time with in the mean time.
      </p>
      <p>
        What's worse is that Bodie saw Mr. Watson outside the courthouse and laughed about how smart he was for destroying Mr. Watson's life... AND getting paid for it.
      </p>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 5 · BAR TEETH KNOCK OUT
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-16 md:py-20 lg:px-8">
  <div class="mx-auto max-w-6xl">
    <div class="border-t border-line pt-12">
      <p class="font-mono text-xs uppercase tracking-wider text-gold">04 · Bar Teeth Knock Out</p>
      <h2 class="mt-4 font-display text-5xl uppercase text-paper md:text-7xl leading-none">Bodie Tries to Defame Mr. Watson and FAILS</h2>
      <p class="mt-3 font-serif text-2xl italic text-gold md:text-3xl">
        And Police Miss His Warrants
      </p>
    </div>

    <div class="mt-10 grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-16">
      <div class="lg:col-span-7 space-y-6 font-serif text-base leading-relaxed text-muted md:text-lg">
        <p>
          Bodie and this other cornball James McDonald - who owes Adam Watson money went to a pub in Tweed Heads - and saw someone that knew Mr. Watson. Bodie approached him with James McDonald with the charge sheet and started screaming at the guy he had earlier seen talking to Mr. Watson.
        </p>
        <p>
          He started accusing the guy of hanging out with a pedophile and he had the QP-9 charge sheet that was leaked to him (it's now been suppressed but this is a big issue with the Underworld weaponizing charge sheets even when they're dropped to ruin people's lives).
        </p>
        <p>
          Unfortunately for Bodie the guy he approached knew the specifics of the case and started challenging Bodie on it - Bodie and James McDonald started making too much noise and once people realised what he was doing (trying to destroy an innocent man's life) the first jab came through and James McDonald's teeth went flying.
        </p>
        <p>
          Bodie immediately ran to the police like a bitch and started snitching - and the guy who confiscated James McDonald's teeth now has charges - however what was interesting was that the police officer who took Bodie's statement failed to check his outstanding warrants in QLD - and Bodie really should have been charged and remanded in custody.
        </p>
        <p>
          By the way not only has the malicious police officer in Albo's pocket been fired - but police officers accessing charge sheets for the Underworld is being actioned and looked at very thorougly by the DPP - you have to enter your badge number to access a charge sheet - and if you don't have a case linked to the person you're accessing a charge sheet for it's bye-bye!
        </p>
      </div>
      <div class="lg:col-span-5 space-y-6">
        <figure class="border-l-2 border-hot bg-surface/60 py-5 pl-5 pr-4">
          <blockquote class="font-serif text-xl italic leading-snug text-paper">
            “Why are you hanging out with the pedophile!”
          </blockquote>
          <figcaption class="mt-3 font-mono text-[10px] uppercase tracking-wide text-gold">
            Bodie Chalmers
          </figcaption>
        </figure>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════════
     SECTION · PAPERWORK / EXCLUSIVE LEAK
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-16 md:py-20 lg:px-8">
  <div class="mx-auto max-w-4xl">
    <div class="border-t border-line pt-12">
      <p class="font-mono text-xs uppercase tracking-wider text-gold">Paperwork</p>
      <h2 class="mt-4 font-display text-5xl uppercase text-paper md:text-7xl leading-none">Sunlight.Quest Exclusive Leak</h2>
    </div>

    <div class="mt-10 grid gap-6 sm:grid-cols-2">
      <figure class="rounded-lg border border-line bg-surface overflow-hidden">
        <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/bodie_chalmers/IMG-20250610-WA0002.jpg" alt="Paperwork leak" class="w-full h-auto object-cover" loading="lazy" />
        <figcaption class="border-t border-line px-4 py-3 font-mono text-[10px] uppercase tracking-widest text-muted">
          Exhibit · Armed burglary / Child Protection Unit paperwork
        </figcaption>
      </figure>

      <a href="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/bodie_chalmers/bodie_paperwork_highlight.pdf" target="_blank" rel="noopener noreferrer" class="group flex flex-col rounded-lg border border-line bg-surface overflow-hidden transition hover:border-gold focus:outline-none focus-visible:ring-2 focus-visible:ring-gold">
        <div class="flex flex-1 items-center justify-center bg-surface-2 p-10">
          <span class="rounded bg-hot px-3 py-1.5 font-mono text-xs font-medium uppercase tracking-wider text-paper">PDF</span>
        </div>
        <div class="border-t border-line px-4 py-4">
          <span class="block font-serif font-semibold text-paper">Bodie paperwork highlight</span>
          <span class="mt-2 block font-mono text-[10px] uppercase tracking-widest text-muted leading-relaxed">
            Why did you rob Elijah Headley Bodie? Ganging up to steal from a girl. That's low bro - but that's the Bodie Chalmers gang for you.
          </span>
          <span class="mt-3 inline-block font-mono text-xs uppercase text-gold transition group-hover:translate-x-1">Open →</span>
        </div>
      </a>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 6 · TRIGGERED / FIREBOMBING
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-16 md:py-20 lg:px-8">
  <div class="mx-auto max-w-6xl">
    <div class="border-t border-line pt-12">
      <p class="font-mono text-xs uppercase tracking-wider text-gold">05 · Triggered!</p>
      <h2 class="mt-4 font-display text-5xl uppercase text-paper md:text-7xl leading-none">Bodie Becomes a Literal Faggot and Burns Down the House</h2>
      <p class="mt-3 font-serif text-2xl italic text-gold md:text-3xl">
        Up in Flames
      </p>
    </div>

    <!-- CGU Insurance at top -->
    <div class="mt-8 flex flex-wrap items-center gap-4">
      <span class="flex h-16 min-w-[14rem] items-center justify-center rounded bg-paper px-6">
        <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/bodie_chalmers/cgu-logo-horizontal-navy-green.png" alt="CGU Insurance" class="h-10 w-auto object-contain" loading="lazy" />
      </span>
      <p class="font-mono text-[10px] uppercase tracking-widest text-muted">Insurer refused claim — “inciting hate”</p>
    </div>

    <div class="mt-10 grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-16">
      <div class="lg:col-span-7 space-y-6 font-serif text-base leading-relaxed text-muted md:text-lg">
        <p>
          So v1.0 of Sunlight.Quest went viral - and it had a section on Bodie Chalmers with a headline very similar to this one - playing on his false accusation calling him "The Loverboy That Claims He was 'Touched'" - the scheming, inbred (and he is inbred), closeted plastic gangster of the Gold Coast.
        </p>
        <p>
          Anyway he sees the website going around and has a spaz attack - and goes to his Yakuza connections and pays $150,000 for them to firebomb Mr. Watson's mom's house. Big mistake - considering Mr. Watson is ex-ASIO - if Bodie wasn't bringing enough heat on to his Yakuza mates - he gets them embroiled in a firebombing job to bring down their entire operation.
        </p>
        <p>
          The firebombing hit was planned by a Yakuza boss staying in Hope Island - and he eventually had to run for cover to Cambodie or some country with a non-extradition treaty with Australia - he'll get his just desserts. He talked to Mr. Watson on the phone - telling him that his mother only has a few years left to live so who cares - nice way to make your predicament worse.
        </p>
        <p>
          What's interesting about the firebombing is the words 'Gina Rinehart is Next' written on the fence and a copy of <a href="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/screencapture-sunlight-quest-test-2025-08-09-13_00_06-compressed.pdf" target="_blank" rel="noopener noreferrer" class="text-gold underline hover:text-paper">v1.0 of this website</a> left in the letterbox. His obsession with Rinehart is showing (all though many people in Australia are obsessed with Rinehart let's be honest).
        </p>
        <p>
          A note on corporate responsibility - GCU Insurance had the house insured and refused to honour the insurance because the website was 'inciting hate' - but the headline was literally a description of what Bodie Chalmers is - I'll need to get in contact with GCU Insurance about this story - in due time.
        </p>
      </div>
      <div class="lg:col-span-5 space-y-6">
        <figure class="rounded-lg border border-line bg-surface overflow-hidden">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/bodie_chalmers/gina_rinehart_next_small.jpg" alt="Gina Rinehart is Next — fire illustration" class="w-full h-auto object-cover" loading="lazy" />
          <figcaption class="border-t border-line px-4 py-3 font-mono text-[10px] uppercase tracking-widest text-muted">
            Exhibit · “Gina Rinehart is Next” left at the scene
          </figcaption>
        </figure>
        <a href="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/screencapture-sunlight-quest-test-2025-08-09-13_00_06-compressed.pdf" target="_blank" rel="noopener noreferrer" class="group flex items-start gap-4 rounded-lg border border-line bg-surface p-5 transition hover:border-gold focus:outline-none focus-visible:ring-2 focus-visible:ring-gold">
          <span class="mt-0.5 shrink-0 rounded bg-hot px-2 py-1 font-mono text-[10px] font-medium uppercase tracking-wider text-paper">PDF</span>
          <span class="min-w-0">
            <span class="block font-serif font-semibold text-paper">Sunlight.Quest v1.0 archive</span>
            <span class="mt-1 block font-mono text-xs leading-relaxed text-muted">The version Bodie saw — left in the letterbox with “Gina Rinehart is Next”.</span>
            <span class="mt-3 inline-block font-mono text-xs uppercase text-gold transition group-hover:translate-x-1">Open →</span>
          </span>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 7 · TOO MUCH CRIME
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-16 md:py-20 lg:px-8">
  <div class="mx-auto max-w-6xl">
    <div class="border-t border-line pt-12">
      <p class="font-mono text-xs uppercase tracking-wider text-gold">06 · Too Much</p>
      <h2 class="mt-4 font-display text-5xl uppercase text-paper md:text-7xl leading-none">So Much More Crime</h2>
      <p class="mt-3 font-serif text-2xl italic text-gold md:text-3xl">
        Worth a Mention
      </p>
    </div>

    <div class="mt-10 grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-16 lg:items-start">
      <div class="lg:col-span-7 space-y-6 font-serif text-base leading-relaxed text-muted md:text-lg">
        <p>
          Bodie Chalmer's crime spree is so extensive having a separate section for each crime is getting too much so I'll condense these. Firstly he double crossed the Yakuza with a $25 million drug shipment they fronted him - he called Mr. Watson and told him he lost the van with the drugs - and asked him to negotiate with the Yakuza - that's not how it works - and he didn't lose the van he just parked it up the road.
        </p>
        <p>
          He also got access to Mr. Watson's phone and setup a direct debit from his account to pay his landlord - so he owes that money - apparently the landlord is a sex trafficker according to Bodie (seems fitting company for Bodie Chalmers).
        </p>
        <p>
          Then when Mr. Watson was staying at the Meriton Bodie called him to let him know that he knew what room number he was in and that he could get to him and hurt him - bad move. The girl he had on the inside in Meriton (employee) that accessed Mr. Watson's room number - the computer system keeps a log of who accessed what - she was quickly identified and fired - and probably added to a blacklist. Another victim of Bodie Chalmer's sway.
        </p>
        <p>
          And then there was the lottery win from Adrian Portelli's lottery - my mom called psychics and I'm not a big fan of gambling but I guess people do win something with that Portelli lottery. Mr. Watson won - and the lottery sent him an email asking for his bank deposit details to get the win - Bodie had access to Mr. Watson's phone and replied back with his bank deposit details - Mr. Portelli is working with the lottery commission to fix this fraud and get the money back.
        </p>
      </div>
      <div class="lg:col-span-5">
        <figure class="rounded-lg border border-line bg-surface overflow-hidden lg:sticky lg:top-28">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/bodie_chalmers/meriton_access.jpg" alt="Meriton access — Bodie saying he can get to you and hurt you" class="w-full h-auto object-cover" loading="lazy" />
          <figcaption class="border-t border-line px-4 py-3 font-mono text-[10px] uppercase tracking-widest text-muted">
            Exhibit · Meriton — “I can get to you and hurt you”
          </figcaption>
        </figure>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 8 · HOPE RINEHART
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-16 md:py-20 lg:px-8">
  <div class="mx-auto max-w-6xl">
    <div class="border-t border-line pt-12">
      <p class="font-mono text-xs uppercase tracking-wider text-gold">07 · Mr. Chalmers Turns on the Charm</p>
      <h2 class="mt-4 font-display text-5xl uppercase text-paper md:text-7xl leading-none">Hope Rinehart Issues Restraining Order</h2>
      <p class="mt-3 font-serif text-2xl italic text-gold md:text-3xl">
        Bodie's Big Cock
      </p>
    </div>

    <div class="mt-10 grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-16">
      <div class="lg:col-span-7 space-y-6 font-serif text-base leading-relaxed text-muted md:text-lg">
        <p>
          After pestering Hancock Prospecting Bodie Chalmers decided to try his luck with Hope Rinehart. The first thing he did was tell Hope that Mr. Watson is a pedophile (that's Bodie's standard introduction now - his identity completely revolves around Mr. Watson being a pedophile or reminding people he had a relationship with him) - and then suggested to Hope that she hook up with him to make Mr. Watson jealous.
        </p>
        <p>
          By the way a note on the 'make Adam jealous' angle that Bodie got on - you have to understand the type of person you're dealing with. Bodie drove up to Adam's house and had sex with some girl in the car outside so Adam could hear to hurt him - that's the kind of animal you're dealing with.
        </p>
        <p>
          In either case Hope Rinehart called the police and asked her lawyer to issue him a letter requesting he cease and desist. When the police came to see him he told them the lawyer's letter and everything she did is because she wants him.
        </p>
      </div>
      <div class="lg:col-span-5 space-y-6">
        <figure class="rounded-lg border border-line bg-surface overflow-hidden">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/bodie_chalmers/hope_rinehart.avif" alt="Hope Rinehart" class="w-full h-auto object-cover" loading="lazy" />
          <figcaption class="border-t border-line px-4 py-3 font-mono text-[10px] uppercase tracking-widest text-muted">
            Exhibit · Hope Rinehart
          </figcaption>
        </figure>
        <figure class="border-l-2 border-hot bg-surface/60 py-5 pl-5 pr-4">
          <blockquote class="font-serif text-xl italic leading-snug text-paper">
            “She just wants my big cock!”
          </blockquote>
          <figcaption class="mt-3 font-mono text-[10px] uppercase tracking-wide text-gold">
            Bodie Chalmers
            <span class="mt-1 block normal-case tracking-normal text-muted">to the police officer who came to see him about Hope Rinehart's complaint</span>
          </figcaption>
        </figure>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 9 · ORACLE EAST GANG BASHING
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-16 md:py-20 lg:px-8">
  <div class="mx-auto max-w-6xl">
    <div class="border-t border-line pt-12">
      <p class="font-mono text-xs uppercase tracking-wider text-gold">08 · Bodie Seals His Fate</p>
      <h2 class="mt-4 font-display text-5xl uppercase text-paper md:text-7xl leading-none">The Oracle East Gang Bashing of Yours Truly</h2>
      <p class="mt-3 font-serif text-2xl italic text-gold md:text-3xl">
        An Entire Squad Gets Ripped Out
      </p>
    </div>

    <div class="mt-10 grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-16 lg:items-start">
      <div class="lg:col-span-7 space-y-6 font-serif text-base leading-relaxed text-muted md:text-lg">
        <p>
          So Bodie led a gang attack to bash me at Oracle East hotel. It was 6 strangers - and I had only received one inbound call from him before this - I don't talk to weird cunts like him who climb up cranes to profess their love to other dudes.
        </p>
        <p>
          Anyway Bodie and his gang approach me while I'm listening to music going for a walk and get star struck and want an autograph because he had seen my viral video from 7 months back (on Episode 1 of Sunlight.Quest) - I walk away from them and they follow me to a bar - then from the bar I walk away and they follow me to Oracle East - I walk into the hotel and try to escape them - they follow - I run into a toilet but I don't shut the door in time and they assault me like dogs - 6 on 1 - for no fucking reason - that's how it happens unfortunately.
        </p>
        <p>
          The one thing I remember is one of them saying "Make a video cunt!" - and another guy grabbing my jumper from the floor - that was their prize to show they're the big dogs - probably wore it thinking they were me.
        </p>
        <p>
          So a few things - since someone on the street said "I heard you got bashed" - yes it's true - and I was screaming like a little girl saying "I didn't do anything to you." You know what else I heard? All 6 of these clowns lost their jobs - they were working at Bunnings and the CCTV footage was extracted and it's bye-bye - I want to thank Mr. Watson for doing that - and it restored my faith in humanity that every workplace was disgusted by their behaviour - so that's 5 more lives Bodie ruined - including mine.
        </p>
        <p>
          Also a note on the police - I got a text message from the police asking me to report to the 'Child Protection Unit' - when my head was getting bashed in I didn't think the child needed the protection. It was placed on the desk of sworn member Aaron Barker who told Bodie and his gang that I deserved to get bashed because he had an erection over my video as well - the problem is Bodie brought R J along to paint him as the victim - and R J recorded Aaron Barker even though he was a registered police informant and got all kinds of goodies from the police (the police really thought he wouldn't double cross them) - the call was extracted by ASIO after he taunted Mr. Watson with the recording and Aaron Barker and the whole Child Protection Unit got ripped out the wall - bye-bye!
        </p>
        <p>
          Sergeant Wilkinson told me if I make videos (he visited me as a smokescreen after I informed Daniel Purdie the police minister of their bullshit investigation that didn't even subpeona the CCTV from the strata of the hall leading to the toilets) - that this is what happens - what he doesn't understand is that I'll just make a video of him saying I shouldn't make videos.
        </p>
      </div>
      <div class="lg:col-span-5 space-y-6">
        <figure class="rounded-lg border border-line bg-surface overflow-hidden">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/bodie_chalmers/followed_bashed_kosta.jpg" alt="Followed and bashed at Oracle East" class="w-full h-auto object-cover" loading="lazy" />
          <figcaption class="border-t border-line px-4 py-3 font-mono text-[10px] uppercase tracking-widest text-muted">
            Exhibit · You've sealed your fate Bodie — how long will the police protect you now that all the cases you've brought them are going to fall apart when the defendant's lawyers get access to that lie detector test?
          </figcaption>
        </figure>
      </div>
    </div>

    <!-- Attorney General review CTA -->
    <div class="mt-10 max-w-3xl">
      <a href="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/oracle_assault/request_for_review_of_assault.pdf" target="_blank" rel="noopener noreferrer" class="group flex items-start gap-4 rounded-lg border border-line bg-surface p-5 transition hover:border-gold focus:outline-none focus-visible:ring-2 focus-visible:ring-gold">
        <span class="mt-0.5 shrink-0 rounded bg-hot px-2 py-1 font-mono text-[10px] font-medium uppercase tracking-wider text-paper">PDF</span>
        <span class="min-w-0">
          <span class="block font-serif font-semibold text-paper">Request to Attorney General Deb Frecklington for Review of Case</span>
          <span class="mt-1 block font-mono text-xs leading-relaxed text-muted">Formal request for review of the Oracle East assault.</span>
          <span class="mt-3 inline-block font-mono text-xs uppercase text-gold transition group-hover:translate-x-1">Open →</span>
        </span>
      </a>
    </div>

    <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2 max-w-4xl">
      <figure class="border-l-2 border-hot bg-surface/60 py-5 pl-5 pr-4">
        <blockquote class="font-serif text-lg italic leading-snug text-paper">
          “If you make videos this is what will happen”
        </blockquote>
        <figcaption class="mt-3 font-mono text-[10px] uppercase tracking-wide text-gold">
          Detective Sergeant Wilkinson
        </figcaption>
      </figure>
      <figure class="border-l-2 border-hot bg-surface/60 py-5 pl-5 pr-4">
        <blockquote class="font-serif text-lg italic leading-snug text-paper">
          “Make a video cunt!”
        </blockquote>
        <figcaption class="mt-3 font-mono text-[10px] uppercase tracking-wide text-gold">
          One of the guys who assaulted me 6 on 1 during the assault
        </figcaption>
      </figure>
    </div>

    <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2">
      <figure class="rounded-lg border border-line bg-surface overflow-hidden">
        <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/r+j/gc_child_protection_unit.jpg" alt="Child Protection Unit email" class="w-full h-auto object-contain" loading="lazy" />
        <figcaption class="border-t border-line px-4 py-3 font-mono text-[10px] uppercase tracking-widest text-muted">
          Exhibit · 6 on 1 bashing — when do the adults get the protection? Human protection unit?
        </figcaption>
      </figure>
      <figure class="rounded-lg border border-line bg-surface overflow-hidden">
        <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/bodie_chalmers/rj_snitching_police.jpg" alt="R J snitching on the police" class="w-full h-auto object-contain" loading="lazy" />
        <figcaption class="border-t border-line px-4 py-3 font-mono text-[10px] uppercase tracking-widest text-muted">
          Exhibit · snitch snitching on the police he snitching to
        </figcaption>
      </figure>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 10 · CENTRELINK
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-16 md:py-20 lg:px-8">
  <div class="mx-auto max-w-6xl">
    <div class="border-t border-line pt-12">
      <p class="font-mono text-xs uppercase tracking-wider text-gold">09 · Centrelink Domestic Violence</p>
      <h2 class="mt-4 font-display text-5xl uppercase text-paper md:text-7xl leading-none">Bodie's And His Mom's Next Scheme</h2>
      <p class="mt-3 font-serif text-2xl italic text-gold md:text-3xl">
        AFP Referral
      </p>
    </div>

    <!-- Agencies involved -->
    <div class="mt-10 border-b border-line pb-8">
      <p class="font-mono text-xs uppercase tracking-wider text-gold">Agencies involved</p>
      <div class="mt-5 flex flex-wrap items-center gap-4">
        <span class="flex h-16 min-w-[11rem] items-center justify-center rounded bg-paper px-5">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/bodie_chalmers/centrelink_logo.svg" alt="Centrelink" class="h-9 w-auto object-contain" loading="lazy" />
        </span>
        <span class="text-paper/30">×</span>
        <span class="flex h-16 min-w-[11rem] items-center justify-center rounded bg-paper px-5">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/bodie_chalmers/afp_logo_1.png" alt="Australian Federal Police" class="h-9 w-auto object-contain" loading="lazy" />
        </span>
      </div>
    </div>

    <div class="mt-10 space-y-6 font-serif text-base leading-relaxed text-muted md:text-lg max-w-4xl">
      <p>
        So Bodie's next scheme was going with his mom to Centrelink and applying for the Centrelink Domestic Violence payment - which is ironic since he was the one who physically assaulted Mr. Watson in their relationship before stealing his dog.
      </p>
      <p>
        The "white lie" that he had spread to the street - that Mr. Watson had groomed him from the age of 17 - or that he had known Mr. Watson for over a year didn't fly with Centrelink. The AFP was able to get access to the transcript of the malicious charge brought by the dirty copper in Albo's pocket - and more importantly they subpeonaed the phone records - which proved that Bodie had no contact with Mr. Watson during the period he said he did - and he picked himself up another fraud charge and he's going to have to give the $18,000 back to Centrelink if he ever gets it at all.
      </p>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 11 · OFFICEWORKS SPLAT / ATTEMPTED MURDER
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-16 md:py-20 lg:px-8">
  <div class="mx-auto max-w-6xl">
    <div class="border-t border-line pt-12">
      <p class="font-mono text-xs uppercase tracking-wider text-gold">10 · Officeworks Splat</p>
      <h2 class="mt-4 font-display text-5xl uppercase text-paper md:text-7xl leading-none">The Attempted Murder Charge</h2>
      <p class="mt-3 font-serif text-2xl italic text-gold md:text-3xl">
        Wheelchair Attempt
      </p>
    </div>

    <div class="mt-10 grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-16">
      <div class="lg:col-span-7 space-y-6 font-serif text-base leading-relaxed text-muted md:text-lg">
        <p>
          So Bodie's next plan of obsession - in dealing with his sexuality - was to try to get Mr. Watson run over and put him in a wheelchair... just because. The ultimate spiteful little faggot has risen from within Bodie and is uncontained. He engaged some dude who works for some random solar company - I was actually on the phone with Mr. Watson when this car ran straight into him.
        </p>
        <p>
          Luckily the Officeworks CCTV picked it up and Adam was actually able to take a photo which I'm including here. The person was placed in remand without bail and they found text messages with Bodie Chalmers with the "I want to put him a wheelchair" text message.
        </p>
        <p>
          You'd think Bodie would be the one held on remand without bail but for some reason he just keeps walking around free as a bird (wink, wink snitching on the whole Yakuza gang and the entire Gold Coast underworld is a lucrative endeavour).
        </p>
      </div>
      <div class="lg:col-span-5 space-y-6">
        <figure class="rounded-lg border border-line bg-surface overflow-hidden">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/bodie_chalmers/IMG-20251223-WA0006.jpg" alt="Guy Bodie sent to run over Adam Watson" class="w-full h-auto object-cover" loading="lazy" />
          <figcaption class="border-t border-line px-4 py-3 font-mono text-[10px] uppercase tracking-widest text-muted">
            Exhibit · The guy Bodie sent to run over Adam Watson
          </figcaption>
        </figure>
        <figure class="border-l-2 border-hot bg-surface/60 py-5 pl-5 pr-4">
          <blockquote class="font-serif text-lg italic leading-snug text-paper">
            “Stop! Stop!”
          </blockquote>
          <figcaption class="mt-3 font-mono text-[10px] uppercase tracking-wide text-gold">
            Mr. Watson
            <span class="mt-1 block normal-case tracking-normal text-muted">on the phone as the car drove towards him</span>
          </figcaption>
        </figure>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 12 · THE SECRET COMES OUT / PRINTER
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-16 md:py-20 lg:px-8">
  <div class="mx-auto max-w-6xl">
    <div class="border-t border-line pt-12">
      <p class="font-mono text-xs uppercase tracking-wider text-gold">11 · The Secret Comes Out</p>
      <h2 class="mt-4 font-display text-5xl uppercase text-paper md:text-7xl leading-none">Printer Damage</h2>
      <p class="mt-3 font-serif text-2xl italic text-gold md:text-3xl">
        The Cover Girlfriend Finds Out
      </p>
    </div>

    <div class="mt-10 grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-16">
      <div class="lg:col-span-7 space-y-6 font-serif text-base leading-relaxed text-muted md:text-lg">
        <p>
          After Bodie visited Mr. Watson - the guy he was seeing on the side and made Mr. Watson pay for the taxi - Bodie's girlfriend rang. Mr. Watson grabbed the phone and said "Who's this?"
        </p>
        <p>
          The girlfriend replied "I'm Bodie's girlfriend!"
        </p>
        <p>
          Mr. Watson said "Well I'm Bodie's boyfriend!"
        </p>
        <p>
          This led to Bodie having a spaz attack and breaking Mr. Watson's printer - that was a $1,900 printer and Mr. Watson uses Officeworks self serve ever since and complains every time that it steals his money (to the point I penalised Officeworks by taking a pair of headphones that got me a stealing charge that I'll be fighting).
        </p>
        <p>
          Bodie also tried to be a tough cunt and told Mr. Watson to call Mrs. Rinehart and get some money from her - he tried to do a plastic gangster kick and Mr. Watson broke this guy's arm like a twig.
        </p>
        <p>
          Just a reminder - if you're going to try to be the top in a gay relationship make sure you can fight - oh and the $1,900 printer is getting added to his debt.
        </p>
        <p>
          By the way this is common with closet homosexuals like Mr. Chalmers who play both sides of the fence - right now he's trying to get his asian girlfriend pregnant so he can prove to his friends that he's not gay - here's the asian girlfriend's car so if you see her give her this website
        </p>
      </div>
      <div class="lg:col-span-5 space-y-6">
        <figure class="rounded-lg border border-line bg-surface overflow-hidden">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/bodie_chalmers/printer_damage.jpeg" alt="Printer damage — Bodie's handiwork" class="w-full h-auto object-cover" loading="lazy" />
          <figcaption class="border-t border-line px-4 py-3 font-mono text-[10px] uppercase tracking-widest text-muted">
            Exhibit · Bodie's Handiwork
          </figcaption>
        </figure>
        <figure class="rounded-lg border border-line bg-surface overflow-hidden">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/bodie_chalmers/honda_jazz.jpeg" alt="Asian girlfriend's Honda Jazz" class="w-full h-auto object-cover" loading="lazy" />
          <figcaption class="border-t border-line px-4 py-3 font-mono text-[10px] uppercase tracking-widest text-muted">
            Exhibit · Inside is Bodie's asian girlfriend who he is going to use as a cover for his gayness to build a double life
          </figcaption>
        </figure>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 13 · OPTUS / SOCIAL ENGINEER
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-16 md:py-20 lg:px-8">
  <div class="mx-auto max-w-6xl">
    <div class="border-t border-line pt-12">
      <p class="font-mono text-xs uppercase tracking-wider text-gold">12 · The Social Engineer</p>
      <h2 class="mt-4 font-display text-5xl uppercase text-paper md:text-7xl leading-none">Security Breach and the $2,500 Disconnection Fee</h2>
      <p class="mt-3 font-serif text-2xl italic text-gold md:text-3xl">
        Optus Disconnection
      </p>
    </div>

    <!-- Agencies / companies involved strip -->
    <div class="mt-10 border-b border-line pb-8">
      <p class="font-mono text-xs uppercase tracking-wider text-gold">Companies involved</p>
      <div class="mt-5 flex flex-wrap items-center gap-4">
        <span class="flex h-16 min-w-[11rem] items-center justify-center rounded bg-paper px-5">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/optus_logo.png" alt="Optus" class="h-9 w-auto object-contain" loading="lazy" />
        </span>
        <span class="text-paper/30">×</span>
        <span class="flex h-16 min-w-[11rem] items-center justify-center rounded bg-paper px-5">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/bodie_chalmers/lebara-logo.png" alt="Lebara" class="h-9 w-auto object-contain" loading="lazy" />
        </span>
      </div>
    </div>

    <div class="mt-10 grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-16">
      <div class="lg:col-span-7 space-y-6 font-serif text-base leading-relaxed text-muted md:text-lg">
        <p>
          Bodie had another plan to ruin Mr. Watson's life. He walks in the Optus store at Pacific Fair and tells someone in his network named 'Pez' - who was working there - to turn off Mr. Watson's phone number and if not he would tell his dad he's gay (apparently Pez's dad watches him have sex with women to make sure to control his sexuality - which seems to be common with parents who feel the need to enforce heterosexuality).
        </p>
        <p>
          The fact that Optus employees even have the power to turn off people's mobile numbers is very disturbing - and is a similar concern to Episode 8 of Sunlight.Quest where Grason Kira ran to the Commonwealth Bank to turn off Mr. Watson's Commonwealth Bank account through his connection in Commonwealth Bank.
        </p>
        <p>
          It's a concern and should concern every Australian - Mr. Watson is a diabetic - and having his mobile number turned off could mean not getting access to medication - not to mention most banks require mobile number verification to access.
        </p>
        <p>
          And here's the real sting - after Mr. Watson got his mobile number turned off maliciously - Optus sent him a $2,500 disconnection fee. The Optus CEO was contacted, 'Pez' in Bodie's network is losing his job and catching a charge and I hope they plug this issue as soon as possible.
        </p>
        <p>
          Mr. Watson has switched to Lebara for his phone needs because of fears a random phone disconnection from a retail outlet will happen again - and Lebara doesn't have any retail outlets.
        </p>
      </div>
      <div class="lg:col-span-5 space-y-6">
        <figure class="border-l-2 border-hot bg-surface/60 py-5 pl-5 pr-4">
          <blockquote class="font-serif text-lg italic leading-snug text-paper">
            “I'll tell your dad you're gay if you don't turn off Adam's number!”
          </blockquote>
          <figcaption class="mt-3 font-mono text-[10px] uppercase tracking-wide text-gold">
            Bodie Chalmers
            <span class="mt-1 block normal-case tracking-normal text-muted">to 'Pez' at Optus Pacific Fair</span>
          </figcaption>
        </figure>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 14 · POLITICAL FALLOUT / JAMES ASHBY
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-16 md:py-20 lg:px-8">
  <div class="mx-auto max-w-6xl">
    <div class="border-t border-line pt-12">
      <p class="font-mono text-xs uppercase tracking-wider text-gold">13 · Political Fallout</p>
      <h2 class="mt-4 font-display text-5xl uppercase text-paper md:text-7xl leading-none">James Ashby Starts Sniffing Around</h2>
      <p class="mt-3 font-serif text-2xl italic text-gold md:text-3xl">
        And Rinehart Threatens to Pull Support
      </p>
    </div>

    <div class="mt-10 space-y-6 font-serif text-base leading-relaxed text-muted md:text-lg max-w-4xl">
      <p>
        When the sexual assault charge was first laid on Mr. Watson - the political class started to distance themselves. This is out of safety. The last thing you want is the media building some "Epstein conspiracy" narrative in the news. For example some in the political class like David Crisafulli would talk through their kids - lest a malicious journalist starts doing a smear piece. That's just smart politics.
      </p>
      <p>
        However it's what happens after a false accusation charge is dropped at first mention by the QLD Prosecution itself that the rats show their true faces. After a charge is dropped by the DPP all educated people move on with their lives - that's just how life works amongst educated people.
      </p>
      <p>
        But not James Ashby - the Party Director of Pauline Hanson's party. He knew the charge was dropped and yet he still called Bodie Chalmers to try to get dirt on Mr. Watson - which Mrs. Rinehart heard about - and is very upset with his behaviour. This is clearly malicious - all though I wouldn't put anything past Mr. Ashby.
      </p>
      <p>
        Before poking his nose to try to fish for dirt from Bodie Chalmers James Ashby might want to check his own backyard. He's out flanked and out maneuvered - Mrs. Rinehart's patronage is way more important to Pauline Hanson than James Ashby - and as far as making false allegations - it takes one to know one - he put false allegations of sexual misconduct towards Peter Slipper however Mr. Slipper has footage of James Ashby walking into the hot steamy shower voluntarily.
      </p>
      <p>
        Not only that but the farm he tried to steal by sending some Islander boys was a bad move - a bunch of islander boys saying they're going to kill a farmer unless he signs his land over to James Ashby is a bad move with how small video cameras are these days - and bugging Barnaby Joyce's office is also a criminal offense.
      </p>
      <p>
        (strawberry farmer - set strawberry farmer up - get two prostitutes to sit on his knee and take a photo show it to his wife and his wife - she said I'm leaving so you've got to sell the strawberry farm and business partner got first right - islander boys got sent James Ashby - made him sign the piece of paper) - his wife found out later it was a setup
      </p>
    </div>

    <div class="mt-10 grid grid-cols-1 gap-8 lg:grid-cols-2 lg:gap-12 max-w-5xl">
      <figure class="border-l-2 border-gold bg-surface/60 py-5 pl-5 pr-4">
        <blockquote class="font-serif text-xl italic leading-snug text-paper">
          “I wouldn't start with him. He's too smart for everyone!”
        </blockquote>
        <figcaption class="mt-3 font-mono text-[10px] uppercase tracking-wide text-gold">
          Bodie Chalmers
          <span class="mt-1 block normal-case tracking-normal text-muted">speaking to James Ashby who called to try to fish for dirt on Mr. Watson</span>
        </figcaption>
      </figure>
      <figure class="rounded-lg border border-line bg-surface overflow-hidden">
        <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/bodie_chalmers/james_ashby_fishing.jpg" alt="James Ashby fishing for dirt" class="w-full h-auto object-cover" loading="lazy" />
        <figcaption class="border-t border-line px-4 py-3 font-mono text-[10px] uppercase tracking-widest text-muted">
          Exhibit · James Ashby is looking for something
        </figcaption>
      </figure>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 15 · GAY HATE CRIME
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-16 md:py-20 lg:px-8">
  <div class="mx-auto max-w-6xl">
    <div class="border-t border-line pt-12">
      <p class="font-mono text-xs uppercase tracking-wider text-gold">14 · Gay Hate Crime</p>
      <h2 class="mt-4 font-display text-5xl uppercase text-paper md:text-7xl leading-none">Testicles Cut - Bad Boy Image</h2>
      <p class="mt-3 font-serif text-2xl italic text-gold md:text-3xl">
        28 Year — Bail Granted
      </p>
    </div>

    <div class="mt-10 grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-16">
      <div class="lg:col-span-7 space-y-6 font-serif text-base leading-relaxed text-muted md:text-lg">
        <p>
          In an effort to show Mr. Watson that he's a bad boy - Bodie Chalmers filmed a gay hate crime of his associate West Kira - the son of Grason Kira who is featured in episode 8 of this publication. Being involved in this crime will get him 10-20 years - in fact I'm looking for this footage as there's a bounty on it from the DPP of about $250,000.
        </p>
        <p>
          What's sad is that he showed Mr. Watson the footage thinking Mr. Watson would like it because he's made comments that he's into "bad boys". I don't think Bodie Chalmers understands what that means - and he's caught himself a huge sentence - and the asian gang that was there have all been filmed and now have a problem - not to mention Bodie is snitching on everybody on tape - those tapes go missing and end up in the wrong hands.
        </p>
      </div>
      <div class="lg:col-span-5 space-y-6">
        <figure class="rounded-lg border border-line bg-surface overflow-hidden">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/bodie_chalmers/testicle_cut.jpg" alt="Gay hate crime — testicle mutilation" class="w-full h-auto object-cover" loading="lazy" />
          <figcaption class="border-t border-line px-4 py-3 font-mono text-[10px] uppercase tracking-widest text-muted">
            Exhibit · Gay hate crime — filmed by Bodie Chalmers
          </figcaption>
        </figure>
        <figure class="border-l-2 border-hot bg-surface/60 py-5 pl-5 pr-4">
          <blockquote class="font-serif text-lg italic leading-snug text-paper">
            “Don't you like bad boys?”
          </blockquote>
          <figcaption class="mt-3 font-mono text-[10px] uppercase tracking-wide text-gold">
            Bodie Chalmers
            <span class="mt-1 block normal-case tracking-normal text-muted">showing Mr. Watson footage he recorded of West Kira mutilating a gay boy's testicles</span>
          </figcaption>
        </figure>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 16 · LICENSE NOMINATION
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-16 md:py-20 lg:px-8">
  <div class="mx-auto max-w-6xl">
    <div class="border-t border-line pt-12">
      <p class="font-mono text-xs uppercase tracking-wider text-gold">15 · License Nomination</p>
      <h2 class="mt-4 font-display text-5xl uppercase text-paper md:text-7xl leading-none">12 Speeding Fines — $6,558</h2>
      <p class="mt-3 font-serif text-2xl italic text-gold md:text-3xl">
        So Serious Even Judges Go To Jail
      </p>
    </div>

    <!-- Services NSW logo -->
    <div class="mt-8 flex flex-wrap items-center gap-4">
      <span class="flex h-16 min-w-[12rem] items-center justify-center rounded bg-paper px-5">
        <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/bodie_chalmers/services_nsw_logo.png" alt="Services NSW" class="h-10 w-auto object-contain" loading="lazy" />
      </span>
    </div>

    <div class="mt-10 grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-16">
      <div class="lg:col-span-7 space-y-6 font-serif text-base leading-relaxed text-muted md:text-lg">
        <p>
          In what is a scourge in Gold Coast at the moment - there is a big epidemic of people not only using fake driver's licenses to open accounts in other people's names etc. - but also nominating other people for speeding fines.
        </p>
        <p>
          This is a very serious offense - so serious in fact that a Judge went to jail for it. Mr. Watson received notification that he was elected for 12 speeding fines in the area of Tweed Heads for the value of $6,558. Mr. Watson won't know who had nominated him until he gets to Court as Services NSW has their own prosecution team - however we can guess who it was.
        </p>
        <p>
          This is a very serious crime - and in fact so serious that Judge Marcus Einfeld received a three-year jail sentence for nominating someone for a speeding fine - Bodie Chalmers is still out on parole though - you'd think if it's good enough to put a Judge in jail it'd be enough to put Mr. Chalmers in jail but not so.
        </p>
      </div>
      <div class="lg:col-span-5">
        <figure class="rounded-lg border border-line bg-surface overflow-hidden">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/bodie_chalmers/judge_einfeld_fine.jpg" alt="Judge Marcus Einfeld" class="w-full h-auto object-cover" loading="lazy" />
          <figcaption class="border-t border-line px-4 py-3 font-mono text-[10px] uppercase tracking-widest text-muted">
            Exhibit · You couldn't find $77 under the Couch?
          </figcaption>
        </figure>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 17 · BIRTH CERTIFICATE SETUP
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-16 md:py-20 lg:px-8">
  <div class="mx-auto max-w-6xl">
    <div class="border-t border-line pt-12">
      <p class="font-mono text-xs uppercase tracking-wider text-gold">16 · Birth Certificate Setup</p>
      <h2 class="mt-4 font-display text-5xl uppercase text-paper md:text-7xl leading-none">Exploiting Good People's Will</h2>
      <p class="mt-3 font-serif text-2xl italic text-gold md:text-3xl">
        Forced Confession at Knife Point
      </p>
    </div>

    <div class="mt-10 grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-16 lg:items-start">
      <div class="lg:col-span-7 space-y-6 font-serif text-base leading-relaxed text-muted md:text-lg">
        <p>
          Mr. Watson is a good member of the community (he helped me with some legal issues in town) - he helps young people with documents and things of that nature - and he was helping Bodie with some paperwork and had his birth certificate. Bodie called Mr. Watson and asked him if he could send someone to pick up his paperwork (birth certificate) from Mr. Watson's house.
        </p>
        <p>
          What awaited Mr. Watson however was far worse. Four people came to his home - they all had knives and entered the home with a voice recorder. They held a knife to Mr. Watson's neck - police were immediately called by neighbours. While police were on their way (apparently the Governor General gives police the power to kill however these guys weren't killed and instead were subdued with tear gas) - this crew of 4 dorks got a voice recorder and tried to get Adam to say "I raped Bodie Chalmers" - this is the thing that Bodie is so desperately trying to make happen - that he got raped.
        </p>
        <p>
          Mr. Watson gave them some sound legal advice - that this wouldn't work because the admission is made under duress - but they wouldn't listen - and eventually the tear gas was thrown through the window and they were arrested. Bodie - the person who planned this got bail once again.
        </p>
        <figure class="border-l-2 border-hot bg-surface/60 py-5 pl-5 pr-4">
          <blockquote class="font-serif text-xl italic leading-snug text-paper">
            “He's a homewrecker!”
          </blockquote>
          <figcaption class="mt-3 font-mono text-[10px] uppercase tracking-wide text-gold">
            Bodie Chalmers
            <span class="mt-1 block normal-case tracking-normal text-muted">on the phone to Hancock Prospecting after my email about James Ramsden</span>
          </figcaption>
        </figure>
      </div>
      <div class="lg:col-span-5">
        <figure class="rounded-lg border border-line bg-surface overflow-hidden">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/bodie_chalmers/say_you_raped.jpg" alt="Forced confession attempt" class="w-full h-auto object-cover" loading="lazy" />
          <figcaption class="border-t border-line px-4 py-3 font-mono text-[10px] uppercase tracking-widest text-muted">
            Exhibit · dumbasses
          </figcaption>
        </figure>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 18 · COERCIVE CONTROLLER
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-16 md:py-20 lg:px-8">
  <div class="mx-auto max-w-6xl">
    <div class="border-t border-line pt-12">
      <p class="font-mono text-xs uppercase tracking-wider text-gold">17 · Coercive Controller</p>
      <h2 class="mt-4 font-display text-5xl uppercase text-paper md:text-7xl leading-none">TEMU GPS, iPhone Tracking, Cash Control</h2>
      <p class="mt-3 font-serif text-2xl italic text-gold md:text-3xl">
        A Note on the Law
      </p>
    </div>

    <div class="mt-10 grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-16">
      <div class="lg:col-span-7 space-y-6 font-serif text-base leading-relaxed text-muted md:text-lg">
        <p>
          Coercive control is a criminal charge but it's important to understand how it manifests itself and why it was created. In the relationship between Bodie Chalmers and Mr. Watson - Bodie Chalmers is a little twig so it may be difficult to think that he is the coercive controller - and not only that but same sex relationships and the culture of QLD police may not understand this so here's my 2 cents.
        </p>
        <p>
          Firstly Bodie left a GPS tracker on Adam's car - he had left it under the petrol cap of the car - but was stupid enough to leave the petrol cap open. I call it Temu GPS - these little GPS trackers are easy to buy - and there are presidential issue scramblers that Mr. Watson would have to get his hands on (military issue) that scrambles their signal.
        </p>
        <p>
          Then there is the iPhone tracking - Mr. Watson went to his share my location to find out Bodie had put himself on - and had been tracking his phone for months - this is very disturbing for people who are victims of coercive control.
        </p>
        <p>
          Then I want to share another interesting interaction I had that showed me Bodie's obsession to coercively control Mr. Watson - I asked to borrow some money from Adam and he told me to meet him at Priceline and he could give me $20 - he withdrewe the $20 from the Chemist ($20 note) and Bodie was with him - Bodie grabbed the $20 note out of his hand and gave it to me - not letting Adam give me the money direct - this is the first sign of coercive financial control and behaviour like this is why coercive control has become a criminal charge.
        </p>
      </div>
      <div class="lg:col-span-5 space-y-6">
        <figure class="rounded-lg border border-line bg-surface overflow-hidden">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/bodie_chalmers/gps_tracking.jpg" alt="Temu GPS tracker" class="w-full h-auto object-cover" loading="lazy" />
          <figcaption class="border-t border-line px-4 py-3 font-mono text-[10px] uppercase tracking-widest text-muted">
            Exhibit · Temu GPS — left under the petrol cap
          </figcaption>
        </figure>
        <figure class="rounded-lg border border-line bg-surface overflow-hidden">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/bodie_chalmers/bodie_chlamers_cashmaster.jpg" alt="Bodie cash master" class="w-full h-auto object-cover" loading="lazy" />
          <figcaption class="border-t border-line px-4 py-3 font-mono text-[10px] uppercase tracking-widest text-muted">
            Exhibit · Bodie trying to control Adam's money like the cash master. I just need some McDonald's bro.
          </figcaption>
        </figure>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 19 · GYM BAN
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-16 md:py-20 lg:px-8">
  <div class="mx-auto max-w-6xl">
    <div class="border-t border-line pt-12">
      <p class="font-mono text-xs uppercase tracking-wider text-gold">18 · The Gym Ban</p>
      <h2 class="mt-4 font-display text-5xl uppercase text-paper md:text-7xl leading-none">The 4 on 1 Bathroom Bashing and EMF Brisbane Bans Mr. Watson</h2>
      <p class="mt-3 font-serif text-2xl italic text-gold md:text-3xl">
        False Accusations, Stigmatization and Assault
      </p>
    </div>

    <div class="mt-10 grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-16">
      <div class="lg:col-span-7 space-y-6 font-serif text-base leading-relaxed text-muted md:text-lg">
        <p>
          Mr. Watson attended the EMF Performance Centre gym in Robina - he had a good time there lifting weights and what not. One day he was in the swimming pool and went to the gym when he was approached by 4 people whom Bodie showed the QP-9 sexual assault charge sheet of his false accusation to - these 4 people accosted Mr. Watson in the bathroom and assaulted him - a person in the bathroom defending him and eventually received a charge.
        </p>
        <p>
          Then Bodie Chalmers went on the next attack - he went to EMF reception and showed them the QP-9 sexual assault charge sheet - despite the fact that it was illegally obtained and dropped at first mention - EMF made no due dilligence enquireis and just banned Mr. Watson - right after the bathroom attack. What's worse is that despite the fact that Mr. Watson was banned - EMF continued to charge him monthly fees - even engaging a debt collection agency (that has since run for cover after learning about what was going on).
        </p>
        <p>
          But it's not just EMF that is to blame - the Robina Town Centre Centre Management called EMF reception - and threatened to not renew their lease if they took action against the 4 boys that assaulted Mr. Watson in the bathroom - unlike the Grason Kira chapter of Sunlight.Quest - no action was taken by shopping centre management.
        </p>
      </div>
      <div class="lg:col-span-5">
        <figure class="rounded-lg border border-line bg-surface overflow-hidden">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/bodie_chalmers/emf_fitness_centre.jpg" alt="EMF Fitness Centre" class="w-full h-auto object-cover" loading="lazy" />
          <figcaption class="border-t border-line px-4 py-3 font-mono text-[10px] uppercase tracking-widest text-muted">
            Exhibit · EMF Performance Centre
          </figcaption>
        </figure>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 20 · COMPANY THEFT
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-16 md:py-20 lg:px-8">
  <div class="mx-auto max-w-6xl">
    <div class="border-t border-line pt-12">
      <p class="font-mono text-xs uppercase tracking-wider text-gold">19 · Company Theft</p>
      <h2 class="mt-4 font-display text-5xl uppercase text-paper md:text-7xl leading-none">ASIC Overdrive</h2>
      <p class="mt-3 font-serif text-2xl italic text-gold md:text-3xl">
        Commbank Group Security Fires Bodie's Network
      </p>
    </div>

    <div class="mt-8 flex flex-wrap items-center gap-4">
      <span class="flex h-16 min-w-[12rem] items-center justify-center rounded bg-paper px-5">
        <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/bodie_chalmers/asic_logo.png" alt="ASIC" class="h-10 w-auto object-contain" loading="lazy" />
      </span>
    </div>

    <div class="mt-10 space-y-6 font-serif text-base leading-relaxed text-muted md:text-lg max-w-4xl">
      <p>
        Mr. Watson has a lot of good boy points with Mrs. Rinehart - who was an investor in a company he started. Bodie Chalmers had other ideas - he found out about the company name and forged some ASIC documents to put himself on as the sharedholder of the company (the company name is Gold Coast Resources he's still on as the shareholder). Mr. Watson put a $450,000 GT car under the company - so once Bodie put the company under his name - if he stole the car he could just say he's a shareholder of the company.
      </p>
      <p>
        Then he went to the Commonwealth Bank in Robina and with the help of a girl in his network who was working in the bank he had his name added to the bank account of the company. Unfortunately for him (and her) Commonwealth Group Security was notified - that's her career in fiinance over forever - I'm very confident there's a centralised black list that banks keep about people that enable financial fraud.
      </p>
      <p>
        By the way ASIC is EXTREMELY slow in removing names of the compay share holdings that have been added fraudulently - my understanding is that if you look up the company now Bodie Chalmer's name is still on the company register.
      </p>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 21 · CENTRAL CEE THEORY + TECHNICALITY SNITCH
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-16 md:py-20 lg:px-8">
  <div class="mx-auto max-w-6xl">
    <div class="border-t border-line pt-12">
      <p class="font-mono text-xs uppercase tracking-wider text-gold">20 · Do You Agree?</p>
      <h2 class="mt-4 font-display text-5xl uppercase text-paper md:text-7xl leading-none">Central Cee Theory</h2>
    </div>

    <div class="mt-10 max-w-3xl">
      <figure class="border-l-2 border-gold bg-surface/60 py-8 pl-6 pr-5">
        <blockquote class="font-serif text-xl italic leading-relaxed text-paper md:text-2xl">
          “He's got a baby face, but he won't have a baby face forever. Boys with tattoos on their hand always cheat.”
        </blockquote>
      </figure>
    </div>

    <div class="mt-16 border-t border-line pt-12">
      <p class="font-mono text-xs uppercase tracking-wider text-gold">21 · The Technicality Snitch</p>
      <h2 class="mt-4 font-display text-5xl uppercase text-paper md:text-7xl leading-none">Snitch Alert</h2>
      <p class="mt-3 font-serif text-2xl italic text-gold md:text-3xl">
        Rolling with Yakuza, Running to Police Over a Website Banner
      </p>
    </div>

    <div class="mt-10 grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-16">
      <div class="lg:col-span-7 space-y-6 font-serif text-base leading-relaxed text-muted md:text-lg">
        <p>
          And now we introduce the 'technicality snitch' - which is what Bodie Chalmers is. He's rolling with the Yakuza (who he double crossed on a $25 million drug shipment) to sell to the Albanians instead of the Triads. He's leading gangs to bash me (which police are turning a blind eye to - I'm looking at you Aaron Barker who list his job)... and yet he's willilng to run to the police because of a website banner.
        </p>
        <p>
          To the QLD Police - little tip when harbouring these snitches - if there's a snitch out there with a 1/100 credibility score on EyeDetect you might want to rethink your career. Bodie's going to get cut loose just like his mate R J is going to get cut loose - every police department is going to get ripped out the wall.
        </p>
        <p class="font-display text-2xl uppercase text-hot tracking-wide">
          Don't cry now little boys.
        </p>
      </div>
      <div class="lg:col-span-5 space-y-6">
        <figure class="rounded-lg border border-line bg-surface overflow-hidden">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/alex_vourloutis_1.jpeg" alt="Snitching over a website banner" class="w-full h-auto object-cover" loading="lazy" />
          <figcaption class="border-t border-line px-4 py-3 font-mono text-[10px] uppercase tracking-widest text-muted">
            Exhibit · Snitching over a website banner
          </figcaption>
        </figure>
        <figure class="rounded-lg border border-line bg-surface overflow-hidden">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/bodie_chalmers/hiding_banner.jpg" alt="This one!" class="w-full h-auto object-cover" loading="lazy" />
          <figcaption class="border-t border-line px-4 py-3 font-mono text-[10px] uppercase tracking-widest text-muted">
            Exhibit · this one!
          </figcaption>
        </figure>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 22 · AFFILIATIONS / WHO HE'S WITH
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-16 md:py-20 lg:px-8">
  <div class="mx-auto max-w-5xl">
    <div class="border-t border-line pt-12">
      <p class="font-mono text-xs uppercase tracking-wider text-gold">Affiliations</p>
      <h2 class="mt-4 font-display text-5xl uppercase text-paper md:text-6xl leading-none">Who He's With</h2>
      <p class="mt-4 font-serif text-lg leading-relaxed text-muted max-w-2xl">
        Figures in this story. Keep each descriptor to something you can stand up from the record.
      </p>
    </div>

    <div class="mt-14 grid grid-cols-1 gap-6 md:grid-cols-2">

      <!-- Aaliyah -->
      <article class="flex flex-col gap-5 rounded-xl border border-line bg-surface p-5 sm:flex-row">
        <div class="flex h-28 w-28 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-line bg-surface-2">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/IMG-20260623-WA0004.jpg" alt="Aaliyah" class="h-full w-full object-cover" loading="lazy" />
        </div>
        <div class="min-w-0">
          <h3 class="font-serif text-xl font-semibold text-paper">Aaliyah</h3>
          <p class="mt-1 font-mono text-xs uppercase tracking-wide text-gold">Associate</p>
          <p class="mt-3 font-serif text-sm leading-relaxed text-muted">
            Involved in stalking me after Bodie's assault - being in the same car as him near Broadbeach library. She ran to Southport police station and made a story that Mr. Watson wrote all these messages to her and that Adam was stalking her. The police officer believed it and when she called Adam and he was upset to hear this - the female police officer got offended and called the NSW police stating that Adam had mental health issues - forcing him to be admitted against his will to Randwick Hospital. He was cleared by the doctor and disciplinary action is currently being pursued against the female officer - who also called Bodie Chalmers who was in lock up at the time for a statement and who made the comment that Aaliyah didn't have anything to do with his crime spree.
          </p>
          <figure class="mt-4 border-l-2 border-hot bg-surface/40 py-3 pl-4 pr-3">
            <blockquote class="font-serif text-sm italic text-paper">
              “The police won't believe him because he lives in a tent. We'll leave a knife in there.”
            </blockquote>
            <figcaption class="mt-2 font-mono text-[10px] uppercase tracking-wide text-gold">Aaliyah · with Bodie near Broadbeach library</figcaption>
          </figure>
        </div>
      </article>

      <!-- Zach the Fake Muslim -->
      <article class="flex flex-col gap-5 rounded-xl border border-line bg-surface p-5 sm:flex-row">
        <div class="flex h-28 w-28 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-line bg-surface-2">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/zach_muslim.jpeg" alt="Zach the Fake Muslim" class="h-full w-full object-cover" loading="lazy" />
        </div>
        <div class="min-w-0">
          <h3 class="font-serif text-xl font-semibold text-paper">Zach the Fake Muslim</h3>
          <p class="mt-1 font-mono text-xs uppercase tracking-wide text-gold">Associate</p>
          <p class="mt-3 font-serif text-sm leading-relaxed text-muted">
            After I made a Tiktok account for Mr. Watson he started liked photos of guys with their shirts off - these likes were public and Zach learned of it. He cornered Mr. Watson at Griffith University after Bodie told them Mr. Watson was there with his friend Max - and held a knife to Mr. Watson's throat forcing him to delete his TikTok account. He was fired as a construction supervisor after the son of a banker found this website and informed his dad who informed the construction company boss who took action.
          </p>
          <figure class="mt-4 border-l-2 border-hot bg-surface/40 py-3 pl-4 pr-3">
            <blockquote class="font-serif text-sm italic text-paper">
              “You're a faggot, and we would have only got 6 years if we killed you. Because we could just say you sexually assaulted us.”
            </blockquote>
            <figcaption class="mt-2 font-mono text-[10px] uppercase tracking-wide text-gold">Zach</figcaption>
          </figure>
        </div>
      </article>

      <!-- West Kira -->
      <article class="flex flex-col gap-5 rounded-xl border border-line bg-surface p-5 sm:flex-row">
        <div class="flex h-28 w-28 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-line bg-surface-2">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/west-kira.jpg" alt="West Kira" class="h-full w-full object-cover object-top" loading="lazy" />
        </div>
        <div class="min-w-0">
          <h3 class="font-serif text-xl font-semibold text-paper">West Kira</h3>
          <p class="mt-1 font-mono text-xs uppercase tracking-wide text-gold">Grason Kira's son · Episode 8</p>
          <p class="mt-3 font-serif text-sm leading-relaxed text-muted">
            Owes Mr. Watson $10,950 and is featured on the Kira &amp; Kira story in Episode 8. Involved in a gay hate crime of mutilating a boy's testicles. Snapped Mr. Watson's insulin pen when he was staying at Bodie's house. Charged for $750,000 worth of drugs and was involved in putting a caveat on Mr. Watson's house with the lie of "Convicted for sexual assault" that Mr. Watson had to pay $8,000 to get removed. Threatened to kill Adam because he was gay from a prison phone.
          </p>
          <figure class="mt-4 border-l-2 border-hot bg-surface/40 py-3 pl-4 pr-3">
            <blockquote class="font-serif text-sm italic text-paper">
              “Kick the fuck out of Adam - he's a pedophile. They (police) won't do nothing about him.”
            </blockquote>
            <figcaption class="mt-2 font-mono text-[10px] uppercase tracking-wide text-gold">West Kira to Kane Singleton</figcaption>
          </figure>
          <div class="mt-4 flex flex-wrap gap-2">
            <button type="button"
              class="doc-chip inline-flex items-center gap-2 rounded border border-line bg-surface-2 px-3 py-1.5 font-mono text-xs text-paper transition hover:border-gold hover:text-gold focus:outline-none focus-visible:ring-2 focus-visible:ring-gold"
              data-doc="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/west_kira/bankruptcy_notice_west_kira.pdf"
              data-doc-type="pdf"
              data-doc-title="Bankruptcy Notice — West Kira">
              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7l5 5v11a2 2 0 0 1-2 2Z"/></svg>
              Bankruptcy Notice <span class="text-muted">· view</span>
            </button>
          </div>
        </div>
      </article>

      <!-- R J -->
      <article class="flex flex-col gap-5 rounded-xl border border-line bg-surface p-5 sm:flex-row">
        <div class="flex h-28 w-28 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-line bg-surface-2">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/r+j/r_j_1.jpg" alt="R J" class="h-full w-full object-cover" loading="lazy" />
        </div>
        <div class="min-w-0">
          <h3 class="font-serif text-xl font-semibold text-paper">R J</h3>
          <p class="mt-1 font-mono text-xs uppercase tracking-wide text-gold">Snitch · Episode 1 subject</p>
          <p class="mt-3 font-serif text-sm leading-relaxed text-muted">
            Has an active sex &amp; crime squad investigation, the subject of my first viral video in Episode 1 and has a number of charges of organising gangs to stalk, intimidate and hurt Mr. Watson. Hacked Mr. Watson's phone and has been charged with stalking, slicing his tires and calling Hancock Prospecting to let them know he hates white people, demanding his land back and that he's going to gut Gina Rinehart like a pig. Also involved in arson of cars and being part of a car theft ring. Dogged the police who bought him a house and gave him cash and turned a blind eye to his crime.
          </p>
          <figure class="mt-4 border-l-2 border-hot bg-surface/40 py-3 pl-4 pr-3">
            <blockquote class="font-serif text-sm italic text-paper">
              “I'm going to gut you like a white pig, I hate white people, give us back our land!”
            </blockquote>
            <figcaption class="mt-2 font-mono text-[10px] uppercase tracking-wide text-gold">R J on the phone to Hancock Prospecting</figcaption>
          </figure>
        </div>
      </article>

      <!-- James McDonald -->
      <article class="flex flex-col gap-5 rounded-xl border border-line bg-surface p-5 sm:flex-row">
        <div class="flex h-28 w-28 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-line bg-surface-2">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/bodie_chalmers/james_mcdonald.jpg" alt="James McDonald" class="h-full w-full object-cover" loading="lazy" />
        </div>
        <div class="min-w-0">
          <h3 class="font-serif text-xl font-semibold text-paper">James McDonald</h3>
          <p class="mt-1 font-mono text-xs uppercase tracking-wide text-gold">Associate · debt $17,672</p>
          <p class="mt-3 font-serif text-sm leading-relaxed text-muted">
            Involved in insurance fraud of $40,000 claiming his hand was injured - went straight back to work afterwards. Was involved in a collision on his skateboard and blamed the driver - Court believed his claim - more payouts. Sells narcotics. Uttered Mr. Watson's signature for a Notice of Discontinuance to get out of a $17,672 debt (very serious penalties for this). Teeth confiscated at the Tweed Heads pub incident.
          </p>
          <div class="mt-4 flex flex-wrap gap-2">
            <button type="button"
              class="doc-chip inline-flex items-center gap-2 rounded border border-line bg-surface-2 px-3 py-1.5 font-mono text-xs text-paper transition hover:border-gold hover:text-gold focus:outline-none focus-visible:ring-2 focus-visible:ring-gold"
              data-doc="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/james_mcdonald/judgement_order_james_mcdonald.jpeg"
              data-doc-type="image"
              data-doc-title="Judgement Order — James McDonald">
              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7l5 5v11a2 2 0 0 1-2 2Z"/></svg>
              Judgement Order <span class="text-muted">· view</span>
            </button>
          </div>
        </div>
      </article>

      <!-- Kane Singleton -->
      <article class="flex flex-col gap-5 rounded-xl border border-line bg-surface p-5 sm:flex-row">
        <div class="flex h-28 w-28 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-line bg-surface-2">
          <img src="https://sunlightquest.s3.ap-southeast-2.amazonaws.com/bodie_chalmers/kane_singleton.jpg" alt="Kane Singleton" class="h-full w-full object-cover" loading="lazy" />
        </div>
        <div class="min-w-0">
          <h3 class="font-serif text-xl font-semibold text-paper">Kane Singleton</h3>
          <p class="mt-1 font-mono text-xs uppercase tracking-wide text-gold">Muay Thai fighter · close associate</p>
          <p class="mt-3 font-serif text-sm leading-relaxed text-muted">
            Charged with stalking Adam Watson, threatening to kill Adam Watson and causing fear in a person - close associate of Bodie Chalmers. Sponsors have vacated after Mrs. Rinehart made them aware of his actions. At this rate he'd be lucky to continue having his security license.
          </p>
          <div class="mt-4 flex items-center gap-3">
            <a href="https://www.youtube.com/watch?v=iQlOtDVORcY" target="_blank" rel="noopener noreferrer" aria-label="YouTube"
               class="flex h-9 w-9 items-center justify-center rounded-full border border-line bg-surface-2 text-paper transition hover:border-gold hover:text-gold focus:outline-none focus-visible:ring-2 focus-visible:ring-gold">
              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31 31 0 0 0 0 12a31 31 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31 31 0 0 0 24 12a31 31 0 0 0-.5-5.8ZM9.6 15.6V8.4l6.2 3.6-6.2 3.6Z"/></svg>
            </a>
            <a href="https://www.instagram.com/kanes1ngleton/?hl=en" target="_blank" rel="noopener noreferrer" aria-label="Instagram"
               class="flex h-9 w-9 items-center justify-center rounded-full border border-line bg-surface-2 text-paper transition hover:border-gold hover:text-gold focus:outline-none focus-visible:ring-2 focus-visible:ring-gold">
              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
            </a>
          </div>
          <figure class="mt-4 border-l-2 border-hot bg-surface/40 py-3 pl-4 pr-3">
            <blockquote class="font-serif text-sm italic text-paper">
              “Tell that Rinehart whore - one kick to the jaw she'll be dead!”
            </blockquote>
            <figcaption class="mt-2 font-mono text-[10px] uppercase tracking-wide text-gold">Kane Singleton after losing sponsors</figcaption>
          </figure>
        </div>
      </article>

    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════════
     CLOSING
══════════════════════════════════════════════════════════════ -->
<section class="bg-ink px-6 py-16 md:py-20 lg:px-8">
  <div class="mx-auto max-w-4xl">
    <div class="border-t border-line pt-12">
      <figure class="border-l-2 border-sage bg-surface/40 py-8 pl-6 pr-5">
        <blockquote class="font-serif text-xl italic leading-relaxed text-paper md:text-2xl">
          “Adam Watson is the only person I have had sexual contact with since committing to him in March 2025.”
        </blockquote>
        <figcaption class="mt-6 font-mono text-xs uppercase tracking-wide text-sage">
          Bodie Chalmers · EyeDetect statement
        </figcaption>
      </figure>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════════
     POLICIES + CONTACT  (same structure as Episode 8)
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
        <a href="/episode-8" class="text-[0.52rem] tracking-[0.14em] uppercase text-paper/15 hover:text-paper/40 transition-colors">Episode 8</a>
        <a href="/episode-9" class="text-[0.52rem] tracking-[0.14em] uppercase text-gold/40 hover:text-gold transition-colors">Episode 9</a>
    </div>
</footer>

<!-- DOCUMENT POPOUT -->
<div id="docModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
  <div data-doc-backdrop class="absolute inset-0 bg-black/80 backdrop-blur-sm"></div>
  <div role="dialog" aria-modal="true" aria-labelledby="docModalTitle"
       class="relative z-10 flex max-h-[92vh] w-full max-w-4xl flex-col overflow-hidden rounded-xl border border-line bg-surface shadow-2xl shadow-black/60">
    <div class="flex items-center justify-between gap-4 border-b border-line px-5 py-3">
      <p id="docModalTitle" data-doc-modal-title class="truncate font-mono text-xs uppercase tracking-wide text-gold">Document</p>
      <div class="flex items-center gap-4">
        <a data-doc-open href="#" target="_blank" rel="noopener noreferrer" class="font-mono text-xs uppercase text-muted transition hover:text-gold">Open ↗</a>
        <button type="button" data-doc-close aria-label="Close" class="text-muted transition hover:text-paper focus:outline-none focus-visible:ring-2 focus-visible:ring-gold rounded">
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
        </button>
      </div>
    </div>
    <div data-doc-body class="flex-1 overflow-auto bg-ink p-2"></div>
  </div>
</div>

<script>
  // Reveal on scroll
  var obs = new IntersectionObserver(function(entries){
      entries.forEach(function(e){ if(e.isIntersecting){ e.target.classList.add('in'); } });
  }, {threshold:0.12});
  document.querySelectorAll('.reveal').forEach(function(el){ obs.observe(el); });

  // Share links
  (function () {
    var url = window.location.href, title = document.title || '';
    var u = encodeURIComponent(url), t = encodeURIComponent(title);
    var ep = {
      twitter: 'https://twitter.com/intent/tweet?url='+u+'&text='+t,
      facebook: 'https://www.facebook.com/sharer/sharer.php?u='+u,
      linkedin: 'https://www.linkedin.com/sharing/share-offsite/?url='+u
    };
    document.querySelectorAll('[data-share]').forEach(function(a){
      var k = a.getAttribute('data-share');
      if (ep[k]) a.href = ep[k];
    });
    var c = document.querySelector('[data-copy]');
    if (c) c.addEventListener('click', function(){
      var l = c.querySelector('[data-copy-label]');
      if (navigator.clipboard) navigator.clipboard.writeText(url).then(function(){
        var o = l.textContent; l.textContent = 'Copied!';
        setTimeout(function(){ l.textContent = o; }, 1600);
      });
    });
  })();

  // Document popout
  (function () {
    var modal = document.getElementById('docModal');
    if (!modal) return;
    var body = modal.querySelector('[data-doc-body]');
    var titleEl = modal.querySelector('[data-doc-modal-title]');
    var openLnk = modal.querySelector('[data-doc-open]');
    var closeEl = modal.querySelector('[data-doc-close]');
    var lastFocus = null;
    function open(url, type, title) {
      lastFocus = document.activeElement;
      titleEl.textContent = title || 'Document';
      openLnk.href = url;
      body.innerHTML = '';
      if (type === 'pdf') {
        var f = document.createElement('iframe');
        f.src = url; f.title = title || 'Document';
        f.className = 'h-[80vh] w-full rounded bg-white';
        body.appendChild(f);
      } else {
        var img = document.createElement('img');
        img.src = url; img.alt = title || 'Document';
        img.className = 'mx-auto max-h-[82vh] w-auto rounded';
        body.appendChild(img);
      }
      modal.classList.remove('hidden'); modal.classList.add('flex');
      document.body.style.overflow = 'hidden';
      closeEl.focus();
    }
    function close() {
      modal.classList.add('hidden'); modal.classList.remove('flex');
      body.innerHTML = '';
      document.body.style.overflow = '';
      if (lastFocus && lastFocus.focus) lastFocus.focus();
    }
    document.querySelectorAll('[data-doc]').forEach(function (b) {
      b.addEventListener('click', function () {
        open(b.getAttribute('data-doc'), b.getAttribute('data-doc-type') || 'image', b.getAttribute('data-doc-title'));
      });
    });
    closeEl.addEventListener('click', close);
    modal.querySelector('[data-doc-backdrop]').addEventListener('click', close);
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && !modal.classList.contains('hidden')) close();
    });
  })();
</script>

</body>
</html>
