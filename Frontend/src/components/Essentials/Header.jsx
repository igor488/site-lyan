import { useState } from "react";
import { NavLink } from "react-router-dom";

import "./css/Header.css";

import logo from "../../assets/icons/Logotipo.png";

// Socials
import zap from "../../assets/socials/whatsapp.png";
import linkedin from "../../assets/socials/linkedin.png";
import instagram from "../../assets/socials/instagram.png";
import facebook from "../../assets/socials/facebook.png";
import youtube from "../../assets/socials/youtube.png";

// Icons
import find from "../../assets/icons/find.png";
import chat from "../../assets/icons/chat.png";

const NAV_ITEMS = [
  { name: "Home", path: "/" },
  { name: "Sobre", path: "/sobre" },
  { name: "Produtos", path: "/produtos" },
  { name: "Dimensionamento", path: "/dimensionamento" },
  { name: "Treinamentos", path: "/treinamentos" },
  { name: "Novidades", path: "/novidades" },
  { name: "Assistências", path: "/assistencias" },
  { name: "Vendedores", path: "/vendedores" },
  { name: "RowaBIM", path: "/rowabim" },
  { name: "Downloads", path: "/downloads" },
];

const PRODUTOS_ITEMS = [
  {
    name: "Pressurizadores Eletrônicos",
    path: "/produtos/pressurizadores-eletronicos",
  },
  {
    name: "Pressurizadores VF",
    path: "/produtos/pressurizadores-vf",
  },
  {
    name: "Pressurização Modular VF",
    path: "/produtos/pressurizacao-modular-vf",
  },
  {
    name: "Pressurizadores Maxflow",
    path: "/produtos/pressurizadores-maxflow",
  },
  {
    name: "Pressurização Rowa Tandem",
    path: "/produtos/pressurizacao-rowa-tandem",
  },
  {
    name: "Pressurizadores SFL",
    path: "/produtos/pressurizadores-sfl",
  },
  {
    name: "Recalque Inteligente",
    path: "/produtos/recalque-inteligente",
  },
  {
    name: "Eletrobombas Circuladoras Sanitárias",
    path: "/produtos/eletrobombas-circuladoras-sanitarias",
  },
  {
    name: "RW Circuladoras",
    path: "/produtos/rw-circuladoras",
  },
  {
    name: "RW Pressurizadores",
    path: "/produtos/rw-pressurizadores",
  },
  {
    name: "RW Minipressurizadores",
    path: "/produtos/rw-minipressurizadores",
  },
  {
    name: "RW Submersíveis",
    path: "/produtos/rw-submersiveis",
  },
  {
    name: "RW Inverter",
    path: "/produtos/rw-inverter",
  },
  {
    name: "Grupo de Pressão SMH",
    path: "/produtos/grupo-de-pressao-smh",
  },
  {
    name: "Grupo de Pressão VSS",
    path: "/produtos/grupo-de-pressao-vss",
  },
  {
    name: "Recalque, Eletrobombas & Pressurização",
    path: "/produtos/recalque-eletrobombas-e-pressurizacao",
  },
  {
    name: "Tubos Flexíveis",
    path: "/produtos/tubos-flexiveis",
  },
  {
    name: "Tanques de Expansão",
    path: "/produtos/tanques-de-expansao",
  },
  {
    name: "Catálogo Online",
    path: "/produtos/catalogo-online",
  },
];

export default function Header({ scrolled }) {
  const [mobileOpen, setMobileOpen] = useState(false);
  const [searchOpen, setSearchOpen] = useState(false);
  const [productsOpen, setProductsOpen] = useState(false);
  const [desktopProductsOpen, setDesktopProductsOpen] = useState(false);

  return (
    <header className="header">
      <div className={`top-bar ${scrolled ? "hidden-bar" : ""}`}>
        <div className="top-bar-content">
          <img src={zap} alt="WhatsApp" />
          <img src={linkedin} alt="LinkedIn" />
          <img src={instagram} alt="Instagram" />
          <img src={facebook} alt="Facebook" />
          <img src={youtube} alt="YouTube" />
        </div>
      </div>

      <div className="container">
        <div className="header-content">
          <div className="container-menu">
            <div className="logo">
              <NavLink to="/">
                <img src={logo} alt="Logo" />
              </NavLink>
            </div>

            <nav className="desktop-menu">
              {NAV_ITEMS.map((item) =>
                item.name === "Produtos" ? (
                  <div
                    key={item.name}
                    className="desktop-dropdown"
                  >
                    <NavLink
                      to={item.path}
                      className={({ isActive }) =>
                        isActive
                          ? "menu-item active"
                          : "menu-item"
                      }
                    >
                      Produtos ⮟
                    </NavLink>

                    <div className="desktop-submenu">
                      {PRODUTOS_ITEMS.map((produto) => (
                        <NavLink
                          key={produto.path}
                          to={produto.path}
                        >
                          {produto.name}
                        </NavLink>
                      ))}
                    </div>
                  </div>
                ) : (
                  <NavLink
                    key={item.name}
                    to={item.path}
                    className={({ isActive }) =>
                      isActive
                        ? "menu-item active"
                        : "menu-item"
                    }
                  >
                    {item.name}
                  </NavLink>
                )
              )}
            </nav>
          </div>

          <div className="actions">
            <div className="icons">
              <button type="button">
                <img src={chat} alt="Chat" />
              </button>

              <button
                type="button"
                onClick={() =>
                  setSearchOpen(!searchOpen)
                }
              >
                <img
                  src={find}
                  alt="Buscar"
                  className="actions-find"
                />
              </button>
            </div>

            <button
              type="button"
              className="mobile-button"
              onClick={() =>
                setMobileOpen(!mobileOpen)
              }
            >
              ☰
            </button>
          </div>
        </div>

        {searchOpen && (
          <div className="search-container">
            <input
              type="text"
              placeholder="Buscar..."
              className="search-input"
            />
          </div>
        )}
      </div>

      {mobileOpen && (
        <div className="mobile-menu">
          <button
            type="button"
            className="mobile-button"
            onClick={() =>
              setMobileOpen(false)
            }
          >
            ✕
          </button>

          {NAV_ITEMS.map((item) => (
            <div
              key={item.name}
              className="mobile-group"
            >
              {item.name === "Produtos" ? (
                <>
                  <button
                    type="button"
                    className="mobile-item"
                    onClick={() =>
                      setProductsOpen(
                        !productsOpen
                      )
                    }
                  >
                    Produtos
                    <span>
                      {productsOpen
                        ? " ⮝"
                        : " ⮟"}
                    </span>
                  </button>

                  {productsOpen && (
                    <div className="mobile-submenu">
                      {PRODUTOS_ITEMS.map((item) => (
                        <NavLink
                          key={item.path}
                          to={item.path}
                          onClick={() => setDesktopProductsOpen(false)}
                        >
                          {item.name}
                        </NavLink>
                      ))}
                    </div>
                  )}
                </>
              ) : (
                <NavLink
                  to={item.path}
                  className="mobile-item"
                  onClick={() =>
                    setMobileOpen(false)
                  }
                >
                  {item.name}
                </NavLink>
              )}
            </div>
          ))}
        </div>
      )}
    </header>
  );
}