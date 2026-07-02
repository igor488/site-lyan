import { useEffect, useState } from 'react';
import { useParams, Link } from 'react-router-dom';
import { getProductBySlug } from '../services/api';

export default function ProductDetailPage() {
  const { slug } = useParams();
  const [product, setProduct] = useState(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');

  useEffect(() => {
    let active = true;

    async function loadProduct() {
      try {
        setLoading(true);
        const data = await getProductBySlug(slug);
        if (active) setProduct(data);
      } catch (err) {
        if (active) setError('Não foi possível carregar o produto.');
      } finally {
        if (active) setLoading(false);
      }
    }

    loadProduct();
    return () => { active = false; };
  }, [slug]);

  if (loading) return <div style={{ padding: '2rem' }}>Carregando produto...</div>;
  if (error) return <div style={{ padding: '2rem' }}>{error}</div>;
  if (!product) return <div style={{ padding: '2rem' }}>Produto não encontrado.</div>;

  return (
    <main style={{ padding: '2rem', maxWidth: '900px', margin: '0 auto' }}>
      <Link to="/produtos">← Voltar para produtos</Link>
      <h1>{product.pro_nome}</h1>
      {product.pro_imagem && <img src={product.pro_imagem} alt={product.pro_nome} style={{ maxWidth: '320px', margin: '1rem 0' }} />}
      <p>{product.pro_descricao || 'Descrição não disponível.'}</p>
      {product.linha_nome && <p><strong>Linha:</strong> {product.linha_nome}</p>}
      {product.pro_destaque && <p><strong>Destaque:</strong> Sim</p>}
      {product.pro_descontinuado && <p><strong>Descontinuado:</strong> Sim</p>}
    </main>
  );
}
