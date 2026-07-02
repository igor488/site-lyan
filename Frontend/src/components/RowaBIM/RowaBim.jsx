import "./RowaBim.css";

import banner from "../../assets/rowabim.png"; // imagem principal

export default function RowaBim() {
  return (
    <main className="rowabim">

      <div className="breadcrumb">
        <span>🏠</span>
        <span>&gt;</span>
        <span>RowaBIM</span>
      </div>

      <div className="divider"></div>

      <h1>RowaBIM</h1>

      <section className="rowabim-content">

        <div className="rowabim-image">
          <img src={banner} alt="Rowa BIM" />
        </div>

        <div className="rowabim-info">

          <span className="subtitle">
            <span className="arrow">▶</span>
            PROJETE COM ROWA
          </span>

          <h2>
            Baixe todos os modelos Rowa no formato ideal
          </h2>

          <p>
            A Rowa está cada vez mais engajada com inovações tecnológicas
            a fim de facilitar e melhorar a vida dos nossos consumidores
            e parceiros. Foi com esta visão que iniciamos nossa participação
            na plataforma BIM.

            A plataforma BIM é baseada em modelagem 3D paramétrica avançada,
            orientada a objetos, permitindo que arquitetos e projetistas
            baixem todos os modelos Rowa nos formatos RVT (3D) e DWG (2D).
          </p>

          <div className="buttons">

            <a
              href="#"
              className="btn-outline"
            >
              Conhecer mais sobre a plataforma
            </a>

            <a
              href="#"
              className="btn-primary"
            >
              <span>▶</span>
              IR PARA O ROWA BIM
            </a>

          </div>

        </div>

      </section>

    </main>
  );
}