import { Link } from "react-router-dom";
import { SiteHeader, SiteFooter } from "@/components/SiteHeader";
import { useDocumentHead } from "@/hooks/useDocumentHead";

type Etape = {
  label: string;
  description: string;
  atteinte: boolean;
};

// Données simulées — à remplacer par un appel à l'API une fois prête
const DEMANDE_MOCK = {
  type: "Attestation de réussite",
  matricule: "CG-2025-000123",
  dateDemande: "12 juin 2026",
  statut: "en_traitement" as "en_attente" | "en_traitement" | "valide" | "rejete",
};

const ETAPES: Record<string, Etape[]> = {
  en_attente: [
    { label: "Demande reçue", description: "Votre demande a été enregistrée.", atteinte: true },
    { label: "En traitement", description: "Vérification par nos équipes.", atteinte: false },
    { label: "Validée", description: "Document prêt au téléchargement.", atteinte: false },
  ],
  en_traitement: [
    { label: "Demande reçue", description: "Votre demande a été enregistrée.", atteinte: true },
    { label: "En traitement", description: "Vérification par nos équipes.", atteinte: true },
    { label: "Validée", description: "Document prêt au téléchargement.", atteinte: false },
  ],
  valide: [
    { label: "Demande reçue", description: "Votre demande a été enregistrée.", atteinte: true },
    { label: "En traitement", description: "Vérification par nos équipes.", atteinte: true },
    { label: "Validée", description: "Document prêt au téléchargement.", atteinte: true },
  ],
  rejete: [
    { label: "Demande reçue", description: "Votre demande a été enregistrée.", atteinte: true },
    { label: "En traitement", description: "Vérification par nos équipes.", atteinte: true },
    { label: "Rejetée", description: "Voir le motif ci-dessous.", atteinte: true },
  ],
};

export default function Suivi() {
  useDocumentHead({
    title: "Suivi de ma demande — E-DEC",
    description: "Suivez l'état de traitement de votre demande de document.",
  });

  const demande = DEMANDE_MOCK;
  const etapes = ETAPES[demande.statut];
  const estRejetee = demande.statut === "rejete";
  const estValidee = demande.statut === "valide";

  return (
    <div className="flex min-h-screen flex-col bg-background">
      <SiteHeader />
      <main className="flex-1 px-6 py-20">
        <div className="mx-auto w-full max-w-[560px]">
          <div className="reveal reveal-1 mb-10 text-center">
            <p className="mb-4 text-[11px] uppercase tracking-[0.32em] text-[color:var(--gold)]">
              Suivi de demande
            </p>
            <h1 className="font-display text-4xl text-foreground">
              {demande.type}
            </h1>
            <p className="mt-4 text-sm text-foreground/60">
              Matricule {demande.matricule} · Soumise le {demande.dateDemande}
            </p>
          </div>

          <div className="reveal reveal-2 border border-[color:var(--gold)] bg-card p-8 md:p-10">
            <ol className="space-y-8">
              {etapes.map((etape, i) => (
                <li key={etape.label} className="flex gap-5">
                  <div className="flex flex-col items-center">
                    <span
                      className={`flex h-7 w-7 shrink-0 items-center justify-center border text-[11px] ${
                        etape.atteinte
                          ? "border-[color:var(--gold)] text-[color:var(--gold)]"
                          : "border-foreground/25 text-foreground/30"
                      }`}
                    >
                      {i + 1}
                    </span>
                    {i < etapes.length - 1 && (
                      <span
                        className={`mt-2 h-full w-px flex-1 ${
                          etape.atteinte ? "bg-[color:var(--gold)]" : "bg-foreground/15"
                        }`}
                      />
                    )}
                  </div>
                  <div className="pb-2">
                    <p
                      className={`text-sm uppercase tracking-[0.2em] ${
                        etape.atteinte ? "text-foreground" : "text-foreground/40"
                      }`}
                    >
                      {etape.label}
                    </p>
                    <p className="mt-2 text-sm text-foreground/55">
                      {etape.description}
                    </p>
                  </div>
                </li>
              ))}
            </ol>
          </div>

          {estRejetee && (
            <p className="reveal reveal-3 mt-8 text-center text-sm text-foreground/60">
              Votre demande a été rejetée. Contactez votre centre d'examen pour
              plus d'informations sur le motif.
            </p>
          )}

          {estValidee && (
            <Link
              to="/tableau-de-bord"
              className="btn-gold-solid reveal reveal-3 mt-8 block w-full text-center"
            >
              Télécharger mon document
            </Link>
          )}
        </div>
      </main>
      <SiteFooter />
    </div>
  );
}
