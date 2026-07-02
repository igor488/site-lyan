import { useMemo, useState } from "react";
import { GoogleMap, LoadScript, Marker } from "@react-google-maps/api";

import { assistencias } from "./data";
import "./Assistencias.css";

export default function Assistencias() {
  const [estado, setEstado] = useState("");
  const [cidade, setCidade] = useState("");

  const estados = [...new Set(assistencias.map(a => a.estado))];

  const cidades = [
    ...new Set(
      assistencias
        .filter(a => !estado || a.estado === estado)
        .map(a => a.cidade)
    ),
  ];

  const resultados = useMemo(() => {
    return assistencias.filter(item => {
      const estadoOk = !estado || item.estado === estado;
      const cidadeOk = !cidade || item.cidade === cidade;

      return estadoOk && cidadeOk;
    });
  }, [estado, cidade]);

  const center =
    resultados.length > 0
      ? {
          lat: resultados[0].lat,
          lng: resultados[0].lng,
        }
      : {
          lat: -15.7801,
          lng: -47.9292,
        };

  return (
    <div className="assistencias">

        <h1>Assitências Técnicas Autorizadas</h1>

        <div className="assistencias-top">
            <div className="assistencias-info"> 
            <p>Solicite atendimento da assistência mais próxima de você através dos nossos contatos:</p> 
            <ul>
                <li>(11) 3648-9294</li>
                <li>WhatsApp: (11) 9 8263-1135</li>
                <li>E-mail: sac@bombasrowa.com.br</li>
                <li>SAC: 0800 000 1650</li>
            </ul>

            <p>As Astecas Rowa (Assistências Técnicas Autorizadas Rowa), são responsáveis por oferecer o atendimento técnico, suporte e conserto de produtos Rowa para consumidores e revendas em diversas cidades do Brasil. Com objetivo de garantir uma melhora contínua nesses processos de atendimento, além das eventuais auditorias, nossos consultores proporcionam treinamentos técnicos e administrativos, tornando as Astecas parceiras de confiança da Rowa e de seus clientes.</p>
            <p>Devido a todos esses esforços e a busca pelo melhor atendimento, estamos expandindo nosso quadro de Astecas em regiões onde a procura de produtos Rowa vem aumentando gradativamente. Conte sempre com o serviço técnico autorizado para instalações e manutenções e garanta, assim, a vida útil de seu equipamento Rowa.</p>
            </div>
            <div className="assistencias-video">
                <h2>Conheça Também Nosso Plano de Troca!</h2>
                 <section className="video-section">
                    <div className="video-wrapper">
                        <iframe
                        width="100%"
                        height="100%"
                        src="https://www.youtube.com/embed/AlvQjatWygM"
                        title="Plano de Troca - Para Sempre Rowa"
                        frameBorder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowFullScreen
                        autoplay
                        />
                    </div>
                </section>
                <button>Clique aqui para acessar o portal de vendas de peças</button>
            </div>
        </div>

        <h2>Buscar assistência mais próxima</h2>

        <div className="filters">

        <select
          value={estado}
          onChange={(e) => {
            setEstado(e.target.value);
            setCidade("");
          }}
        >
          <option value="">Todos os Estados</option>

          {estados.map(item => (
            <option key={item}>{item}</option>
          ))}
        </select>

        <select
          value={cidade}
          onChange={(e) => setCidade(e.target.value)}
        >
          <option value="">Todas as Cidades</option>

          {cidades.map(item => (
            <option key={item}>{item}</option>
          ))}
        </select>

      </div>

      <LoadScript googleMapsApiKey="SUA_CHAVE">
        <GoogleMap
          zoom={5}
          center={center}
          mapContainerClassName="map"
        >
          {resultados.map(item => (
            <Marker
              key={item.id}
              position={{
                lat: item.lat,
                lng: item.lng,
              }}
              title={item.nome}
            />
          ))}
        </GoogleMap>
      </LoadScript>

      <div className="cards">

        {resultados.map(item => (
          <div className="card" key={item.id}>

            <div className="card-header">
              {item.nome}
            </div>

            <div className="location">
              📍 {item.cidade} - {item.estado}
            </div>

            <button>
              Ver mais
            </button>

          </div>
        ))}

      </div>

    </div>
  );
}