import { Routes, Route } from "react-router-dom";
import Landing from "./pages/Landing";
import Connexion from "./pages/Connexion";
import TableauDeBord from "./pages/TableauDeBord";
import Verification from "./pages/Verification";
import Resultats from "./pages/Resultats";
import Demande from "./pages/Demande";
import Suivi from "./pages/Suivi";
import NotFound from "./pages/NotFound";

export default function App() {
  return (
    <Routes>
      <Route path="/" element={<Landing />} />
      <Route path="/connexion" element={<Connexion />} />
      <Route path="/tableau-de-bord" element={<TableauDeBord />} />
      <Route path="/resultats" element={<Resultats />} />
      <Route path="/demande" element={<Demande />} />
      <Route path="/suivi" element={<Suivi />} />
      <Route path="/verif/:token" element={<Verification />} />
      <Route path="*" element={<NotFound />} />
    </Routes>
  );
}
