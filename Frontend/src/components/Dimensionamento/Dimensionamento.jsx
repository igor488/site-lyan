import "./Dimensionamento.css";

export default function Dimensionamento() {
  return (
    <section className="dimensionamento">
      <div className="container-dimensionamento">
        <h1>Dimensionamento</h1>

        <p>
          Use esta ferramenta de dimensionamento <strong>também em nosso app</strong>.
          Obtenha <strong>informações em BIM de todos os nossos produtos</strong>{" "}
          aqui pelo site, com acesso direto a nossa base de dados. Os
          dimensionamentos contam com assessoramento e com respaldo oficial de
          fábrica.
        </p>

        <div className="stores">
          <a href="#" target="_blank" rel="noreferrer">
            <img
              src="https://developer.apple.com/assets/elements/badges/download-on-the-app-store.svg"
              alt="App Store"
            />
          </a>

          <a href="#" target="_blank" rel="noreferrer">
            <img
              src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg"
              alt="Google Play"
            />
          </a>
        </div>
      </div>
    </section>
  );
}