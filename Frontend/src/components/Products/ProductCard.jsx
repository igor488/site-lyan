export default function ProductCard({ item }) {
  return (
    <div className="product-card">
      <img src={item.image} alt={item.title} />

      <h3>{item.title}</h3>

      <span>{item.category}</span>
    </div>
  );
}