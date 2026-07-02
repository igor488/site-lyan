import "./Novidades.css";

import icone from "../../assets/icons/rowa.ico";

const novidades = [
  {
    imagem: "https://picsum.photos/600/400?1",
    titulo: "RW Inverter",
    descricao: "Tecnologia inverter para maior eficiência e economia.",
  },
  {
    imagem: "https://picsum.photos/600/400?2",
    titulo: "Sistema Modular 360VF",
    descricao: "Um jeito novo de pressurizar para uma nova experiência.",
  },
  {
    imagem: "https://picsum.photos/600/400?3",
    titulo: "Rowa Tandem",
    descricao: "Uma nova tecnologia para uma nova experiência de conforto.",
  },
  {
    imagem: "https://picsum.photos/600/400?4",
    titulo: "Assistências Técnicas",
    descricao: "Nossas assistências agora possuem selo de autenticidade.",
  },
];

export default function Novidades() {
  return (
    <section className="novidades">
      <div className="novidades-container">
        <h1>Novidades</h1>

        <div className="novidades-grid">
          {novidades.map((item, index) => (
            <article className="novidade-card" key={index}>
              <div className="novidade-image">
                <img src={item.imagem} alt={item.titulo} />
              </div>

              <div className="novidade-content">
                 <span className="novidade-brand">
                    <img src={icone} alt="logo" className="brand-icon" />
                    Rowa
                </span>

                <h3>{item.titulo}</h3>

                <p>{item.descricao}</p>
              </div>
            </article>
          ))}
        </div>
      </div>
    </section>
  );
}