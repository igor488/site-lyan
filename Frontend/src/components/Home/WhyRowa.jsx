import "./css/WhyRowa.css";
import bomba from "../../assets/bomba.png";

export default function WhyRowa() {
  return (
    <section className="why-rowa">
      <div className="why-container">
        <h2>
          Você sabe por que um produto Rowa é a{" "}
          <span>melhor opção</span>?
        </h2>

        <div className="why-content">
          <div className="why-side left">
            <div className="feature">
              <h3>Tecnologia</h3>
              <p>
                Tecnologia hidráulica de baixo ruído que proporciona operações
                silenciosas.
              </p>
            </div>

            <div className="feature">
              <h3>Durabilidade</h3>
              <p>
                Produtos fabricados com materiais nobres e de alta qualidade.
              </p>
            </div>
          </div>

          <div className="why-image">
            <img src={bomba} alt="Bomba Rowa" />
          </div>

          <div className="why-side right">
            <div className="feature">
              <h3>Confiabilidade</h3>
              <p>
                Dimensionamentos precisos, seguros e eficientes.
              </p>
            </div>

            <div className="feature">
              <h3>Segurança</h3>
              <p>
                Rede nacional de assistências técnicas autorizadas.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}