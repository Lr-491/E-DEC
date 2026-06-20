import { useParams } from "react-router-dom";
import { SiteFooter } from "@/components/SiteHeader";
import { useDocumentHead } from "@/hooks/useDocumentHead";

export default function Verification() {
  const { token = "" } = useParams<{ token: string }>();
  const valid = !token.startsWith("invalid");

  useDocumentHead({
    title: "Vérification du diplôme — E-DEC",
    description: `Vérification publique du diplôme ${token}.`,
  });

  return (
    <div className="flex min-h-screen flex-col bg-background">
      <header className="border-b border-[color:var(--gold-soft)]">
        <div className="mx-auto flex max-w-5xl items-center justify-between px-6 py-5 md:px-10">
          <span className="font-display text-2xl text-[color:var(--gold)]">E&middot;DEC</span>
          <span className="text-[10px] uppercase tracking-[0.3em] text-foreground/60">
            Vérification publique
          </span>
        </div>
      </header>

      <main className="mx-auto w-full max-w-4xl flex-1 px-6 py-16 md:px-10 md:py-24">
        {/* STATUS BADGE */}
        <div className="reveal reveal-1 flex flex-col items-center text-center">
          <Seal />
          <div
            className={`mt-12 inline-flex items-center gap-4 border px-8 py-4 ${
              valid
                ? "border-[color:var(--gold)] text-[color:var(--gold)]"
                : "border-[color:var(--flag-red)] text-[color:var(--flag-red)]"
            }`}
          >
            <span className="font-display text-2xl">{valid ? "✓" : "✗"}</span>
            <span className="font-sans text-sm uppercase tracking-[0.32em]">
              {valid ? "Diplôme valide" : "Document invalide"}
            </span>
          </div>
          <p className="mt-6 max-w-md text-xs uppercase tracking-[0.25em] text-foreground/50">
            Référence&nbsp;: {token}
          </p>
        </div>

        <div className="my-14 gold-rule" />

        {/* DETAILS */}
        <div className="reveal reveal-2">
          <p className="mb-6 text-[10px] uppercase tracking-[0.3em] text-[color:var(--gold)]/80">
            Informations certifiées
          </p>
          <dl className="divide-y divide-[color:var(--gold-soft)] border-y border-[color:var(--gold-soft)]">
            <Row label="Titulaire" value="Aïcha N. Mboungou" />
            <Row label="Diplôme" value="Master en Droit International — mention Très Bien" />
            <Row label="Institution" value="Université Marien Ngouabi, Brazzaville" />
            <Row label="Date d'obtention" value="14 juillet 2024" />
            <Row label="Autorité émettrice" value="Ministère de l'Enseignement Supérieur" />
          </dl>
        </div>

        <p className="reveal reveal-3 mt-10 text-center text-xs leading-relaxed text-foreground/40">
          Cette page constitue la preuve officielle d&apos;authenticité du document. Aucune
          connexion n&apos;est requise pour vérifier un diplôme E-DEC.
        </p>
      </main>

      <SiteFooter />
    </div>
  );
}

function Row({ label, value }: { label: string; value: string }) {
  return (
    <div className="grid grid-cols-1 gap-2 py-5 md:grid-cols-3">
      <dt className="text-[10px] uppercase tracking-[0.28em] text-foreground/50">{label}</dt>
      <dd className="font-display text-lg text-foreground md:col-span-2">{value}</dd>
    </div>
  );
}

function Seal() {
  // Sceau circulaire, CSS/SVG uniquement
  const text = "E-DEC · CERTIFIÉ · RÉPUBLIQUE DU CONGO · ";
  const chars = text.split("");
  const radius = 92;
  return (
    <div className="relative h-[220px] w-[220px]">
      <div className="absolute inset-0 rounded-full border border-[color:var(--gold)]" />
      <div className="absolute inset-3 rounded-full border border-[color:var(--gold)]/40" />
      <div className="absolute inset-0 flex flex-col items-center justify-center">
        <span className="font-display text-4xl text-[color:var(--gold)]">E·DEC</span>
        <span className="mt-2 inline-block h-px w-10 bg-[color:var(--gold)]/60" />
        <span className="mt-2 text-[9px] uppercase tracking-[0.3em] text-[color:var(--gold)]/80">
          Sceau officiel
        </span>
      </div>
      <svg
        viewBox="0 0 220 220"
        className="absolute inset-0 h-full w-full animate-[spin_50s_linear_infinite]"
      >
        <defs>
          <path
            id="circ"
            d={`M 110,110 m -${radius},0 a ${radius},${radius} 0 1,1 ${radius * 2},0 a ${radius},${radius} 0 1,1 -${radius * 2},0`}
          />
        </defs>
        <text fontSize="10" letterSpacing="4" fill="var(--gold)" fontFamily="Sora, sans-serif">
          <textPath href="#circ" startOffset="0">
            {chars.join("")}
            {chars.join("")}
          </textPath>
        </text>
      </svg>
    </div>
  );
}
