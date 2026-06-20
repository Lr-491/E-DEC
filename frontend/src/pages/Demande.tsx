import { useState } from "react";
import { useNavigate } from "react-router-dom";
import { SiteHeader, SiteFooter } from "@/components/SiteHeader";
import { useDocumentHead } from "@/hooks/useDocumentHead";

const TYPES_DOCUMENT = [
  { value: "attestation_reussite", label: "Attestation de réussite" },
  { value: "diplome_original", label: "Diplôme original" },
  { value: "releve_notes", label: "Relevé de notes" },
];

export default function Demande() {
  useDocumentHead({
    title: "Nouvelle demande — E-DEC",
    description: "Soumettez une demande d'attestation ou de diplôme.",
  });

  const navigate = useNavigate();
  const [matricule, setMatricule] = useState("");
  const [typeDocument, setTypeDocument] = useState(TYPES_DOCUMENT[0].value);
  const [telephone, setTelephone] = useState("");
  const [statut, setStatut] = useState<"idle" | "loading" | "submitted">("idle");

  function handleSubmit(e: React.FormEvent) {
    e.preventDefault();
    if (!matricule.trim() || !telephone.trim()) return;

    setStatut("loading");

    // Soumission simulée — à remplacer par un appel à l'API une fois prête
    setTimeout(() => {
      setStatut("submitted");
    }, 1200);
  }

  if (statut === "submitted") {
    return (
      <div className="flex min-h-screen flex-col bg-background">
        <SiteHeader />
        <main className="flex flex-1 items-center justify-center px-6 py-20">
          <div className="reveal reveal-1 w-full max-w-[480px] border border-[color:var(--gold)] bg-card p-10 text-center">
            <p className="mb-4 text-[11px] uppercase tracking-[0.32em] text-[color:var(--gold)]">
              Demande enregistrée
            </p>
            <h1 className="font-display text-3xl text-foreground">
              Votre demande a bien été soumise
            </h1>
            <p className="mt-6 text-sm text-foreground/60">
              Vous pouvez suivre l'avancement de votre demande à tout moment
              depuis votre tableau de bord.
            </p>
            <button
              onClick={() => navigate("/suivi")}
              className="btn-gold-solid mt-10 w-full"
            >
              Suivre ma demande
            </button>
          </div>
        </main>
        <SiteFooter />
      </div>
    );
  }

  return (
    <div className="flex min-h-screen flex-col bg-background">
      <SiteHeader />
      <main className="flex-1 px-6 py-20">
        <div className="mx-auto w-full max-w-[480px]">
          <div className="reveal reveal-1 mb-10 text-center">
            <p className="mb-4 text-[11px] uppercase tracking-[0.32em] text-[color:var(--gold)]">
              Demande de document
            </p>
            <h1 className="font-display text-4xl text-foreground">
              Nouvelle demande
            </h1>
            <p className="mt-4 text-sm text-foreground/60">
              Remplissez ce formulaire pour demander votre attestation ou
              diplôme officiel.
            </p>
          </div>

          <form
            onSubmit={handleSubmit}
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

            <label className="mt-6 block">
              <span className="block text-[10px] uppercase tracking-[0.28em] text-foreground/60">
                Type de document
              </span>
              <select
                value={typeDocument}
                onChange={(e) => setTypeDocument(e.target.value)}
                className="mt-3 w-full border-b border-[color:var(--gold-soft)] bg-transparent py-2 font-sans text-base text-foreground focus:border-[color:var(--gold)] focus:outline-none"
              >
                {TYPES_DOCUMENT.map((t) => (
                  <option key={t.value} value={t.value} className="bg-background">
                    {t.label}
                  </option>
                ))}
              </select>
            </label>

            <label className="mt-6 block">
              <span className="block text-[10px] uppercase tracking-[0.28em] text-foreground/60">
                Téléphone de contact
              </span>
              <input
                type="tel"
                value={telephone}
                onChange={(e) => setTelephone(e.target.value)}
                placeholder="+242 06 000 00 00"
                className="mt-3 w-full border-b border-[color:var(--gold-soft)] bg-transparent py-2 font-sans text-base text-foreground placeholder:text-foreground/25 focus:border-[color:var(--gold)] focus:outline-none"
              />
            </label>

            <button
              type="submit"
              disabled={statut === "loading"}
              className="btn-gold-solid mt-10 w-full disabled:opacity-50"
            >
              {statut === "loading" ? "Envoi en cours…" : "Soumettre la demande"}
            </button>
          </form>
        </div>
      </main>
      <SiteFooter />
    </div>
  );
}
