import "./HeroSobre.css";

import showerImg from "../../assets/imgSobre.jpg";

import img1 from "../../assets/Sobre/imagem1.png";
import img2 from "../../assets/Sobre/imagem2.png";
import img3 from "../../assets/Sobre/imagem3.png";
import img4 from "../../assets/Sobre/imagem4.png";
import img5 from "../../assets/Sobre/imagem5.png";
import img6 from "../../assets/Sobre/imagem6.png";
import img7 from "../../assets/Sobre/imagem7.png";
import img8 from "../../assets/Sobre/imagem8.png";
import img9 from "../../assets/Sobre/imagem9.png";
import img10 from "../../assets/Sobre/imagem10.png";
import img11 from "../../assets/Sobre/imagem11.png";
import img12 from "../../assets/Sobre/imagem12.png";
import img13 from "../../assets/Sobre/imagem13.png";


const gallery = [
  img1,
  img2,
  img3,
  img4,
  img5,
  img6,
  img7,
  img8,
  img9,
  img10,
  img11,
  img12,
  img13,
];

export default function HeroSobre() {
  return (
    <main className="about-page">
      <div className="breadcrumb">
        <span>⌂</span>
        <span>&gt;</span>
        <span>Sobre</span>
      </div>

      <section className="heroS">
        <h1>Sobre</h1>

        <div className="text-block">
          <h3>Segurança, confiança, qualidade e eficiência</h3>

          <p>
            Guiada pela inovação e pelo compromisso em elevar o conforto das pessoas, 
            a Rowa oferece uma linha de produtos reconhecida internacionalmente pela facilidade de instalação, 
            funcionamento totalmente silencioso e alto desempenho. Com mais de 70 anos de experiência, a empresa alia 
            tecnologia, sustentabilidade e qualidade construtiva, desenvolvendo soluções duráveis, com processos responsáveis e 
            foco na preservação do meio ambiente. Esse compromisso se completa com uma equipe técnica experiente,
            pronta para assessorar clientes, e com a segurança de uma garantia de 2 anos, reforçando a confiança em cada produto Rowa.
          </p>

          <p>Equilíbrio perfeito entre engenharia e teus desejos.</p>
        </div>
      </section>

      <section className="feature-image">
        <div className="feature-title">
          <span>▶</span>
          <p>Segurança, confiança, qualidade e eficiência</p>
        </div>

        <img src={showerImg} alt="Banho confortável" />
      </section>

      <section className="video-section">
        <div className="video-wrapper">
            <iframe
            width="100%"
            height="100%"
            src="https://www.youtube.com/embed/bdWbCXSB6Lg"
            title="Vídeo institucional"
            frameBorder="0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
            allowFullScreen
            autoplay
            />
        </div>
       </section>

      <section className="content-section">
        <h2>Missão</h2>

        <p>
            A missão de Rowa do Brasil é se destacar no mercado de “Pressurizadores e 
            Eletrobombas Centrífugas de Água, Totalmente Silenciosas”, produtos que foram 
            inspirados nas necessidades de nossos consumidores. Oferecemos o melhor serviço de 
            assistência técnica para poder identificar e satisfazer as necessidades de nossos clientes.
        </p>

        <p>
          Promovemos relações baseadas no respeito e na responsabilidade entre as pessoas que nos acompanham 
          em nosso dia a dia de trabalho, nossos colaboradores, clientes e fornecedores.
        </p>

        <p>
          Nossa filosofia de trabalho nos impulsiona a nos esforçarmos continuamente para obter os melhores resultados e 
          desenvolver produtos inovadores, preservando assim os interesses e a confiança de nossos acionistas.
        </p>

        <p>
         Somos uma companhia que acredita no desenvolvimento da capacidade e no bem-estar de nossos colaboradores, oferecendo a eles um ambiente 
         profissional moralmente íntegro e um posto de trabalho com possibilidades de progresso a partir do esforço próprio e da vontade de superação.
         Nossa empresa se baseia na qualidade, na solidez, na confiança, na segurança, na honestidade e no sentido do trabalho, características próprias da essência da ROWA desde o início, que prevalecem no presente e nos guiarão no futuro.
        </p>
      </section>

      <section className="content-section">
        <h2>Visão</h2>

        <p>
          Ocupar um lugar de destaque no continente americano, 
          oferecendo soluções para o contínuo avanço da tecnologia sanitária.
        </p>

        <p>
          Nosso objetivo é apresentar produtos de alta qualidade, 
          confiáveis e eficientes, criados para oferecer o máximo conforto.
        </p>
      </section>

      <section className="content-section history">
        <h2>Nossa história</h2>

        <p>
            Respeitando o princípio que nos guia desde o começo e uma clara vocação de inovar e melhorar o nível de 
            conforto de sua casa, hoje podemos oferecer uma gama de produtos que satisfazem as expectativas com 
            relação ao conforto que você deseja. Temos entre nossos modelos, características que nos destacaram em muitos 
            países, permitindo-nos ser eleitos, graças à simplicidade da instalação e ao funcionamento totalmente silencioso.
        </p>

        <p>
          Como complemento à estratégia de inovação dos produtos, na Rowa trabalhamos para manter os clientes 
          assessorados por uma equipe com uma vasta experiência, capazes de solucionar suas dúvidas sobre instalação 
          ou outros problemas.
        </p>

        <p>
          Hoje, podemos dizer orgulhosos que os produtos Rowa já fazem parte do estilo de construção e edificação que identifica 
          nosso país. Esse estilo, em nosso selo de qualidade, é formado com base em um conjunto de iniciativas que 
          buscamos sempre consolidar com responsabilidade. Avançamos sobre a inovação tecnológica, pensando em 
          processos cada vez mais sustentáveis, utilizando sistemas de recondicionamento simples que prolongam a vida útil dos 
          produtos por anos, já que sempre estaremos comprometidos com a preservação do meio ambiente.
        </p>

        <p>
            Sempre que você adquirir um produto Rowa, lembre que temos 70 anos de existência 
            focados em pesquisa e desenvolvimento de novas tecnologias de fabricação nacional e respaldo de 02 anos de garantia.
        </p>
      </section>

      <section className="gallery-section">
        <div className="gallery-grid">
          {gallery.map((img, index) => (
            <img key={index} src={img} alt={`Galeria ${index + 1}`} />
          ))}
        </div>
      </section>
    </main>
  );
}