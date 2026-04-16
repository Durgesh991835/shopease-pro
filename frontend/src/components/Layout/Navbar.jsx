import React, { useState, useEffect } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { useDispatch, useSelector } from 'react-redux';
import { logout } from '../../store/slices/authSlice';
import { ShoppingCartIcon, UserIcon, HeartIcon, Bars3Icon, XMarkIcon } from '@heroicons/react/24/outline';

const Navbar = () => {
  const [isOpen, setIsOpen] = useState(false);
  const [isDropdownOpen, setIsDropdownOpen] = useState(false);
  const { user, isAuthenticated } = useSelector((state) => state.auth);
  const { count } = useSelector((state) => state.cart);
  const dispatch = useDispatch();
  const navigate = useNavigate();

  // Debug logging
  useEffect(() => {
    console.log('=== Navbar Debug ===');
    console.log('User object:', user);
    console.log('User role:', user?.role);
    console.log('User role_id:', user?.role_id);
    console.log('Is authenticated:', isAuthenticated);
  }, [user, isAuthenticated]);

  const handleLogout = () => {
    dispatch(logout());
    navigate('/login');
  };

  // Check if user is admin (multiple possible formats)
  const isAdmin = user?.role === 'admin' || 
                  user?.role?.slug === 'admin' || 
                  user?.role_id === 2;

  return (
    <nav className="bg-white shadow-md sticky top-0 z-50">
      <div className="container mx-auto px-4">
        <div className="flex justify-between items-center h-16">
          {/* Logo */}
          <Link to="/" className="text-2xl font-bold text-blue-600">
            ShopEase Pro
          </Link>

          {/* Desktop Menu */}
          <div className="hidden md:flex space-x-8">
            <Link to="/" className="text-gray-700 hover:text-blue-600 transition">Home</Link>
            <Link to="/products" className="text-gray-700 hover:text-blue-600 transition">Products</Link>
            {user && <Link to="/orders" className="text-gray-700 hover:text-blue-600 transition">Orders</Link>}
          </div>

          {/* Icons */}
          <div className="hidden md:flex items-center space-x-4">
            <Link to="/wishlist" className="text-gray-700 hover:text-red-500 transition relative">
              <HeartIcon className="h-6 w-6" />
            </Link>
            <Link to="/cart" className="text-gray-700 hover:text-blue-600 transition relative">
              <ShoppingCartIcon className="h-6 w-6" />
              {count > 0 && (
                <span className="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">
                  {count}
                </span>
              )}
            </Link>
            
            {isAuthenticated ? (
              <div className="relative">
                <button
                  onClick={() => setIsDropdownOpen(!isDropdownOpen)}
                  className="flex items-center space-x-2 text-gray-700 hover:text-blue-600"
                >
                  <UserIcon className="h-6 w-6" />
                  <span>{user?.name}</span>
                </button>
                {isDropdownOpen && (
                  <div className="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-10">
                    <Link to="/dashboard" className="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                      Dashboard
                    </Link>
                    {isAdmin && (
                      <Link to="/admin" className="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                        Admin Panel
                      </Link>
                    )}
                    <button
                      onClick={handleLogout}
                      className="block w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100"
                    >
                      Logout
                    </button>
                  </div>
                )}
              </div>
            ) : (
              <div className="space-x-2">
                <Link to="/login" className="px-4 py-2 text-blue-600 border border-blue-600 rounded hover:bg-blue-50">Login</Link>
                <Link to="/register" className="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Register</Link>
              </div>
            )}
          </div>

          {/* Mobile menu button */}
          <button
            onClick={() => setIsOpen(!isOpen)}
            className="md:hidden text-gray-700"
          >
            {isOpen ? <XMarkIcon className="h-6 w-6" /> : <Bars3Icon className="h-6 w-6" />}
          </button>
        </div>

        {/* Mobile Menu */}
        {isOpen && (
          <div className="md:hidden py-4 border-t">
            <div className="flex flex-col space-y-3">
              <Link to="/" className="text-gray-700 hover:text-blue-600">Home</Link>
              <Link to="/products" className="text-gray-700 hover:text-blue-600">Products</Link>
              {user && <Link to="/orders" className="text-gray-700 hover:text-blue-600">Orders</Link>}
              <Link to="/wishlist" className="text-gray-700 hover:text-red-500">Wishlist</Link>
              <Link to="/cart" className="text-gray-700 hover:text-blue-600">Cart ({count})</Link>
              {isAuthenticated ? (
                <>
                  <Link to="/dashboard" className="text-gray-700 hover:text-blue-600">Dashboard</Link>
                  {isAdmin && (
                    <Link to="/admin" className="text-gray-700 hover:text-blue-600">Admin Panel</Link>
                  )}
                  <button onClick={handleLogout} className="text-left text-gray-700 hover:text-blue-600">Logout</button>
                </>
              ) : (
                <>
                  <Link to="/login" className="text-blue-600">Login</Link>
                  <Link to="/register" className="text-blue-600">Register</Link>
                </>
              )}
            </div>
          </div>
        )}
      </div>
    </nav>
  );
};

export default Navbar;