import { BrowserRouter, Routes, Route } from "react-router-dom";
import HomePage from "./pages/HomePage";
import SearchPage from "./pages/SearchPage";
import SearchRefPage from "./pages/SearchRefPage";
import JurisprudencePage from "./pages/JurisprudencePage";

export default function App() {
  return (
    <BrowserRouter>
      <Routes>
        <Route path="/" element={<HomePage />} />
        <Route path="/search" element={<SearchPage />} />
        <Route path="/search-ref" element={<SearchRefPage />} />
        <Route path="/jurisprudence" element={<JurisprudencePage />} />
      </Routes>
    </BrowserRouter>
  );
}
