import React, { useEffect, useState } from 'react';
import axios from 'axios';
import { Link, useNavigate } from 'react-router-dom';
import Navbar from '../components/Navbar';

const Products = () => {
  const [products, setProducts] = useState([]);
  const [category, setCategory] = useState('');
  const [msg, setMsg] = useState('');
  const navigate = useNavigate();

  const fetchProducts = async (selectedCategory = '') => {
    try {
      const token = localStorage.getItem('token');
      if (!token) {
        setMsg('Unauthorized: No token found');
        navigate('/login');
        return;
      }

      const res = await axios.get('http://localhost:8000/api/products', {
        headers: {
          Authorization: `Bearer ${token}`,
        },
        params: selectedCategory ? { category: selectedCategory } : {},
      });

      if (res.data.success) {
        setProducts(res.data.products);
      } else {
        setMsg('Failed to load products');
      }
    } catch (err) {
      if (err.response?.status === 401) {
        setMsg('Session expired. Please login again.');
        localStorage.removeItem('token');
        navigate('/login');
      } else {
        setMsg('Failed to load products. Please try again.');
      }
    }
  };

  useEffect(() => {
    fetchProducts();
  }, [navigate]);

  const handleCategoryChange = (e) => {
    const selected = e.target.value;
    setCategory(selected);
    fetchProducts(selected);
  };

  const handleAddToCart = (id) => {
    window.location.href = `/add-to-cart?id=${id}&qty=1`;
  };

  return (
    <>
      <Navbar />
      <div className="p-8 bg-gradient-to-br from-blue-50 to-blue-100 min-h-screen">
        <h1 className="text-3xl font-bold mb-6 text-center text-blue-700">All Products</h1>
        {msg && <p className="text-center text-red-500 mb-4">{msg}</p>}

        <div className="mb-6 flex flex-col sm:flex-row items-center justify-center gap-4">
          <label htmlFor="category" className="font-medium text-gray-700">
            Filter by Category:
          </label>
          <select
            id="category"
            value={category}
            onChange={handleCategoryChange}
            className="p-2 rounded border"
          >
            <option value="">All</option>
            <option value="Electronics">Electronics</option>
            <option value="Books">Books</option>
            <option value="Clothing">Clothing</option>
            <option value="Home">Home</option>
            <option value="Other">Other</option>
          </select>
        </div>

        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
          {products.length > 0 ? (
            products.map((product) => (
              <div
                key={product.id}
                className="bg-white p-4 rounded-xl shadow hover:shadow-lg transition flex flex-col items-center"
              >
                <Link to={`/product/${product.id}`}>
                  <img
                    src={`http://localhost:8000/${product.image_url}`}
                    alt={product.product_name}
                    className="w-32 h-32 object-cover rounded border mb-3 hover:scale-105 transition-transform"
                  />
                </Link>

                <h2 className="text-lg font-bold text-blue-800">{product.product_name}</h2>
                <p className="text-sm text-gray-500">{product.category}</p>
                <div className="text-blue-700 font-semibold mt-2">
                  ₹{product.product_price.toLocaleString()}
                </div>
                <p className="text-gray-600 text-sm mt-1 text-center">
                  {product.product_description.slice(0, 70)}...
                </p>

                <div className="mt-2">
                  <span className="font-medium">Stock:</span>{' '}
                  {product.stock > 0 ? (
                    <span className="text-green-700">{product.stock}</span>
                  ) : (
                    <span className="text-red-600">Out of Stock</span>
                  )}
                </div>

                <button
                  onClick={() => handleAddToCart(product.id)}
                  disabled={product.stock === 0}
                  className={`mt-4 w-full text-sm bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition ${
                    product.stock === 0 ? 'opacity-50 cursor-not-allowed' : ''
                  }`}
                >
                  Add to Cart
                </button>
              </div>
            ))
          ) : (
            <div className="col-span-3 text-center text-gray-400 py-12">
              No products available
            </div>
          )}
        </div>
      </div>
    </>
  );
};

export default Products;
