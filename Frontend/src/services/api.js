const API_TOKEN = import.meta.env.VITE_API_TOKEN || 'vFqhA6DpX5eY2uy5uHzTZHjG6WtVw77MK2vmiaVDqYATE2sJ73sx1UrkBlokfMjg';
const API_BASE_URL = import.meta.env.VITE_API_BASE_URL || 'https://www.bombasrowa.com.br';

const authHeaders = {
  Authorization: `Bearer ${API_TOKEN}`,
  'Content-Type': 'application/json',
};

async function requestJson(path) {
  const response = await fetch(`${API_BASE_URL}${path}`, {
    headers: authHeaders,
  });

  if (!response.ok) {
    throw new Error(`Falha ao buscar dados: ${response.status}`);
  }

  return response.json();
}

export async function getHomeProducts() {
  const data = await requestJson('/api/v1/home');
  return data?.data?.produtos || [];
}

export async function getProductBySlug(slug) {
  const data = await requestJson(`/api/v1/produtos/${encodeURIComponent(slug)}`);
  return data?.data?.produto || null;
}
