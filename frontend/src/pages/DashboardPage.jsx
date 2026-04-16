import React, { useEffect, useState } from 'react';
import { useSelector } from 'react-redux';
import { Link } from 'react-router-dom';
import axios from 'axios';
import { UserIcon, ShoppingBagIcon, HeartIcon, MapPinIcon, CreditCardIcon } from '@heroicons/react/24/outline';

const DashboardPage = () => {
  const { user, token } = useSelector((state) => state.auth);
  const [stats, setStats] = useState({
    orders_count: 0,
    wishlist_count: 0,
    total_spent: 0
  });
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    fetchUserStats();
  }, []);

  const fetchUserStats = async () => {
    try {
      // Fetch orders count
      const ordersResponse = await axios.get('http://localhost:8000/api/orders', {
        headers: { Authorization: `Bearer ${token}` }
      });
      
      // Fetch wishlist count
      const wishlistResponse = await axios.get('http://localhost:8000/api/wishlist', {
        headers: { Authorization: `Bearer ${token}` }
      });
      
      setStats({
        orders_count: ordersResponse.data.data?.total || 0,
        wishlist_count: wishlistResponse.data.data?.length || 0,
        total_spent: ordersResponse.data.data?.data?.reduce((sum, order) => sum + order.total, 0) || 0
      });
    } catch (error) {
      console.error('Error fetching stats:', error);
    } finally {
      setLoading(false);
    }
  };

  const statCards = [
    { name: 'Total Orders', value: stats.orders_count, icon: ShoppingBagIcon, color: 'bg-blue-500' },
    { name: 'Wishlist Items', value: stats.wishlist_count, icon: HeartIcon, color: 'bg-red-500' },
    { name: 'Total Spent', value: `₹${stats.total_spent}`, icon: CreditCardIcon, color: 'bg-green-500' },
  ];

  if (loading) {
    return (
      <div className="flex justify-center items-center h-64">
        <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
      </div>
    );
  }

  return (
    <div className="container mx-auto px-4 py-8">
      <div className="mb-8">
        <h1 className="text-3xl font-bold">Welcome back, {user?.name}!</h1>
        <p className="text-gray-600 mt-2">Manage your account and track your orders</p>
      </div>
      
      {/* Stats Grid */}
      <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        {statCards.map((stat) => (
          <div key={stat.name} className="bg-white rounded-lg shadow-md p-6">
            <div className="flex items-center">
              <div className={`${stat.color} p-3 rounded-lg`}>
                <stat.icon className="h-6 w-6 text-white" />
              </div>
              <div className="ml-4">
                <p className="text-sm text-gray-600">{stat.name}</p>
                <p className="text-2xl font-bold">{stat.value}</p>
              </div>
            </div>
          </div>
        ))}
      </div>
      
      <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {/* Profile Information */}
        <div className="lg:col-span-2">
          <div className="bg-white rounded-lg shadow-md p-6">
            <h2 className="text-xl font-semibold mb-4">Profile Information</h2>
            <div className="space-y-4">
              <div className="grid grid-cols-2 gap-4">
                <div>
                  <label className="block text-sm font-medium text-gray-700">Full Name</label>
                  <p className="mt-1 text-gray-900">{user?.name}</p>
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700">Email Address</label>
                  <p className="mt-1 text-gray-900">{user?.email}</p>
                </div>
              </div>
              <div className="grid grid-cols-2 gap-4">
                <div>
                  <label className="block text-sm font-medium text-gray-700">Phone Number</label>
                  <p className="mt-1 text-gray-900">{user?.phone || 'Not provided'}</p>
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700">Member Since</label>
                  <p className="mt-1 text-gray-900">{new Date(user?.created_at).toLocaleDateString()}</p>
                </div>
              </div>
              <div>
                <label className="block text-sm font-medium text-gray-700">Address</label>
                <p className="mt-1 text-gray-900">{user?.address || 'Not provided'}</p>
              </div>
              <button className="mt-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                Edit Profile
              </button>
            </div>
          </div>
        </div>
        
        {/* Quick Actions */}
        <div>
          <div className="bg-white rounded-lg shadow-md p-6">
            <h2 className="text-xl font-semibold mb-4">Quick Actions</h2>
            <div className="space-y-3">
              <Link
                to="/orders"
                className="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition"
              >
                <span>My Orders</span>
                <ShoppingBagIcon className="h-5 w-5 text-gray-600" />
              </Link>
              <Link
                to="/wishlist"
                className="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition"
              >
                <span>My Wishlist</span>
                <HeartIcon className="h-5 w-5 text-gray-600" />
              </Link>
              <Link
                to="/profile/edit"
                className="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition"
              >
                <span>Edit Profile</span>
                <UserIcon className="h-5 w-5 text-gray-600" />
              </Link>
              <Link
                to="/addresses"
                className="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition"
              >
                <span>Manage Addresses</span>
                <MapPinIcon className="h-5 w-5 text-gray-600" />
              </Link>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
};

export default DashboardPage;