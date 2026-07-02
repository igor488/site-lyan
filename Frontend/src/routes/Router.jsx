import { Routes, Route } from "react-router-dom";

import Home from "../pages/HomePage";
import About from "../pages/SobrePage";
import Dimensionamento from "../pages/DimensionamentoPage";
import Treinamentos from "../pages/TreinamentosPage";
import Novidades from "../pages/NovidadesPage";
import Produtos from "../pages/ProductsPage";
import ProductDetailPage from "../pages/ProductDetailPage";
import Assistencias from "../pages/AssistênciasPage";
import Vendedores from "../pages/VendedoresPage";
import RowaBIM from "../pages/RowaBIMPage";
import Downloads from "../pages/DownloadsPage";

export default function AppRoutes() {
  return (
    <Routes>
      <Route path="/" element={<Home/>}/>
      <Route path="/sobre" element={<About/>}/>
      <Route path="/dimensionamento" element={<Dimensionamento/>}/>
      <Route path="/produtos" element={<Produtos/>}/>
      <Route path="/produtos/:slug" element={<ProductDetailPage/>}/>
      <Route path="/treinamentos" element={<Treinamentos/>}/>
      <Route path="/novidades" element={<Novidades/>}/>
      <Route path="/assistencias" element={<Assistencias/>}/>
      <Route path="/vendedores" element={<Vendedores/>}/>
      <Route path="/rowabim" element={<RowaBIM/>}/>
      <Route path="/downloads" element={<Downloads/>}/>
    </Routes>
  );
}