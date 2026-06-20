import { useState } from "react";
import { SiteHeader, SiteFooter } from "@/components/SiteHeader";
import { useDocumentHead } from "@/hooks/useDocumentHead";

type Resultat = {
  nom: string;
  prenom: string;
  matricule: string;
  examen: string;
  centre: string;
  note: number;
  mention: string;
  admis: boolean;
};

export default function Resultats() {
  useDocumentHead({
    title: "Consultation des résultats — E-DEC",
    description: "Consultez vos résultats d'examen officiels E-DEC.",
  });

  const [matricule, setMatricule] = useState("");
  const [statut, setStatut] = useState<"idle" | "loading" | "found" | "notfound">("idle");
  const [resultat, setResultat] = useState<Resultat | null>(null);

  function handleSearch(e: React.FormEvent) {
    e.preventDefault();
    if (!matricule.trim()) return;

    setStatut("loading");

    // Données simulées — à remplacer par un appel à l'API une fois prête
    setTimeout(() => {
      if (matricule.trim().toUpperCase() === "CG-2025-000123") {
        setResultat({
          nom: "MOUKALA",
          prenom: "Jean-Pierre",
          matricule: "CG-2025-000123",
          examen: "Baccalauréat Série D — 2025",
          centre: "Lycée Victor Augagneur, Pointe-Noire",
          note: 13.45,
          mention: "Assez Bien",
          admis: true,
        });
        setStatut("found");
      } else {
        setResultat(null);
        setStatut("notfound");
      }
    }, 1200);
  }

  return (
    <div className="flex min-h-screen flex-col bg-background">
      <SiteHeader />
      <main className="flex-1 px-6 py-20">
        <div className="mx-auto w-full max-w-[560px]">
          <div className="reveal reveal-1 mb-10 text-center">
            <p className="mb-4 text-[11px] uppercase tracking-[0.32em] text-[color:var(--gold)]">
              Examens Nationaux
            </p>
            <h1 className="font-display text-4xl text-foreground">
              Consulter mes résultats
            </h1>
            <p className="mt-4 text-sm text-foreground/60">
              Saisissez votre numéro de matricule pour accéder à votre résultat officiel.
            </p>
          </div>

          <form
            onSubmit={handleSearch}
            className="reveal reveal-2 border border-[color:var(--gold)] bg-card p-8 md:p-10"
          >
            <label className="block">
              <span className="block text-[10px] uppercase tracking-[0.28em] text-foreground/60">
                Numéro de matricule
              </span>
              <input
                type="text"
                value={matricule}
                onChange={(e) => setMatricule(e.target.value)}
                placeholder="CG-2025-000123"
                className="mt-3 w-full border-b border-[color:var(--gold-soft)] bg-transparent py-2 font-sans text-base text-foreground placeholder:text-foreground/25 focus:border-[color:var(--gold)] focus:outline-none"
              />
            </label>
            <button
              type="submit"
              disabled={statut === "loading"}
              className="btn-gold-solid mt-10 w-full disabled:opacity-50"
            >
              {statut === "loading" ? "Recherche en cours…" : "Rechercher"}
            </button>
          </form>

          {statut === "notfound" && (
            <p className="reveal reveal-3 mt-8 text-center text-sm text-foreground/60">
              Aucun résultat trouvé pour ce matricule. Vérifiez votre saisie ou
              contactez votre centre d'examen.
            </p>
          )}

          {statut === "found" && resultat && (
            <div className="reveal reveal-3 mt-10 border border-[color:var(--gold-soft)] bg-card p-8 md:p-10">
              <div className="mb-8 flex items-center justify-between border-b border-[color:var(--gold-soft)] pb-6">
                <div>
                  <p className="text-[10px] uppercase tracking-[0.28em] text-foreground/50">
                    Candidat
                  </p>
                  <p className="mt-2 font-display text-2xl text-foreground">
                    {resultat.prenom} {resultat.nom}
                  </p>
                </div>
                <span
                  className={`px-4 py-1 text-[10px] uppercase tracking-[0.24em] ${
                    resultat.admis
                      ? "border border-[color:var(--gold)] text-[color:var(--gold)]"
                      : "border border-foreground/30 text-foreground/50"
                  }`}
                >
                  {resultat.admis ? "Admis" : "Ajourné"}
                </span>
              </div>

              <dl className="space-y-5">
                <Row label="Examen" value={resultat.examen} />
                <Row label="Matricule" value={resultat.matricule} />
                <Row label="Centre d'examen" value={resultat.centre} />
                <Row label="Note finale" value={`${resultat.note.toFixed(2)} / 20`} />
                <Row label="Mention" value={resultat.mention} />
              </dl>

              <p className="mt-8 text-center text-[10px] uppercase tracking-[0.28em] text-foreground/40">
                Document officiel — disponible en téléchargement depuis votre
                tableau de bord
              </p>
            </div>
          )}
        </div>
      </main>
      <SiteFooter />
    </div>
  );
}

function Row({ label, value }: { label: string; value: string }) {
  return (
    <div className="flex items-baseline justify-between gap-6">
      <dt className="text-[10px] uppercase tracking-[0.24em] text-foreground/50">
        {label}
      </dt>
      <dd className="text-right font-sans text-base text-foreground">{value}</dd>
    </div>
  );
}
