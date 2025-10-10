import Link from "next/link";

const services = [
  {
    title: "Recruitment & Talent Placement",
    description:
      "End-to-end hiring support that connects you with vetted professionals for permanent, contract, and remote roles.",
    points: [
      "Competency-based screening and interviews",
      "Curated shortlists delivered in days, not weeks",
      "Onboarding support to ensure successful placements",
    ],
  },
  {
    title: "Talent Sourcing as a Service",
    description:
      "Dedicated sourcing specialists that keep your hiring pipeline full while your team focuses on business-critical work.",
    points: [
      "Passive talent engagement campaigns",
      "Real-time pipeline dashboards and reporting",
      "Flexible monthly or project-based engagements",
    ],
  },
  {
    title: "Immigration & Relocation Advisory",
    description:
      "Practical guidance for work permits, visas, and relocation logistics so your hires can hit the ground running anywhere.",
    points: [
      "Visa eligibility assessments and document prep",
      "Embassy interview preparation and coaching",
      "Post-arrival settlement services for professionals and families",
    ],
  },
  {
    title: "Proof of Funds (PoF) Services",
    description:
      "Reliable PoF documentation that meets institutional standards for study, travel, and business immigration processes.",
    points: [
      "Institution-ready statements backed by reputable partners",
      "Fast turnaround times with strict confidentiality",
      "Compliance reviews to match destination requirements",
    ],
  },
  {
    title: "CAC Registration & Compliance",
    description:
      "Launch and formalise your business with Corporate Affairs Commission registrations handled from start to finish.",
    points: [
      "Business name, limited liability, and NGO registrations",
      "Post-incorporation filings and secretarial services",
      "Regulatory advisory to keep your operations compliant",
    ],
  },
];

const highlights = [
  {
    title: "Industry-Focused Expertise",
    description:
      "From tech and finance to healthcare and energy, we deploy consultants who understand your industry inside-out.",
  },
  {
    title: "People-First Processes",
    description:
      "Every engagement is designed to deliver a smooth experience for employers, candidates, and relocating families alike.",
  },
  {
    title: "Global Delivery, Local Insight",
    description:
      "We operate across continents while staying grounded in the realities of the African market and diaspora needs.",
  },
];

const steps = [
  {
    step: "01",
    title: "Discover",
    description:
      "A collaborative needs assessment to understand your hiring goals, immigration timelines, or compliance requirements.",
  },
  {
    step: "02",
    title: "Design",
    description:
      "We craft tailored strategies, whether that means a talent sourcing sprint, visa playbook, or CAC documentation pack.",
  },
  {
    step: "03",
    title: "Deliver",
    description:
      "Dedicated specialists execute, keep you updated, and iterate quickly until we deliver the desired outcomes.",
  },
];

const stats = [
  { value: "150+", label: "Professionals placed across 5 continents" },
  { value: "92%", label: "Visa and permit approval success rate" },
  { value: "48 hrs", label: "Average turnaround for PoF documentation" },
];

const contactChannels = [
  {
    label: "Call",
    value: "+234 800 123 4567",
    href: "tel:+2348001234567",
  },
  {
    label: "Email",
    value: "hello@globalhrpartners.com",
    href: "mailto:hello@globalhrpartners.com",
  },
  {
    label: "Visit",
    value: "Suite 8B, Innovation Plaza, Victoria Island, Lagos",
    href: "https://maps.google.com/?q=Innovation+Plaza+Victoria+Island+Lagos",
  },
];

const Homepage = () => {
  return (
    <main className="bg-slate-950 text-slate-100">
      <section className="relative overflow-hidden">
        <div className="absolute inset-0 bg-gradient-to-br from-blue-500/20 via-slate-900 to-slate-950" />
        <div className="absolute left-1/2 top-1/2 h-[480px] w-[480px] -translate-x-1/2 -translate-y-1/2 rounded-full bg-blue-500/10 blur-[180px]" />
        <div className="relative mx-auto flex max-w-6xl flex-col gap-16 px-6 pb-24 pt-32 md:px-12 lg:px-16">
          <div className="flex flex-col gap-10 lg:flex-row lg:items-center lg:justify-between">
            <div className="max-w-2xl space-y-6">
              <span className="inline-flex items-center rounded-full border border-blue-400/50 px-4 py-1 text-sm uppercase tracking-[0.2em] text-blue-200">
                Global Talent & Business Support
              </span>
              <h1 className="text-4xl font-semibold leading-tight text-white sm:text-5xl lg:text-6xl">
                Recruitment, Immigration, and Compliance solutions built for bold organisations.
              </h1>
              <p className="text-lg text-slate-200 sm:text-xl">
                We help growth-focused companies attract world-class talent, navigate cross-border hiring, and stay compliant from day one.
              </p>
              <div className="flex flex-col gap-3 sm:flex-row sm:items-center">
                <Link
                  href="#contact"
                  className="inline-flex items-center justify-center rounded-full bg-blue-500 px-6 py-3 text-base font-medium text-white shadow-lg shadow-blue-500/30 transition hover:bg-blue-400"
                >
                  Book a Consultation
                </Link>
                <Link
                  href="#services"
                  className="inline-flex items-center justify-center rounded-full border border-slate-700 px-6 py-3 text-base font-medium text-slate-200 transition hover:border-blue-400 hover:text-blue-200"
                >
                  Explore Services
                </Link>
              </div>
            </div>
            <div className="grid w-full max-w-md gap-6 rounded-3xl border border-white/10 bg-white/5 p-8 backdrop-blur-lg">
              <p className="text-sm uppercase tracking-[0.35em] text-blue-200">Why clients choose us</p>
              <ul className="space-y-4 text-sm text-slate-200">
                <li className="rounded-xl border border-white/10 bg-white/5 p-4">
                  Embedded recruitment teams that scale with your growth ambitions.
                </li>
                <li className="rounded-xl border border-white/10 bg-white/5 p-4">
                  Immigration specialists with 10+ years navigating global mobility.
                </li>
                <li className="rounded-xl border border-white/10 bg-white/5 p-4">
                  Corporate governance experts who handle CAC filings end-to-end.
                </li>
              </ul>
            </div>
          </div>
          <div className="grid grid-cols-1 gap-6 text-center sm:grid-cols-3">
            {stats.map((stat) => (
              <div
                key={stat.label}
                className="rounded-2xl border border-white/10 bg-white/5 px-6 py-8 backdrop-blur-lg"
              >
                <p className="text-4xl font-semibold text-blue-300">{stat.value}</p>
                <p className="mt-2 text-sm text-slate-300">{stat.label}</p>
              </div>
            ))}
          </div>
        </div>
      </section>

      <section id="services" className="mx-auto max-w-6xl px-6 py-24 md:px-12 lg:px-16">
        <div className="flex flex-col gap-8 lg:flex-row lg:items-start lg:justify-between">
          <div className="max-w-lg space-y-4">
            <h2 className="text-3xl font-semibold text-white sm:text-4xl">Comprehensive solutions for every growth stage</h2>
            <p className="text-base text-slate-300">
              Whether you are scaling into new markets or formalising your operations, we tailor engagements that combine recruitment, immigration, financial, and regulatory expertise.
            </p>
          </div>
          <p className="max-w-md text-base text-slate-400">
            Our multidisciplinary team coordinates every service stream so you can focus on building products, closing deals, and serving customers.
          </p>
        </div>
        <div className="mt-12 grid gap-8 md:grid-cols-2">
          {services.map((service) => (
            <article
              key={service.title}
              className="flex h-full flex-col justify-between rounded-3xl border border-white/10 bg-gradient-to-br from-white/10 to-transparent p-8 shadow-2xl shadow-blue-500/10"
            >
              <div className="space-y-4">
                <h3 className="text-2xl font-semibold text-white">{service.title}</h3>
                <p className="text-sm text-slate-300">{service.description}</p>
                <ul className="space-y-2 text-sm text-slate-200">
                  {service.points.map((point) => (
                    <li key={point} className="flex items-start gap-2">
                      <span className="mt-1 h-1.5 w-1.5 rounded-full bg-blue-400" />
                      <span>{point}</span>
                    </li>
                  ))}
                </ul>
              </div>
              <Link
                href="#contact"
                className="mt-8 inline-flex items-center text-sm font-medium text-blue-300 transition hover:text-blue-200"
              >
                Talk to an expert →
              </Link>
            </article>
          ))}
        </div>
      </section>

      <section className="border-y border-white/10 bg-gradient-to-br from-slate-900/80 to-slate-950">
        <div className="mx-auto flex max-w-6xl flex-col gap-12 px-6 py-24 md:px-12 lg:px-16 lg:flex-row">
          <div className="max-w-xl space-y-5">
            <span className="inline-flex items-center rounded-full border border-blue-400/40 px-3 py-1 text-xs uppercase tracking-[0.3em] text-blue-200">
              Our edge
            </span>
            <h2 className="text-3xl font-semibold text-white sm:text-4xl">
              Navigating talent, mobility, and compliance with one strategic partner.
            </h2>
            <p className="text-base text-slate-300">
              We blend global mobility specialists, HR strategists, and legal advisors to deliver dependable support for scaling organisations and ambitious professionals.
            </p>
          </div>
          <div className="grid flex-1 gap-6">
            {highlights.map((item) => (
              <div key={item.title} className="rounded-2xl border border-white/10 bg-white/5 p-6">
                <h3 className="text-xl font-semibold text-white">{item.title}</h3>
                <p className="mt-3 text-sm text-slate-300">{item.description}</p>
              </div>
            ))}
          </div>
        </div>
      </section>

      <section className="mx-auto max-w-6xl px-6 py-24 md:px-12 lg:px-16">
        <div className="grid gap-12 lg:grid-cols-[1.1fr,1fr] lg:items-center">
          <div className="space-y-6">
            <h2 className="text-3xl font-semibold text-white sm:text-4xl">A guided journey from first conversation to final approval</h2>
            <p className="text-base text-slate-300">
              Our delivery framework keeps you informed at every milestone, ensuring seamless collaboration across recruitment, immigration, and corporate services.
            </p>
            <div className="space-y-6">
              {steps.map((item) => (
                <div key={item.step} className="flex gap-4 rounded-2xl border border-white/10 bg-white/5 p-5">
                  <div className="flex h-12 w-12 items-center justify-center rounded-full bg-blue-500/20 text-lg font-semibold text-blue-200">
                    {item.step}
                  </div>
                  <div>
                    <h3 className="text-lg font-semibold text-white">{item.title}</h3>
                    <p className="text-sm text-slate-300">{item.description}</p>
                  </div>
                </div>
              ))}
            </div>
          </div>
          <div className="rounded-3xl border border-white/10 bg-gradient-to-br from-blue-500/20 via-slate-900 to-slate-950 p-8 shadow-2xl shadow-blue-500/20">
            <h3 className="text-xl font-semibold text-white">What you can expect</h3>
            <ul className="mt-6 space-y-4 text-sm text-slate-200">
              <li className="flex items-start gap-3">
                <span className="mt-1 h-2 w-2 rounded-full bg-blue-300" />
                <span>Dedicated engagement manager with weekly progress checkpoints.</span>
              </li>
              <li className="flex items-start gap-3">
                <span className="mt-1 h-2 w-2 rounded-full bg-blue-300" />
                <span>Secure document handling with encrypted client portals.</span>
              </li>
              <li className="flex items-start gap-3">
                <span className="mt-1 h-2 w-2 rounded-full bg-blue-300" />
                <span>Access to curated insights, salary benchmarks, and relocation guides.</span>
              </li>
              <li className="flex items-start gap-3">
                <span className="mt-1 h-2 w-2 rounded-full bg-blue-300" />
                <span>Transparent pricing with no hidden compliance fees.</span>
              </li>
            </ul>
          </div>
        </div>
      </section>

      <section id="contact" className="border-t border-white/10 bg-slate-900/60">
        <div className="mx-auto flex max-w-6xl flex-col gap-12 px-6 py-24 md:px-12 lg:px-16 lg:flex-row lg:items-center lg:justify-between">
          <div className="max-w-xl space-y-6">
            <h2 className="text-3xl font-semibold text-white sm:text-4xl">Let’s build the next chapter of your growth story</h2>
            <p className="text-base text-slate-300">
              Share your talent needs, immigration timelines, or registration goals and we will design a bespoke plan within 24 hours.
            </p>
            <div className="space-y-4">
              {contactChannels.map((channel) => (
                <Link
                  key={channel.label}
                  href={channel.href}
                  className="flex flex-col rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-left transition hover:border-blue-400"
                >
                  <span className="text-xs uppercase tracking-[0.3em] text-blue-200">{channel.label}</span>
                  <span className="mt-1 text-lg font-medium text-white">{channel.value}</span>
                </Link>
              ))}
            </div>
          </div>
          <div className="w-full max-w-md rounded-3xl border border-white/10 bg-white/5 p-8 text-slate-200">
            <h3 className="text-xl font-semibold text-white">Partner with us</h3>
            <p className="mt-3 text-sm text-slate-300">
              Complete our intake form and we will schedule a consultation with the right specialist for your project.
            </p>
            <form className="mt-6 space-y-4">
              <input
                type="text"
                placeholder="Full name"
                className="w-full rounded-xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-white placeholder:text-slate-500 focus:border-blue-400 focus:outline-none"
              />
              <input
                type="email"
                placeholder="Work email"
                className="w-full rounded-xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-white placeholder:text-slate-500 focus:border-blue-400 focus:outline-none"
              />
              <textarea
                placeholder="How can we help?"
                rows={4}
                className="w-full rounded-xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-white placeholder:text-slate-500 focus:border-blue-400 focus:outline-none"
              />
              <button
                type="submit"
                className="w-full rounded-full bg-blue-500 px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-400"
              >
                Submit inquiry
              </button>
              <p className="text-xs text-slate-400">
                By submitting this form you agree to be contacted about your request. We never share your information with third parties.
              </p>
            </form>
          </div>
        </div>
      </section>

      <footer className="border-t border-white/10 bg-slate-950">
        <div className="mx-auto flex max-w-6xl flex-col gap-6 px-6 py-10 text-sm text-slate-500 md:flex-row md:items-center md:justify-between">
          <p>© {new Date().getFullYear()} Global HR Partners. All rights reserved.</p>
          <div className="flex flex-wrap gap-4">
            <Link href="#services" className="transition hover:text-blue-200">
              Services
            </Link>
            <Link href="#contact" className="transition hover:text-blue-200">
              Contact
            </Link>
            <Link href="/privacy" className="transition hover:text-blue-200">
              Privacy Policy
            </Link>
          </div>
        </div>
      </footer>
    </main>
  );
};

export default Homepage;
