import { useEffect } from "react";

interface DocumentHeadOptions {
  title: string;
  description?: string;
}

/**
 * Met à jour le <title> et la meta description de la page.
 * Remplace la gestion `head()` de TanStack Router pour ce SPA classique.
 */
export function useDocumentHead({ title, description }: DocumentHeadOptions) {
  useEffect(() => {
    const previousTitle = document.title;
    document.title = title;

    let descriptionTag: HTMLMetaElement | null = null;
    let previousDescription: string | null = null;

    if (description) {
      descriptionTag = document.querySelector('meta[name="description"]');
      if (descriptionTag) {
        previousDescription = descriptionTag.getAttribute("content");
        descriptionTag.setAttribute("content", description);
      }
    }

    return () => {
      document.title = previousTitle;
      if (descriptionTag && previousDescription !== null) {
        descriptionTag.setAttribute("content", previousDescription);
      }
    };
  }, [title, description]);
}
