import "./Download.css";
import DownloadCard from "./DownloadCard";

const logos = [
  {
    title: "Logo Branco",
    type: "png",
    size: "50.3 KB",
    button: "Visualizar"
  },
  {
    title: "Logotipo Rowa - Illustrator",
    type: "ai",
    size: "1 MB",
    button: "Download"
  },
  {
    title: "Logotipo Rowa PNG",
    type: "png",
    size: "19.3 KB",  
    button: "Visualizar"
  },
  {
    title: "Manual da Marca Rowa",
    type: "pdf",
    size: "789.8 KB",
    button: "Visualizar"
  }
];

const videos = [
  {
    title: "Banho de Hotel",
    type: "mp4",
    size: "5.2 MB",
    button: "YouTube"
  },
  {
    title: "Banho de Hotel (Download)",
    type: "mp4",
    size: "5.2 MB",
    button: "Download"
  },
  {
    title: "Eletrobombas Sanitárias",
    type: "mp4",
    size: "34.3 MB",
    button: "YouTube"
  },
  {
    title: "Eletrobombas de Recalque Inteligente",
    type: "mp4",
    size: "22 MB",
    button: "YouTube"
  },
  {
    title: "Sistema Modular 2023",
    type: "mp4",
    size: "7.5 MB",
    button: "YouTube"
  },
  {
    title: "Sistema Modular 40 VF",
    type: "mp4",
    size: "18.6 MB",
    button: "YouTube"
  },
  {
    title: "Sistema Modular Press VF",
    type: "mp4",
    size: "928 KB",
    button: "YouTube"
  },
  {
    title: "Sistema Rowa Tandem 2021",
    type: "mp4",
    size: "1.2 MB",
    button: "YouTube"
  }
];

const catalogos = [
  {
    title: "Catálogo Técnico 2026",
    type: "pdf",
    size: "20.1 MB",
    button: "Visualizar"
  }
];

export default function Downloads() {
  return (
    <section className="downloads">

      <h1>Downloads</h1>

      <div className="download-section">
        <h2>Logotipo (4)</h2>

        <div className="download-grid">
          {logos.map((item, index) => (
            <DownloadCard
              key={index}
              {...item}
            />
          ))}
        </div>
      </div>

      <div className="download-section">
        <h2>Vídeos (18)</h2>

        <div className="download-grid">
          {videos.map((item, index) => (
            <DownloadCard
              key={index}
              {...item}
            />
          ))}
        </div>
      </div>

      <div className="download-section">
        <h2>Catálogo (1)</h2>

        <div className="download-grid catalogo">
          {catalogos.map((item, index) => (
            <DownloadCard
              key={index}
              {...item}
            />
          ))}
        </div>
      </div>

    </section>
  );
}