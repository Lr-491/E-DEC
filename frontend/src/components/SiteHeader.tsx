import { Link } from "react-router-dom";

export function SiteHeader() {
  return (
    <header className="border-b border-[color:var(--gold-soft)]">
      <div className="mx-auto flex max-w-7xl items-center justify-between px-6 py-5 md:px-10">
        <Link to="/" className="flex items-center gap-3">
          <span className="font-display text-2xl tracking-wide text-[color:var(--gold)]">
            E&middot;DEC
          </span>
          <span className="hidden text-[10px] uppercase tracking-[0.3em] text-muted-foreground md:inline">
            République du Congo
          </span>
        </Link>
        <nav className="flex items-center gap-8 text-[11px] uppercase tracking-[0.22em] text-foreground/70">
          <Link to="/connexion" className="hover:text-[color:var(--gold)] transition-colors">
            Connexion
          </Link>
        </nav>
      </div>
    </header>
  );
}

export function SiteFooter() {
  return (
    <footer className="mt-32">
      <div className="mx-auto max-w-7xl px-6 md:px-10">
        <div className="gold-rule" />
        <div className="flex flex-col items-start justify-between gap-4 py-8 md:flex-row md:items-center">
          <div className="flex items-center gap-4">
            <span className="font-display text-xl text-[color:var(--gold)]">E&middot;DEC</span>
            <span className="flag-bar" aria-hidden>
              <span className="g" />
              <span className="y" />
              <span className="r" />
            </span>
          </div>
          <p className="text-[11px] uppercase tracking-[0.25em] text-muted-foreground">
            République du Congo &copy; 2025 &mdash; Portail Numérique des Diplômes
          </p>
        </div>
      </div>
    </footer>
  );
}
