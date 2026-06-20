import { Link } from "react-router-dom";
import { SiteHeader, SiteFooter } from "@/components/SiteHeader";
import { useDocumentHead } from "@/hooks/useDocumentHead";

export default function TableauDeBord() {
  useDocumentHead({
    title: "Tableau de bord — E-DEC",
    description: "Votre diplôme officiel, prêt au téléchargement.",
  });

  return (
    <div className="flex min-h-screen flex-col bg-background">
      <SiteHeader />
      <main className="mx-auto w-full max-w-5xl flex-1 px-6 py-20 md:px-10 md:py-28">
        <div className="reveal reveal-1">
          <p className="mb-5 flex items-center gap-3 text-[11px] uppercase tracking-[0.32em] text-[color:var(--gold)]">
            <span className="inline-block h-px w-10 bg-[color:var(--gold)]" />
            Espace personnel
          </p>
          <h1 className="font-display text-5xl text-foreground md:text-6xl">
            Bonjour, <em className="not-italic text-[color:var(--gold)]">Aïcha</em>.
          </h1>
          <p className="mt-4 max-w-xl text-foreground/60">
            Votre diplôme officiel est disponible. Conservez-le précieusement&nbsp;: il porte
            la signature numérique de la République.
          </p>
        </div>

        <div className="my-14 gold-rule" />

        {/* DIPLOMA CARD */}
        <div className="reveal reveal-2 diploma-card relative p-8 md:p-12">
          <div className="absolute right-0 top-0 flex h-full w-1 flex-col">
            <span className="flex-1 bg-[color:var(--flag-green)] opacity-80" />
            <span className="flex-1 bg-[color:var(--flag-yellow)] opacity-80" />
            <span className="flex-1 bg-[color:var(--flag-red)] opacity-80" />
          </div>

          <div className="grid grid-cols-1 gap-10 md:grid-cols-3">
            <div className="md:col-span-2">
              <p className="text-[10px] uppercase tracking-[0.3em] text-[color:var(--gold)]/80">
                Diplôme officiel · Nº&nbsp;CG-2024-008421
              </p>
              <h2 className="mt-5 font-display text-3xl leading-tight text-foreground md:text-4xl">
                Master en Droit International
              </h2>
              <p className="mt-2 font-display text-xl italic text-foreground/70">
                mention Très Bien
              </p>

              <dl className="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2">
                <Detail label="Institution" value="Université Marien Ngouabi" />
                <Detail label="Faculté" value="Sciences Juridiques et Politiques" />
                <Detail label="Date d'obtention" value="14 juillet 2024" />
                <Detail label="Lieu" value="Brazzaville" />
              </dl>
            </div>

            <div className="flex flex-col items-start justify-between gap-8 border-t border-[color:var(--gold-soft)] pt-8 md:border-l md:border-t-0 md:pl-10 md:pt-0">
              <div>
                <p className="text-[10px] uppercase tracking-[0.3em] text-foreground/50">
                  Sceau d'État
                </p>
                <div className="mt-5 flex items-center justify-center">
                  <MiniSeal />
                </div>
              </div>
              <a href="#" className="btn-gold-outline w-full">
                <DownloadIcon /> <span className="ml-3">Télécharger (PDF)</span>
              </a>
            </div>
          </div>
        </div>

        <p className="reveal reveal-3 mt-6 text-xs leading-relaxed text-foreground/40">
          Ce document contient un QR code officiel de vérification. Toute personne peut en
          confirmer l&apos;authenticité via la page publique de vérification E-DEC.
        </p>

        <div className="reveal reveal-4 mt-12">
          <Link
            to="/verif/demo-cg-2024-008421"
            className="text-[11px] uppercase tracking-[0.28em] text-[color:var(--gold)] hover:underline"
          >
            Voir la page de vérification publique &rarr;
          </Link>
        </div>
      </main>
      <SiteFooter />
    </div>
  );
}

function Detail({ label, value }: { label: string; value: string }) {
  return (
    <div>
      <dt className="text-[10px] uppercase tracking-[0.28em] text-foreground/45">{label}</dt>
      <dd className="mt-2 font-display text-lg text-foreground">{value}</dd>
    </div>
  );
}

function DownloadIcon() {
  return (
    <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" strokeWidth="1.2">
      <path d="M8 2v9M4 7l4 4 4-4M2 14h12" />
    </svg>
  );
}

function MiniSeal() {
  return (
    <div className="relative h-28 w-28 rounded-full border border-[color:var(--gold)]">
      <div className="absolute inset-1.5 rounded-full border border-[color:var(--gold)]/40" />
      <div className="absolute inset-0 flex flex-col items-center justify-center">
        <span className="font-display text-lg text-[color:var(--gold)]">E·DEC</span>
        <span className="mt-0.5 text-[8px] uppercase tracking-[0.25em] text-[color:var(--gold)]/70">
          Certifié
        </span>
      </div>
    </div>
  );
}
