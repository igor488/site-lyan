export default function CategoryCard({ item }) {
  return (
    <div className="category-card">
      <img src={item.image} alt={item.title} />

      <h3>{item.title}</h3>

      <button>Ver mais</button>
    </div>
  );
}