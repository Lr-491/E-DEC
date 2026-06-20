import { Link } from "react-router-dom";
import { SiteHeader, SiteFooter } from "@/components/SiteHeader";
import { useDocumentHead } from "@/hooks/useDocumentHead";

export default function Landing() {
  useDocumentHead({
    title: "E-DEC — Portail Numérique des Diplômes",
    description:
      "Plateforme officielle de délivrance numérique des diplômes — République du Congo.",
  });

  return (
    <div className="min-h-screen bg-background">
      <SiteHeader />

      {/* HERO */}
      <section className="relative">
        <div className="mx-auto grid max-w-7xl grid-cols-12 gap-6 px-6 pt-20 pb-28 md:px-10 md:pt-32 md:pb-40">
          <div className="col-span-12 md:col-span-9">
            <p className="reveal reveal-1 mb-8 flex items-center gap-3 text-[11px] uppercase tracking-[0.32em] text-[color:var(--gold)]">
              <span className="inline-block h-px w-10 bg-[color:var(--gold)]" />
              République du Congo &mdash; Brazzaville
            </p>
            <h1 className="reveal reveal-2 font-display text-[44px] leading-[1.05] text-foreground sm:text-[60px] md:text-[72px] lg:text-[88px]">
              Récupérez votre <em className="not-italic text-[color:var(--gold)]">diplôme</em>{" "}
              officiel.
            </h1>
            <p className="reveal reveal-3 mt-8 max-w-xl text-base leading-relaxed text-foreground/70 md:text-lg">
              Plateforme numérique sécurisée de délivrance de diplômes — un service de
              l&apos;État pour les diplômés de la République du Congo.
            </p>
            <div className="reveal reveal-4 mt-12">
              <Link to="/connexion" className="btn-gold-outline">
                Accéder à mon espace
              </Link>
            </div>
          </div>

          {/* Vertical gold rule on right */}
          <div className="col-span-12 hidden md:col-span-3 md:flex md:justify-end">
            <div className="reveal reveal-3 flex h-full flex-col items-end gap-6">
              <div className="h-72 w-px bg-[color:var(--gold)] opacity-60" />
              <span
                className="rotate-180 text-[10px] uppercase tracking-[0.4em] text-[color:var(--gold)]/70"
                style={{ writingMode: "vertical-rl" }}
              >
                Authentique · Vérifiable · Officiel
              </span>
            </div>
          </div>
        </div>
      </section>

      <div className="mx-auto max-w-7xl px-6 md:px-10">
        <div className="gold-rule" />
      </div>

      {/* TRUST INDICATORS */}
      <section className="mx-auto max-w-7xl px-6 py-20 md:px-10 md:py-28">
        <div className="grid grid-cols-1 gap-12 md:grid-cols-3 md:gap-8">
          {[
            {
              num: "01",
              title: "Diplôme certifié",
              desc: "Délivré par l'institution d'origine et scellé par l'État.",
              icon: <SealIcon />,
            },
            {
              num: "02",
              title: "QR code de vérification",
              desc: "Authenticité vérifiable instantanément par tout tiers.",
              icon: <QrIcon />,
            },
            {
              num: "03",
              title: "Téléchargement sécurisé",
              desc: "Accès chiffré à votre espace personnel et confidentiel.",
              icon: <LockIcon />,
            },
          ].map((t, i) => (
            <div key={t.num} className={`reveal reveal-${i + 2}`}>
              <div className="flex items-start gap-5">
                <span className="font-display text-2xl text-[color:var(--gold)]/60">
                  {t.num}
                </span>
                <div className="flex-1">
                  <div className="mb-5 text-[color:var(--gold)]">{t.icon}</div>
                  <h3 className="font-display text-2xl text-foreground">{t.title}</h3>
                  <p className="mt-3 text-sm leading-relaxed text-foreground/60">{t.desc}</p>
                </div>
              </div>
            </div>
          ))}
        </div>
      </section>

      <SiteFooter />
    </div>
  );
}

function SealIcon() {
  return (
    <svg width="32" height="32" viewBox="0 0 32 32" fill="none" stroke="currentColor" strokeWidth="1">
      <circle cx="16" cy="16" r="11" />
      <circle cx="16" cy="16" r="6" />
      <path d="M16 5v3M16 24v3M5 16h3M24 16h3" />
    </svg>
  );
}
function QrIcon() {
  return (
    <svg width="32" height="32" viewBox="0 0 32 32" fill="none" stroke="currentColor" strokeWidth="1">
      <rect x="4" y="4" width="9" height="9" />
      <rect x="19" y="4" width="9" height="9" />
      <rect x="4" y="19" width="9" height="9" />
      <path d="M19 19h4v4h-4zM26 19h2M19 26h2M26 24v4" />
    </svg>
  );
}
function LockIcon() {
  return (
    <svg width="32" height="32" viewBox="0 0 32 32" fill="none" stroke="currentColor" strokeWidth="1">
      <rect x="7" y="14" width="18" height="14" />
      <path d="M11 14v-4a5 5 0 0110 0v4" />
      <circle cx="16" cy="21" r="1.5" />
    </svg>
  );
}
