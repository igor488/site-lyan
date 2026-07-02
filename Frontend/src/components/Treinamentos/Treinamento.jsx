import "./Treinamentos.css";

const treinamentos = [
  {
    titulo: "Dimensionamento 2020",
    categoria: "Treinamento de produtos",
    descricao: "Aprenda a dimensionar produtos de forma prática e segura.",
  },
  {
    titulo: "Dimensionamento 2021",
    categoria: "Treinamento de produtos",
    descricao:
      "Como dimensionar produtos com segurança. Conteúdo gratuito e atualizado.",
  },
  {
    titulo: "GPR: Grupos de Pressão - 2020",
    categoria: "Treinamento de produtos",
    descricao:
      "Conheça os principais conceitos e aplicações dos grupos de pressão.",
  },
  {
    titulo: "GPR: Grupos de Pressão - 2021",
    categoria: "Treinamento de produtos",
    descricao:
      "A melhor solução em conforto e segurança para uso corporativo.",
  },
  {
    titulo: "Linha Eletrônica Max E",
    categoria: "Linha Eletrônica",
    descricao:
      "Conheça funcionalidades e aplicações da linha eletrônica.",
  },
  {
    titulo: "Aplicação Tandem",
    categoria: "Linha Eletrônica",
    descricao:
      "Sistema automático de backup para pressurização eficiente.",
  },
];

export default function Treinamentos() {
  return (
    <section className="treinamentos">
      <div className="treinamentos-header">
        <h1>Treinamentos</h1>
      </div>

      <div className="filtro-area">
        <div className="filtro-container">
          <span className="filtro-icon">⌵</span>

          <div className="filtro-box">
            <label>Filtrar por Tipo</label>

            <select>
              <option>Selecionar Tipo</option>
              <option>Treinamento de Produtos</option>
              <option>Linha Eletrônica</option>
            </select>
          </div>
        </div>
      </div>

      <div className="cards-container">
        {treinamentos.map((item, index) => (
          <div className="card-treinamento" key={index}>
            <div className="card-top">
              <h3>{item.titulo}</h3>
            </div>

            <div className="card-content">
              <p>{item.descricao}</p>
            </div>

            <div className="card-footer">
              <button>Assistir agora</button>
            </div>
          </div>
        ))}
      </div>
    </section>
  );
}