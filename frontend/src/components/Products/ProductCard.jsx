import React from 'react';
import { Link } from 'react-router-dom';
import { useDispatch } from 'react-redux';
import { addToCart } from '../../store/slices/cartSlice';
import { ShoppingCartIcon, HeartIcon } from '@heroicons/react/24/outline';
import toast from 'react-hot-toast';

const ProductCard = ({ product }) => {
  const dispatch = useDispatch();

  const handleAddToCart = () => {
    dispatch(addToCart({ productId: product.id, quantity: 1 }));
  };

  const getImageUrl = () => {
    if (product.image_url) return product.image_url;
    if (product.image) return `http://localhost:8000/storage/${product.image}`;
    return 'https://via.placeholder.com/300';
  };

  return (
    <div className="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300 group">
      <Link to={`/products/${product.id}`}>
        <div className="relative pb-[100%] overflow-hidden bg-gray-100">
          <img
            src={getImageUrl()}
            alt={product.name}
            className="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
          />
          {product.compare_price && product.compare_price > product.price && (
            <span className="absolute top-2 right-2 bg-red-500 text-white px-2 py-1 rounded-md text-xs font-semibold">
              {product.discount_percentage}% OFF
            </span>
          )}
          {product.is_featured && (
            <span className="absolute top-2 left-2 bg-yellow-500 text-white px-2 py-1 rounded-md text-xs font-semibold">
              Featured
            </span>
          )}
        </div>
      </Link>
      
      <div className="p-4">
        <Link to={`/products/${product.id}`}>
          <h3 className="text-lg font-semibold text-gray-800 mb-2 hover:text-blue-600 transition line-clamp-2">
            {product.name}
          </h3>
        </Link>
        
        <div className="flex items-center mb-2">
          <div className="flex text-yellow-400">
            {'★'.repeat(Math.floor(product.rating || 0))}
            {'☆'.repeat(5 - Math.floor(product.rating || 0))}
          </div>
          <span className="text-sm text-gray-500 ml-2">({product.reviews_count || 0})</span>
        </div>
        
        <div className="flex items-center justify-between mb-3">
          <div>
            <span className="text-2xl font-bold text-blue-600">₹{product.price}</span>
            {product.compare_price && product.compare_price > product.price && (
              <span className="text-sm text-gray-500 line-through ml-2">₹{product.compare_price}</span>
            )}
          </div>
          <button
            onClick={handleAddToCart}
            className="bg-blue-600 text-white p-2 rounded-full hover:bg-blue-700 transition transform hover:scale-105"
            disabled={product.stock_quantity === 0}
          >
            <ShoppingCartIcon className="h-5 w-5" />
          </button>
        </div>
        
        <div className="flex items-center justify-between text-sm">
          <span className={`${product.stock_quantity > 0 ? 'text-green-600' : 'text-red-600'} font-medium`}>
            {product.stock_quantity > 0 ? `In Stock (${product.stock_quantity})` : 'Out of Stock'}
          </span>
          <button className="text-gray-500 hover:text-red-500 transition">
            <HeartIcon className="h-5 w-5" />
          </button>
        </div>
      </div>
    </div>
  );
};

export default ProductCard;