import { FaWhatsapp } from "react-icons/fa";
import "./css/Whatsapp.css";

export default function Whatsapp() {
  const numero = "5511999999999";

  return (
    <a
      href={`https://wa.me/${numero}?text=Olá!%20Gostaria%20de%20mais%20informações.`}
      target="_blank"
      rel="noopener noreferrer"
      className="whatsapp-float"
      aria-label="WhatsApp"
    >
      <FaWhatsapp />
    </a>
  );
}