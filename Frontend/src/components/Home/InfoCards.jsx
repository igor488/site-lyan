import "./css/InfoCards.css";

import ideal from "../../assets/opcao.png";
import catalogo from "../../assets/catalogo.png";
import assistencias from "../../assets/assitencias.png";
import projete from "../../assets/projete.png";

const CARDS = [
  {
    title: "Qual a opção ideal para você?",
    text: "Responda algumas perguntas e descubra a melhor solução para seu perfil.",
    img: ideal,
  },
  {
    title: "Catálogo técnico atualizado",
    text: "Tenha acesso ao catálogo técnico atualizado da Rowa.",
    img: catalogo,
  },
  {
    title: "Assistências autorizadas",
    text: "Encontre assistência técnica autorizada na sua região.",
    img: assistencias,
  },
  {
    title: "Projete com a Rowa",
    text: "Baixe modelos BIM e utilize nos seus projetos.",
    img: projete,
  },
];

export default function InfoCards() {
  return (
    <section className="info-cards">
      <div className="info-container">
        <h2>
          Todas informações que <strong>você precisa</strong>
        </h2>

        <div className="cards-grid">
          {CARDS.map((card) => (
            <div
              className="info-card"
              key={card.title}
              style={{ backgroundImage: `url(${card.img})` }}
            >
              <div className="info-card-overlay">
                <div className="info-card-text">
                  <h3>{card.title}</h3>
                  <p>{card.text}</p>
                </div>
                <button>Acessar</button>
              </div>
            </div>
          ))}
        </div>
      </div>
    </section>
  );
}   