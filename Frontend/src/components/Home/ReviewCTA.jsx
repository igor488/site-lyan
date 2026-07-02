import "./css/ReviewCTA.css";

export default function ReviewCTA() {
  return (
    <section className="review-cta">
      <div className="review-container">

        <div className="review-stars">
          ★★★★★
        </div>

        <div className="review-content">
          <p>Sua opinião nos ajuda a melhorar.</p>

          <h2>
            Avalie o nosso atendimento!
          </h2>

          <span>
            Você já teve alguma experiência com a Rowa?
            Em caso positivo, tal nos ajudar contando como foi sua experiência? 
            Sua avaliação no Google é muito importante para nós e para outros clientes. 
          </span>
        </div>

        <button>
          Clique aqui
        </button>

      </div>
    </section>
  );
}