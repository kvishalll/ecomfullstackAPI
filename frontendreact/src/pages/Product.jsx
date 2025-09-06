import React, { useEffect, useState } from 'react';
import axios from 'axios';
import { useParams, useNavigate } from 'react-router-dom';
import Navbar from '../components/Navbar';

const Product = () => {
  const { id } = useParams();
  const [product, setProduct] = useState(null);
  const navigate = useNavigate();

  useEffect(() => {
    const fetchProduct = async () => {
      try {
        const token = localStorage.getItem('token');
        const res = await axios.get(`http://localhost:8000/api/product/${id}`, {
          headers: { Authorization: `Bearer ${token}` }
        });
        if (res.data.success) {
          setProduct(res.data.product);
        }
      } catch (err) {
        navigate('/products');
      }
    };
    fetchProduct();
  }, [id]);

  const handleAddToCart = async () => {
    const token = localStorage.getItem('token');
    await axios.post(
      'http://localhost:8000/api/add-to-cart',
      { product_id: product.id, qty: 1 },
      {
        headers: { Authorization: `Bearer ${token}` },
      }
    );
    alert('Added to cart');
  };

  if (!product) return <div>Loading...</div>;

  return (
    <>
      <Navbar />
      <div className="max-w-3xl mx-auto p-8">
        <img
          src={`http://localhost:8000/${product.image_url}`}
          alt={product.product_name}
          className="w-full h-64 object-cover rounded"
        />
        <h1 className="text-2xl font-bold mt-4">{product.product_name}</h1>
        <p className="text-gray-600 mt-2">{product.product_description}</p>
        <p className="mt-2 font-bold text-blue-700">₹{product.product_price}</p>
        <p className="mt-2">
          Stock:{' '}
          {product.stock > 0 ? (
            <span className="text-green-600">{product.stock}</span>
          ) : (
            <span className="text-red-600">Out of Stock</span>
          )}
        </p>
        <button
          onClick={handleAddToCart}
          disabled={product.stock === 0}
          className={`mt-4 bg-blue-600 text-white px-4 py-2 rounded ${
            product.stock === 0 ? 'opacity-50 cursor-not-allowed' : ''
          }`}
        >
          Add to Cart
        </button>
      </div>
    </>
  );
};

export default Product;
