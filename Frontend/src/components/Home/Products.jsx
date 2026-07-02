import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import './css/Products.css';
import { getHomeProducts } from '../../services/api';

export default function Products() {
  const [products, setProducts] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');

  useEffect(() => {
    let active = true;

    async function loadProducts() {
      try {
        setLoading(true);
        const data = await getHomeProducts();
        if (active) setProducts(data.slice(0, 4));
      } catch (err) {
        if (active) setError('Não foi possível carregar os produtos.');
      } finally {
        if (active) setLoading(false);
      }
    }

    loadProducts();
    return () => { active = false; };
  }, []);

  return (
    <section className="products">
      <div className="products-container">
        <h2>
          Produtos em <strong>destaque</strong>
        </h2>

        {loading && <p>Carregando produtos...</p>}
        {error && <p>{error}</p>}

        {!loading && !error && products.length === 0 && <p>Nenhum produto encontrado.</p>}

        <div className="products-grid">
          {products.map((product) => (
            <Link to={`/produtos/${product.pro_slug}`} className="product-card" key={product.pro_slug}>
              <div className="product-image">
                {product.pro_imagem ? <img src={product.pro_imagem} alt={product.pro_nome} /> : 'Produto'}
              </div>

              <h3>{product.pro_nome}</h3>
              <p>{product.linha_nome || 'Linha não informada'}</p>
              <button className="product-btn">Ver mais</button>
            </Link>
          ))}
        </div>
      </div>
    </section>
  );
}