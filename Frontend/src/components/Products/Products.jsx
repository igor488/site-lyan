import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import './Products.css';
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
        if (active) setProducts(data);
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
    <>
      <section className="products-header">
        <h1>Produtos</h1>
        <p>Lista de produtos atualizada diretamente do backend.</p>
      </section>

      <section className="featured">
        <h2>Produtos</h2>

        {loading && <p>Carregando produtos...</p>}
        {error && <p>{error}</p>}

        {!loading && !error && products.length === 0 && <p>Nenhum produto encontrado.</p>}

        <div className="featured-grid">
          {products.map((product) => (
            <Link to={`/produtos/${product.pro_slug}`} key={product.pro_slug} className="product-card">
              {product.pro_imagem ? (
                <img src={product.pro_imagem} alt={product.pro_nome} />
              ) : (
                <div className="product-image">Sem imagem</div>
              )}

              <h3>{product.pro_nome}</h3>
              <p>{product.pro_descricao_resumida || 'Descrição não disponível.'}</p>
              {product.linha_nome && <span>{product.linha_nome}</span>}
            </Link>
          ))}
        </div>
      </section>
    </>
  );
}