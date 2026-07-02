import "./DownloadCard.css";

export default function DownloadCard({
  title,
  type,
  size,
  button,
  link,
}) {
  return (
    <div className="download-card">

      <div className="download-title">
        {title}
      </div>

      <p className="download-info">
        {type} • {size}
      </p>

      <a
        href={link}
        className="download-button"
        target="_blank"
        rel="noreferrer"
      >
        {button}
      </a>

    </div>
  );
}