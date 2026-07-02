import "./css/Hero.css";

export default function Hero() {
  const tickerWords = Array.from({ length: 8 });

  return (
    <section className="hero">
      <div className="hero-overlay" />

      <svg
        className="hero-wave"
        viewBox="0 0 1600 700"
        preserveAspectRatio="none"
      >
        <path d="M0,560 C200,520 320,420 520,440 C740,460 880,560 1080,540 C1260,520 1420,460 1600,480" />
      </svg>

      <button className="hero-nav hero-nav--prev" aria-label="Slide anterior">
        ‹
      </button>
      <button className="hero-nav hero-nav--next" aria-label="Próximo slide">
        ›
      </button>

      <div className="hero-container">
        <div className="hero-content">
          <h1>
            Conforto <strong>máximo</strong>
          </h1>

          <p>
            Um <strong>banho de hotel</strong> todos os dias, sem sair de
            casa.
          </p>

          <button className="hero-btn">
            <span className="hero-btn-icon" />
            Conheça mais
          </button>
        </div>
      </div>

      <div className="hero-ticker">
        <div className="hero-ticker-track">
          {[0, 1].map((set) => (
            <div className="hero-ticker-set" key={set}>
              {tickerWords.map((_, i) => (
                <span key={i}>Totalmente silenciosas</span>
              ))}
            </div>
          ))}
        </div>
      </div>
    </section>
  );
}
