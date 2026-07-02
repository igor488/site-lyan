import "./css/Testimonials.css";

const TESTIMONIALS = [
  {
    name: "Marlus",
    text: "Estou muito contente com a assistência técnica que recebi. Recomendo a empresa!",
  },
  {
    name: "Renata Di Pierro",
    text: "Sou consumidora da Rowa há mais de 20 anos e sempre satisfeita.",
  },
  {
    name: "Rodrigo Ciaravolo",
    text: "Atendimento ótimo. Recomendo de olhos fechados!",
  },
  {
    name: "Mike Souza",
    text: "Poucas vezes fui tão bem atendido por uma empresa.",
  },
  {
    name: "Antonio Carlos",
    text: "Muito bom e silencioso. Excelente produto.",
  },
  {
    name: "Camilla Campos",
    text: "Agora tenho em casa o conforto que só encontrava em hotéis.",
  },
  {
    name: "Sandra de Jesus",
    text: "Ultrapassou minhas expectativas. Recomendo.",
  },
  {
    name: "Denise De Paula",
    text: "Empresa super empenhada em satisfazer seu cliente.",
  },
];

export default function Testimonials() {
  return (
    <section className="testimonials">

      <div className="testimonials-header">
        <div className="rating">
          ★★★★★ 4.6 / 5
        </div>

        <h2>Quem conhece, aprova!</h2>
      </div>

      <div className="testimonials-container">
        {TESTIMONIALS.map((item) => (
          <div className="testimonial-card" key={item.name}>

            <div className="testimonial-rate">
              ★ 5
            </div>

            <p>"{item.text}"</p>

            <h4>{item.name}</h4>

          </div>
        ))}
      </div>

    </section>
  );
}