import { useState } from "react";
import { vendedores } from "./data";
import "./Vendedores.css";

export default function Vendedores() {
  const [estadoSelecionado, setEstadoSelecionado] = useState("");

  const estados = [...new Set(vendedores.map((v) => v.estado))];

  const vendedoresFiltrados = estadoSelecionado
    ? vendedores.filter((v) => v.estado === estadoSelecionado)
    : vendedores;

  return (
    <div className="vendedores-page">
      <div className="containerV">
        <h1>Seja um revendedor</h1>

        <div className="intro">
          <p>
            Quer ser revendedor Rowa? Nossos vendedores estão aguardando seu
            contato.
          </p>

          <p>
            Conte com nossos especialistas em vendas para ter o melhor
            atendimento e a melhor experiência de compra.
          </p>

          <p>Consulte abaixo o vendedor mais próximo de você.</p>
        </div>

        <a href="#" className="portal-btn">
          <span>▶</span>
          CLIQUE AQUI PARA ACESSAR O PORTAL DE VENDAS DE PEÇAS
        </a>

        <h2>Buscar vendedor mais próximo</h2>
      </div>

      <div className="filtro-section">
        <div className="container filtro-container">
          <div className="icone-filtro">⌬</div>

          <div className="campo-filtro">
            <label>Filtrar por Estado</label>

            <select
              value={estadoSelecionado}
              onChange={(e) => setEstadoSelecionado(e.target.value)}
            >
              <option value="">Todos os Estados</option>

              {estados.map((estado) => (
                <option key={estado}>{estado}</option>
              ))}
            </select>
          </div>
        </div>
      </div>

      <div className="containerV lista-vendedores">
        {vendedoresFiltrados.map((item, index) => (
          <div className="card-vendedor" key={index}>
            <div className="topo-card">
              <div className="localizacao">
                <small>{item.estado}</small>
                <strong>{item.regiao}</strong>
              </div>

              <div className="empresa">{item.empresa}</div>
            </div>

            <div className="info-cardV">
              <div>{item.vendedor}</div>
              <div>{item.email}</div>
              <div>{item.telefone}</div>
            </div>
          </div>
        ))}

        {vendedoresFiltrados.length === 0 && (
          <p>Nenhum vendedor encontrado.</p>
        )}
      </div>
    </div>
  );
}