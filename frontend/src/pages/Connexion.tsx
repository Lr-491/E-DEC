import { useState } from "react";
import { Link } from "react-router-dom";
import { SiteHeader, SiteFooter } from "@/components/SiteHeader";
import { useDocumentHead } from "@/hooks/useDocumentHead";

export default function Connexion() {
  useDocumentHead({
    title: "Connexion — E-DEC",
    description: "Accédez à votre espace diplômé sécurisé E-DEC.",
  });

  const [matricule, setMatricule] = useState("");
  const [mdp, setMdp] = useState("");

  return (
    <div className="flex min-h-screen flex-col bg-background">
      <SiteHeader />
      <main className="flex flex-1 items-center justify-center px-6 py-20">
        <div className="w-full max-w-[400px]">
          <div className="reveal reveal-1 mb-10 text-center">
            <p className="mb-4 text-[11px] uppercase tracking-[0.32em] text-[color:var(--gold)]">
              Espace Diplômé
            </p>
            <h1 className="font-display text-4xl text-foreground">Connexion</h1>
          </div>

          <form
            onSubmit={(e) => e.preventDefault()}
            className="reveal reveal-2 border border-[color:var(--gold)] bg-card p-8 md:p-10"
          >
            <Field
              label="Numéro de matricule"
              value={matricule}
              onChange={setMatricule}
              type="text"
              placeholder="CG-2024-000000"
            />
            <div className="mt-6">
              <Field
                label="Mot de passe"
                value={mdp}
                onChange={setMdp}
                type="password"
                placeholder="••••••••"
              />
            </div>

            <button type="submit" className="btn-gold-solid mt-10 w-full">
              Se connecter
            </button>

            <div className="mt-6 text-center">
              <a
                href="#"
                className="text-xs tracking-wider text-foreground/60 transition-colors hover:text-[color:var(--gold)]"
              >
                Mot de passe oublié&nbsp;?
              </a>
            </div>
          </form>

          <p className="reveal reveal-3 mt-8 text-center text-[10px] uppercase tracking-[0.3em] text-muted-foreground">
            <Link to="/tableau-de-bord" className="hover:text-[color:var(--gold)]">
              Démonstration · Tableau de bord
            </Link>
          </p>
        </div>
      </main>
      <SiteFooter />
    </div>
  );
}

function Field({
  label,
  value,
  onChange,
  type,
  placeholder,
}: {
  label: string;
  value: string;
  onChange: (v: string) => void;
  type: string;
  placeholder?: string;
}) {
  return (
    <label className="block">
      <span className="block text-[10px] uppercase tracking-[0.28em] text-foreground/60">
        {label}
      </span>
      <input
        type={type}
        value={value}
        onChange={(e) => onChange(e.target.value)}
        placeholder={placeholder}
        className="mt-3 w-full border-b border-[color:var(--gold-soft)] bg-transparent py-2 font-sans text-base text-foreground placeholder:text-foreground/25 focus:border-[color:var(--gold)] focus:outline-none"
      />
    </label>
  );
}
