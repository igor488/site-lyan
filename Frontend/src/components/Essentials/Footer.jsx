import "./css/Footer.css";

import logo from "../../assets/icons/Logotipo.png";

const FOOTER_LINKS = [
  "Home",
  "Sobre",
  "Novidades",
  "Produtos",
  "Dimensionamento",
  "Treinamentos",
  "Assistências",
  "Vendedores",
  "RowaBIM",
  "FAQ",
  "Downloads",
  "Contato",
];

export default function Footer() {
  const anoAtual = new Date().getFullYear();

  return (
    <footer className="footer">
      <div className="footer-container">

        <div className="footer-grid">

          <div>
            <div className="footer-logo">
              <img src={logo}/>
            </div>

            <div className="footer-info">
              <p>
                <strong>
                  Rowa do Brasil Indústria e Comércio de Bombas Ltda.
                </strong>
              </p>

              <p>(11) 3648-9294</p>

              <p>
                Rua Camacam, 505/519
                <br />
                Vila Anastácio - São Paulo/SP
                <br />
                CEP 05095-000
              </p>

              <p>sac@bombasrowa.com.br</p>
            </div>
          </div>

          <div>
            <ul className="footer-links">
              {FOOTER_LINKS.map((link) => (
                <li key={link}>
                  <a href="#">{link}</a>
                </li>
              ))}
            </ul>
          </div>

          <div>
            <h3>Redes Sociais</h3>

            <ul className="footer-socials">
              <li>WhatsApp</li>
              <li>Instagram</li>
              <li>Facebook</li>
              <li>YouTube</li>
              <li>LinkedIn</li>
            </ul>
          </div>

        </div>

        <div className="footer-bottom">
          <div className="footer-terms">
            <a href="#">Termos</a>
            <a href="#">Privacidade</a>
            <a href="#">Acessibilidade</a>
          </div>

          <p>
            © {anoAtual} by CH34 Creattive
          </p>
        </div>

      </div>
    </footer>
  );
}